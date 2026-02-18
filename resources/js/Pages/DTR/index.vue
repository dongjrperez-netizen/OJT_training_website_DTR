<script setup>
import { ref } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import Table from '@/Components/Table.vue'

// ✅ SAMPLE DATA (Simulating props from backend)
const dtrLogs = ref([
    { id: 1, student_id: 101, student_name: 'Juan Dela Cruz', date: '2026-02-10', time_in: '08:00', time_out: '17:00', status: 'On Time', remarks: 'Good' },
    { id: 2, student_id: 102, student_name: 'Maria Santos', date: '2026-02-10', time_in: '08:30', time_out: '17:00', status: 'Late', remarks: 'Traffic' },
    { id: 3, student_id: 103, student_name: 'Pedro Reyes', date: '2026-02-11', time_in: '07:50', time_out: '18:00', status: 'Overtime', remarks: '' },
])

const students = ref([
    { id: 101, name: 'Juan Dela Cruz' },
    { id: 102, name: 'Maria Santos' },
    { id: 103, name: 'Pedro Reyes' },
    { id: 104, name: 'Ana Lopez' },
])

const columns = [
    { key: 'student_name', label: 'Intern Name' },
    { key: 'date', label: 'Date' },
    { key: 'time_in', label: 'Time In' },
    { key: 'time_out', label: 'Time Out' },
    { key: 'status', label: 'Status' },
]

const showModal = ref(false)
const isEdit = ref(false)
const currentId = ref(null)

const form = useForm({
    student_id: null,
    date: new Date().toISOString().substr(0, 10),
    time_in: '',
    time_out: '',
    remarks: ''
})

// --- Simulated Logic Functions ---

const openAdd = () => {
    isEdit.value = false
    form.reset()
    showModal.value = true
}

const openEdit = (item) => {
    isEdit.value = true
    currentId.value = item.id
    form.student_id = item.student_id
    form.date = item.date
    form.time_in = item.time_in
    form.time_out = item.time_out
    form.remarks = item.remarks || ''
    showModal.value = true
}

const closeModal = () => {
    showModal.value = false
    isEdit.value = false
    currentId.value = null
    form.reset()
    form.clearErrors()
}

const submit = () => {
    // 🧪 SIMULATING BACKEND SUCCESS
    if (isEdit.value) {
        // Find and update the local ref
        const index = dtrLogs.value.findIndex(l => l.id === currentId.value)
        const student = students.value.find(s => s.id === form.student_id)
        dtrLogs.value[index] = { 
            ...dtrLogs.value[index], 
            ...form.data(), 
            student_name: student?.name || 'Unknown' 
        }
    } else {
        // Add to local ref
        const student = students.value.find(s => s.id === form.student_id)
        dtrLogs.value.push({
            id: Date.now(),
            student_name: student?.name || 'Unknown',
            status: 'Pending', // Default for new
            ...form.data()
        })
    }
    closeModal()
}

const deleteLog = (id) => {
    if (confirm('Are you sure you want to delete this log?')) {
        // 🧪 SIMULATING DELETE
        dtrLogs.value = dtrLogs.value.filter(l => l.id !== id)
    }
}

const getStatusClass = (status) => {
    const classes = {
        'On Time': 'bg-green-100 text-green-800',
        'Late': 'bg-red-100 text-red-800',
        'Overtime': 'bg-purple-100 text-purple-800',
        'Pending': 'bg-yellow-100 text-yellow-800',
    }
    return classes[status] || 'bg-gray-100 text-gray-800'
}
</script>

<template>
    <Head title="DTR Logs" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">
                Daily Time Record (DTR) Logs
            </h2>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <Table 
                        :columns="columns" 
                        :items="dtrLogs" 
                        :show-search="true"
                    >
                        <template #headerAction>
                            <button 
                                @click="openAdd"
                                class="px-4 py-2 bg-blue-600 text-white text-xs rounded-lg hover:bg-blue-700"
                            >
                                Add Log
                            </button>
                        </template>

                        <template #cell-status="{ item }">
                            <span 
                                :class="getStatusClass(item.status)"
                                class="px-2 py-1 rounded-full text-xs font-medium"
                            >
                                {{ item.status }}
                            </span>
                        </template>

                        <template #actions="{ item }">
                            <div class="flex gap-2 justify-center">
                                <button 
                                    @click="openEdit(item)"
                                    class="px-3 py-1 bg-green-500 text-white text-xs rounded hover:bg-green-600"
                                >
                                    Edit
                                </button>
                                <button 
                                    @click="deleteLog(item.id)"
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

        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 px-4">
            <div class="bg-white w-full max-w-md p-6 rounded-xl shadow-lg">
                <h3 class="text-lg font-semibold mb-4 text-gray-800">
                    {{ isEdit ? 'Edit DTR Log' : 'New DTR Entry' }}
                </h3>

                <form @submit.prevent="submit">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Intern Name</label>
                        <select v-model="form.student_id" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
                            <option :value="null">Select Intern</option>
                            <option v-for="student in students" :key="student.id" :value="student.id">
                                {{ student.name }}
                            </option>
                        </select>
                        <div v-if="form.errors.student_id" class="text-red-500 text-xs mt-1">{{ form.errors.student_id }}</div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Date</label>
                        <input v-model="form.date" type="date" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm" />
                        <div v-if="form.errors.date" class="text-red-500 text-xs mt-1">{{ form.errors.date }}</div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Time In</label>
                            <input v-model="form.time_in" type="time" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Time Out</label>
                            <input v-model="form.time_out" type="time" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm" />
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700">Remarks</label>
                        <textarea v-model="form.remarks" rows="2" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"></textarea>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="closeModal" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200">
                            Cancel
                        </button>
                        <button 
                            type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 shadow-md"
                        >
                            {{ isEdit ? 'Update Log' : 'Save Log' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>