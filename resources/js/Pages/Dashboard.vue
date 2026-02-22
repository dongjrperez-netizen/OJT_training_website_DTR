<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted } from 'vue';

const props = defineProps({
    stats:             { type: Array,  default: () => [] },
    activeSession:     { type: Object, default: null },
    presentToday:      { type: Number, default: 0 },
    totalInterns:      { type: Number, default: 0 },
    pendingTasksCount: { type: Number, default: 0 },
    pendingTasks:      { type: Array,  default: () => [] },
    topTrainees:       { type: Array,  default: () => [] },
    dailyAttendance:   { type: Array,  default: () => [] },
    pendingApprovals:  { type: Array,  default: () => [] },
})


const displayStats = computed(() => {
    if (props.stats && props.stats.length > 0) return props.stats
    return [
        { name: 'Interns Present Today', value: `${props.presentToday} / ${props.totalInterns}` },
        { name: 'Active QR Session',     value: props.activeSession ? 'Yes' : 'No' },
        { name: 'Pending Task Reviews',  value: props.pendingTasksCount },
    ]
})

const getPriorityClass = (priority) => {
    const map = {
        low:      'bg-gray-100 text-gray-600',
        medium:   'bg-blue-100 text-blue-600',
        high:     'bg-orange-100 text-orange-600',
        critical: 'bg-red-100 text-red-600',
    }
    return map[priority] || 'bg-gray-100 text-gray-600'
}

const getStatusClass = (status) => {
    return status === 'in_progress'
        ? 'bg-blue-100 text-blue-700'
        : 'bg-yellow-100 text-yellow-700'
}
const formatTime = (t) => {
    if (!t) return '—'
    const [h, m] = t.split(':')
    const d = new Date()
    d.setHours(+h, +m)
    return d.toLocaleTimeString('en-PH', { hour: '2-digit', minute: '2-digit', hour12: true })
}

const formatDate = (d) => {
    if (!d) return '—'
    return new Date(d).toLocaleDateString('en-PH', { month: 'short', day: 'numeric' })
}

const generateQr = () => {
    if (!props.activeSession) return
    const scanUrl = `/qr/scan/${props.activeSession.token}`
    const load = () => {
        const container = document.getElementById('admin-qr')
        if (!container) return
        container.innerHTML = ''
        new window.QRCode(container, {
            text: scanUrl,
            width: 140,
            height: 140,
            colorDark: '#4f46e5',
            colorLight: '#ffffff',
        })
    }
    if (typeof window.QRCode === 'undefined') {
        const s = document.createElement('script')
        s.src = 'https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js'
        s.onload = load
        document.head.appendChild(s)
    } else {
        load()
    }
}

onMounted(() => generateQr())
</script>

