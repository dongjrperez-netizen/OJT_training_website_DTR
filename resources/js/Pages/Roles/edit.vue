<script setup>
import { computed } from 'vue'; // Import computed
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    role: Object,
    privileges: Array,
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
    role_name: props.role.name,
    description: props.role.description,
    privileges: props.role.privileges.map(p => p.id),
});

const submit = () => {
    form.put(route('roles.update', props.role.id));
};

const togglePrivilege = (id) => {
    const index = form.privileges.indexOf(id);
    if (index > -1) {
        form.privileges.splice(index, 1);
    } else {
        form.privileges.push(id);
    }
};
</script>

<template>
    <Head :title="`Edit Role: ${role.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">Edit Role: {{ role.name }}</h2>
        </template>

        <div class="py-6">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <form @submit.prevent="submit" class="space-y-6">
                        
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Role Name</label>
                                <input 
                                    v-model="form.role_name"
                                    type="text"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    required
                                />
                                <div v-if="form.errors.role_name" class="text-red-500 text-xs mt-1">{{ form.errors.role_name }}</div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                <textarea 
                                    v-model="form.description"
                                    rows="2"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                ></textarea>
                                <div v-if="form.errors.description" class="text-red-500 text-xs mt-1">{{ form.errors.description }}</div>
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
                                    <h3 class="text-xs font-bold text-blue-600 mb-3 border-b border-blue-100 pb-1 w-fit pr-4">
                                        {{ groupName }} ACTIONS
                                    </h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                        <label 
                                            v-for="privilege in items" 
                                            :key="privilege.id"
                                            class="flex items-center space-x-3 p-3 bg-white border border-gray-200 rounded-lg hover:border-blue-300 hover:shadow-sm transition cursor-pointer group"
                                        >
                                            <input
                                                type="checkbox"
                                                :id="'priv-' + privilege.id"
                                                :value="privilege.id"
                                                :checked="form.privileges.includes(privilege.id)"
                                                @change="togglePrivilege(privilege.id)"
                                                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                            />
                                            <span class="text-sm text-gray-700 group-hover:text-black transition">
                                                {{ privilege.name }}
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div v-if="form.errors.privileges" class="text-red-500 text-xs mt-4">{{ form.errors.privileges }}</div>
                            
                            <div class="mt-4 inline-block px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">
                                {{ form.privileges.length }} Privilege(s) Selected
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 border-t pt-6">
                            <Link 
                                :href="route('roles.index')" 
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition shadow-sm"
                            >
                                Cancel
                            </Link>

                            <button 
                                type="submit" 
                                :disabled="form.processing"
                                class="px-6 py-2 bg-blue-600 text-white font-bold text-sm uppercase tracking-widest rounded-lg hover:bg-blue-700 transition shadow-sm disabled:opacity-50"
                            >
                                {{ form.processing ? 'Updating...' : 'Update Role' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>