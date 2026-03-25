<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, router } from '@inertiajs/vue3'

const props = defineProps({
    task: Object,
})

const getStatusConfig = (status) => ({
    pending:     { label: 'Pending',       class: 'bg-gray-100 text-gray-600 border border-gray-200'           },
    in_progress: { label: 'In Progress',   class: 'bg-blue-50 text-blue-600 border border-blue-200'            },
    checking:    { label: 'For Checking',  class: 'bg-purple-50 text-purple-600 border border-purple-200'      },
    completed:   { label: 'Done',          class: 'bg-emerald-50 text-emerald-600 border border-emerald-200'   },
    revision:    { label: 'Revision',      class: 'bg-orange-50 text-orange-600 border border-orange-200'      },
}[status] ?? { label: status, class: 'bg-gray-100 text-gray-500' })

const getPriorityConfig = (priority) => ({
    low:      { label: '● LOW',      class: 'text-emerald-600' },
    medium:   { label: '● MEDIUM',   class: 'text-amber-500'   },
    high:     { label: '● HIGH',     class: 'text-rose-500'    },
    critical: { label: '● CRITICAL', class: 'text-red-700'     },
}[priority] ?? { label: priority, class: 'text-gray-500' })

const isOverdue = (deadline) => {
    if (!deadline) return false
    return new Date(deadline) < new Date()
}

const status   = getStatusConfig(props.task.status)
const priority = getPriorityConfig(props.task.priority)
</script>

