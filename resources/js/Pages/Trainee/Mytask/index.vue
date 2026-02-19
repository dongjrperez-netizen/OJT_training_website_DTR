<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const props = defineProps({
    task: Array,
})

// --- STATUS & PRIORITY HELPERS ---
const getStatusClass = (status) => {
    const classes = {
        pending:     'bg-yellow-100 text-yellow-800',
        in_progress: 'bg-blue-100 text-blue-800',
        completed:   'bg-green-100 text-green-800',
    }
    return classes[status] || 'bg-gray-100 text-gray-800'
}

const getPriorityClass = (priority) => {
    const classes = {
        low:      'bg-gray-100 text-gray-600',
        medium:   'bg-blue-100 text-blue-700',
        high:     'bg-orange-100 text-orange-700',
    }
    return classes[priority] || 'bg-gray-100 text-gray-600'
}

const getPriorityDot = (priority) => {
    const classes = {
        low:      'bg-gray-400',
        medium:   'bg-blue-500',
        high:     'bg-orange-500',
    }
    return classes[priority] || 'bg-gray-400'
}

const formatDate = (dateStr) => {
    if (!dateStr) return '—'
    return new Date(dateStr).toLocaleDateString('en-PH', {
        month: 'short', day: 'numeric', year: 'numeric'
    })
}

const isOverdue = (deadline) => {
    if (!deadline) return false
    return new Date(deadline) < new Date() 
}

// --- STATUS UPDATE ---
const form = useForm({ status: '' })
const updateStatus = (task, status) => {
    form.status = status
    form.put(route('mytask.updateStatus', task.id))
}

// --- FILTER ---
const activeFilter = ref('all')
const filteredTasks = computed(() => {
    if (activeFilter.value === 'all') return props.task
    return props.task.filter(t => t.status === activeFilter.value)
})

const taskCounts = computed(() => ({
    all:         props.task.length,
    pending:     props.task.filter(t => t.status === 'pending').length,
    in_progress: props.task.filter(t => t.status === 'in_progress').length,
    completed:   props.task.filter(t => t.status === 'completed').length,
}))

// --- CALENDAR ---
const today = new Date()
const currentMonth = ref(today.getMonth())
const currentYear = ref(today.getFullYear())
const todayDate = today.getDate()
const todayMonth = today.getMonth()
const todayYear = today.getFullYear()

const monthNames = [
    'January','February','March','April','May','June',
    'July','August','September','October','November','December'
]

const monthName = computed(() => monthNames[currentMonth.value])

const calendarDays = computed(() => {
    const firstDay = new Date(currentYear.value, currentMonth.value, 1).getDay()
    const daysInMonth = new Date(currentYear.value, currentMonth.value + 1, 0).getDate()
    const days = []
    for (let i = 0; i < firstDay; i++) days.push(null)
    for (let d = 1; d <= daysInMonth; d++) days.push(d)
    return days
})

const isToday = (day) => {
    return day === todayDate
        && currentMonth.value === todayMonth
        && currentYear.value === todayYear
}

const getTasksOnDay = (day) => {
    if (!day) return []
    return props.task.filter(t => {
        if (!t.deadline) return false
        const d = new Date(t.deadline)
        return d.getDate() === day
            && d.getMonth() === currentMonth.value
            && d.getFullYear() === currentYear.value
    })
}

const prevMonth = () => {
    if (currentMonth.value === 0) { currentMonth.value = 11; currentYear.value-- }
    else currentMonth.value--
}

const nextMonth = () => {
    if (currentMonth.value === 11) { currentMonth.value = 0; currentYear.value++ }
    else currentMonth.value++
}

// selected day popup
const selectedDay = ref(null)
const selectedDayTasks = computed(() => selectedDay.value ? getTasksOnDay(selectedDay.value) : [])
const selectDay = (day) => {
    if (!day) return
    const tasks = getTasksOnDay(day)
    if (tasks.length > 0) selectedDay.value = day === selectedDay.value ? null : day
    else selectedDay.value = null
}
</script>

