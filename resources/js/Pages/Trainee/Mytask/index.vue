<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import TaskCard from '@/Components/TaskCard.vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
    task: Array,
})

// --- VIEW TOGGLE ---
const activeView = ref('list') // 'list' | 'calendar'

// --- FILTER ---
const activeFilter = ref('all')
const searchQuery  = ref('')

const filteredTasks = computed(() => {
    let result = props.task ?? []
    if (activeFilter.value !== 'all') result = result.filter(t => t.status === activeFilter.value)
    if (searchQuery.value.trim()) {
        const q = searchQuery.value.toLowerCase()
        result = result.filter(t =>
            t.task?.toLowerCase().includes(q) ||
            t.description?.toLowerCase().includes(q)
        )
    }
    return result
})

const taskCounts = computed(() => ({
    all:         props.task.length,
    pending:     props.task.filter(t => t.status === 'pending').length,
    in_progress: props.task.filter(t => t.status === 'in_progress').length,
    completed:   props.task.filter(t => t.status === 'completed').length,
    revision:    props.task.filter(t => t.status === 'revision').length,
}))

// --- CALENDAR ---
const today        = new Date()
const currentMonth = ref(today.getMonth())
const currentYear  = ref(today.getFullYear())
const todayDate    = today.getDate()
const todayMonth   = today.getMonth()
const todayYear    = today.getFullYear()

const monthNames = [
    'January','February','March','April','May','June',
    'July','August','September','October','November','December'
]
const monthName = computed(() => monthNames[currentMonth.value])

const calendarDays = computed(() => {
    const firstDay    = new Date(currentYear.value, currentMonth.value, 1).getDay()
    const daysInMonth = new Date(currentYear.value, currentMonth.value + 1, 0).getDate()
    const days = []
    for (let i = 0; i < firstDay; i++) days.push(null)
    for (let d = 1; d <= daysInMonth; d++) days.push(d)
    // pad end to complete last row
    while (days.length % 7 !== 0) days.push(null)
    return days
})

const isToday = (day) =>
    day === todayDate && currentMonth.value === todayMonth && currentYear.value === todayYear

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

const selectedDay      = ref(null)
const selectedDayTasks = computed(() => selectedDay.value ? getTasksOnDay(selectedDay.value) : [])
const selectDay = (day) => {
    if (!day) return
    selectedDay.value = day === selectedDay.value ? null : day
}

// --- NAVIGATION ---
const goToTask = (id) => router.visit(route('mytask.show', id))

// --- HELPERS ---
const getStatusBadge = (status) => ({
    pending:     { label: 'Pending',       class: 'bg-gray-100 text-gray-500 border border-gray-200'         },
    in_progress: { label: 'In Progress',   class: 'bg-blue-50 text-blue-600 border border-blue-200'          },
    checking:    { label: 'For Checking',  class: 'bg-purple-50 text-purple-600 border border-purple-200'    },
    completed:   { label: 'Done',          class: 'bg-emerald-50 text-emerald-600 border border-emerald-200' },
    revision:    { label: 'Revision',      class: 'bg-purple-50 text-purple-600 border border-purple-200'    },
}[status] ?? { label: status, class: 'bg-gray-100 text-gray-500' })

const getPriorityDot = (priority) => ({
    low:    'bg-emerald-400',
    medium: 'bg-amber-400',
    high:   'bg-rose-500',
}[priority] || 'bg-gray-400')

const getPriorityBadge = (priority) => ({
    low:    'bg-emerald-50 text-emerald-600 border border-emerald-200',
    medium: 'bg-amber-50 text-amber-600 border border-amber-200',
    high:   'bg-rose-50 text-rose-600 border border-rose-200',
}[priority] || 'bg-gray-100 text-gray-500')

const filters = [
    { key: 'all',         label: 'All'           },
    { key: 'in_progress', label: 'In Progress'   },
    { key: 'pending',     label: 'Waiting'       },
    { key: 'checking',    label: 'For Checking'  },
    { key: 'revision',    label: 'Revision'      },
    { key: 'completed',   label: 'Done'          },
]

// Today's date label
const todayLabel = computed(() =>
    today.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' }).toUpperCase()
)


// Tasks with deadlines in the current viewed month
const tasksThisMonth = computed(() =>
    props.task.filter(t => {
        if (!t.deadline) return false
        const d = new Date(t.deadline)
        return d.getMonth() === currentMonth.value && d.getFullYear() === currentYear.value
    })
)

// Upcoming deadlines: not completed, sorted by deadline ascending
const upcomingTasks = computed(() =>
    [...props.task]
        .filter(t => t.deadline && t.status !== 'completed')
        .sort((a, b) => new Date(a.deadline) - new Date(b.deadline))
        .slice(0, 10)
)

