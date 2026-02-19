<script setup>
import { ref } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import Table from '@/Components/Table.vue'

const props = defineProps({
    dtrLogs:    Array, 
    trainees:   Array,
    totalHours: Number, 
})

const columns = [
    { key: 'student_name',  label: 'Intern Name' },
    { key: 'date',          label: 'Date' },
    { key: 'morning_in',    label: 'AM In' },
    { key: 'morning_out',   label: 'AM Out' },
    { key: 'afternoon_in',  label: 'PM In' },
    { key: 'afternoon_out', label: 'PM Out' },
    { key: 'hours',         label: 'Hours' },
    { key: 'status',        label: 'Status' },
]

const formatDate = (dateStr) => {
    if (!dateStr) return '—'
    return new Date(dateStr).toLocaleDateString('en-PH', {
        month: 'short', day: 'numeric', year: 'numeric'
    })
}

const formatTime = (timeStr) => {
    if (!timeStr) return '—'
    const [h, m] = timeStr.split(':')
    const date = new Date()
    date.setHours(+h, +m)
    return date.toLocaleTimeString('en-PH', { hour: '2-digit', minute: '2-digit', hour12: true })
}

const getCompletionStatus = (log) => {
    if (log.afternoon_out) return { label: 'Complete', cls: 'bg-green-100 text-green-700' }
    if (log.afternoon_in)  return { label: 'PM In',    cls: 'bg-blue-100 text-blue-700' }
    if (log.morning_out)   return { label: 'Lunch',    cls: 'bg-yellow-100 text-yellow-700' }
    if (log.morning_in)    return { label: 'AM In',    cls: 'bg-indigo-100 text-indigo-700' }
    return { label: 'Absent',  cls: 'bg-gray-100 text-gray-500' }
}

// --- MODAL ---
const showModal  = ref(false)
const isEdit     = ref(false)
const currentId  = ref(null)

const form = useForm({
    trainee_id:    null,
    date:          new Date().toISOString().substr(0, 10),
    morning_in:    '',
    morning_out:   '',
    afternoon_in:  '',
    afternoon_out: '',
})

const openAdd = () => {
    isEdit.value = false
    form.reset()
    form.date = new Date().toISOString().substr(0, 10)
    showModal.value = true
}

const openEdit = (item) => {
    isEdit.value    = true
    currentId.value = item.id
    form.trainee_id    = item.trainee_id
    form.date          = item.date
    form.morning_in    = item.morning_in    ?? ''
    form.morning_out   = item.morning_out   ?? ''
    form.afternoon_in  = item.afternoon_in  ?? ''
    form.afternoon_out = item.afternoon_out ?? ''
    showModal.value = true
}

const closeModal = () => {
    showModal.value = false
    isEdit.value    = false
    currentId.value = null
    form.reset()
    form.clearErrors()
}

const submit = () => {
    if (isEdit.value) {
        form.put(route('dtr.update', currentId.value), {
            onSuccess: () => closeModal()
        })
    } else {
        form.post(route('dtr.store'), {
            onSuccess: () => closeModal()
        })
    }
}

const deleteLog = (id) => {
    if (confirm('Are you sure you want to delete this DTR record?')) {
        form.delete(route('dtr.destroy', id))
    }
}
</script>

<template>
    <Head title="DTR Logs" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">
                Daily Time Record (DTR)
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

                        <template #cell-date="{ item }">
                            <span class="text-sm text-gray-700">{{ formatDate(item.date) }}</span>
                        </template>

                        <template #cell-morning_in="{ item }">
                            <span class="text-sm text-gray-700">{{ formatTime(item.morning_in) }}</span>
                        </template>

                        <template #cell-morning_out="{ item }">
                            <span class="text-sm text-gray-700">{{ formatTime(item.morning_out) }}</span>
                        </template>

                        <template #cell-afternoon_in="{ item }">
                            <span class="text-sm text-gray-700">{{ formatTime(item.afternoon_in) }}</span>
                        </template>

                        <template #cell-afternoon_out="{ item }">
                            <span class="text-sm text-gray-700">{{ formatTime(item.afternoon_out) }}</span>
                        </template>

                        <template #cell-hours="{ item }">
                            <span class="text-sm font-semibold"
                                :class="item.hours ? 'text-green-700' : 'text-gray-400'">
                                {{ item.hours ? item.hours + 'h' : '—' }}
                            </span>
                        </template>

                        <template #cell-status="{ item }">
                            <span :class="getCompletionStatus(item).cls"
                                class="px-2 py-1 rounded-full text-xs font-bold">
                                {{ getCompletionStatus(item).label }}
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

        <!-- MODAL -->
        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 px-4">
            <div class="bg-white w-full max-w-md p-6 rounded-xl shadow-lg">
                <h3 class="text-lg font-semibold mb-4 text-gray-800">
                    {{ isEdit ? 'Edit DTR Log' : 'New DTR Entry' }}
                </h3>

                <form @submit.prevent="submit">

                    <!-- Intern -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Intern</label>
                        <select
                            v-model="form.trainee_id"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                        >
                            <option :value="null">Select Intern</option>
                            <option v-for="trainee in trainees" :key="trainee.id" :value="trainee.id">
                                {{ trainee.name }}
                            </option>
                        </select>
                        <div v-if="form.errors.trainee_id" class="text-red-500 text-xs mt-1">
                            {{ form.errors.trainee_id }}
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Date</label>
                        <input
                            v-model="form.date"
                            type="date"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                        />
                        <div v-if="form.errors.date" class="text-red-500 text-xs mt-1">
                            {{ form.errors.date }}
                        </div>
                    </div>

                    <!-- Morning -->
                    <div class="mb-3">
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Morning</p>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Time In</label>
                                <input v-model="form.morning_in" type="time"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Time Out</label>
                                <input v-model="form.morning_out" type="time"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm" />
                            </div>
                        </div>
                    </div>

                    <!-- Afternoon -->
                    <div class="mb-6">
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Afternoon</p>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Time In</label>
                                <input v-model="form.afternoon_in" type="time"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Time Out</label>
                                <input v-model="form.afternoon_out" type="time"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm" />
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="closeModal"
                            class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200">
                            Cancel
                        </button>
                        <button type="submit" :disabled="form.processing"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 disabled:opacity-60">
                            {{ isEdit ? 'Update Log' : 'Save Log' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </AuthenticatedLayout>
</template>