<script setup>
import { ref } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import Table from '@/Components/Table.vue'

const props = defineProps({
    task: Array,
    trainees: Array,
})


const columns = [
    { key: 'task', label: 'Task' },
    { key: 'description', label: 'Description' },
    { key: 'assign_to_user', label: 'Assigned To' },
    { key: 'priority', label: 'priority' },
    { key: 'deadline', label: 'Deadline' },
    { key: 'status', label: 'Status' },
]

const showModal = ref(false)
const isEdit = ref(false)
const currentId = ref(null)

const form = useForm({
    task: '',
    description: '',
    assign_to_user: null,
    status: 'pending',
    priority: '',
    deadline: ''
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
    form.task = item.task
    form.description = item.description
    form.assign_to_user = item.assign_to_user
    form.priority = item.priority
    form.deadline = item.deadline
    form.status = item.status
    showModal.value = true
}

const submit = () => {
    if (isEdit.value) {
        form.put(route('task.update', currentId.value), {
            onSuccess: () => closeModal()
        })
    } else {
        form.post(route('task.store'), {
            onSuccess: () => closeModal()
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

const deletetask = (id) => {
    if (confirm('Are you sure you want to delete this task?')) {
       form.delete(route('task.destroy', id))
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

const getUserName = (traineeId) => {
    if (traineeId === null || traineeId === undefined) {
        return 'Not Assigned';
    }

    const trainee = props.trainees.find(t => String(t.id) === String(traineeId));
    return trainee ? trainee.name : 'Not Assigned';
}


</script>

<template>
    <Head title="Task" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">
                Task Management
            </h2>
        </template>
        <template #cell-priority="{ item }">
            <span
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="{
                    'bg-gray-100 text-gray-600':   item.priority === 'low',
                    'bg-blue-100 text-blue-700':   item.priority === 'medium',
                    'bg-orange-100 text-orange-700': item.priority === 'high',
                }"
            >
                {{ item.priority ? item.priority.toUpperCase() : '—' }}
            </span>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <Table 
                        :columns="columns" 
                        :items="task" 
                        :show-search="true"
                    >
                        <template #headerAction>
                            <button 
                                v-if="$page.props.auth.can.includes('add task')"
                                @click="openAdd"
                                class="px-4 py-2 bg-blue-600 text-white text-xs rounded-lg hover:bg-blue-700"
                            >
                                Add Task
                            </button>
                        </template>

                        <template #cell-assign_to_user="{ item }">
                            <span class="text-sm text-gray-700">
                                {{ getUserName(item.assign_to_user) || 'Not Assigned' }}
                            </span>

                        </template>
                        <template #cell-deadline="{ item }">
                            <span class="text-sm text-gray-700">
                                {{ item.deadline ? new Date(item.deadline).toLocaleDateString() : '—' }}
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
                                    @click="openEdit(item)"
                                    :disabled="!$page.props.auth.can.includes('edit task')"
                                    class="px-3 py-1 text-white text-xs rounded"
                                    :class="$page.props.auth.can.includes('edit task') 
                                        ? 'bg-green-500 hover:bg-green-600' 
                                        : 'bg-gray-300 cursor-not-allowed'"
                                >
                                    Edit
                                </button>

                                <button 
                                    @click="deletetask(item.id)"
                                    :disabled="!$page.props.auth.can.includes('delete task')"
                                    class="px-3 py-1 text-white text-xs rounded"
                                    :class="$page.props.auth.can.includes('delete task') 
                                        ? 'bg-red-500 hover:bg-red-600' 
                                        : 'bg-gray-300 cursor-not-allowed'"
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
                    {{ isEdit ? 'Edit Task' : 'Add Task' }}
                </h3>

                <form @submit.prevent="submit">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Task Name
                        </label>
                        <input
                            v-model="form.task"
                            type="text"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                        />
                        <div v-if="form.errors.task" class="text-red-500 text-sm">
                            {{ form.errors.task }}
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Description
                        </label>
                        <textarea
                            v-model="form.description"
                            rows="3"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                        ></textarea>
                        <div v-if="form.errors.description" class="text-red-500 text-sm">
                            {{ form.errors.description }}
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
                            <option v-for="trainee in trainees" :key="trainee.id" :value="trainee.id">
                                {{ trainee.name }}
                            </option>

                        </select>
                        <div v-if="form.errors.assign_to_user" class="text-red-500 text-sm">
                            {{ form.errors.assign_to_user }}
                        </div>
                        
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Deadline
                        </label>
                        <input
                            v-model="form.deadline"
                            type="date"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                        />
                        <div v-if="form.errors.deadline" class="text-red-500 text-sm">
                            {{ form.errors.deadline }}
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Priority
                        </label>
                        <select
                            v-model="form.priority"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                        >
                            <option value="">Select Priority</option>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                        <div v-if="form.errors.priority" class="text-red-500 text-sm">
                            {{ form.errors.priority }}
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