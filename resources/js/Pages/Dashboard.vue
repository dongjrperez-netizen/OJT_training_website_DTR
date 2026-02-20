<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

// Mock data - In a real app, these would come from your Controller via props
const stats = [
    { name: 'Total Hours This Week', value: '32.5 / 40', icon: 'ClockIcon' },
    { name: 'Pending Tasks', value: '3', icon: 'ClipboardListIcon' },
    { name: 'Days Completed', value: '18 / 60', icon: 'CalendarIcon' },
];

const tasks = [
    { id: 1, title: 'Update Database Schema', priority: 'High', status: 'In Progress' },
    { id: 2, title: 'Fix Login UI Bug', priority: 'Medium', status: 'Pending' },
];

const isClockedIn = ref(false);
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div v-for="stat in stats" :key="stat.name" class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                        <p class="text-sm font-medium text-gray-500 truncate">{{ stat.name }}</p>
                        <p class="mt-2 text-3xl font-bold text-indigo-600">{{ stat.value }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <div class="lg:col-span-1 bg-white p-6 rounded-lg shadow-sm border border-gray-100 flex flex-col items-center justify-center text-center">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">DTR Station</h3>
                        
                        <div class="w-48 h-48 bg-gray-100 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center mb-4">
                            <span class="text-gray-400 text-sm">[ QR Scanner Camera ]</span>
                        </div>

                        <button 
                            @click="isClockedIn = !isClockedIn"
                            :class="isClockedIn ? 'bg-red-600 hover:bg-red-700' : 'bg-indigo-600 hover:bg-indigo-700'"
                            class="w-full py-3 px-4 text-white font-bold rounded-lg transition duration-150"
                        >
                            {{ isClockedIn ? 'SCAN TO CLOCK OUT' : 'SCAN TO CLOCK IN' }}
                        </button>
                        <p class="mt-3 text-xs text-gray-400">Current Server Time: 08:56 AM</p>
                    </div>

                    <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-lg font-bold text-gray-800">My Assigned Tasks</h3>
                            <span class="text-sm text-indigo-600 font-semibold cursor-pointer">View All</span>
                        </div>
                        <div class="p-0">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Task</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Priority</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="task in tasks" :key="task.id">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ task.title }}</td>
                                        <td class="px-6 py-4 text-sm">
                                            <span :class="task.priority === 'High' ? 'text-red-600 bg-red-50' : 'text-blue-600 bg-blue-50'" class="px-2 py-1 rounded text-xs font-bold">
                                                {{ task.priority }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500 italic">{{ task.status }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div v-if="tasks.length === 0" class="p-6 text-center text-gray-400">
                                No tasks assigned yet.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>