<!-- index -->

<script setup>
import { ref } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3' 
import Table from '@/Components/Table.vue'

const props = defineProps({
    trainees: Array
})

const columns = [
    { key: 'full_name', label: 'Full Name' },
    { key: 'email', label: 'Email' },
    { key: 'school', label: 'School' },
    { key: 'course', label: 'Course' },
    { key: 'status', label: 'Status' },
]

const deleteTrainee = (id) => {
    if (confirm('Are you sure you want to delete this trainee?')) {
        router.delete(route('trainees.destroy', id))
    }
}

const getStatusClass = (status) => {
    switch(status) {
        case 'active': return 'bg-green-100 text-green-800';
        case 'pending': return 'bg-yellow-100 text-yellow-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}
</script>

<template>
    <Head title="OJT Trainees" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">My Department Trainees</h2>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <Table 
                        :columns="columns" 
                        :items="props.trainees" 
                        :show-search="true"
                    >
                        <template #cell-status="{ item }">
                            <div class="flex items-center gap-2">
                                <span :class="getStatusClass(item.status)" class="px-2 py-1 rounded-full text-xs font-medium capitalize">
                                    {{ item.status }}
                                </span>
                                <span v-if="item.supervisor" class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                    Assigned
                                </span>
                                <span v-else class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                    Unassigned
                                </span>
                            </div>
                        </template>

                        <template #actions="{ item }">
                            <div class="flex gap-3">
                                <Link :href="route('trainee.show', item.id)" class="text-blue-600 hover:underline text-xs font-bold">
                                    View
                                </Link>
                                <button @click="deleteTrainee(item.id)" class="text-red-600 hover:underline text-xs font-bold">Delete</button>
                            </div>
                        </template>
                    </Table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>