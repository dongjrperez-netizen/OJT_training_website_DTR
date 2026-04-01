<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed, onUnmounted } from 'vue';


const props = defineProps({
    trainee:       Object,   
    traineeHours:  Object,
    taskStats:     Object,
    remainingDays: Number,
    recentLogs:    Array,
    pendingTasks:  Array,
    scanUrl:    { type: String,  default: null },
    clockState: { type: String,  default: 'none' },
    todayLog:   { type: Object,  default: null },
})

let html5QrCode = null
const scanStatus  = ref(null)
const scanMessage = ref('')
const isScanning  = ref(false)
const showModal   = ref(false)

const loadScannerLib = () => {
    return new Promise((resolve) => {
        if (window.Html5Qrcode) { resolve(); return }
        const script = document.createElement('script')
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js'
        script.onload = () => resolve()
        document.head.appendChild(script)
    })
}

const startScanner = async () => {
    scanStatus.value  = null
    scanMessage.value = ''
    await loadScannerLib()
    isScanning.value = true
    setTimeout(() => {
        html5QrCode = new window.Html5Qrcode('qr-reader')
        html5QrCode.start(
            { facingMode: 'environment' },
            { fps: 10, qrbox: { width: 240, height: 240 } },
            (decodedText) => onScanSuccess(decodedText),
            () => {}
        ).catch(() => {
            scanStatus.value  = 'error'
            scanMessage.value = 'Could not access camera. Please allow camera permission.'
            isScanning.value  = false
        })
    }, 300)
}

const stopScanner = () => {
    if (html5QrCode) {
        html5QrCode.stop().catch(() => {})
        html5QrCode = null
    }
    isScanning.value = false
}

const onScanSuccess = async (decodedText) => {
    stopScanner()

    let coords = null
    try {
        coords = await new Promise((resolve, reject) => {
            navigator.geolocation.getCurrentPosition(
                (pos) => resolve({ lat: pos.coords.latitude, lng: pos.coords.longitude }),
                () => reject('Location denied'),
                { enableHighAccuracy: true, timeout: 10000 }
            )
        })
    } catch (err) {
        scanStatus.value  = 'error'
        scanMessage.value = 'Location access is required to clock in. Please allow location permission.'
        showModal.value   = true
        return
    }

    const token = decodedText.includes('/') ? decodedText.split('/').pop() : decodedText

    try {
        const url = new URL(route('qr.scan', token), window.location.origin)
        url.searchParams.set('lat', coords.lat)
        url.searchParams.set('lng', coords.lng)

        const res = await fetch(url.toString(), {
            credentials: 'same-origin',
            headers: {
                'Accept':           'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN':     document.querySelector('meta[name="csrf-token"]')?.content ?? '',
            },
        })

        const data = await res.json()

        scanStatus.value  = res.ok ? 'success' : 'error'
        scanMessage.value = data.message ?? 'Something went wrong.'

    } catch (e) {
        scanStatus.value  = 'error'
        scanMessage.value = 'Network error. Please try again.'
    }

    showModal.value = true
}

const closeModalAndRedirect = () => {
    showModal.value = false
    if (scanStatus.value === 'success') {
        window.location.reload()
    } else {
        resetScanner()
    }
}

const resetScanner = () => {
    scanStatus.value  = null
    scanMessage.value = ''
    showModal.value = false
    startScanner()
}

onUnmounted(() => stopScanner())
const formatTime = (t) => {
    if (!t) return '—'
    const [h, m] = t.split(':')
    const d = new Date()
    d.setHours(+h, +m)
    return d.toLocaleTimeString('en-PH', { hour: '2-digit', minute: '2-digit', hour12: true })
}
const formatDate = (dateStr) => {
    if (!dateStr) return '—'
    return new Date(dateStr).toLocaleDateString('en-PH', {
        month: 'short', day: 'numeric', year: 'numeric'
    })
}

const getLogStatus = (log) => {
    if (log.afternoon_out) return { label: 'Complete',  cls: 'text-green-600 bg-green-50' }
    if (log.afternoon_in)  return { label: 'PM In',     cls: 'text-blue-600 bg-blue-50' }
    if (log.morning_out)   return { label: 'Lunch',     cls: 'text-yellow-600 bg-yellow-50' }
    if (log.morning_in)    return { label: 'AM In',     cls: 'text-indigo-600 bg-indigo-50' }
    return                        { label: 'Absent',    cls: 'text-gray-400 bg-gray-50' }
}



