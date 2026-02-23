<script setup>
import { ref, computed, watch } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
    dtrLogs:     { type: Array,  default: () => [] },
    totalHours:  { type: Number, default: 0 },
    traineeName: { type: String, default: '—' },
    myRequests:  { type: Array,  default: () => [] },
})

const today         = new Date()
const selectedMonth = ref(today.getMonth() + 1)
const selectedYear  = ref(today.getFullYear())

const requestForm = useForm({
    month: selectedMonth.value,
    year:  selectedYear.value,
})

watch([selectedMonth, selectedYear], ([m, y]) => {
    requestForm.month = m
    requestForm.year  = y
})

const submitRequest = () => {
    requestForm.post(route('dtr-requests.store'), { preserveScroll: true })
}

const existingRequest = computed(() =>
    props.myRequests.find(r => r.month === selectedMonth.value && r.year === selectedYear.value)
)

const months = [
    { value: 1,  label: 'January'   }, { value: 2,  label: 'February'  },
    { value: 3,  label: 'March'     }, { value: 4,  label: 'April'     },
    { value: 5,  label: 'May'       }, { value: 6,  label: 'June'      },
    { value: 7,  label: 'July'      }, { value: 8,  label: 'August'    },
    { value: 9,  label: 'September' }, { value: 10, label: 'October'   },
    { value: 11, label: 'November'  }, { value: 12, label: 'December'  },
]

const years        = computed(() => { const y = today.getFullYear(); return [y - 1, y, y + 1] })
const monthName    = computed(() => months.find(m => m.value === selectedMonth.value)?.label)
const getMonthName = (n) => months.find(m => m.value === n)?.label ?? n
const daysInMonth  = computed(() => new Date(selectedYear.value, selectedMonth.value, 0).getDate())

const recordMap = computed(() => {
    const map = {}
    props.dtrLogs.forEach(log => { if (log.date) map[log.date] = log })
    return map
})

const padded  = (n) => String(n).padStart(2, '0')
const getLog  = (day) => recordMap.value[`${selectedYear.value}-${padded(selectedMonth.value)}-${padded(day)}`] ?? null
const isSaved = (day) => !!getLog(day)
const isToday = (day) =>
    day === today.getDate() && selectedMonth.value === today.getMonth() + 1 && selectedYear.value === today.getFullYear()

