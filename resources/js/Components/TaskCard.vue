<script setup>
const props = defineProps({
    task: Object,
})

const getPriorityConfig = (priority) => {
    const config = {
        low:      { label: 'LOW',      dot: 'bg-emerald-400',  text: 'text-emerald-600',  bg: 'bg-emerald-50',  border: 'border-emerald-200' },
        medium:   { label: 'MED',      dot: 'bg-amber-400',    text: 'text-amber-600',    bg: 'bg-amber-50',    border: 'border-amber-200'   },
        high:     { label: 'HIGH',     dot: 'bg-rose-500',     text: 'text-rose-600',     bg: 'bg-rose-50',     border: 'border-rose-200'    },
        critical: { label: 'CRITICAL', dot: 'bg-red-600',      text: 'text-red-700',      bg: 'bg-red-50',      border: 'border-red-200'     },
    }
    return config[priority] || config.low
}

const getStatusConfig = (status) => {
    const config = {
        pending:     { label: 'Waiting',       icon: '⏳', text: 'text-orange-500',  bg: 'bg-orange-50',  border: 'border-orange-200' },
        in_progress: { label: 'In Progress',   icon: '🔄', text: 'text-blue-500',    bg: 'bg-blue-50',    border: 'border-blue-200'   },
        checking:    { label: 'For Checking',  icon: '👀', text: 'text-purple-500',  bg: 'bg-purple-50',  border: 'border-purple-200' },
        completed:   { label: 'Done',          icon: '✓',  text: 'text-emerald-600', bg: 'bg-emerald-50', border: 'border-emerald-200'},
        revision:    { label: 'Revision',      icon: '↩',  text: 'text-amber-500',   bg: 'bg-amber-50',   border: 'border-amber-200'  },
    }
    return config[status] || config.pending
}

const getProgressColor = (status) => {
    const colors = {
        pending:     'bg-gradient-to-r from-orange-400 to-amber-400',
        in_progress: 'bg-gradient-to-r from-blue-400 to-indigo-500',
        checking:    'bg-gradient-to-r from-purple-400 to-violet-500',
        completed:   'bg-gradient-to-r from-emerald-400 to-teal-500',
        revision:    'bg-gradient-to-r from-amber-400 to-orange-500',
    }
    return colors[status] || colors.pending
}

const getProgress = (status) => {
    const progress = {
        pending:     30,
        in_progress: 70,
        checking:    90,
        completed:   100,
        revision:    50,
    }
    return progress[status] || 0
}

const formatDate = (date) => {
    if (!date) return '—'
    return new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

const getInitials = (name) => {
    if (!name) return '?'
    return name.split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase()
}

const getAvatarColor = (name) => {
    const colors = [
        'bg-violet-500', 'bg-blue-500', 'bg-emerald-500',
        'bg-amber-500',  'bg-rose-500', 'bg-indigo-500',
    ]
    if (!name) return colors[0]
    const index = name.charCodeAt(0) % colors.length
    return colors[index]
}

const priority = getPriorityConfig(props.task.priority)
const status   = getStatusConfig(props.task.status)
const progress = getProgress(props.task.status)
const progressColor = getProgressColor(props.task.status)
</script>

<template>
    <div class="task-card group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 p-4 flex flex-col gap-3 cursor-pointer">

        <!-- Top row: priority + status -->
        <div class="flex items-center justify-between">
            <span :class="[priority.bg, priority.border, priority.text]"
                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-widest border">
                <span :class="priority.dot" class="w-1.5 h-1.5 rounded-full inline-block"></span>
                {{ priority.label }}
            </span>

            <span :class="[status.bg, status.border, status.text]"
                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold border">
                <span class="text-[10px]">{{ status.icon }}</span>
                {{ status.label }}
            </span>
        </div>

        <!-- Task title -->
        <div>
            <h3 class="text-sm font-bold text-gray-800 leading-snug line-clamp-2 group-hover:text-indigo-600 transition-colors duration-150">
                {{ task.task }}
            </h3>
            <p v-if="task.description" class="mt-0.5 text-[11px] text-gray-400 line-clamp-1">
                {{ task.description }}
            </p>
        </div>

        <!-- Assignees -->
        <div class="flex items-center gap-2">
            <div class="flex -space-x-1.5">
                <template v-if="task.assigned_trainees?.length">
                    <div
                        v-for="(trainee, i) in task.assigned_trainees.slice(0, 3)"
                        :key="trainee.id"
                        :class="getAvatarColor(trainee.name)"
                        :title="trainee.name"
                        :style="{ zIndex: 10 - i }"
                        class="w-6 h-6 rounded-full flex items-center justify-center text-white text-[9px] font-bold ring-2 ring-white"
                    >
                        {{ getInitials(trainee.name) }}
                    </div>
                    <div
                        v-if="task.assigned_trainees.length > 3"
                        class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-[9px] font-bold ring-2 ring-white"
                    >
                        +{{ task.assigned_trainees.length - 3 }}
                    </div>
                </template>
                <span v-else class="text-[11px] text-gray-400 italic">Assigned</span>
            </div>
            <span v-if="task.assigned_trainees?.length" class="text-[11px] text-gray-500 truncate">
                {{ task.assigned_trainees[0].name }}
                <span v-if="task.assigned_trainees.length > 1" class="text-gray-400">
                    +{{ task.assigned_trainees.length - 1 }} more
                </span>
            </span>
        </div>

        <!-- Footer: deadline + progress -->
        <div class="mt-auto pt-2 border-t border-gray-50 flex flex-col gap-2">
            <!-- Progress bar -->
            <div class="relative my-1">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-line border-gray-400"></div>
                </div>
            </div>

            <div class="flex items-center justify-between text-[11px] text-gray-400">
                <span class="flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    {{ formatDate(task.deadline) }}
                </span>
                <span :class="status.text" class="font-semibold">{{ progress }}%</span>
            </div>
        </div>
    </div>
</template>