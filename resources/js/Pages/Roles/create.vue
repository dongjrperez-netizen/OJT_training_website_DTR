<script setup>
import { computed } from 'vue'; // Import computed
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    privileges: Array
});

// Group privileges by their action type (the first word)
const groupedPrivileges = computed(() => {
    if (!props.privileges) return {};
    
    return props.privileges.reduce((groups, privilege) => {
        // Extract the first word (e.g., "view", "edit") as the group name
        const groupName = privilege.name.split(' ')[0].toUpperCase();
        if (!groups[groupName]) {
            groups[groupName] = [];
        }
        groups[groupName].push(privilege);
        return groups;
    }, {});
});

const form = useForm({
    role_name: '',
    description: '',
    privileges: []
});

const submit = () => {
    form.post(route('roles.store'), {
        onSuccess: () => {
            form.reset();
        }
    });
};
</script>

<template>
    <Head title="Create Role" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">
                Roles Management / Add Role
            </h2>
        </template>

        <div class="py-6">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <form @submit.prevent="submit" class="space-y-6">

                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-black mb-1">Role Name <span class="text-red-500">*</span></label>
                                <input v-model="form.role_name" type="text" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter role name" required />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-black mb-1">Description</label>
                                <textarea v-model="form.description" rows="2" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter role description"></textarea>
                            </div>
                        </div>

                        <hr class="border-gray-100" />

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-4 uppercase tracking-wider">
                                Assign Privileges <span class="text-red-500">*</span>
                            </label>

                            <div v-if="!privileges || privileges.length === 0" class="p-4 bg-yellow-50 text-yellow-800 rounded-lg">
                                No privileges found.
                            </div>

                            <div v-else class="space-y-8">
                                <div v-for="(items, groupName) in groupedPrivileges" :key="groupName" class="border border-gray-100 rounded-xl p-4 bg-gray-50/50">
                                    <h3 class="text-xs font-bold text-indigo-600 mb-3 border-b border-indigo-100 pb-1 w-fit pr-4">
                                        {{ groupName }} ACTIONS
                                    </h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                        <label 
                                            v-for="privilege in items" 
                                            :key="privilege.id"
                                            class="flex items-center space-x-3 p-3 bg-white border border-gray-200 rounded-lg hover:border-indigo-300 hover:shadow-sm transition cursor-pointer group"
                                        >
                                            <input
                                                type="checkbox"
                                                :value="privilege.id"
                                                v-model="form.privileges"
                                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                            />
                                            <span class="text-sm text-gray-700 group-hover:text-black transition">
                                                {{ privilege.name }}
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div v-if="form.errors.privileges" class="text-red-500 text-sm mt-4">{{ form.errors.privileges }}</div>
                            
                            <div class="mt-4 inline-block px-3 py-1 bg-indigo-100 text-indigo-700 text-xs font-bold rounded-full">
                                {{ form.privileges.length }} Privilege(s) Selected
                            </div>
                        </div>

                        <div class="pt-6 border-t border-gray-100 flex items-center gap-4">
                            <button type="submit" :disabled="form.processing" class="bg-indigo-600 text-white px-8 py-2.5 rounded-lg font-semibold hover:bg-indigo-700 transition disabled:opacity-50">
                                {{ form.processing ? 'Saving...' : 'Save Role' }}
                            </button>
                            <a :href="route('roles.index')" class="text-gray-500 hover:text-gray-800 font-medium">Cancel</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>