<script setup>
import { ref } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import Table from '@/Components/Table.vue'

const props = defineProps({
    trainees: Array
})

const columns = [
    { key: 'full_name',  label: 'Full Name'   },
    { key: 'phone',      label: 'Phone'       },
    { key: 'school',     label: 'School'      },
    { key: 'course',     label: 'Course'      },
    { key: 'supervisor', label: 'Supervisor'  },
    { key: 'department', label: 'Department'  },
    { key: 'status',     label: 'Status'      },
]

const getStatusClass = (status) => {
    switch(status) {
        case 'active': return 'bg-green-100 text-green-800';
        case 'pending': return 'bg-yellow-100 text-yellow-800';
        case 'rejected': return 'bg-red-100 text-red-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}
</script>

<template>
    <Head title="Trainees Management" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">Trainees Management</h2>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <Table 
                        :columns="columns" 
                        :items="props.trainees" 
                        :show-search="true"
                    >
                        <template #cell-supervisor="{ item }">
                            <span class="text-sm text-gray-700">{{ item.supervisor ?? '—' }}</span>
                        </template>

                        <template #cell-status="{ item }">
                            <span :class="getStatusClass(item.status)" class="px-2 py-1 rounded-full text-xs font-medium capitalize">
                                {{ item.status }}
                            </span>
                        </template>

                        <template #actions="{ item }">
                            <div class="flex gap-3 justify-center">
                                <Link :href="route('admin.trainees.show', item.id)" class="text-blue-600 hover:underline text-xs font-bold">
                                    View
                                </Link>
                            </div>
                        </template>
                    </Table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