<template>
    <Head :title="task.task" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <button
                    @click="router.visit(route('task.index'))"
                    class="text-gray-400 hover:text-gray-600 transition"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <div>
                    <h2 class="font-semibold text-xl text-black leading-tight">Task Details</h2>
                    <div class="w-10 h-0.5 bg-orange-500 rounded-full mt-0.5"></div>
                </div>
                <div class="ml-auto flex items-center gap-2">
                    <button
                        v-if="$page.props.auth.can.includes('Update Task')"
                        @click="router.visit(route('task.edit', task.id))"
                        class="px-3 py-1.5 bg-white border border-gray-200 text-gray-600 text-xs font-semibold rounded-lg hover:bg-gray-50 transition flex items-center gap-1.5"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit
                    </button>
                </div>
            </div>
        </template>

        <div class="py-6 bg-gray-50 min-h-screen">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
                
                <!-- Back link -->
                <button
                    @click="router.visit(route('task.index'))"
                    class="text-sm text-gray-400 hover:text-indigo-600 font-medium transition flex items-center gap-1 pb-4"
                >
                    ← Back to Tasks
                </button>

                <!-- MAIN CARD -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

                    <!-- Task title + badges -->
                    <div class="px-6 pt-6 pb-4">
                        <h1 class="text-lg font-black text-gray-900 leading-snug mb-2">
                            {{ task.task }}
                        </h1>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold border"
                                :class="status.class">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                {{ status.label }}
                            </span>
                            <span v-if="task.priority" class="text-[11px] font-black" :class="priority.class">
                                {{ priority.label }}
                            </span>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="px-6 pb-6 space-y-5">

                        <!-- Task Details box -->
                        <div class="bg-gray-50 rounded-xl border border-gray-100 p-4 space-y-4">
                            <div>
                                <p class="text-xs font-black text-gray-700 mb-1.5">Task Details:</p>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    {{ task.description || 'No description provided.' }}
                                </p>
                            </div>

                            <div v-if="task.status === 'revision' && task.revision_note">
                                <p class="text-xs font-black text-gray-700 mb-1.5">Revision Notes:</p>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    {{ task.revision_note }}
                                </p>
                            </div>
                        </div>

                        <!-- Meta row -->
                        <div class="grid grid-cols-3 gap-3">
                            <div class="bg-white rounded-xl border border-gray-100 px-4 py-3">
                                <div class="flex items-center gap-1.5 mb-1">
                                    <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wide">Assigned By</p>
                                </div>
                                <p class="text-xs font-bold text-gray-800">{{ task.assign_by_user }}</p>
                            </div>

                            <div class="bg-white rounded-xl border border-gray-100 px-4 py-3">
                                <div class="flex items-center gap-1.5 mb-1">
                                    <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wide">Assigned Date</p>
                                </div>
                                <p class="text-xs font-bold text-emerald-600">{{ task.created_at }}</p>
                            </div>

                            <div class="bg-white rounded-xl border px-4 py-3"
                                :class="isOverdue(task.deadline) && task.status !== 'completed'
                                    ? 'border-red-100 bg-red-50/30'
                                    : 'border-gray-100'">
                                <div class="flex items-center gap-1.5 mb-1">
                                    <svg class="w-3.5 h-3.5"
                                        :class="isOverdue(task.deadline) && task.status !== 'completed' ? 'text-red-500' : 'text-orange-400'"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-[10px] font-black uppercase tracking-wide"
                                        :class="isOverdue(task.deadline) && task.status !== 'completed' ? 'text-red-400' : 'text-gray-400'">
                                        Due Date
                                    </p>
                                </div>
                                <p class="text-xs font-bold"
                                    :class="isOverdue(task.deadline) && task.status !== 'completed' ? 'text-red-600' : 'text-orange-500'">
                                    {{ task.deadline ?? '—' }}
                                    <span v-if="isOverdue(task.deadline) && task.status !== 'completed'"
                                        class="block text-[9px] font-black text-red-500 mt-0.5">OVERDUE</span>
                                </p>
                            </div>
                        </div>
                        
                        <!-- Assigned Trainees -->
                        <div v-if="task.assigned_trainees?.length" class="space-y-2">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Assigned To</p>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    v-for="tr in task.assigned_trainees"
                                    :key="tr.id"
                                    class="flex items-center gap-1.5 bg-indigo-50 text-indigo-700 text-xs font-semibold px-3 py-1.5 rounded-full border border-indigo-100"
                                >
                                    <span class="w-4 h-4 rounded-full bg-indigo-200 flex items-center justify-center text-[9px] font-black">
                                        {{ tr.name.charAt(0).toUpperCase() }}
                                    </span>
                                    {{ tr.name }}
                                </span>
                            </div>
                        </div>

                        <!-- Trainee Output Link -->
                        <div v-if="task.link" class="space-y-2">
                            <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">Trainee Output Link</p>
                            <a :href="task.link" target="_blank" rel="noopener noreferrer"
                                class="flex items-center gap-2 bg-emerald-50 text-emerald-600 text-xs font-semibold px-3 py-2 rounded-lg border border-emerald-200 hover:bg-emerald-100 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                </svg>
                                {{ task.link }}
                            </a>
                        </div>

                    </div>
                </div>

                <!-- COMPARISON SECTION -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

                    <!-- Reference Images -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-100 bg-blue-50/30">
                            <h3 class="text-sm font-black text-blue-700 uppercase tracking-wide flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Reference Images
                            </h3>
                            <p class="text-xs text-blue-600 mt-0.5">Images you provided to trainees</p>
                        </div>
                        <div v-if="task.reference_images?.length" class="p-4 grid grid-cols-2 gap-3">
                            <a v-for="img in task.reference_images" :key="img.id"
                                :href="img.current_image_url" target="_blank"
                                class="relative group aspect-square rounded-xl overflow-hidden border-2 border-blue-200 hover:border-blue-400 transition bg-blue-50">
                                <img :src="img.current_image_url" alt="Reference" class="w-full h-full object-cover"/>
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </a>
                        </div>
                        <div v-else class="p-12 text-center text-gray-400">
                            <p class="text-3xl mb-2">📷</p>
                            <p class="text-xs font-medium">No reference images</p>
                        </div>
                    </div>

                    <!-- Trainee Outputs -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-100 bg-emerald-50/30">
                            <h3 class="text-sm font-black text-emerald-700 uppercase tracking-wide flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Trainee Outputs
                            </h3>
                            <p class="text-xs text-emerald-600 mt-0.5">Submitted work from trainees</p>
                        </div>
                        <div v-if="task.trainee_outputs?.length" class="p-4 grid grid-cols-2 gap-3">
                            <a v-for="img in task.trainee_outputs" :key="img.id"
                                :href="img.present_image_url" target="_blank"
                                class="relative group aspect-square rounded-xl overflow-hidden border-2 border-emerald-200 hover:border-emerald-400 transition bg-emerald-50">
                                <img :src="img.present_image_url" alt="Trainee Output" class="w-full h-full object-cover"/>
                                <div class="absolute top-2 right-2 bg-emerald-500 text-white text-[9px] font-black px-2 py-0.5 rounded-full">OUTPUT</div>
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </a>
                        </div>
                        <div v-else class="p-12 text-center text-gray-400">
                            <p class="text-3xl mb-2">⏳</p>
                            <p class="text-xs font-medium">No outputs submitted yet</p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
