<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3'; 
import Table from '@/Components/Table.vue'; 

// Define props to receive data from the Controller
const props = defineProps({
    roles: Array
});

// Keys must match the database column names from your Role model
const columns = [
    { key: 'name', label: 'Position' },
    { key: 'description', label: 'Description' },
];

// Handle the delete action
const deleteRole = (id) => {
    if (confirm('Are you sure you want to delete this role?')) {
        router.delete(route('roles.destroy', id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Roles Management" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">Roles Management</h2>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <Table 
                        :columns="columns" 
                        :items="roles" 
                        :show-search="true"
                    >
                        <!-- <template #headerAction>
                            <Link 
                                v-if="$page.props.auth.can.includes('Add Role')"
                                :href="route('roles.create')"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-xs font-bold uppercase tracking-widest rounded-lg hover:bg-blue-700 transition shadow-sm"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Add Role
                            </Link>
                        </template> -->

                        <template #actions="{ item }">
                            <div class="flex gap-2 justify-center">
                                <Link 
                                    v-if="$page.props.auth.can.includes('Update Role')"
                                    :href="route('roles.edit', item.id)" 
                                    class="px-3 py-1 bg-green-500 text-white text-xs rounded hover:bg-green-600 transition"
                                >
                                    Edit
                                </Link>
                                
                                <button 
                                    v-if="$page.props.auth.can.includes('Delete Role')"
                                    @click="deleteRole(item.id)" 
                                    class="px-3 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600 transition"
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