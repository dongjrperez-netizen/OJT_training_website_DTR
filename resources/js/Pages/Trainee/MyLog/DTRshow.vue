<script setup>
import { ref, computed } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
    dtrLogs:     { type: Array,  default: () => [] },
    totalHours:  { type: Number, default: 0 },
    traineeName: { type: String, default: '—' },
    myRequests:  { type: Array,  default: () => [] },
})

const requestForm = useForm({})

const submitDownloadRequest = () => {
    requestForm.post(route('dtr-requests.store'), { preserveScroll: true })
}

const today = new Date()
const filterStartDate = ref('')
const filterEndDate = ref('')

const filteredLogs = computed(() => {
    if (!filterStartDate.value && !filterEndDate.value) return props.dtrLogs
    
    return props.dtrLogs.filter(log => {
        const logDate = new Date(log.date)
        const start = filterStartDate.value ? new Date(filterStartDate.value) : null
        const end = filterEndDate.value ? new Date(filterEndDate.value) : null
        
        if (start && logDate < start) return false
        if (end && logDate > end) return false
        return true
    })
})

const recordMap = computed(() => {
    const map = {}
    filteredLogs.value.forEach(log => { if (log.date) map[log.date] = log })
    return map
})

const totalFilteredHours = computed(() => {
    return filteredLogs.value.reduce((sum, log) => sum + (log.hours || 0), 0)
})

const formatTime = (t) => {
    if (!t) return '—'
    const [h, m] = t.split(':')
    const d = new Date(); d.setHours(+h, +m)
    return d.toLocaleTimeString('en-PH', { hour: '2-digit', minute: '2-digit', hour12: true })
}

const getStatus = (log) => {
    if (log.afternoon_out) return { label: 'Complete', cls: 'bg-green-100 text-green-700'   }
    if (log.afternoon_in)  return { label: 'PM In',    cls: 'bg-blue-100 text-blue-700'     }
    if (log.morning_out)   return { label: 'Lunch',    cls: 'bg-yellow-100 text-yellow-700' }
    if (log.morning_in)    return { label: 'AM In',    cls: 'bg-indigo-100 text-indigo-700' }
    return                        { label: 'Absent',   cls: 'bg-gray-100 text-gray-500'     }
}
</script>

