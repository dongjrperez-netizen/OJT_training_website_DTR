<script setup>
import { computed } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
    role:       Object,
    privileges: Array,
})

// Group by role first, then by actions within each role
const groupedByRole = computed(() => {
    if (!props.privileges) return {}

    return props.privileges.reduce((roles, privilege) => {
        const role   = (privilege.role    ?? 'other').toLowerCase()
        const action = (privilege.actions ?? 'general').toLowerCase()

        if (!roles[role])         roles[role] = {}
        if (!roles[role][action]) roles[role][action] = []

        roles[role][action].push(privilege)
        return roles
    }, {})
})

const roleColors = {
    admin:      { tab: 'bg-indigo-600 text-white', badge: 'bg-indigo-100 text-indigo-700', border: 'border-indigo-200' },
    supervisor: { tab: 'bg-blue-600 text-white',   badge: 'bg-blue-100 text-blue-700',     border: 'border-blue-200'   },
    trainee:    { tab: 'bg-green-600 text-white',  badge: 'bg-green-100 text-green-700',   border: 'border-green-200'  },
}

const getColor = (role) => roleColors[role] ?? {
    tab:    'bg-gray-600 text-white',
    badge:  'bg-gray-100 text-gray-700',
    border: 'border-gray-200',
}

const form = useForm({
    role_name:   props.role.name,
    description: props.role.description,
    privileges:  props.role.privileges.map(p => p.id),
})

const submit = () => {
    form.put(route('roles.update', props.role.id))
}

const togglePrivilege = (id) => {
    const index = form.privileges.indexOf(id)
    if (index > -1) {
        form.privileges.splice(index, 1)
    } else {
        form.privileges.push(id)
    }
}
</script>

<template>
    <Head :title="`Edit Role: ${role.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">
                Edit Role: {{ role.name }}
            </h2>
        </template>

        <div class="py-6">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <form @submit.prevent="submit" class="space-y-6">

                        <!-- Role Name + Description -->
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-black mb-1">
                                    Role Name <span class="text-red-500">*</span>
                                </label>
                                <input v-model="form.role_name" type="text"
                                    class="w-full border-gray-300 rounded-lg shadow-sm"
                                    placeholder="Enter role name" required />
                                <div v-if="form.errors.role_name" class="text-red-500 text-xs mt-1">
                                    {{ form.errors.role_name }}
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-black mb-1">Description</label>
                                <textarea v-model="form.description" rows="2"
                                    class="w-full border-gray-300 rounded-lg shadow-sm"
                                    placeholder="Enter role description"></textarea>
                                <div v-if="form.errors.description" class="text-red-500 text-xs mt-1">
                                    {{ form.errors.description }}
                                </div>
                            </div>
                        </div>

                        <hr class="border-gray-100" />

                        <!-- Privileges -->
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <label class="block text-sm font-bold text-gray-700 uppercase tracking-wider">
                                    Assign Privileges <span class="text-red-500">*</span>
                                </label>
                                <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-xs font-bold rounded-full">
                                    {{ form.privileges.length }} Selected
                                </span>
                            </div>

                            <div v-if="!privileges || privileges.length === 0"
                                class="p-4 bg-yellow-50 text-yellow-800 rounded-lg text-sm">
                                No privileges found. Please add privileges first.
                            </div>

                            <!-- Grouped by Role → then by Action -->
                            <div v-else class="space-y-6">
                                <div v-for="(actions, role) in groupedByRole" :key="role"
                                    class="border rounded-xl overflow-hidden"
                                    :class="getColor(role).border">

                                    <!-- Role Header -->
                                    <div class="px-4 py-3 flex items-center justify-between"
                                        :class="getColor(role).tab">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                            </svg>
                                            <span class="font-black text-sm uppercase tracking-widest">
                                                {{ role }} Role
                                            </span>
                                        </div>

                                        <!-- Select All / Deselect All for this role -->
                                        <button type="button"
                                            @click="() => {
                                                const allIds = Object.values(actions).flat().map(p => p.id)
                                                const allSelected = allIds.every(id => form.privileges.includes(id))
                                                if (allSelected) {
                                                    form.privileges = form.privileges.filter(id => !allIds.includes(id))
                                                } else {
                                                    form.privileges = [...new Set([...form.privileges, ...allIds])]
                                                }
                                            }"
                                            class="text-xs font-bold opacity-80 hover:opacity-100 underline">
                                            {{
                                                Object.values(actions).flat().every(p => form.privileges.includes(p.id))
                                                    ? 'Deselect All'
                                                    : 'Select All'
                                            }}
                                        </button>
                                    </div>

                                    <!-- Actions within this role -->
                                    <div class="p-4 space-y-4 bg-gray-50/30">
                                        <div v-for="(items, action) in actions" :key="action">

                                            <!-- Action label -->
                                            <div class="flex items-center gap-2 mb-2">
                                                <span class="text-[10px] font-black uppercase tracking-widest px-2 py-0.5 rounded-full"
                                                    :class="getColor(role).badge">
                                                    {{ action }}
                                                </span>
                                                <div class="flex-1 h-px bg-gray-200"></div>
                                            </div>

                                            <!-- Privilege checkboxes -->
                                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2">
                                                <label v-for="privilege in items" :key="privilege.id"
                                                    class="flex items-center gap-3 p-3 bg-white border border-gray-200 rounded-lg hover:border-indigo-300 hover:shadow-sm transition cursor-pointer group">
                                                    <input type="checkbox"
                                                        :value="privilege.id"
                                                        :checked="form.privileges.includes(privilege.id)"
                                                        @change="togglePrivilege(privilege.id)"
                                                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                                                    <span class="text-sm text-gray-700 group-hover:text-black transition">
                                                        {{ privilege.name }}
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div v-if="form.errors.privileges" class="text-red-500 text-sm mt-2">
                                {{ form.errors.privileges }}
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="flex items-center justify-end gap-3 border-t pt-6">
                            <Link :href="route('roles.index')"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition shadow-sm">
                                Cancel
                            </Link>
                            <button type="submit" :disabled="form.processing"
                                class="px-6 py-2 bg-indigo-600 text-white font-bold text-sm uppercase tracking-widest rounded-lg hover:bg-indigo-700 transition shadow-sm disabled:opacity-50">
                                {{ form.processing ? 'Updating...' : 'Update Role' }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>