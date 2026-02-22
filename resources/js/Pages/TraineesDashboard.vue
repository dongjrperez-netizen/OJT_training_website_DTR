<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';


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
    <Head title="Modern Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <h2 class="font-extrabold text-2xl text-gray-900 tracking-tight">
                    Trainee Dashboard
                </h2>
                <span class="text-sm font-medium bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full border border-indigo-100">
                    ID: {{ trainee?.id }}
                </span>
            </div>
        </template>

        <div class="py-8 bg-gray-50/50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

                <!-- STATS -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div v-for="stat in stats" :key="stat.name"
                        class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">{{ stat.name }}</p>
                        <div class="flex items-end gap-2 mt-1">
                            <p :class="['text-3xl font-black', stat.color]">{{ stat.value }}</p>
                            <p class="text-gray-400 text-sm mb-1 font-medium">/ {{ stat.target }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                    <!-- LEFT COLUMN -->
                    <div class="lg:col-span-8 space-y-8">

                        <!-- QR + Digital ID -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- QR Station -->
                            <div class="bg-indigo-700 p-6 rounded-2xl shadow-lg text-white relative overflow-hidden group">
                                <div class="relative z-10">
                                    <h3 class="text-lg font-bold">QR Station</h3>
                                    <p class="text-indigo-100 text-sm mb-4">
                                        {{ scanUrl ? 'Active session — scan the QR at the station' : 'No active session' }}
                                    </p>

                                    <!-- Today's progress dots -->
                                    <div class="flex items-center gap-2 mb-4">
                                        <div class="flex items-center gap-1">
                                            <span class="w-2 h-2 rounded-full"
                                                :class="todayLog?.morning_in ? 'bg-orange-400' : 'bg-white/20'"></span>
                                            <span class="text-[10px] text-indigo-200">AM In</span>
                                        </div>
                                        <div class="w-4 h-px bg-white/20"></div>
                                        <div class="flex items-center gap-1">
                                            <span class="w-2 h-2 rounded-full"
                                                :class="todayLog?.morning_out ? 'bg-orange-400' : 'bg-white/20'"></span>
                                            <span class="text-[10px] text-indigo-200">AM Out</span>
                                        </div>
                                        <div class="w-4 h-px bg-white/20"></div>
                                        <div class="flex items-center gap-1">
                                            <span class="w-2 h-2 rounded-full"
                                                :class="todayLog?.afternoon_in ? 'bg-orange-400' : 'bg-white/20'"></span>
                                            <span class="text-[10px] text-indigo-200">PM In</span>
                                        </div>
                                        <div class="w-4 h-px bg-white/20"></div>
                                        <div class="flex items-center gap-1">
                                            <span class="w-2 h-2 rounded-full"
                                                :class="todayLog?.afternoon_out ? 'bg-orange-400' : 'bg-white/20'"></span>
                                            <span class="text-[10px] text-indigo-200">PM Out</span>
                                        </div>
                                    </div>

                                    <!-- Status display — NOT a clickable link -->
                                    <div v-if="clockState === 'done'"
                                        class="w-full py-4 px-4 bg-green-400 text-white font-black rounded-xl text-center text-sm">
                                        ✅ ALL DONE FOR TODAY
                                    </div>

                                    <!-- Scan button — goes to the scanner page -->
                                    <Link v-if="scanUrl && clockState !== 'done'"
                                        :href="route('scanner.index')"
                                        class="block w-full py-4 px-4 bg-white text-indigo-700 font-black rounded-xl hover:bg-indigo-50 transition transform active:scale-95 shadow-xl text-center text-sm">
                                        {{
                                            clockState === 'morning_in'    ? '📷 SCAN — CLOCK IN (AM)'   :
                                            clockState === 'morning_out'   ? '📷 SCAN — CLOCK OUT (AM)'  :
                                            clockState === 'afternoon_in'  ? '📷 SCAN — CLOCK IN (PM)'   :
                                            clockState === 'afternoon_out' ? '📷 SCAN — CLOCK OUT (PM)'  :
                                            '📷 SCAN QR CODE'
                                        }}
                                    </Link>

                                    <div v-else
                                        class="w-full py-4 px-4 bg-white/10 text-white/50 font-black rounded-xl text-center text-sm cursor-not-allowed">
                                        NO ACTIVE QR SESSION
                                    </div>
                                </div>

                                <div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/></svg>
                                </div>
                            </div>

                            <!-- Digital ID (unchanged) -->
                            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col items-center justify-center">
                                <h3 class="text-gray-800 font-bold mb-1">My Digital ID</h3>
                                <p class="text-gray-500 text-xs mb-4 text-center">Use this if the station scanner is active</p>
                                <div class="p-2 bg-gray-50 rounded-lg border border-gray-100 mb-4">
                                    <div class="w-24 h-24 bg-gray-200 flex items-center justify-center text-[10px] text-gray-400 font-mono text-center px-2">
                                        [ Generated QR Code ]
                                    </div>
                                </div>
                                <button class="text-indigo-600 text-xs font-bold hover:underline">
                                    DOWNLOAD QR CODE (.PNG)
                                </button>
                            </div>
                        </div>
                        <!-- Pending Tasks -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                                <h3 class="font-bold text-gray-800">Pending Tasks</h3>
                                <span class="text-xs text-gray-400 font-medium">{{ pendingTasks?.length ?? 0 }} task(s)</span>
                            </div>
                            <div class="divide-y divide-gray-100">
                                <div v-for="task in pendingTasks" :key="task.id"
                                    class="p-4 flex items-center justify-between hover:bg-gray-50 transition">
                                    <div class="flex items-center gap-4">
                                        <div :class="getPriorityDot(task.priority)"
                                            class="w-2 h-2 rounded-full flex-shrink-0"></div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-800">{{ task.title }}</p>
                                            <div class="flex items-center gap-2 mt-0.5">
                                                <p class="text-xs text-gray-400">
                                                    Due: {{ task.deadline ? formatDate(task.deadline) : '—' }}
                                                </p>
                                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded"
                                                    :class="task.status === 'in_progress'
                                                        ? 'bg-blue-100 text-blue-600'
                                                        : 'bg-yellow-100 text-yellow-600'">
                                                    {{ task.status === 'in_progress' ? 'In Progress' : 'Pending' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="text-[10px] font-black uppercase px-2 py-1 rounded"
                                        :class="{
                                            'bg-gray-100 text-gray-500':     task.priority === 'low',
                                            'bg-blue-100 text-blue-600':     task.priority === 'medium',
                                            'bg-orange-100 text-orange-600': task.priority === 'high',
                                            'bg-red-100 text-red-600':       task.priority === 'critical',
                                        }">
                                        {{ task.priority }}
                                    </span>
                                </div>
                                <div v-if="!pendingTasks?.length" class="px-6 py-10 text-center">
                                    <p class="text-sm text-gray-400 font-medium">No pending tasks 🎉</p>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Logs -->
                        <tr v-for="log in recentLogs" :key="log.date" class="text-sm">
                            <td class="px-6 py-4 font-medium text-gray-700">{{ formatDate(log.date) }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ formatTime(log.morning_in) }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ formatTime(log.afternoon_out) }}</td>
                            <td class="px-6 py-4 text-right">
                                <span :class="getLogStatus(log).cls"
                                    class="px-2 py-1 rounded text-[10px] font-black uppercase">
                                    {{ getLogStatus(log).label }}
                                </span>
                            </td>
                        </tr>
                    </div>

                    <div class="lg:col-span-4 space-y-6">
                        <!-- Log History -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                            <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
                                <h4 class="font-bold text-gray-800">Log History</h4>
                                <span class="text-xs text-gray-400 font-medium">Last 7 days</span>
                            </div>
                            <div class="divide-y divide-gray-50">
                                <div v-for="(log, i) in recentLogs" :key="i"
                                    class="px-5 py-3.5 hover:bg-gray-50 transition">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <p class="text-xs font-bold text-gray-700">{{ formatDate(log.date) }}</p>
                                        <span :class="getLogStatus(log).cls"
                                            class="px-2 py-0.5 rounded text-[10px] font-black uppercase">
                                            {{ getLogStatus(log).label }}
                                        </span>
                                    </div>
                                    <div class="grid grid-cols-2 gap-x-3 gap-y-1">
                                        <div class="flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-400 flex-shrink-0"></span>
                                            <span class="text-[11px] text-gray-400">AM In</span>
                                            <span class="text-[11px] font-semibold text-gray-600 ml-auto">{{ formatTime(log.morning_in) }}</span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 flex-shrink-0"></span>
                                            <span class="text-[11px] text-gray-400">AM Out</span>
                                            <span class="text-[11px] font-semibold text-gray-600 ml-auto">{{ formatTime(log.morning_out) }}</span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-400 flex-shrink-0"></span>
                                            <span class="text-[11px] text-gray-400">PM In</span>
                                            <span class="text-[11px] font-semibold text-gray-600 ml-auto">{{ formatTime(log.afternoon_in) }}</span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-orange-400 flex-shrink-0"></span>
                                            <span class="text-[11px] text-gray-400">PM Out</span>
                                            <span class="text-[11px] font-semibold text-gray-600 ml-auto">{{ formatTime(log.afternoon_out) }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="!recentLogs?.length" class="px-5 py-10 text-center">
                                    <p class="text-xs text-gray-400 font-medium">No logs recorded yet</p>
                                </div>
                            </div>
                        </div>

                        <!-- Personal Information Card -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                            <div class="h-1.5 bg-gradient-to-r from-indigo-500 to-violet-500"></div>
                            <div class="px-5 py-4 border-b border-gray-100">
                                <h4 class="font-bold text-gray-800">Personal Information</h4>
                            </div>
                            <div class="p-5 space-y-3">

                                <!-- Avatar + Name -->
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center flex-shrink-0 shadow">
                                        <span class="text-white text-sm font-black">
                                            {{ trainee?.name?.split(' ').map(n => n[0]).slice(0, 2).join('').toUpperCase() }}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-800">{{ trainee?.name }}</p>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                                            :class="trainee?.status === 'active'
                                                ? 'bg-green-100 text-green-700'
                                                : 'bg-yellow-100 text-yellow-700'">
                                            {{ trainee?.status }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Info Rows -->
                                <div class="space-y-2.5">
                                    <div class="flex items-start gap-2">
                                        <span class="text-[11px] text-gray-400 font-medium w-20 flex-shrink-0 pt-0.5">Email</span>
                                        <span class="text-[11px] font-semibold text-gray-700 break-all">{{ trainee?.email ?? '—' }}</span>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <span class="text-[11px] text-gray-400 font-medium w-20 flex-shrink-0 pt-0.5">Phone</span>
                                        <span class="text-[11px] font-semibold text-gray-700">{{ trainee?.phonenumber ?? '—' }}</span>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <span class="text-[11px] text-gray-400 font-medium w-20 flex-shrink-0 pt-0.5">Gender</span>
                                        <span class="text-[11px] font-semibold text-gray-700">{{ trainee?.gender ?? '—' }}</span>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <span class="text-[11px] text-gray-400 font-medium w-20 flex-shrink-0 pt-0.5">School</span>
                                        <span class="text-[11px] font-semibold text-gray-700">{{ trainee?.school ?? '—' }}</span>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <span class="text-[11px] text-gray-400 font-medium w-20 flex-shrink-0 pt-0.5">Address</span>
                                        <span class="text-[11px] font-semibold text-gray-700">{{ trainee?.address ?? '—' }}</span>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>


                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>