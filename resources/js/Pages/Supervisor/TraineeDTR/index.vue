<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import Table from '@/Components/Table.vue'

const props = defineProps({
    dtrLogs:  Array,
    trainees: Array,
})

const columns = [
    { key: 'student_name',  label: 'Intern' },
    { key: 'date',          label: 'Date' },
    { key: 'morning_in',    label: 'Morning In' },
    { key: 'morning_out',   label: 'Morning Out' },
    { key: 'afternoon_in',  label: 'Afternoon In' },
    { key: 'afternoon_out', label: 'Afternoon Out' },
    { key: 'hours',         label: 'Hours' },
]

const formatTime = (timeStr) => {
    if (!timeStr) return '—'
    const [h, m] = timeStr.split(':')
    const date = new Date()
    date.setHours(+h, +m)
    return date.toLocaleTimeString('en-PH', { hour: '2-digit', minute: '2-digit', hour12: true })
}

const formatDate = (dateStr) => {
    if (!dateStr) return '—'
    return new Date(dateStr).toLocaleDateString('en-PH', {
        month: 'short', day: 'numeric', year: 'numeric'
    })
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
                            <Link
                                href="/intern/adddtr"
                                class="px-4 py-2 bg-blue-600 text-white text-xs font-semibold rounded-lg hover:bg-blue-700 inline-flex items-center gap-1"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Add DTR
                            </Link>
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
                    </Table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>