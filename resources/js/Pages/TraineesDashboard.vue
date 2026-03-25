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
                            <div class="bg-indigo-700 p-6 rounded-2xl shadow-lg text-white relative overflow-hidden group">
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

                                    <Link v-else-if="scanUrl && clockState !== 'done'"
                                        :href="route('scanner.index')"
                                        class="block w-full py-4 px-4 bg-white text-indigo-700 font-black rounded-xl hover:bg-indigo-50 transition transform active:scale-95 shadow-xl text-center text-sm uppercase tracking-tight">
                                        📷 {{ clockState.replace('_', ' ') }}
                                    </Link>

                                    <div v-else
                                        class="w-full py-4 px-4 bg-white/10 text-white/40 font-black rounded-xl text-center text-sm cursor-not-allowed border border-white/5">
                                        NO ACTIVE QR SESSION
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col items-center justify-center">
                                <h3 class="text-gray-800 font-bold mb-1 text-sm md:text-base">My Digital ID</h3>
                                <p class="text-gray-400 text-[10px] md:text-xs mb-4 text-center">Show this to the station scanner</p>
                                <div class="p-3 bg-gray-50 rounded-2xl border border-gray-100 mb-4 shadow-inner">
                                    <div class="w-28 h-28 md:w-32 md:h-32 bg-white flex items-center justify-center rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                                         <svg class="w-20 h-20 text-gray-200" fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h8v8H3V3zm10 0h8v8h-8V3zM3 13h8v8H3v-8zm15 0h3v2h-3v-2zm-2 2h2v2h-2v-2zm2 2h3v3h-3v-3zm-4-4h2v2h-2v-2zm2 2h2v2h-2v-2z"/></svg>
                                    </div>
                                </div>
                                <button class="text-indigo-600 text-[10px] font-black hover:text-indigo-800 tracking-widest uppercase">
                                    Download PNG
                                </button>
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

                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                            <div class="h-1.5 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>
                            <div class="p-6">
                                <div class="flex items-center gap-4 mb-6">
                                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center flex-shrink-0 shadow-lg border-2 border-white">
                                        <span class="text-white text-lg font-black">
                                            {{ trainee?.name?.split(' ').map(n => n[0]).slice(0, 2).join('').toUpperCase() }}
                                        </span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-black text-gray-800 truncate">{{ trainee?.name }}</p>
                                        <span class="inline-flex items-center text-[9px] font-black px-2 py-0.5 rounded-full uppercase mt-1 tracking-wider border shadow-sm"
                                            :class="trainee?.status === 'active' ? 'bg-green-50 text-green-700 border-green-100' : 'bg-yellow-50 text-yellow-700 border-yellow-100'">
                                            ● {{ trainee?.status }}
                                        </span>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <div v-for="info in [
                                        { l: 'Email', v: trainee?.email, icon: '📧' },
                                        { l: 'Phone', v: trainee?.phonenumber, icon: '📱' },
                                        { l: 'School', v: trainee?.school, icon: '🏫' },
                                        { l: 'Address', v: trainee?.address, icon: '📍' }
                                    ]" :key="info.l" class="group">
                                        <p class="text-[10px] text-gray-400 font-bold uppercase mb-0.5">{{ info.l }}</p>
                                        <p class="text-xs font-semibold text-gray-700 group-hover:text-indigo-600 transition truncate italic">
                                            {{ info.v ?? '—' }}
                                        </p>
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