<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm, router } from '@inertiajs/vue3'
import { ref, onUnmounted } from 'vue'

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

    // Get location at scan time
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
        router.visit(route('mylog.index'))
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
</script>

<template>
    <Head title="QR Scanner" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">QR Scanner</h2>
        </template>

        <div class="py-6 bg-gray-50 min-h-screen flex items-start justify-center">
            <div class="w-full max-w-sm mx-auto px-4 space-y-4">

                <!-- Scanner Card -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-gray-100">
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3">QR Scanner</p>

                        <!-- Camera -->
                        <div v-if="isScanning && !scanStatus" class="rounded-xl overflow-hidden bg-black">
                            <div id="qr-reader" class="w-full"></div>
                            <p class="text-xs text-gray-400 text-center py-2">Point at the QR code</p>
                        </div>

                        <!-- Result -->
                        <div v-else-if="scanStatus" class="text-center py-6">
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
                        <div v-else class="text-center py-8">
                            <div class="w-20 h-20 bg-indigo-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <svg class="w-10 h-10 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <rect width="5" height="5" x="3" y="3" rx="1" stroke-width="1.5"/>
                                    <rect width="5" height="5" x="16" y="3" rx="1" stroke-width="1.5"/>
                                    <rect width="5" height="5" x="3" y="16" rx="1" stroke-width="1.5"/>
                                    <path d="M21 16h-3a2 2 0 0 0-2 2v3M21 21v.01M12 7v3a2 2 0 0 1-2 2H7M3 12h.01M12 3h.01M12 16v.01M16 12h1M21 12v.01M12 21v-1" stroke-width="1.5"/>
                                </svg>
                            </div>
                            <p class="text-sm text-gray-400 font-medium">Camera is off</p>
                            <p class="text-xs text-gray-300 mt-1">Press the button below to start scanning</p>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="p-4 space-y-2">
                        <button v-if="!isScanning && !scanStatus"
                            @click="startScanner"
                            class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl transition active:scale-95">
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
                    </div>
                </div>

                <!-- Scan Order Legend -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Scan Order</p>
                    <div class="space-y-2">
                        <div v-for="(step, i) in [
                            { label: '1st scan — Morning In',    dot: 'bg-green-500' },
                            { label: '2nd scan — Morning Out',   dot: 'bg-yellow-500' },
                            { label: '3rd scan — Afternoon In',  dot: 'bg-blue-500' },
                            { label: '4th scan — Afternoon Out', dot: 'bg-orange-500' },
                        ]" :key="i" class="flex items-center gap-2">
                            <div :class="step.dot" class="w-2 h-2 rounded-full flex-shrink-0"></div>
                            <p class="text-xs text-gray-600">{{ step.label }}</p>
                        </div>
                    </div>
                </div>

            </div>        
        </div>


        <Teleport to="body">
            <div v-if="showModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60">
                <div class="bg-white rounded-3xl p-8 max-w-sm w-full shadow-2xl text-center transform transition-all scale-100">
                    <div :class="scanStatus === 'success' ? 'bg-green-100' : 'bg-red-100'" 
                         class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        </div>

                    <h3 class="text-2xl font-black text-gray-900 mb-2">
                        {{ scanStatus === 'success' ? 'Awesome!' : 'Oops!' }}
                    </h3>
                    <p class="text-gray-600 mb-8">{{ scanMessage }}</p>

                    <button @click="closeModalAndRedirect" 
                        :class="scanStatus === 'success' ? 'bg-green-600 hover:bg-green-700' : 'bg-red-600 hover:bg-red-700'"
                        class="w-full py-4 text-white font-bold rounded-2xl shadow-lg transition active:scale-95">
                        {{ scanStatus === 'success' ? 'View My Logs' : 'Try Again' }}
                    </button>
                </div>
            </div>
        </Teleport>
        
    </AuthenticatedLayout>
</template>