<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

// Supervisor mock data
const teamStats = [
    { name: 'Total Team Hours', value: '128 / 160', icon: 'ClockIcon' },
    { name: 'Pending Approvals', value: '5', icon: 'ClipboardCheckIcon' },
    { name: 'Tasks Completed', value: '42 / 50', icon: 'CheckCircleIcon' },
];

const pendingApprovals = [
    { id: 1, intern: 'John Doe', type: 'Timesheet', status: 'Pending' },
    { id: 2, intern: 'Jane Smith', type: 'Leave Request', status: 'Pending' },
];

const teamTasks = [
    { id: 1, title: 'Review Project Reports', assignedTo: 'Team Alpha', priority: 'High', status: 'In Progress' },
    { id: 2, title: 'Approve Intern Timesheets', assignedTo: 'Team Beta', priority: 'Medium', status: 'Pending' },
];
</script>

<template>
    <Head title="Supervisor Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Supervisor Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                <!-- Team Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div v-for="stat in teamStats" :key="stat.name" class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                        <p class="text-sm font-medium text-gray-500 truncate">{{ stat.name }}</p>
                        <p class="mt-2 text-3xl font-bold text-indigo-600">{{ stat.value }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <!-- Pending Approvals -->
                    <div class="lg:col-span-1 bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Pending Approvals</h3>
                        <ul class="divide-y divide-gray-200">
                            <li v-for="approval in pendingApprovals" :key="approval.id" class="py-2 flex justify-between items-center">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ approval.intern }}</p>
                                    <p class="text-xs text-gray-500">{{ approval.type }}</p>
                                </div>
                                <span class="text-xs font-semibold text-red-600">{{ approval.status }}</span>
                            </li>
                        </ul>
                        <div v-if="pendingApprovals.length === 0" class="text-gray-400 text-center py-4">
                            No pending approvals.
                        </div>
                    </div>

                    <!-- Team Tasks -->
                    <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-lg font-bold text-gray-800">Team Tasks</h3>
                            <span class="text-sm text-indigo-600 font-semibold cursor-pointer">View All</span>
                        </div>
                        <div class="p-0">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Task</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Team</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Priority</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="task in teamTasks" :key="task.id">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ task.title }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ task.assignedTo }}</td>
                                        <td class="px-6 py-4 text-sm">
                                            <span :class="task.priority === 'High' ? 'text-red-600 bg-red-50' : 'text-blue-600 bg-blue-50'" class="px-2 py-1 rounded text-xs font-bold">
                                                {{ task.priority }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500 italic">{{ task.status }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div v-if="teamTasks.length === 0" class="p-6 text-center text-gray-400">
                                No team tasks assigned yet.
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
