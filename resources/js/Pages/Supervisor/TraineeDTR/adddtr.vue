<script setup>
import { ref, computed, watch } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'

const props = defineProps({
    dtrLogs:    { type: Array,  default: () => [] },
    totalHours: { type: Number, default: 0 },
    trainees:   { type: Array,  default: () => [] },
})

const today             = new Date()
const selectedMonth     = ref(today.getMonth() + 1)
const selectedYear      = ref(today.getFullYear())
const selectedTraineeId = ref(null)
const saving            = ref(false)
const savedRows         = ref([])

const selectedTrainee = computed(() =>
    props.trainees.find(t => t.id === selectedTraineeId.value) ?? null
)

const months = [
    { value: 1,  label: 'January'   },
    { value: 2,  label: 'February'  },
    { value: 3,  label: 'March'     },
    { value: 4,  label: 'April'     },
    { value: 5,  label: 'May'       },
    { value: 6,  label: 'June'      },
    { value: 7,  label: 'July'      },
    { value: 8,  label: 'August'    },
    { value: 9,  label: 'September' },
    { value: 10, label: 'October'   },
    { value: 11, label: 'November'  },
    { value: 12, label: 'December'  },
]

const years = computed(() => {
    const y = today.getFullYear()
    return [y - 1, y, y + 1]
})

const monthName   = computed(() => months.find(m => m.value === selectedMonth.value)?.label)
const daysInMonth = computed(() => new Date(selectedYear.value, selectedMonth.value, 0).getDate())

const recordMap = computed(() => {
    const map = {}
    props.dtrLogs.forEach(log => {
        if (log.date && log.trainee_id === selectedTraineeId.value) map[log.date] = log
    })
    return map
})

const padded  = (n) => String(n).padStart(2, '0')
const dateKey = (day) => `${selectedYear.value}-${padded(selectedMonth.value)}-${padded(day)}`
const getLog  = (day) => recordMap.value[dateKey(day)] ?? null
const isSaved = (day) => !!getLog(day)
const isToday = (day) =>
    day === today.getDate() &&
    selectedMonth.value === today.getMonth() + 1 &&
    selectedYear.value  === today.getFullYear()

const edits = ref({})
watch(() => [selectedMonth.value, selectedYear.value, selectedTraineeId.value], () => { edits.value = {} })

const initRow = (day) => {
    if (edits.value[day]) return
    const existing = getLog(day)
    edits.value[day] = {
        morning_in:    existing?.morning_in?.slice(0, 5)    ?? '',
        morning_out:   existing?.morning_out?.slice(0, 5)   ?? '',
        afternoon_in:  existing?.afternoon_in?.slice(0, 5)  ?? '',
        afternoon_out: existing?.afternoon_out?.slice(0, 5) ?? '',
    }
}

const isEditing = (day) => day in edits.value
const hasEdits  = computed(() => Object.keys(edits.value).length > 0)
const editCount = computed(() => Object.keys(edits.value).length)
const cancelRow = (day) => { delete edits.value[day] }
const cancelAll = () => { edits.value = {} }

const logsThisMonth = computed(() =>
    props.dtrLogs.filter(l => {
        const d = new Date(l.date)
        return l.trainee_id === selectedTraineeId.value &&
               d.getMonth() + 1 === selectedMonth.value &&
               d.getFullYear() === selectedYear.value
    }).length
)

const saveAll = () => {
    if (!selectedTraineeId.value) return alert('Please select an intern first.')
    const entries = Object.entries(edits.value)
    if (!entries.length) return

    saving.value = true
    router.post(route('supervisordtr.store-bulk'), {
        trainee_id: selectedTraineeId.value,
        month:      selectedMonth.value,
        year:       selectedYear.value,
        entries:    entries.map(([day, data]) => ({
            day:           parseInt(day),
            morning_in:    data.morning_in    || null,
            morning_out:   data.morning_out   || null,
            afternoon_in:  data.afternoon_in  || null,
            afternoon_out: data.afternoon_out || null,
        })),
    }, {
        preserveScroll: true,
        onSuccess: () => {
            savedRows.value = entries.map(([day]) => parseInt(day))
            edits.value     = {}
            saving.value    = false
            setTimeout(() => { savedRows.value = [] }, 3000)
        },
        onError: () => { saving.value = false },
    })
}