<template>
    <Head title="DTR Sheet" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link :href="route('mylog.index')" class="text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </Link>
                <h2 class="font-semibold text-xl text-black leading-tight">DTR Sheet</h2>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex gap-6 items-start">

                    <!-- LEFT: DTR Card -->
                    <div class="flex-1 min-w-0 bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-red-700 px-6 py-4 flex items-center justify-between">
                            <div>
                                <p class="text-white font-black text-base tracking-wide">WEB SOLUTIONS CORP</p>
                                <p class="text-red-200 text-sm">Daily Time Record</p>
                            </div>
                            <p class="text-white font-bold text-sm">DTR Logs</p>
                        </div>

                        <div class="px-6 py-4 border-b border-gray-100 grid grid-cols-3 gap-6">
                            <div><span class="text-[10px] font-bold text-gray-400 uppercase">Name</span><p class="text-sm font-semibold text-gray-800">{{ traineeName }}</p></div>
                            <div><span class="text-[10px] font-bold text-gray-400 uppercase">Total Hours</span><p class="text-sm font-semibold text-gray-800">{{ totalFilteredHours.toFixed(1) }}h</p></div>
                            <div><span class="text-[10px] font-bold text-gray-400 uppercase">Days Logged</span><p class="text-sm font-semibold text-gray-800">{{ filteredLogs.length }}</p></div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm border-collapse">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600">Date</th>
                                        <th class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600">Morning In</th>
                                        <th class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600">Morning Out</th>
                                        <th class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600">Afternoon In</th>
                                        <th class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600">Afternoon Out</th>
                                        <th class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600">Hours</th>
                                        <th class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="filteredLogs.length === 0">
                                        <td colspan="7" class="border border-gray-200 px-4 py-8 text-center text-gray-400">
                                            No DTR logs found for the selected period.
                                        </td>
                                    </tr>
                                    <tr v-for="log in filteredLogs" :key="log.id"
                                        :class="log.date === new Date().toISOString().split('T')[0] ? 'bg-blue-50' : 'hover:bg-gray-50'">
                                        <td class="border border-gray-200 px-4 py-3 text-center font-semibold text-gray-700">{{ log.date }}</td>
                                        <td class="border border-gray-200 px-4 py-3 text-center text-gray-700">{{ formatTime(log.morning_in) }}</td>
                                        <td class="border border-gray-200 px-4 py-3 text-center text-gray-700">{{ formatTime(log.morning_out) }}</td>
                                        <td class="border border-gray-200 px-4 py-3 text-center text-gray-700">{{ formatTime(log.afternoon_in) }}</td>
                                        <td class="border border-gray-200 px-4 py-3 text-center text-gray-700">{{ formatTime(log.afternoon_out) }}</td>
                                        <td class="border border-gray-200 px-4 py-3 text-center font-semibold" :class="log.hours ? 'text-green-700' : 'text-gray-400'">
                                            {{ log.hours ? log.hours + 'h' : '—' }}
                                        </td>
                                        <td class="border border-gray-200 px-4 py-3 text-center">
                                            <span :class="getStatus(log).cls" class="px-2 py-1 rounded-full font-bold uppercase text-xs">{{ getStatus(log).label }}</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between bg-gray-50">
                            <p class="text-xs text-gray-400"><span class="font-semibold text-gray-700">{{ filteredLogs.length }}</span> days logged</p>
                            <p class="text-sm font-bold text-gray-700">Total: {{ totalFilteredHours.toFixed(1) }}h</p>
                        </div>
                    </div>

                    <!-- RIGHT: Sidebar -->
                    <div class="w-64 shrink-0 space-y-4 sticky top-6">

                        <!-- Filter Period -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 space-y-4">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Filter Period</p>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 mb-1">From</label>
                                <input v-model="filterStartDate" type="date" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 mb-1">To</label>
                                <input v-model="filterEndDate" type="date" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500" />
                            </div>
                        </div>

                        <!-- Download DTR Card -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 space-y-3">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Download DTR</p>
                            <p class="text-xs text-gray-500">
                                Request a PDF of your DTR for a specific date range.
                            </p>
                            <button @click="submitDownloadRequest" :disabled="requestForm.processing"
                                class="w-full bg-red-600 hover:bg-red-700 text-white text-sm font-bold py-2.5 px-4 rounded-xl transition flex items-center justify-center gap-2 disabled:opacity-50">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                {{ requestForm.processing ? 'Requesting...' : 'Request Download' }}
                            </button>
                        </div>

                        <!-- Summary -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 space-y-3">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Summary</p>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-500">Days Logged</span>
                                <span class="text-sm font-bold text-gray-800">{{ filteredLogs.length }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-500">Total Hours</span>
                                <span class="text-sm font-bold text-green-700">{{ totalFilteredHours.toFixed(1) }}h</span>
                            </div>
                        </div>

                        <!-- My Requests History -->
                        <div v-if="myRequests.length > 0" class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 space-y-2">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">My Requests</p>
                            <div v-for="req in myRequests" :key="req.id"
                                class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                                <div>
                                    <p class="text-xs font-semibold text-gray-700">{{ req.start_date }} to {{ req.end_date }}</p>
                                    <p class="text-[10px] text-gray-400">{{ new Date(req.created_at).toLocaleDateString() }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span :class="{
                                        'bg-yellow-100 text-yellow-700': req.status === 'pending',
                                        'bg-green-100  text-green-700':  req.status === 'approved',
                                        'bg-red-100    text-red-700':    req.status === 'rejected',
                                    }" class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase">
                                        {{ req.status }}
                                    </span>
                                    <a v-if="req.status === 'approved'"
                                        :href="route('dtr.request.download', req.id)"
                                        class="text-green-600 hover:text-green-800 transition" title="Download PDF">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>


    </AuthenticatedLayout>
</template>