<template>
    <Head title="Admin Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div v-for="stat in displayStats" :key="stat.name"
                        class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <p class="text-sm font-medium text-gray-500 truncate">{{ stat.name }}</p>
                        <p class="mt-2 text-3xl font-bold text-indigo-600">{{ stat.value }}</p>
                    </div>
                </div>


                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    <!-- Daily Attendance — left, wider -->
                    <div class="lg:col-span-7 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-lg font-bold text-gray-800">Daily Attendance</h3>
                            <span class="text-xs text-gray-400 font-medium">
                                {{ new Date().toLocaleDateString('en-PH', { weekday: 'long', month: 'long', day: 'numeric' }) }}
                            </span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left">
                                <thead class="bg-gray-50 text-gray-400 text-[10px] uppercase font-bold tracking-widest">
                                    <tr>
                                        <th class="px-5 py-3">Trainee</th>
                                        <th class="px-5 py-3">AM In</th>
                                        <th class="px-5 py-3">AM Out</th>
                                        <th class="px-5 py-3">PM In</th>
                                        <th class="px-5 py-3">PM Out</th>
                                        <th class="px-5 py-3 text-right">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    <tr v-for="(log, i) in dailyAttendance" :key="i"
                                        class="text-sm hover:bg-gray-50 transition">
                                        <td class="px-5 py-3.5 font-semibold text-gray-800">{{ log.name }}</td>
                                        <td class="px-5 py-3.5 text-gray-500">{{ formatTime(log.morning_in) }}</td>
                                        <td class="px-5 py-3.5 text-gray-500">{{ formatTime(log.morning_out) }}</td>
                                        <td class="px-5 py-3.5 text-gray-500">{{ formatTime(log.afternoon_in) }}</td>
                                        <td class="px-5 py-3.5 text-gray-500">{{ formatTime(log.afternoon_out) }}</td>
                                        <td class="px-5 py-3.5 text-right">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase"
                                                :class="log.afternoon_out
                                                    ? 'bg-green-50 text-green-600'
                                                    : log.morning_in
                                                        ? 'bg-blue-50 text-blue-600'
                                                        : 'bg-gray-50 text-gray-400'">
                                                {{ log.afternoon_out ? 'Complete' : log.morning_in ? 'In Progress' : 'Absent' }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr v-if="!dailyAttendance.length">
                                        <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-400">
                                            No attendance recorded today
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Top Trainees — right, narrower -->
                    <div class="lg:col-span-5 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-lg font-bold text-gray-800">Top Trainees</h3>
                            <span class="text-xs text-gray-400 font-medium">
                                {{ new Date().toLocaleDateString('en-PH', { month: 'long', year: 'numeric' }) }}
                            </span>
                        </div>
                        <div class="divide-y divide-gray-50">
                            <div v-for="(trainee, i) in topTrainees" :key="i"
                                class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50 transition">
                                <!-- Rank -->
                                <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 font-black text-sm"
                                    :class="{
                                        'bg-yellow-100 text-yellow-600': i === 0,
                                        'bg-gray-100 text-gray-500':     i === 1,
                                        'bg-orange-100 text-orange-500': i === 2,
                                        'bg-indigo-50 text-indigo-400':  i >= 3,
                                    }">
                                    {{ i + 1 }}
                                </div>
                                <!-- Name + bar -->
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-gray-800 truncate">{{ trainee.name }}</p>
                                    <div class="w-full bg-gray-100 rounded-full h-1.5 mt-1.5">
                                        <div class="h-1.5 rounded-full bg-indigo-500 transition-all"
                                            :style="{ width: topTrainees[0]?.hours > 0
                                                ? (trainee.hours / topTrainees[0].hours * 100) + '%'
                                                : '0%' }">
                                        </div>
                                    </div>
                                </div>
                                <!-- Hours -->
                                <span class="text-sm font-black text-indigo-600 flex-shrink-0">
                                    {{ trainee.hours }}h
                                </span>
                            </div>
                            <div v-if="!topTrainees.length" class="px-6 py-10 text-center">
                                <p class="text-sm text-gray-400 font-medium">No hours logged this month yet</p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- QR + Pending Tasks + Pending Approvals -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <!-- QR Card -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center justify-center text-center">
                        <h3 class="text-lg font-bold text-gray-800 mb-2">QR Session Status</h3>
                        <div class="mb-4">
                            <span v-if="activeSession"
                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold uppercase">
                                ● Active
                            </span>
                            <span v-else
                                class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold uppercase">
                                ● Inactive
                            </span>
                        </div>
                        <div class="w-44 h-44 bg-gray-50 border-2 border-dashed rounded-2xl flex items-center justify-center mb-4 overflow-hidden p-2"
                            :class="activeSession ? 'border-indigo-200' : 'border-gray-200'">
                            <div v-if="activeSession" id="admin-qr"></div>
                            <span v-else class="text-gray-400 text-xs px-4 text-center">No active session found</span>
                        </div>
                        <Link :href="route('qr.index')"
                            class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg transition text-center text-sm">
                            {{ activeSession ? 'MANAGE ACTIVE QR' : 'GENERATE NEW QR' }}
                        </Link>
                        <p class="mt-3 text-[10px] text-gray-400">
                            Session ID: {{ activeSession?.token?.substring(0, 8) || 'N/A' }}...
                        </p>
                    </div>

                    <!-- Pending Tasks -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-lg font-bold text-gray-800">Pending Tasks</h3>
                            <Link :href="route('task.index-admin')"
                                class="text-sm text-indigo-600 font-semibold hover:text-indigo-800">
                                View All →
                            </Link>
                        </div>
                        <div class="divide-y divide-gray-100">
                            <div v-for="task in pendingTasks" :key="task.id"
                                class="px-5 py-3.5 hover:bg-gray-50 transition">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-gray-800 truncate">{{ task.title }}</p>
                                        <div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
                                            <p class="text-xs text-gray-400 truncate">{{ task.assignees }}</p>
                                            <span class="text-gray-300 text-xs">·</span>
                                            <p class="text-xs text-gray-400">Due {{ formatDate(task.deadline) }}</p>
                                        </div>
                                    </div>
                                    <div class="flex flex-col items-end gap-1 flex-shrink-0">
                                        <span :class="getPriorityClass(task.priority)"
                                            class="text-[10px] font-black uppercase px-2 py-0.5 rounded-full">
                                            {{ task.priority }}
                                        </span>
                                        <span :class="getStatusClass(task.status)"
                                            class="text-[10px] font-black uppercase px-2 py-0.5 rounded-full">
                                            {{ task.status === 'in_progress' ? 'In Progress' : 'Pending' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div v-if="!pendingTasks.length" class="px-6 py-10 text-center">
                                <p class="text-sm text-gray-400 font-medium">No pending tasks 🎉</p>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Approvals -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-lg font-bold text-gray-800">Pending Approvals</h3>
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full"
                                :class="pendingApprovals.length
                                    ? 'bg-red-100 text-red-600'
                                    : 'bg-gray-100 text-gray-400'">
                                {{ pendingApprovals.length }} new
                            </span>
                        </div>
                        <div class="divide-y divide-gray-100">
                            <div v-for="trainee in pendingApprovals" :key="trainee.id"
                                class="px-5 py-3.5 hover:bg-gray-50 transition">
                                <div class="flex items-center gap-3">
                                    <!-- Avatar -->
                                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-400 to-violet-500 flex items-center justify-center flex-shrink-0 shadow-sm">
                                        <span class="text-white text-xs font-black">
                                            {{ trainee.name.split(' ').map(n => n[0]).slice(0, 2).join('').toUpperCase() }}
                                        </span>
                                    </div>
                                    <!-- Info -->
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-gray-800 truncate">{{ trainee.name }}</p>
                                        <p class="text-xs text-gray-400 truncate">{{ trainee.school }}</p>
                                    </div>
                                    <!-- Action -->
                                    <Link :href="route('trainees.show', trainee.id)"
                                        class="text-[10px] font-black text-indigo-600 hover:text-indigo-800 uppercase flex-shrink-0">
                                        Review →
                                    </Link>
                                </div>
                            </div>
                            <div v-if="!pendingApprovals.length" class="px-6 py-10 text-center">
                                <p class="text-sm text-gray-400 font-medium">No pending approvals ✓</p>
                            </div>
                        </div>
                    </div>

                </div>
                

            </div>
        </div>
    </AuthenticatedLayout>
</template>