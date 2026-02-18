<script setup>
import { ref } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import Table from '@/Components/Table.vue'

const props = defineProps({
    employees: Array,
    roles: Array,
    departments: Array,
})

const columns = [
    { key: 'name', label: 'Name' },
    { key: 'email', label: 'Email' },
    { key: 'role', label: 'Role' },
    { key: 'department', label: 'Department' },
    
]

const showModal = ref(false)
const isEdit = ref(false)
const currentId = ref(null)

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role_id: null,
    dept_id: null,
})

const openAdd = () => {
    isEdit.value = false
    form.reset()
    form.role_id = null
    showModal.value = true
}

const openEdit = (item) => {
    isEdit.value = true
    currentId.value = item.id
    form.name = item.name
    form.email = item.email
    form.role_id = item.role_id
    form.dept_id = item.dept_id 
    form.password = ''
    form.password_confirmation = ''
    showModal.value = true
}

const submit = () => {
    if (isEdit.value) {
        form.put(`/employees/${currentId.value}`, {
            onSuccess: () => {
                closeModal()
            }
        })
    } else {
        form.post('/employees', {
            onSuccess: () => {
                closeModal()
            }
        })
    }
}

const closeModal = () => {
    showModal.value = false
    isEdit.value = false
    currentId.value = null
    form.reset()
    form.clearErrors()
}

const deleteEmployee = (id) => {
    if (confirm('Are you sure you want to delete this employee?')) {
        form.delete(`/employees/${id}`)
    }
}

const getRoleClass = (role) => {
    const classes = {
        'Admin': 'bg-red-100 text-red-800',
        'Manager': 'bg-blue-100 text-blue-800',
        'Employee': 'bg-green-100 text-green-800',
        'Developer': 'bg-purple-100 text-purple-800',
        'Designer': 'bg-pink-100 text-pink-800',
    }
    return classes[role] || 'bg-gray-100 text-gray-800'
}
</script>

<template>
    <Head title="Employee" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">Supervisor Management</h2>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <Table 
                        :columns="columns" 
                        :items="employees" 
                        :show-search="true"
                    >
                        <template #headerAction>
                            <button
                                v-if="$page.props.auth.can.includes('add supervisor')"
                                @click="openAdd"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-xs font-bold uppercase tracking-widest rounded-lg hover:bg-blue-700 transition shadow-sm"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Add Supervisor
                            </button>
                        </template>

                        <template #cell-role="{ item }">
                            <span 
                                v-if="item.role"
                                :class="getRoleClass(item.role)"
                                class="px-2 py-1 rounded-full text-xs font-medium"
                            >
                                {{ item.role }}
                            </span>
                            <span v-else class="text-gray-400 text-sm italic">
                                No role assigned
                            </span>
                        </template>
                        <template #cell-department="{ item }">
                            <span 
                                v-if="item.department"
                                class="px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"
                            >
                                {{ item.department }}
                            </span>
                            <span v-else class="text-gray-400 text-sm italic">
                                No department
                            </span>
                        </template>

                        <template #actions="{ item }">
                            <div class="flex gap-2 justify-center">
                                <button 
                                    v-if="$page.props.auth.can.includes('edit supervisor')"
                                    @click="openEdit(item)"
                                    class="px-3 py-1 bg-green-500 text-white text-xs rounded hover:bg-green-600 transition"
                                >
                                    Edit
                                </button>

                                <button 
                                    v-if="$page.props.auth.can.includes('delete supervisor')"
                                    @click="deleteEmployee(item.id)"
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

        <!-- MODAL -->
        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
            <div class="bg-white w-full max-w-md p-6 rounded-xl shadow-lg">

                <h3 class="text-lg font-semibold mb-4">
                    {{ isEdit ? 'Edit Employee' : 'Add Supervisor' }}
                </h3>

                <form @submit.prevent="submit">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Name
                        </label>
                        <input
                            v-model="form.name"
                            type="text"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                            required
                        />
                        <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">
                            {{ form.errors.name }}
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Email
                        </label>
                        <input
                            v-model="form.email"
                            type="email"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                            required
                        />
                        <div v-if="form.errors.email" class="text-red-500 text-sm mt-1">
                            {{ form.errors.email }}
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Role
                        </label>
                        <select
                            v-model="form.role_id"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                            required
                        >
                            <option :value="null" disabled>Select a role</option>
                            <option v-for="role in roles" :key="role.id" :value="role.id">
                                {{ role.name }}
                            </option>
                        </select>
                        <div v-if="form.errors.role_id" class="text-red-500 text-sm mt-1">
                            {{ form.errors.role_id }}
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Department
                        </label>
                        <select
                            v-model="form.dept_id"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                        >
                            <option :value="null">None</option>
                            <option v-for="dept in departments" :key="dept.id" :value="dept.id">
                                {{ dept.name }}
                            </option>
                        </select>
                        <div v-if="form.errors.dept_id" class="text-red-500 text-sm mt-1">
                            {{ form.errors.dept_id }}
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Password {{ isEdit ? '(leave blank to keep current)' : '' }}
                        </label>
                        <input
                            v-model="form.password"
                            type="password"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                            :required="!isEdit"
                        />
                        <div v-if="form.errors.password" class="text-red-500 text-sm mt-1">
                            {{ form.errors.password }}
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Confirm Password
                        </label>
                        <input
                            v-model="form.password_confirmation"
                            type="password"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                            :required="!isEdit && form.password"
                        />
                        <div v-if="form.errors.password_confirmation" class="text-red-500 text-sm mt-1">
                            {{ form.errors.password_confirmation }}
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button 
                            type="button"
                            @click="closeModal"
                            class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition"
                        >
                            Cancel
                        </button>

                        <button 
                            type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
                            :disabled="form.processing"
                        >
                            {{ isEdit ? 'Update' : 'Save' }}
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </AuthenticatedLayout>
</template>