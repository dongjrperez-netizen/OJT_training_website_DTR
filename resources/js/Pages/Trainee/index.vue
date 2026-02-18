<script setup>
import { ref } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import Table from '@/Components/Table.vue'

const props = defineProps({
    projects: Array,
    users: Array,
})

const columns = [
    { key: 'projectname', label: 'Project Name' },
    { key: 'projectdescription', label: 'Description' },
    { key: 'assign_to_user', label: 'Assigned To' },
    { key: 'status', label: 'Status' },
]

const showModal = ref(false)
const isEdit = ref(false)
const currentId = ref(null)

const form = useForm({
    projectname: '',
    projectdescription: '',
    assign_to_user: null,
    status: 'pending'
})

const openAdd = () => {
    isEdit.value = false
    form.reset()
    form.status = 'pending'
    showModal.value = true
}

const openEdit = (item) => {
    isEdit.value = true
    currentId.value = item.id
    form.projectname = item.projectname
    form.projectdescription = item.projectdescription
    form.assign_to_user = item.assign_to_user
    form.status = item.status
    showModal.value = true
}

const submit = () => {
    if (isEdit.value) {
        form.put(`/projects/${currentId.value}`, {
            onSuccess: () => {
                closeModal()
            }
        })
    } else {
        form.post('/projects', {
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

const deleteProject = (id) => {
    if (confirm('Are you sure you want to delete this project?')) {
        form.delete(`/projects/${id}`)
    }
}

const getStatusClass = (status) => {
    const classes = {
        pending: 'bg-yellow-100 text-yellow-800',
        in_progress: 'bg-blue-100 text-blue-800',
        completed: 'bg-green-100 text-green-800',
    }
    return classes[status] || 'bg-gray-100 text-gray-800'
}

const getUserName = (userId) => {
    if (!userId) return 'Unassigned'
    const user = props.users.find(u => u.id === userId)
    return user ? user.name : 'Unassigned'
}
</script>

<template>
    <Head title="Projects" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">
                Project Management
            </h2>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <Table 
                        :columns="columns" 
                        :items="projects" 
                        :show-search="true"
                    >
                        <template #headerAction>
                            <button 
                                v-if="$page.props.auth.can.includes('add project')"
                                @click="openAdd"
                                class="px-4 py-2 bg-blue-600 text-white text-xs rounded-lg hover:bg-blue-700"
                            >
                                Add Project
                            </button>
                        </template>

                        <template #cell-assign_to_user="{ item }">
                            <span class="text-sm text-gray-700">
                                {{ getUserName(item.assign_to_user) }}
                            </span>
                        </template>

                        <template #cell-status="{ item }">
                            <span 
                                :class="getStatusClass(item.status)"
                                class="px-2 py-1 rounded-full text-xs font-medium"
                            >
                                {{ item.status.replace('_', ' ').toUpperCase() }}
                            </span>
                        </template>

                        <template #actions="{ item }">
                            <div class="flex gap-2 justify-center">
                                <button 
                                    v-if="$page.props.auth.can.includes('edit project')"
                                    @click="openEdit(item)"
                                    class="px-3 py-1 bg-green-500 text-white text-xs rounded hover:bg-green-600"
                                >
                                    Edit
                                </button>

                                <button 
                                    v-if="$page.props.auth.can.includes('delete project')"
                                    @click="deleteProject(item.id)"
                                    class="px-3 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600"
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
                    {{ isEdit ? 'Edit Project' : 'Add Project' }}
                </h3>

                <form @submit.prevent="submit">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Project Name
                        </label>
                        <input
                            v-model="form.projectname"
                            type="text"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                        />
                        <div v-if="form.errors.projectname" class="text-red-500 text-sm">
                            {{ form.errors.projectname }}
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Description
                        </label>
                        <textarea
                            v-model="form.projectdescription"
                            rows="3"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                        ></textarea>
                        <div v-if="form.errors.projectdescription" class="text-red-500 text-sm">
                            {{ form.errors.projectdescription }}
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Assign To
                        </label>
                        <select
                            v-model="form.assign_to_user"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                        >
                            <option :value="null">Unassigned</option>
                            <option v-for="user in users" :key="user.id" :value="user.id">
                                {{ user.name }}
                            </option>
                        </select>
                        <div v-if="form.errors.assign_to_user" class="text-red-500 text-sm">
                            {{ form.errors.assign_to_user }}
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Status
                        </label>
                        <select
                            v-model="form.status"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                        >
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                        <div v-if="form.errors.status" class="text-red-500 text-sm">
                            {{ form.errors.status }}
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button 
                            type="button"
                            @click="closeModal"
                            class="px-4 py-2 bg-gray-300 rounded-lg"
                        >
                            Cancel
                        </button>

                        <button 
                            type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg"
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