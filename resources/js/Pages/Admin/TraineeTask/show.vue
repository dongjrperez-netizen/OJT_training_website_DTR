<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, router } from '@inertiajs/vue3'

const props = defineProps({
    task: Object,
})

const statusConfig = {
    in_progress: { label: 'In Progress', class: 'bg-blue-100 text-blue-700'   },
    pending:     { label: 'Waiting',     class: 'bg-yellow-100 text-yellow-700' },
    revision:    { label: 'Revision',    class: 'bg-orange-100 text-orange-700' },
    completed:   { label: 'Done',        class: 'bg-green-100 text-green-700'  },
}

const priorityConfig = {
    high:   { label: 'High',   class: 'bg-red-100 text-red-700'     },
    medium: { label: 'Medium', class: 'bg-yellow-100 text-yellow-700' },
    low:    { label: 'Low',    class: 'bg-gray-100 text-gray-600'   },
}

const status   = statusConfig[props.task.status]   ?? { label: props.task.status,   class: 'bg-gray-100 text-gray-600' }
const priority = priorityConfig[props.task.priority] ?? { label: props.task.priority, class: 'bg-gray-100 text-gray-600' }
</script>

<template>
    <Head :title="task.task" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <!-- Back button -->
                <button
                    @click="router.visit(route('admin.tasks.index'))"
                    class="flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-800 transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back
                </button>
                <span class="text-gray-300">/</span>
                <h2 class="font-semibold text-xl text-black leading-tight">Task Detail</h2>
            </div>
        </template>

        <div class="py-6">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">

                <!-- Main card -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-6">

                    <!-- Title + badges -->
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <h1 class="text-xl font-bold text-gray-800">{{ task.task }}</h1>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <span :class="priority.class" class="px-2.5 py-1 rounded-full text-xs font-semibold">
                                {{ priority.label }}
                            </span>
                            <span :class="status.class" class="px-2.5 py-1 rounded-full text-xs font-semibold">
                                {{ status.label }}
                            </span>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Description</p>
                        <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                            {{ task.description || 'No description provided.' }}
                        </p>
                    </div>

                    <hr class="border-gray-100" />

                    <!-- Meta grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">

                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Assigned By</p>
                            <p class="text-sm font-medium text-gray-700">{{ task.assign_by_user }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Deadline</p>
                            <p class="text-sm font-medium text-gray-700">{{ task.deadline ?? '—' }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Created</p>
                            <p class="text-sm font-medium text-gray-700">{{ task.created_at }}</p>
                        </div>

                    </div>

                    <hr class="border-gray-100" />

                    <!-- Assigned Trainees -->
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">
                            Assigned Trainees ({{ task.assigned_trainees.length }})
                        </p>
                        <div v-if="task.assigned_trainees.length" class="flex flex-wrap gap-2">
                            <span
                                v-for="tr in task.assigned_trainees"
                                :key="tr.id"
                                class="flex items-center gap-1.5 bg-indigo-50 text-indigo-700 text-xs font-medium px-3 py-1.5 rounded-full"
                            >
                                <!-- Avatar initial -->
                                <span class="w-4 h-4 rounded-full bg-indigo-200 text-indigo-700 flex items-center justify-center text-[10px] font-bold">
                                    {{ tr.name.charAt(0).toUpperCase() }}
                                </span>
                                {{ tr.name }}
                            </span>
                        </div>
                        <p v-else class="text-sm text-gray-400">No trainees assigned.</p>
                    </div>

                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>