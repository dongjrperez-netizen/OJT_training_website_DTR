<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'
import Table from '@/Components/Table.vue'

const props = defineProps({
    task: Array,
})

const columns = [
    { key: 'task',           label: 'Task' },
    { key: 'description',    label: 'Description' },
    { key: 'assign_by_user', label: 'Assigned By' },
    { key: 'status',         label: 'Status' },
]

const getStatusClass = (status) => {
    const classes = {
        pending:     'bg-yellow-100 text-yellow-800',
        in_progress: 'bg-blue-100 text-blue-800',
        completed:   'bg-green-100 text-green-800',
    }
    return classes[status] || 'bg-gray-100 text-gray-800'
}
</script>

<template>
    <Head title="My Tasks" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">My Tasks</h2>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <Table 
                        :columns="columns" 
                        :items="task" 
                        :show-search="true"
                    >
                        <template #cell-assign_by_user="{ item }">
                            <span class="text-sm text-gray-700">{{ item.assign_by_user }}</span>
                        </template>

                        <template #cell-status="{ item }">
                            <span 
                                :class="getStatusClass(item.status)"
                                class="px-2 py-1 rounded-full text-xs font-medium"
                            >
                                {{ item.status.replace('_', ' ').toUpperCase() }}
                            </span>
                        </template>
                    </Table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>