const formatDeadline = (dateStr) => {
    if (!dateStr) return '—'
    return new Date(dateStr).toLocaleDateString('en-PH', {
        month: 'short', day: 'numeric', year: 'numeric'
    })
}
</script>

<template>
    <Head title="My Tasks" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-xl text-black leading-tight">My Tasks</h2>
                    <p class="text-xs text-gray-400 mt-0.5">All assigned tasks · OJT Portal</p>
                </div>
            </div>
        </template>

        <div class="py-6 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-5">

                <!-- TOOLBAR -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                    <div class="flex items-center gap-2 flex-wrap">
                        <!-- View toggle -->
                        <div class="flex items-center bg-white border border-gray-200 rounded-lg p-0.5 shadow-sm">
                            <button
                                @click="activeView = 'list'"
                                :class="activeView === 'list' ? 'bg-gray-100 text-gray-700 font-semibold' : 'text-gray-400 hover:text-gray-600'"
                                class="flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs transition-colors"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                Task List
                            </button>
                            <button
                                @click="activeView = 'calendar'"
                                :class="activeView === 'calendar' ? 'bg-gray-100 text-gray-700 font-semibold' : 'text-gray-400 hover:text-gray-600'"
                                class="flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs transition-colors"
                            >
                                <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Calendar
                            </button>
                        </div>

                        <!-- Status filter pills (only in list view) -->
                        <div v-if="activeView === 'list'" class="flex items-center gap-1 flex-wrap">
                            <button
                                v-for="f in filters" :key="f.key"
                                @click="activeFilter = f.key"
                                :class="activeFilter === f.key
                                    ? 'bg-gray-800 text-white shadow-sm'
                                    : 'bg-white text-gray-500 border border-gray-200 hover:bg-gray-50'"
                                class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all duration-150"
                            >
                                {{ f.label }}
                            </button>
                        </div>
                    </div>

                    <!-- Search (only in list view) -->
                    <div v-if="activeView === 'list'" class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                        </svg>
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Search task..."
                            class="pl-8 pr-4 py-2 text-xs bg-white border border-gray-200 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:border-indigo-300 w-52 transition-all"
                        />
                    </div>
                </div>

                <!-- ======================== LIST VIEW ======================== -->
                <div v-if="activeView === 'list'">
                    <div v-if="filteredTasks.length === 0"
                        class="bg-white rounded-2xl border border-gray-200 p-12 text-center shadow-sm">
                        <p class="text-4xl mb-3">📭</p>
                        <p class="text-gray-500 font-medium">No tasks found</p>
                        <p class="text-gray-400 text-sm mt-1">Try changing the filter or search query</p>
                    </div>

                    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <TaskCard
                            v-for="t in filteredTasks"
                            :key="t.id"
                            :task="t"
                            @click="goToTask(t.id)"
                            class="cursor-pointer"
                        />
                    </div>
                </div>

                <!-- ======================== CALENDAR VIEW ======================== -->
                <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                    <!-- LEFT: Full Calendar -->
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

                        <!-- Calendar header -->
                        <div class="px-6 pt-5 pb-2">
                            <div class="flex items-center justify-between mb-1">
                                <div>
                                    <h3 class="font-bold text-gray-800 text-base">
                                        {{ monthName }} {{ currentYear }}
                                    </h3>
                                    <p class="text-xs text-gray-500 font-semibold mt-0.5 flex items-center gap-1">
                                        {{ tasksThisMonth.length }} task deadline{{ tasksThisMonth.length !== 1 ? 's' : '' }} this month
                                    </p>
                                    <span class="inline-block w-8 h-0.5 bg-rose-400 rounded-full mr-1"></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button @click="prevMonth"
                                        class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 hover:bg-gray-50 text-gray-500 transition text-sm font-medium">‹</button>
                                    <button
                                        @click="currentMonth = todayMonth; currentYear = todayYear"
                                        class="px-3 py-1 text-xs font-semibold bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition">
                                        Today
                                    </button>
                                    <button @click="nextMonth"
                                        class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 hover:bg-gray-50 text-gray-500 transition text-sm font-medium">›</button>
                                </div>
                            </div>
                        </div>

                        <!-- Day headers -->
                        <div class="grid grid-cols-7 border-b border-gray-100 mt-2">
                            <div v-for="d in ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']"
                                :key="d"
                                class="py-2 text-center text-[11px] font-bold text-gray-400 uppercase tracking-wide">
                                {{ d.slice(0, 3) }}
                            </div>
                        </div>

                        <!-- Calendar grid -->
                        <div class="grid grid-cols-7">
                            <div
                                v-for="(day, index) in calendarDays"
                                :key="index"
                                @click="selectDay(day)"
                                class="border-b border-r border-gray-100 min-h-[80px] p-2 flex flex-col items-center gap-1 transition-colors"
                                :class="{
                                    'bg-gray-50/40': !day,
                                    'hover:bg-orange-50/40 cursor-pointer': day,
                                    'bg-orange-50/60': day && selectedDay === day,
                                }"
                            >
                                <!-- Day number -->
                                <span
                                    v-if="day"
                                    class="w-8 h-8 flex items-center justify-center rounded-full text-xs font-bold transition-colors"
                                    :class="isToday(day)
                                        ? 'bg-orange-500 text-white shadow-md shadow-orange-200'
                                        : 'text-gray-600'"
                                >
                                    {{ day }}
                                </span>
                                <div v-else class="w-8 h-8"></div>

                                <!-- Dot indicators -->
                                <div v-if="day && getTasksOnDay(day).length > 0" class="flex gap-0.5 flex-wrap justify-center">
                                    <span
                                        v-for="(t, i) in getTasksOnDay(day).slice(0, 3)"
                                        :key="i"
                                        :class="getPriorityDot(t.priority)"
                                        class="w-1.5 h-1.5 rounded-full"
                                    ></span>
                                </div>
                            </div>
                        </div>

                        <!-- Selected day panel -->
                        <transition name="slide-up">
                            <div v-if="selectedDay && selectedDayTasks.length > 0"
                                class="border-t border-gray-100 px-5 py-4 bg-gray-50/50">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-xs font-black text-gray-500 uppercase tracking-widest">
                                        {{ monthName }} {{ selectedDay }} — {{ selectedDayTasks.length }} task{{ selectedDayTasks.length > 1 ? 's' : '' }}
                                    </p>
                                    <button @click="selectedDay = null" class="text-gray-400 hover:text-gray-600 text-xs">✕ Close</button>
                                </div>
                                <div class="space-y-2">
                                    <div
                                        v-for="t in selectedDayTasks" :key="t.id"
                                        @click="goToTask(t.id)"
                                        class="flex items-center gap-3 bg-white rounded-xl border border-gray-100 px-3 py-2.5 cursor-pointer hover:shadow-sm hover:border-orange-200 transition-all"
                                    >
                                        <span :class="getPriorityDot(t.priority)" class="w-2 h-2 rounded-full flex-shrink-0"></span>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-bold text-gray-800 truncate">{{ t.task }}</p>
                                            <p class="text-[10px] text-gray-400 truncate mt-0.5">{{ t.description }}</p>
                                        </div>
                                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded-full flex-shrink-0"
                                            :class="getStatusBadge(t.status).class">
                                            {{ getStatusBadge(t.status).label }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </transition>
                    </div>

                    <!-- RIGHT: Upcoming Deadlines -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden flex flex-col">
                        <div class="px-5 py-4 border-b border-gray-100">
                            <h4 class="text-sm font-bold text-gray-800">Upcoming Deadlines</h4>
                        </div>

                        <!-- Empty state -->
                        <div v-if="upcomingTasks.length === 0"
                            class="flex-1 flex flex-col items-center justify-center py-12 text-gray-400">
                            <p class="text-3xl mb-2">🗓️</p>
                            <p class="text-xs font-medium">No upcoming deadlines</p>
                        </div>

                        <!-- Deadline list -->
                        <div v-else class="flex-1 overflow-y-auto divide-y divide-gray-50">
                            <div
                                v-for="t in upcomingTasks"
                                :key="t.id"
                                @click="goToTask(t.id)"
                                class="px-5 py-3.5 hover:bg-gray-50 cursor-pointer transition-colors group"
                            >
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex items-start gap-2 flex-1 min-w-0">
                                        <span :class="getPriorityDot(t.priority)" class="w-2 h-2 rounded-full mt-1 flex-shrink-0"></span>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-bold text-gray-800 leading-snug group-hover:text-indigo-600 transition-colors">
                                                {{ t.task }}
                                            </p>
                                            <p class="text-[11px] text-gray-400 mt-0.5">{{ t.assign_by_user }}</p>
                                            <p class="text-[11px] text-orange-500 font-semibold mt-1 flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                {{ formatDeadline(t.deadline) }}
                                            </p>
                                        </div>
                                    </div>
                                    <span class="text-[9px] font-bold px-2 py-0.5 rounded-full flex-shrink-0 mt-0.5"
                                        :class="getStatusBadge(t.status).class">
                                        {{ getStatusBadge(t.status).label }}
                                    </span>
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
.slide-up-enter-active, .slide-up-leave-active {
    transition: all 0.2s ease;
}
.slide-up-enter-from, .slide-up-leave-to {
    opacity: 0;
    transform: translateY(6px);
}
</style>