<template>
    <Head title="My Tasks" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">My Tasks</h2>
        </template>

        <div class="py-6 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                <!-- STATS ROW -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <button
                        v-for="(count, key) in taskCounts" :key="key"
                        @click="activeFilter = key"
                        class="bg-white rounded-2xl p-4 text-left border-2 transition-all shadow-sm"
                        :class="activeFilter === key ? 'border-indigo-500' : 'border-transparent hover:border-gray-200'"
                    >
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">
                            {{ key.replace('_', ' ') }}
                        </p>
                        <p class="text-2xl font-black"
                            :class="{
                                'text-gray-800':   key === 'all',
                                'text-yellow-600': key === 'pending',
                                'text-blue-600':   key === 'in_progress',
                                'text-green-600':  key === 'completed',
                            }">
                            {{ count }}
                        </p>
                    </button>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <!-- TASK CARDS — LEFT -->
                    <div class="lg:col-span-2 space-y-4">

                        <!-- Empty state -->
                        <div v-if="filteredTasks.length === 0"
                            class="bg-white rounded-2xl border border-gray-200 p-12 text-center shadow-sm">
                            <p class="text-4xl mb-3">📭</p>
                            <p class="text-gray-500 font-medium">No tasks found</p>
                            <p class="text-gray-400 text-sm mt-1">Try changing the filter above</p>
                        </div>

                        <!-- Task Cards -->
                        <div
                             v-for="t in filteredTasks" :key="t.id"
                            @click="$inertia.visit(route('mytask.show', t.id))"
                            class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm hover:shadow-md hover:border-indigo-200 transition-all cursor-pointer"
                                                >
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3 flex-1 min-w-0">
                                    <!-- Priority dot -->
                                    <div class="mt-1.5 flex-shrink-0">
                                        <div :class="getPriorityDot(t.priority)" class="w-2.5 h-2.5 rounded-full"></div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-bold text-gray-800 text-sm">{{ t.task }}</p>
                                        <p class="text-xs text-gray-400 mt-1 line-clamp-2">{{ t.description }}</p>
                                    </div>
                                </div>

                                <!-- Priority badge -->
                                <span
                                    v-if="t.priority"
                                    :class="getPriorityClass(t.priority)"
                                    class="text-[10px] font-black uppercase px-2 py-1 rounded-full flex-shrink-0"
                                >
                                    {{ t.priority }}
                                </span>
                            </div>

                            <div class="mt-4 flex items-center justify-between flex-wrap gap-2">
                                <div class="flex items-center gap-3">
                                    <!-- Status badge -->
                                    <span
                                        :class="getStatusClass(t.status)"
                                        class="px-2 py-1 rounded-full text-[10px] font-bold uppercase"
                                    >
                                        {{ t.status.replace('_', ' ') }}
                                    </span>

                                    <!-- Deadline -->
                                    <span
                                        class="text-xs font-medium flex items-center gap-1"
                                        :class="isOverdue(t.deadline) && t.status !== 'completed' ? 'text-red-500' : 'text-gray-400'"
                                    >
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ isOverdue(t.deadline) && t.status !== 'completed' ? 'Overdue · ' : '' }}{{ formatDate(t.deadline) }}
                                    </span>
                                </div>

                                <!-- Assigned by -->
                                <span class="text-xs text-gray-400">
                                    By <span class="font-semibold text-gray-600">{{ t.assign_by_user }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div class="space-y-5">

                        <!-- PRIORITY LEGEND CARD -->
                        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                            <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-4">Priority Levels</h4>
                            <div class="space-y-3">
                                <div v-for="(item, idx) in [
                                    { label: 'High',     dot: 'bg-orange-500', badge: 'bg-orange-100 text-orange-700', count: task.filter(t => t.priority === `high`).length },
                                    { label: 'Medium',   dot: 'bg-blue-500', badge: 'bg-blue-100 text-blue-700', count: task.filter(t => t.priority === `medium`).length },
                                    { label: 'Low',      dot: 'bg-gray-400', badge: 'bg-gray-100 text-gray-600', count: task.filter(t => t.priority === `low`).length },
                                ]" :key="idx"
                                    class="flex items-center justify-between"
                                >
                                    <div class="flex items-center gap-2">
                                        <div :class="item.dot" class="w-2.5 h-2.5 rounded-full"></div>
                                        <span class="text-sm font-medium text-gray-700">{{ item.label }}</span>
                                    </div>
                                    <span :class="item.badge" class="text-xs font-bold px-2 py-0.5 rounded-full">
                                        {{ item.count }} task{{ item.count !== 1 ? 's' : '' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- CALENDAR CARD -->
                        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                            <!-- Calendar Header -->
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="font-bold text-gray-800 text-sm">{{ monthName }} {{ currentYear }}</h4>
                                <div class="flex gap-1">
                                    <button @click="prevMonth"
                                        class="w-7 h-7 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-500 transition">‹</button>
                                    <button @click="nextMonth"
                                        class="w-7 h-7 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-500 transition">›</button>
                                </div>
                            </div>

                            <!-- Day Headers -->
                            <div class="grid grid-cols-7 mb-1">
                                <div v-for="d in ['Su','Mo','Tu','We','Th','Fr','Sa']" :key="d"
                                    class="text-center text-[10px] font-black text-gray-400 uppercase py-1">
                                    {{ d }}
                                </div>
                            </div>

                            <!-- Days Grid -->
                            <div class="grid grid-cols-7 gap-y-1">
                                <div
                                    v-for="(day, index) in calendarDays" :key="index"
                                    @click="selectDay(day)"
                                    class="relative flex flex-col items-center justify-start h-9 w-full pt-1 rounded-lg text-xs font-medium transition-colors"
                                    :class="{
                                        'cursor-default': !day,
                                        'bg-indigo-600 text-white font-black rounded-full': day && isToday(day),
                                        'hover:bg-indigo-50 hover:text-indigo-600 cursor-pointer': day && !isToday(day),
                                        'text-gray-700': day && !isToday(day),
                                        'ring-2 ring-indigo-300': day && selectedDay === day,
                                    }"
                                >
                                    <span>{{ day || '' }}</span>
                                    <!-- Task dot indicator -->
                                    <div v-if="day && getTasksOnDay(day).length > 0"
                                        class="w-1 h-1 rounded-full mt-0.5"
                                        :class="isToday(day) ? 'bg-white' : 'bg-indigo-500'">
                                    </div>
                                </div>
                            </div>

                            <!-- Selected day tasks popup -->
                            <div v-if="selectedDay && selectedDayTasks.length > 0"
                                class="mt-4 pt-4 border-t border-gray-100">
                                <p class="text-[10px] font-black text-gray-400 uppercase mb-2">
                                    Tasks on {{ monthName }} {{ selectedDay }}
                                </p>
                                <div class="space-y-2">
                                    <div v-for="t in selectedDayTasks" :key="t.id"
                                        class="flex items-center gap-2">
                                        <div :class="getPriorityDot(t.priority)" class="w-2 h-2 rounded-full flex-shrink-0"></div>
                                        <p class="text-xs text-gray-700 font-medium truncate">{{ t.task }}</p>
                                        <span :class="getStatusClass(t.status)"
                                            class="text-[9px] font-bold px-1.5 py-0.5 rounded-full ml-auto flex-shrink-0">
                                            {{ t.status.replace('_',' ') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Today badge -->
                            <div class="mt-4 pt-4 border-t border-gray-100 flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-indigo-600"></div>
                                <span class="text-xs text-gray-500 font-medium">
                                    Today — {{ monthNames[todayMonth] }} {{ todayDate }}, {{ todayYear }}
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>