const stats = computed(() => [
    {
        name:   'Hours Rendered',
        value:  props.traineeHours?.currenthours  ?? '0',
        target: props.traineeHours?.requiredhours ?? '0',
        color:  'text-blue-600'
    },
    {
        name:   'Tasks Completed',
        value:  props.taskStats?.completed ?? '0',
        target: props.taskStats?.total     ?? '0',
        color:  'text-green-600'
    },
    {
        name:   'Remaining Days',
        value:  props.remainingDays ?? '0',
        target: props.remainingDays > 0
            ? Math.ceil((props.traineeHours?.requiredhours ?? 0) / 9)
            : '0',
        color:  'text-purple-600'
    },
])

const getPriorityDot = (priority) => {
    const map = {
        low:      'bg-gray-400',
        medium:   'bg-blue-500',
        high:     'bg-orange-500',
        critical: 'bg-red-500',
    }
    return map[priority] || 'bg-gray-400'
}


</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-2">
                <h2 class="font-extrabold text-xl md:text-2xl text-gray-900 tracking-tight text-center sm:text-left">
                    Trainee
                </h2>
                <!-- <div class="flex justify-center sm:justify-end">
                    <span class="text-xs font-bold bg-indigo-50 text-indigo-700 px-4 py-1.5 rounded-full border border-indigo-100 shadow-sm">
                        ID: {{ trainee?.id }}
                    </span>
                </div> -->
            </div>
        </template>

        <div class="py-4 md:py-8 bg-gray-50/50 min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 md:space-y-8">

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">
                    <div v-for="stat in stats" :key="stat.name"
                        class="bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                        <p class="text-[10px] md:text-xs font-bold text-gray-400 uppercase tracking-wider">{{ stat.name }}</p>
                        <div class="flex items-end gap-2 mt-1">
                            <p :class="['text-2xl md:text-3xl font-black', stat.color]">{{ stat.value }}</p>
                            <p class="text-gray-400 text-xs md:text-sm mb-1 font-medium">/ {{ stat.target }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8">

                    <div class="lg:col-span-8 space-y-6 md:space-y-8">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-orange-500 p-6 rounded-2xl shadow-lg text-white relative overflow-hidden group">
                                <div class="relative z-10">
                                    <h3 class="text-lg font-bold">QR Station</h3>
                                    <p class="text-indigo-100 text-sm mb-6">
                                        {{ scanUrl ? 'Active session — scan station QR' : 'No active session' }}
                                    </p>

                                    <div class="flex flex-wrap items-center gap-y-3 gap-x-2 mb-6">
                                        <div v-for="(step, idx) in [
                                            { key: 'morning_in', label: 'AM In' },
                                            { key: 'morning_out', label: 'AM Out' },
                                            { key: 'afternoon_in', label: 'PM In' },
                                            { key: 'afternoon_out', label: 'PM Out' }
                                        ]" :key="idx" class="flex items-center gap-1.5">
                                            <span class="w-2.5 h-2.5 rounded-full shadow-sm"
                                                :class="todayLog?.[step.key] ? 'bg-orange-400' : 'bg-white/20'"></span>
                                            <span class="text-[10px] text-indigo-100 font-medium">{{ step.label }}</span>
                                            <div v-if="idx < 3" class="hidden sm:block w-3 h-px bg-white/10 ml-1"></div>
                                        </div>
                                    </div>

                                    <div v-if="clockState === 'done'"
                                        class="w-full py-4 px-4 bg-green-500 text-white font-black rounded-xl text-center text-sm shadow-inner">
                                        ✅ ALL DONE FOR TODAY
                                    </div>

                                </div>
                            </div>

                            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                                <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                                    <h4 class="font-bold text-gray-800 text-sm">Recent Activity</h4>
                                    <span class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">7 Days</span>
                                </div>
                                <div class="divide-y divide-gray-50 max-h-[400px] overflow-y-auto">
                                    <div v-for="(log, i) in recentLogs" :key="i"
                                        class="px-5 py-4 hover:bg-gray-50 transition">
                                        <div class="flex items-center justify-between mb-3">
                                            <p class="text-xs font-black text-gray-800">{{ formatDate(log.date) }}</p>
                                            <span :class="getLogStatus(log).cls"
                                                class="px-2 py-0.5 rounded text-[9px] font-black uppercase shadow-sm">
                                                {{ getLogStatus(log).label }}
                                            </span>
                                        </div>
                                        <div class="grid grid-cols-2 gap-3">
                                            <div v-for="time in [
                                                { l: 'AM In', v: log.morning_in, c: 'bg-green-400' },
                                                { l: 'AM Out', v: log.morning_out, c: 'bg-yellow-400' },
                                                { l: 'PM In', v: log.afternoon_in, c: 'bg-blue-400' },
                                                { l: 'PM Out', v: log.afternoon_out, c: 'bg-orange-400' }
                                            ]" :key="time.l" class="flex flex-col gap-0.5">
                                                <span class="text-[9px] text-gray-400 font-bold uppercase flex items-center gap-1">
                                                    <span :class="time.c" class="w-1 h-1 rounded-full"></span>
                                                    {{ time.l }}
                                                </span>
                                                <span class="text-xs font-bold text-gray-700">{{ formatTime(time.v) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                                <h3 class="font-bold text-gray-800 text-sm md:text-base">Pending Tasks</h3>
                                <span class="bg-gray-200 text-gray-600 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                    {{ pendingTasks?.length ?? 0 }}
                                </span>
                            </div>
                            <div class="divide-y divide-gray-100">
                                <div v-for="task in pendingTasks" :key="task.id"
                                    class="p-4 md:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-gray-50/80 transition">
                                    <div class="flex items-start gap-3">
                                        <div :class="getPriorityDot(task.priority)"
                                            class="w-2.5 h-2.5 rounded-full flex-shrink-0 mt-1.5 shadow-sm"></div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-800 leading-tight">{{ task.title }}</p>
                                            <div class="flex flex-wrap items-center gap-2 mt-1.5">
                                                <p class="text-[11px] text-gray-400 font-medium">
                                                    📅 {{ task.deadline ? formatDate(task.deadline) : 'No deadline' }}
                                                </p>
                                                <span class="text-[9px] font-black uppercase px-2 py-0.5 rounded shadow-sm"
                                                    :class="task.status === 'in_progress' ? 'bg-blue-100 text-blue-600' : 'bg-yellow-100 text-yellow-600'">
                                                    {{ task.status?.replace('_', ' ') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex sm:justify-end">
                                        <span class="text-[10px] font-black uppercase px-2.5 py-1 rounded border"
                                            :class="{
                                                'bg-gray-50 text-gray-500 border-gray-200': task.priority === 'low',
                                                'bg-blue-50 text-blue-600 border-blue-100': task.priority === 'medium',
                                                'bg-orange-50 text-orange-600 border-orange-100': task.priority === 'high',
                                                'bg-red-50 text-red-600 border-red-100': task.priority === 'critical',
                                            }">
                                            {{ task.priority }}
                                        </span>
                                    </div>
                                </div>
                                <div v-if="!pendingTasks?.length" class="px-6 py-12 text-center">
                                    <p class="text-sm text-gray-400 font-medium italic">No pending tasks found</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-4 space-y-6 md:space-y-8">
                        
                        <!-- Camera Scanner Card -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                            <div class="px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-indigo-50 to-purple-50">
                                <p class="text-xs font-black text-indigo-700 uppercase tracking-widest">QR Scanner</p>
                            </div>

                            <div class="p-5">
                                <!-- Camera -->
                                <div v-if="isScanning && !scanStatus" class="rounded-xl overflow-hidden bg-black mb-4">
                                    <div id="qr-reader" class="w-full"></div>
                                    <p class="text-xs text-gray-400 text-center py-2">Point at the QR code</p>
                                </div>

                                <!-- Result -->
                                <div v-else-if="scanStatus" class="text-center py-6 mb-4">
                                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3"
                                        :class="scanStatus === 'success' ? 'bg-green-100' : 'bg-red-100'">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            :class="scanStatus === 'success' ? 'text-green-600' : 'text-red-500'">
                                            <path v-if="scanStatus === 'success'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </div>
                                    <p class="font-bold text-gray-800 mb-1">
                                        {{ scanStatus === 'success' ? 'Recorded!' : 'Failed' }}
                                    </p>
                                    <p class="text-sm text-gray-500">{{ scanMessage }}</p>
                                </div>

                                <!-- Idle -->
                                <div v-else class="text-center py-8 mb-4">
                                    <div class="w-20 h-20 bg-indigo-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                        <svg class="w-10 h-10 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect width="5" height="5" x="3" y="3" rx="1" stroke-width="1.5"/>
                                            <rect width="5" height="5" x="16" y="3" rx="1" stroke-width="1.5"/>
                                            <rect width="5" height="5" x="3" y="16" rx="1" stroke-width="1.5"/>
                                            <path d="M21 16h-3a2 2 0 0 0-2 2v3M21 21v.01M12 7v3a2 2 0 0 1-2 2H7M3 12h.01M12 3h.01M12 16v.01M16 12h1M21 12v.01M12 21v-1" stroke-width="1.5"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm text-gray-400 font-medium">Camera is off</p>
                                    <p class="text-xs text-gray-300 mt-1">Press the button below to start</p>
                                </div>

                                <!-- Buttons -->
                                <div class="space-y-2">
                                    <button v-if="!isScanning && !scanStatus && scanUrl"
                                        @click="startScanner"
                                        class="w-full py-3 bg-orange-500  hover:bg-indigo-700 text-white text-sm font-bold rounded-xl transition active:scale-95">
                                        📷 Start Scanning
                                    </button>
                                    <button v-if="isScanning && !scanStatus"
                                        @click="stopScanner"
                                        class="w-full py-3 bg-gray-100 text-gray-700 text-sm font-bold rounded-xl hover:bg-gray-200 transition">
                                        Cancel
                                    </button>
                                    <template v-if="scanStatus">
                                        <button @click="resetScanner"
                                            class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl transition">
                                            Scan Again
                                        </button>
                                        <button @click="scanStatus = null"
                                            class="w-full py-2.5 bg-gray-100 text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-200 transition">
                                            Close
                                        </button>
                                    </template>
                                    <div v-if="!scanUrl" class="w-full py-3 bg-gray-100 text-gray-400 text-sm font-bold rounded-xl text-center cursor-not-allowed">
                                        No Active QR Session
                                    </div>
                                </div>

                                <!-- Scan Order Legend -->
                                <div class="mt-5 pt-5 border-t border-gray-100">
                                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Scan Order</p>
                                    <div class="space-y-2">
                                        <div v-for="(step, i) in [
                                            { label: '1st — Morning In',    dot: 'bg-green-500' },
                                            { label: '2nd — Morning Out',   dot: 'bg-yellow-500' },
                                            { label: '3rd — Afternoon In',  dot: 'bg-blue-500' },
                                            { label: '4th — Afternoon Out', dot: 'bg-orange-500' },
                                        ]" :key="i" class="flex items-center gap-2">
                                            <div :class="step.dot" class="w-2 h-2 rounded-full flex-shrink-0"></div>
                                            <p class="text-xs text-gray-600">{{ step.label }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Scan Result Modal -->
        <Teleport to="body">
            <div v-if="showModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60">
                <div class="bg-white rounded-3xl p-8 max-w-sm w-full shadow-2xl text-center transform transition-all scale-100">
                    <div :class="scanStatus === 'success' ? 'bg-green-100' : 'bg-red-100'" 
                         class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            :class="scanStatus === 'success' ? 'text-green-600' : 'text-red-500'">
                            <path v-if="scanStatus === 'success'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>

                    <h3 class="text-2xl font-black text-gray-900 mb-2">
                        {{ scanStatus === 'success' ? 'Awesome!' : 'Oops!' }}
                    </h3>
                    <p class="text-gray-600 mb-8">{{ scanMessage }}</p>

                    <button @click="closeModalAndRedirect" 
                        :class="scanStatus === 'success' ? 'bg-green-600 hover:bg-green-700' : 'bg-red-600 hover:bg-red-700'"
                        class="w-full py-4 text-white font-bold rounded-2xl shadow-lg transition active:scale-95">
                        {{ scanStatus === 'success' ? 'Continue' : 'Try Again' }}
                    </button>
                </div>
            </div>
        </Teleport>
    </AuthenticatedLayout>
</template>

<style scoped>
::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>