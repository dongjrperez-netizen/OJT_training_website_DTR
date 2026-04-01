<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    teamStats:      { type: Array, default: () => [] },
    pendingTasks:   { type: Array, default: () => [] },
    completedTasks: { type: Array, default: () => [] },
})

const user = computed(() => usePage().props.auth.user)

const activeTab = ref('pending')

const formatDate = (d) => {
    if (!d) return '—'
    return new Date(d).toLocaleDateString('en-PH', { month: 'short', day: 'numeric' })
}

const getPriorityClass = (priority) => {
    const map = {
        low:      'text-gray-600 bg-gray-100',
        medium:   'text-blue-600 bg-blue-100',
        high:     'text-orange-600 bg-orange-100',
        critical: 'text-red-600 bg-red-100',
    }
    return map[priority] || 'text-gray-600 bg-gray-100'
}

const initials = computed(() =>
    user.value?.name?.split(' ').map(n => n[0]).slice(0, 2).join('').toUpperCase() ?? 'SV'
)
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
                    <div v-for="stat in teamStats" :key="stat.name"
                        class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <p class="text-sm font-medium text-gray-500 truncate">{{ stat.name }}</p>
                        <p class="mt-2 text-3xl font-bold text-orange-500">{{ stat.value }}</p>
                    </div>
                </div>

                <!-- Tasks + User Info -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    <!-- Tasks Section -->
                    <div class="lg:col-span-8 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

                        <!-- Tab Header -->
                        <div class="px-6 pt-4 border-b border-gray-100 flex items-center justify-between">
                            <div class="flex gap-1">
                                <button
                                    @click="activeTab = 'pending'"
                                    class="px-4 py-2.5 text-sm font-bold rounded-t-lg border-b-2 transition"
                                    :class="activeTab === 'pending'
                                        ? 'border-orange-500 text-orange-500'
                                        : 'border-transparent text-gray-400 hover:text-gray-600'">
                                    Pending / In Progress
                                    <span class="ml-1.5 text-[10px] font-black px-1.5 py-0.5 rounded-full"
                                        :class="activeTab === 'pending' ? 'bg-orange-100 text-orange-500' : 'bg-gray-100 text-gray-400'">
                                        {{ pendingTasks.length }}
                                    </span>
                                </button>
                                <button
                                    @click="activeTab = 'completed'"
                                    class="px-4 py-2.5 text-sm font-bold rounded-t-lg border-b-2 transition"
                                    :class="activeTab === 'completed'
                                        ? 'border-green-600 text-green-600'
                                        : 'border-transparent text-gray-400 hover:text-gray-600'">
                                    Completed
                                    <span class="ml-1.5 text-[10px] font-black px-1.5 py-0.5 rounded-full"
                                        :class="activeTab === 'completed' ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400'">
                                        {{ completedTasks.length }}
                                    </span>
                                </button>
                            </div>
                            <Link :href="route('task.index')"
                                class="text-sm text-orange-500 font-semibold hover:text-orange-700 mb-1">
                                View All →
                            </Link>
                        </div>

                        <!-- Task Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left">
                                <thead class="bg-gray-50 text-gray-400 text-[10px] uppercase font-bold tracking-widest">
                                    <tr>
                                        <th class="px-6 py-3">Task</th>
                                        <th class="px-6 py-3">Assigned To</th>
                                        <th class="px-6 py-3">Priority</th>
                                        <th class="px-6 py-3">Deadline</th>
                                        <th class="px-6 py-3 text-right">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    <template v-if="activeTab === 'pending'">
                                        <tr v-for="task in pendingTasks" :key="task.id"
                                            class="text-sm hover:bg-gray-50 transition">
                                            <td class="px-6 py-4 font-semibold text-gray-800">{{ task.title }}</td>
                                            <td class="px-6 py-4 text-gray-500">{{ task.assignees }}</td>
                                            <td class="px-6 py-4">
                                                <span :class="getPriorityClass(task.priority)"
                                                    class="text-[10px] font-black uppercase px-2 py-0.5 rounded-full">
                                                    {{ task.priority }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-gray-500">{{ formatDate(task.deadline) }}</td>
                                            <td class="px-6 py-4 text-right">
                                                <span class="text-[10px] font-black uppercase px-2 py-0.5 rounded-full"
                                                    :class="task.status === 'in_progress'
                                                        ? 'bg-blue-100 text-blue-600'
                                                        : 'bg-yellow-100 text-yellow-600'">
                                                    {{ task.status === 'in_progress' ? 'In Progress' : 'Pending' }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr v-if="!pendingTasks.length">
                                            <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-400">
                                                No pending tasks 🎉
                                            </td>
                                        </tr>
                                    </template>

                                    <template v-if="activeTab === 'completed'">
                                        <tr v-for="task in completedTasks" :key="task.id"
                                            class="text-sm hover:bg-gray-50 transition">
                                            <td class="px-6 py-4 font-semibold text-gray-800">{{ task.title }}</td>
                                            <td class="px-6 py-4 text-gray-500">{{ task.assignees }}</td>
                                            <td class="px-6 py-4">
                                                <span :class="getPriorityClass(task.priority)"
                                                    class="text-[10px] font-black uppercase px-2 py-0.5 rounded-full">
                                                    {{ task.priority }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-gray-500">{{ formatDate(task.deadline) }}</td>
                                            <td class="px-6 py-4 text-right">
                                                <span class="bg-green-100 text-green-600 text-[10px] font-black uppercase px-2 py-0.5 rounded-full">
                                                    Completed
                                                </span>
                                            </td>
                                        </tr>
                                        <tr v-if="!completedTasks.length">
                                            <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-400">
                                                No completed tasks yet
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- User Info Card -->
                    <div class="lg:col-span-4 space-y-4">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                            <!-- Gradient bar -->
                            <div class="h-1.5 bg-gradient-to-r from-orange-400 to-orange-500"></div>

                            <div class="p-6">
                                <!-- Avatar + Name -->
                                <div class="flex flex-col items-center text-center mb-6">
                                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-orange-400 to-orange-500 flex items-center justify-center shadow-lg mb-3">
                                        <span class="text-white text-xl font-black">{{ initials }}</span>
                                    </div>
                                    <p class="text-base font-bold text-gray-800">{{ user?.name }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ user?.email }}</p>
                                    <span class="mt-2 text-[10px] font-black uppercase px-2.5 py-1 rounded-full bg-orange-100 text-orange-500">
                                        Supervisor
                                    </span>
                                </div>

                                <!-- Info rows -->
                                <div class="space-y-3 border-t border-gray-100 pt-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-gray-400 font-medium">Tasks Assigned</span>
                                        <span class="text-xs font-bold text-gray-700">
                                            {{ pendingTasks.length + completedTasks.length }}
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-gray-400 font-medium">Pending</span>
                                        <span class="text-xs font-bold text-yellow-600">{{ pendingTasks.length }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-gray-400 font-medium">Completed</span>
                                        <span class="text-xs font-bold text-green-600">{{ completedTasks.length }}</span>
                                    </div>
                                </div>

                                <!-- Quick links -->
                                <div class="mt-5 space-y-2">
                                    <Link :href="route('task.create')"
                                        class="block w-full text-center py-2.5 px-4 bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold rounded-lg transition">
                                        + Assign New Task
                                    </Link>
                                    <Link :href="route('task.index')"
                                        class="block w-full text-center py-2.5 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold rounded-lg transition">
                                        View All Tasks
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>