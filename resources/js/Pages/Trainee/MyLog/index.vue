<script setup>
import { ref } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import Table from '@/Components/Table.vue'

const props = defineProps({
    dtrLogs:    Array,
    trainees:   Array,
    totalHours: Number,
})

const columns = [
    { key: 'student_name',  label: 'Intern Name' },
    { key: 'date',          label: 'Date'        },
    { key: 'morning_in',    label: 'AM In'       },
    { key: 'morning_out',   label: 'AM Out'      },
    { key: 'afternoon_in',  label: 'PM In'       },
    { key: 'afternoon_out', label: 'PM Out'      },
    { key: 'hours',         label: 'Hours'       },
    { key: 'status',        label: 'Status'      },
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
    const d = new Date()
    d.setHours(+h, +m)
    return d.toLocaleTimeString('en-PH', { hour: '2-digit', minute: '2-digit', hour12: true })
}

const getCompletionStatus = (log) => {
    if (log.afternoon_out) return { label: 'Complete', cls: 'bg-green-100 text-green-700'   }
    if (log.afternoon_in)  return { label: 'PM In',    cls: 'bg-blue-100 text-blue-700'     }
    if (log.morning_out)   return { label: 'Lunch',    cls: 'bg-yellow-100 text-yellow-700' }
    if (log.morning_in)    return { label: 'AM In',    cls: 'bg-indigo-100 text-indigo-700' }
    return                        { label: 'Absent',   cls: 'bg-gray-100 text-gray-500'     }
}
</script>

<template>
    <Head title="DTR Logs" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">Daily Time Record (DTR)</h2>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <!-- Total Hours summary -->
                <p class="text-sm text-gray-500 mb-4">
                    Total Hours: <span class="font-bold text-gray-800">{{ totalHours }}h</span>
                </p>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <Table :columns="columns" :items="dtrLogs" :show-search="true">

                        <!-- Buttons inside table header (same as supervisor) -->
                        <template #headerAction>
                            <div class="flex items-center gap-2">
                                <Link
                                    :href="route('mylog.dtr')"
                                    class="px-4 py-2 bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg hover:bg-gray-200 inline-flex items-center gap-1"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    View DTR
                                </Link>
                                <Link
                                    :href="route('mylog.adddtr')"
                                    class="px-4 py-2 bg-blue-600 text-white text-xs font-semibold rounded-lg hover:bg-blue-700 inline-flex items-center gap-1"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Add DTR
                                </Link>
                            </div>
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
                            <span class="text-sm font-semibold" :class="item.hours ? 'text-green-700' : 'text-gray-400'">
                                {{ item.hours ? item.hours + 'h' : '—' }}
                            </span>
                        </template>
                        <template #cell-status="{ item }">
                            <span :class="getCompletionStatus(item).cls" class="px-2 py-1 rounded-full text-xs font-bold">
                                {{ getCompletionStatus(item).label }}
                            </span>
                        </template>

                        <!-- Action buttons per row (same as supervisor Edit/Delete) -->
                        <template #actions="{ item }">
                            <div class="flex gap-2 justify-center">
                                <Link
                                    :href="route('mylog.adddtr')"
                                    class="px-3 py-1 bg-green-500 text-white text-xs rounded hover:bg-green-600"
                                >
                                    Edit
                                </Link>
                            </div>
                        </template>

                    </Table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>