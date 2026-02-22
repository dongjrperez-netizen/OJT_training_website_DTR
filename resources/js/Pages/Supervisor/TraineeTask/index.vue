<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm, router } from '@inertiajs/vue3' 
import Table from '@/Components/Table.vue'

const props = defineProps({
    task:     Array,
    trainees: Array,
})

const columns = [
    { key: 'task',              label: 'Task' },
    { key: 'description',       label: 'Description' },
    { key: 'assigned_trainees', label: 'Assigned To' },
    { key: 'priority',          label: 'Priority' },
    { key: 'deadline',          label: 'Deadline' },
    { key: 'status',            label: 'Status' },
]

const form = useForm({})

const deletetask = (id) => {
    if (confirm('Are you sure you want to delete this task?')) {
        form.delete(route('task.destroy', id))
    }
}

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
</script>

<template>
    <Head title="Task" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">Task Management</h2>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <Table :columns="columns" :items="task" :show-search="true">

                        <template #headerAction>
                            <button
                                v-if="$page.props.auth.can.includes('Allow supervisor add task')"
                                @click="router.visit(route('task.create'))"
                                class="px-4 py-2 bg-black text-white text-xs font-bold rounded-lg hover:bg-gray-800 transition"
                            >
                                + Add Task
                            </button>
                        </template>

                        <template #cell-description="{ item }">
                            <div 
                                class="text-sm text-gray-500 max-w-[200px] line-clamp-2 leading-relaxed" 
                                :title="item.description"
                            >
                                {{ item.description }}
                            </div>
                        </template>

                        <template #cell-assigned_trainees="{ item }">
                            <div class="flex flex-wrap gap-1">
                                <template v-if="item.assigned_trainees.length">
                                    <span v-for="trainee in item.assigned_trainees" :key="trainee.id"
                                        class="px-2 py-0.5 bg-indigo-50 text-indigo-600 border border-indigo-100 rounded-full text-[10px] font-semibold uppercase">
                                        {{ trainee.name }}
                                    </span>
                                </template>
                                <span v-else class="text-xs text-gray-400 italic">Unassigned</span>
                            </div>
                        </template>

                        <template #cell-priority="{ item }">
                            <span :class="getPriorityClass(item.priority)"
                                class="px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider">
                                {{ item.priority ? item.priority : '—' }}
                            </span>
                        </template>

                        <template #cell-deadline="{ item }">
                            <span class="text-xs font-medium text-gray-600">
                                {{ item.deadline ? new Date(item.deadline).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : '—' }}
                            </span>
                        </template>

                        <template #cell-status="{ item }">
                            <span :class="getStatusClass(item.status)"
                                class="px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider">
                                {{ item.status.replace('_', ' ') }}
                            </span>
                        </template>

                        <template #actions="{ item }">
                            <div class="flex gap-2">
                                <button
                                    @click="router.visit(route('task.edit', item.id))"
                                    :disabled="!$page.props.auth.can.includes('Allow supervisor update task')"
                                    class="p-2 text-gray-600 hover:text-blue-600 transition disabled:opacity-30"
                                >
                                   Edit
                                </button>
                                <button
                                    @click="deletetask(item.id)"
                                    :disabled="!$page.props.auth.can.includes('Allow supervisor delete task')"
                                    class="p-2 text-gray-600 hover:text-red-600 transition disabled:opacity-30"
                                >
                                    Delete
                                </button>
                            </div>
                        </template>

                    </Table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>