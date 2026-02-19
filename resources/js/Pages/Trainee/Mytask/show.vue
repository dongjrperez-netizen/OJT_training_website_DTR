<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'

const props = defineProps({
    task: Object,
})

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
        critical: 'bg-red-100 text-red-700',
    }
    return classes[priority] || 'bg-gray-100 text-gray-600'
}

const formatDate = (dateStr) => {
    if (!dateStr) return '—'
    return new Date(dateStr).toLocaleDateString('en-PH', {
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
    })
}

const isOverdue = (deadline) => {
    if (!deadline) return false
    return new Date(deadline) < new Date()
}

const form = useForm({ status: props.task.status })

const updateStatus = (status) => {
    form.status = status
    form.put(route('mytask.updateStatus', props.task.id))
}
</script>

<template>
    <Head :title="task.task" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <button
                    @click="$inertia.visit(route('mytask.index'))"
                    class="text-gray-400 hover:text-gray-600 transition"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <h2 class="font-semibold text-xl text-black leading-tight">Task Details</h2>
            </div>
        </template>

        <div class="py-6 bg-gray-50 min-h-screen">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-5">

                <!-- MAIN CARD -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8">

                    <!-- Top row -->
                    <div class="flex items-start justify-between gap-4 mb-6">
                        <h1 class="text-xl font-black text-gray-900 leading-tight">{{ task.task }}</h1>
                        <div class="flex gap-2 flex-shrink-0">
                            <span
                                v-if="task.priority"
                                :class="getPriorityClass(task.priority)"
                                class="text-xs font-black uppercase px-3 py-1 rounded-full"
                            >
                                {{ task.priority }}
                            </span>
                            <span
                                :class="getStatusClass(task.status)"
                                class="text-xs font-black uppercase px-3 py-1 rounded-full"
                            >
                                {{ task.status.replace('_', ' ') }}
                            </span>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Description</p>
                        <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                            {{ task.description || 'No description provided.' }}
                        </p>
                    </div>

                    <!-- Meta info grid -->
                    <div class="grid grid-cols-3 gap-4 mb-6">
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Assigned By</p>
                            <p class="text-sm font-bold text-gray-800">{{ task.assign_by_user }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Date Assigned</p>
                            <p class="text-sm font-bold text-gray-800">{{ task.created_at }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4"
                            :class="isOverdue(task.deadline) && task.status !== 'completed' ? 'bg-red-50' : ''">
                            <p class="text-[10px] font-black uppercase tracking-widest mb-1"
                                :class="isOverdue(task.deadline) && task.status !== 'completed' ? 'text-red-400' : 'text-gray-400'">
                                Deadline
                            </p>
                            <p class="text-sm font-bold"
                                :class="isOverdue(task.deadline) && task.status !== 'completed' ? 'text-red-600' : 'text-gray-800'">
                                {{ formatDate(task.deadline) }}
                                <span v-if="isOverdue(task.deadline) && task.status !== 'completed'"
                                    class="text-[10px] font-black text-red-500 ml-1">OVERDUE</span>
                            </p>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-gray-100 pt-6">
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Update Status</p>
                        <div class="flex gap-2 flex-wrap">
                            <button
                                @click="updateStatus('pending')"
                                :disabled="form.processing || task.status === 'pending'"
                                class="px-4 py-2 rounded-xl text-xs font-bold transition"
                                :class="task.status === 'pending'
                                    ? 'bg-yellow-100 text-yellow-800 cursor-default'
                                    : 'bg-gray-100 text-gray-600 hover:bg-yellow-100 hover:text-yellow-800'"
                            >
                                Pending
                            </button>
                            <button
                                @click="updateStatus('in_progress')"
                                :disabled="form.processing || task.status === 'in_progress'"
                                class="px-4 py-2 rounded-xl text-xs font-bold transition"
                                :class="task.status === 'in_progress'
                                    ? 'bg-blue-100 text-blue-800 cursor-default'
                                    : 'bg-gray-100 text-gray-600 hover:bg-blue-100 hover:text-blue-800'"
                            >
                                In Progress
                            </button>
                            <button
                                @click="updateStatus('completed')"
                                :disabled="form.processing || task.status === 'completed'"
                                class="px-4 py-2 rounded-xl text-xs font-bold transition"
                                :class="task.status === 'completed'
                                    ? 'bg-green-100 text-green-800 cursor-default'
                                    : 'bg-gray-100 text-gray-600 hover:bg-green-100 hover:text-green-800'"
                            >
                                Completed
                            </button>
                        </div>
                    </div>
                </div>

                <!-- BACK BUTTON -->
                <button
                    @click="$inertia.visit(route('mytask.index'))"
                    class="text-sm text-gray-400 hover:text-indigo-600 font-medium transition flex items-center gap-1"
                >
                    ← Back to My Tasks
                </button>

            </div>
        </div>
    </AuthenticatedLayout>
</template>