const formatTime = (timeStr) => {
    if (!timeStr) return '—'
    const [h, m] = timeStr.split(':')
    const d = new Date()
    d.setHours(+h, +m)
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
    <Head title="Add DTR" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link :href="route('supervisordtr.index')" class="text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </Link>
                <h2 class="font-semibold text-xl text-black leading-tight">Add / Edit DTR</h2>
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
                                <p class="text-red-200 text-sm">Daily Time Record — Edit Mode</p>
                            </div>
                            <p class="text-white font-bold text-sm">{{ monthName }} {{ selectedYear }}</p>
                        </div>

                        <!-- No intern selected -->
                        <div v-if="!selectedTraineeId" class="px-6 py-16 text-center text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <p class="font-semibold text-gray-500">No intern selected</p>
                            <p class="text-sm mt-1">Select an intern from the sidebar to view and edit their DTR.</p>
                        </div>

                        <template v-else>
                            <!-- Info bar -->
                            <div class="px-6 py-4 border-b border-gray-100 grid grid-cols-3 gap-6">
                                <div>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase">Name</span>
                                    <p class="text-sm font-semibold text-gray-800">{{ selectedTrainee?.name ?? '—' }}</p>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase">Total Hours</span>
                                    <p class="text-sm font-semibold text-gray-800">{{ totalHours }}h</p>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase">Days Logged</span>
                                    <p class="text-sm font-semibold text-gray-800">{{ logsThisMonth }} / {{ daysInMonth }}</p>
                                </div>
                            </div>

                            <!-- Table -->
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm border-collapse">
                                    <thead>
                                        <tr class="bg-gray-100">
                                            <th rowspan="2" class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600 w-16">Days</th>
                                            <th colspan="2" class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600">MORNING</th>
                                            <th colspan="2" class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600">AFTERNOON</th>
                                            <th rowspan="2" class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600 w-20">Hours</th>
                                            <th rowspan="2" class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600 w-24">Status</th>
                                            <th rowspan="2" class="border border-gray-300 px-4 py-3 text-center font-bold text-gray-600 w-20">Action</th>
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
                                                isToday(day)                                                                 ? 'bg-blue-50 border-l-4 border-l-blue-500'   : '',
                                                isEditing(day)                                                               ? 'bg-amber-50 border-l-4 border-l-amber-400' : '',
                                                savedRows.includes(day)                                                      ? 'bg-green-50 border-l-4 border-l-green-500' : '',
                                                isSaved(day) && !isEditing(day) && !isToday(day) && !savedRows.includes(day) ? 'bg-green-50' : '',
                                                !isSaved(day) && !isEditing(day) && !isToday(day) && day % 2 === 0           ? 'bg-gray-50'  : '',
                                            ]">

                                            <td class="border border-gray-200 px-4 py-2 text-center font-bold"
                                                :class="isToday(day) ? 'text-blue-600' : 'text-gray-700'">
                                                {{ day }}
                                            </td>

                                            <!-- EDITING -->
                                            <template v-if="isEditing(day)">
                                                <td class="border border-gray-200 px-2 py-2">
                                                    <input v-model="edits[day].morning_in" type="time" class="w-full text-sm border border-amber-300 rounded-lg px-2 py-1 focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white"/>
                                                </td>
                                                <td class="border border-gray-200 px-2 py-2">
                                                    <input v-model="edits[day].morning_out" type="time" class="w-full text-sm border border-amber-300 rounded-lg px-2 py-1 focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white"/>
                                                </td>
                                                <td class="border border-gray-200 px-2 py-2">
                                                    <input v-model="edits[day].afternoon_in" type="time" class="w-full text-sm border border-amber-300 rounded-lg px-2 py-1 focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white"/>
                                                </td>
                                                <td class="border border-gray-200 px-2 py-2">
                                                    <input v-model="edits[day].afternoon_out" type="time" class="w-full text-sm border border-amber-300 rounded-lg px-2 py-1 focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white"/>
                                                </td>
                                                <td class="border border-gray-200 px-2 py-2 text-center text-gray-400 text-xs">—</td>
                                                <td class="border border-gray-200 px-2 py-2 text-center">
                                                    <span class="text-[10px] bg-amber-100 text-amber-700 font-bold px-2 py-0.5 rounded-full uppercase">Editing</span>
                                                </td>
                                                <td class="border border-gray-200 px-2 py-2 text-center">
                                                    <button @click="cancelRow(day)" class="text-xs text-red-400 hover:text-red-600 font-semibold">Cancel</button>
                                                </td>
                                            </template>

                                            <!-- SAVED -->
                                            <template v-else-if="isSaved(day)">
                                                <td class="border border-gray-200 px-4 py-2 text-center text-gray-700">{{ formatTime(getLog(day).morning_in) }}</td>
                                                <td class="border border-gray-200 px-4 py-2 text-center text-gray-700">{{ formatTime(getLog(day).morning_out) }}</td>
                                                <td class="border border-gray-200 px-4 py-2 text-center text-gray-700">{{ formatTime(getLog(day).afternoon_in) }}</td>
                                                <td class="border border-gray-200 px-4 py-2 text-center text-gray-700">{{ formatTime(getLog(day).afternoon_out) }}</td>
                                                <td class="border border-gray-200 px-4 py-2 text-center font-semibold" :class="getLog(day).hours ? 'text-green-700' : 'text-gray-400'">
                                                    {{ getLog(day).hours ? getLog(day).hours + 'h' : '—' }}
                                                </td>
                                                <td class="border border-gray-200 px-4 py-2 text-center">
                                                    <span :class="getStatus(getLog(day)).cls" class="px-2 py-1 rounded-full font-bold uppercase text-xs">
                                                        {{ getStatus(getLog(day)).label }}
                                                    </span>
                                                </td>
                                                <td class="border border-gray-200 px-4 py-2 text-center">
                                                    <button @click="initRow(day)" class="text-xs text-blue-500 hover:text-blue-700 font-semibold">Edit</button>
                                                </td>
                                            </template>

                                            <!-- EMPTY -->
                                            <template v-else>
                                                <td v-for="i in 5" :key="i" class="border border-gray-200 px-4 py-2 text-center text-gray-300">—</td>
                                                <td class="border border-gray-200 px-4 py-2 text-center text-gray-300">—</td>
                                                <td class="border border-gray-200 px-4 py-2 text-center">
                                                    <button @click="initRow(day)" class="text-xs text-gray-400 hover:text-blue-500 font-semibold">+ Add</button>
                                                </td>
                                            </template>

                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between bg-gray-50">
                                <p class="text-xs text-gray-400">
                                    <span class="font-semibold text-gray-700">{{ logsThisMonth }}</span> / {{ daysInMonth }} days logged
                                </p>
                                <p class="text-sm font-bold text-gray-700">Total: {{ totalHours }}h</p>
                            </div>
                        </template>
                    </div>

                    <!-- RIGHT: Sidebar -->
                    <div class="w-64 shrink-0 space-y-4 sticky top-6">

                        <!-- Intern Selection -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 space-y-3">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Select Intern</p>
                            <select v-model="selectedTraineeId"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                                <option :value="null">— Choose Intern —</option>
                                <option v-for="t in trainees" :key="t.id" :value="t.id">{{ t.name }}</option>
                            </select>
                            <p v-if="selectedTrainee" class="text-xs text-gray-500">
                                Viewing DTR for <span class="font-semibold text-gray-700">{{ selectedTrainee.name }}</span>
                            </p>
                        </div>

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
                        </div>

                        <!-- Actions -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 space-y-3">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Actions</p>
                            <div v-if="hasEdits" class="space-y-2">
                                <p class="text-xs text-amber-600 font-semibold">{{ editCount }} row{{ editCount > 1 ? 's' : '' }} pending save</p>
                                <button @click="saveAll" :disabled="saving"
                                    class="w-full bg-green-600 hover:bg-green-700 disabled:opacity-50 text-white text-sm font-bold py-2.5 px-4 rounded-xl transition flex items-center justify-center gap-2">
                                    <svg v-if="saving" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                    </svg>
                                    {{ saving ? 'Saving...' : 'Save All Changes' }}
                                </button>
                                <button @click="cancelAll" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-semibold py-2 px-4 rounded-xl transition">
                                    Cancel All
                                </button>
                            </div>
                            <div v-else class="text-center py-2">
                                <p class="text-xs text-gray-400">{{ selectedTraineeId ? 'Click Edit or + Add on any row' : 'Select an intern first' }}</p>
                            </div>
                        </div>

                        <!-- Summary -->
                        <div v-if="selectedTraineeId" class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 space-y-3">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Summary</p>
                            <div class="flex justify-between">
                                <span class="text-xs text-gray-500">Days Logged</span>
                                <span class="text-sm font-bold text-gray-800">{{ logsThisMonth }} / {{ daysInMonth }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-xs text-gray-500">Total Hours</span>
                                <span class="text-sm font-bold text-green-700">{{ totalHours }}h</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full transition-all duration-300"
                                    :style="{ width: `${Math.min((logsThisMonth / daysInMonth) * 100, 100)}%` }">
                                </div>
                            </div>
                            <p class="text-[10px] text-gray-400 text-right">
                                {{ logsThisMonth ? Math.round((logsThisMonth / daysInMonth) * 100) : 0 }}% attendance
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>