const logsThisMonth = computed(() =>
    props.dtrLogs.filter(l => {
        const d = new Date(l.date)
        return d.getMonth() + 1 === selectedMonth.value && d.getFullYear() === selectedYear.value
    }).length
)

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
                            <p class="text-white font-bold text-sm">{{ monthName }} {{ selectedYear }}</p>
                        </div>

                        <div class="px-6 py-4 border-b border-gray-100 grid grid-cols-3 gap-6">
                            <div><span class="text-[10px] font-bold text-gray-400 uppercase">Name</span><p class="text-sm font-semibold text-gray-800">{{ traineeName }}</p></div>
                            <div><span class="text-[10px] font-bold text-gray-400 uppercase">Total Hours</span><p class="text-sm font-semibold text-gray-800">{{ totalHours }}h</p></div>
                            <div><span class="text-[10px] font-bold text-gray-400 uppercase">Days Logged</span><p class="text-sm font-semibold text-gray-800">{{ logsThisMonth }} / {{ daysInMonth }}</p></div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm border-collapse">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th rowspan="2" class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600 w-16">Days</th>
                                        <th colspan="2" class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600">MORNING</th>
                                        <th colspan="2" class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600">AFTERNOON</th>
                                        <th rowspan="2" class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600 w-20">Hours</th>
                                        <th rowspan="2" class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600 w-24">Status</th>
                                    </tr>
                                    <tr class="bg-gray-50">
                                        <th class="border border-gray-300 px-4 py-2 text-center font-semibold text-gray-500 w-32">IN</th>
                                        <th class="border border-gray-300 px-4 py-2 text-center font-semibold text-gray-500 w-32">OUT</th>
                                        <th class="border border-gray-300 px-4 py-2 text-center font-semibold text-gray-500 w-32">IN</th>
                                        <th class="border border-gray-300 px-4 py-2 text-center font-semibold text-gray-500 w-32">OUT</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="day in daysInMonth" :key="day"
                                        :class="[
                                            isToday(day) ? 'bg-blue-50 border-l-4 border-l-blue-500' : '',
                                            isSaved(day) && !isToday(day) ? 'bg-green-50' : '',
                                            !isSaved(day) && !isToday(day) && day % 2 === 0 ? 'bg-gray-50' : '',
                                        ]">
                                        <td class="border border-gray-200 px-4 py-3 text-center font-bold text-base" :class="isToday(day) ? 'text-blue-600' : 'text-gray-700'">{{ day }}</td>
                                        <template v-if="isSaved(day)">
                                            <td class="border border-gray-200 px-4 py-3 text-center text-gray-700">{{ formatTime(getLog(day).morning_in) }}</td>
                                            <td class="border border-gray-200 px-4 py-3 text-center text-gray-700">{{ formatTime(getLog(day).morning_out) }}</td>
                                            <td class="border border-gray-200 px-4 py-3 text-center text-gray-700">{{ formatTime(getLog(day).afternoon_in) }}</td>
                                            <td class="border border-gray-200 px-4 py-3 text-center text-gray-700">{{ formatTime(getLog(day).afternoon_out) }}</td>
                                            <td class="border border-gray-200 px-4 py-3 text-center font-semibold" :class="getLog(day).hours ? 'text-green-700' : 'text-gray-400'">
                                                {{ getLog(day).hours ? getLog(day).hours + 'h' : '—' }}
                                            </td>
                                            <td class="border border-gray-200 px-4 py-3 text-center">
                                                <span :class="getStatus(getLog(day)).cls" class="px-2 py-1 rounded-full font-bold uppercase text-xs">{{ getStatus(getLog(day)).label }}</span>
                                            </td>
                                        </template>
                                        <template v-else>
                                            <td v-for="i in 5" :key="i" class="border border-gray-200 px-4 py-3 text-center text-gray-300">—</td>
                                            <td class="border border-gray-200 px-4 py-3 text-center"><span class="text-xs text-gray-300">—</span></td>
                                        </template>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between bg-gray-50">
                            <p class="text-xs text-gray-400"><span class="font-semibold text-gray-700">{{ logsThisMonth }}</span> / {{ daysInMonth }} days logged in {{ monthName }} {{ selectedYear }}</p>
                            <p class="text-sm font-bold text-gray-700">Total: {{ totalHours }}h</p>
                        </div>
                    </div>

                    <!-- RIGHT: Sidebar -->
                    <div class="w-64 shrink-0 space-y-4 sticky top-6">

                        <!-- Filter Period -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 space-y-4">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Filter Period</p>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 mb-1">Month</label>
                                <select v-model="selectedMonth" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                                    <option v-for="m in months" :key="m.value" :value="m.value">{{ m.label }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 mb-1">Year</label>
                                <select v-model="selectedYear" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                                    <option v-for="y in years" :key="y" :value="y">{{ y }}</option>
                                </select>
                            </div>
                            <div class="pt-2 border-t border-gray-100 text-center">
                                <p class="text-[10px] text-gray-400 uppercase font-bold">Viewing</p>
                                <p class="text-lg font-black text-gray-800">{{ monthName }}</p>
                                <p class="text-sm font-semibold text-gray-500">{{ selectedYear }}</p>
                            </div>
                        </div>

                        <!-- Download DTR Card -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 space-y-3">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Download DTR</p>

                            <!-- No request yet -->
                            <template v-if="!existingRequest">
                                <p class="text-xs text-gray-500">
                                    Request a PDF of your DTR for
                                    <span class="font-semibold text-gray-700">{{ monthName }} {{ selectedYear }}</span>.
                                </p>
                                <button @click="submitRequest" :disabled="requestForm.processing"
                                    class="w-full bg-red-600 hover:bg-red-700 disabled:opacity-50 text-white text-sm font-bold py-2.5 px-4 rounded-xl transition flex items-center justify-center gap-2">
                                    <svg v-if="!requestForm.processing" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    <svg v-else class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                    </svg>
                                    {{ requestForm.processing ? 'Submitting...' : 'Request Download' }}
                                </button>
                            </template>

                            <!-- Pending -->
                            <template v-else-if="existingRequest.status === 'pending'">
                                <div class="flex items-start gap-2 bg-yellow-50 border border-yellow-200 rounded-xl px-4 py-3">
                                    <svg class="w-4 h-4 text-yellow-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <p class="text-xs font-bold text-yellow-700">Awaiting Approval</p>
                                        <p class="text-[10px] text-yellow-600">Your request is being reviewed.</p>
                                    </div>
                                </div>
                            </template>

                            <!-- Approved → Download -->
                            <template v-else-if="existingRequest.status === 'approved'">
                                <div class="bg-green-50 border border-green-200 rounded-xl px-4 py-3">
                                    <p class="text-xs font-bold text-green-700">✓ Approved — Ready to Download</p>
                                </div>
                                <a :href="route('dtr.request.download', existingRequest.id)"
                                    class="w-full bg-green-600 hover:bg-green-700 text-white text-sm font-bold py-2.5 px-4 rounded-xl transition flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    Download PDF
                                </a>
                            </template>

                            <!-- Rejected -->
                            <template v-else-if="existingRequest.status === 'rejected'">
                                <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 mb-1">
                                    <p class="text-xs font-bold text-red-700">Request Rejected</p>
                                    <p v-if="existingRequest.notes" class="text-[10px] text-red-600 mt-1 italic">"{{ existingRequest.notes }}"</p>
                                </div>
                                <button @click="submitRequest" :disabled="requestForm.processing"
                                    class="w-full bg-red-600 hover:bg-red-700 disabled:opacity-50 text-white text-sm font-bold py-2.5 px-4 rounded-xl transition flex items-center justify-center gap-2">
                                    Re-submit Request
                                </button>
                            </template>
                        </div>

                        <!-- Summary -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 space-y-3">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Summary</p>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-500">Days Logged</span>
                                <span class="text-sm font-bold text-gray-800">{{ logsThisMonth }} / {{ daysInMonth }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-500">Total Hours</span>
                                <span class="text-sm font-bold text-green-700">{{ totalHours }}h</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2 mt-1">
                                <div class="bg-green-500 h-2 rounded-full transition-all duration-300"
                                    :style="{ width: `${Math.min((logsThisMonth / daysInMonth) * 100, 100)}%` }">
                                </div>
                            </div>
                            <p class="text-[10px] text-gray-400 text-right">
                                {{ logsThisMonth ? Math.round((logsThisMonth / daysInMonth) * 100) : 0 }}% attendance
                            </p>
                        </div>

                        <!-- My Requests History -->
                        <div v-if="myRequests.length > 0" class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 space-y-2">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">My Requests</p>
                            <div v-for="req in myRequests" :key="req.id"
                                class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                                <div>
                                    <p class="text-xs font-semibold text-gray-700">{{ getMonthName(req.month) }} {{ req.year }}</p>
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