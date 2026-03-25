<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import TaskCard from '@/Components/TaskCard.vue'
import { router } from '@inertiajs/vue3'

function goToTask(id) {
    router.visit(route('admin.tasks.show', id))
}

const props = defineProps({
    task:     Array,
    trainees: Array,
})

const activeFilter = ref('all')
const searchQuery  = ref('')

const filters = [
    { key: 'all',        label: 'All'         },
    { key: 'in_progress',label: 'In Progress' },
    { key: 'pending',    label: 'Waiting'     },
    { key: 'revision',   label: 'Revision'    },
    { key: 'completed',  label: 'Done'        },
]

const filteredTasks = computed(() => {
    let result = props.task ?? []

    if (activeFilter.value !== 'all') {
        result = result.filter(t => t.status === activeFilter.value)
    }

    if (searchQuery.value.trim()) {
        const q = searchQuery.value.toLowerCase()
        result = result.filter(t =>
            t.task?.toLowerCase().includes(q) ||
            t.description?.toLowerCase().includes(q)
        )
    }

    return result
})
</script>

<template>
    <Head title="Task" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">Admin Task Management</h2>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

                <!-- Toolbar -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                    <!-- View toggle + filters -->
                    <div class="flex items-center gap-2 flex-wrap">
                        <!-- View switcher (Task List / Calendar) -->
                        <div class="flex items-center bg-white border border-gray-200 rounded-lg p-0.5 shadow-sm">
                            <button class="flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 text-xs font-semibold">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                Task List
                            </button>
                            <button class="flex items-center gap-1.5 px-3 py-1.5 rounded-md text-gray-400 text-xs font-medium hover:text-gray-600 transition-colors">
                                <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Calendar
                            </button>
                        </div>

                        <!-- Status filter pills -->
                        <div class="flex items-center gap-1">
                            <button
                                v-for="f in filters"
                                :key="f.key"
                                @click="activeFilter = f.key"
                                :class="activeFilter === f.key
                                    ? 'bg-gray-800 text-white shadow-sm'
                                    : 'bg-white text-gray-500 border border-gray-200 hover:bg-gray-50'"
                                class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all duration-150"
                            >
                                {{ f.label }}
                            </button>
                        </div>
                    </div>

                    <!-- Right: search + create -->
                    <div class="flex items-center gap-2">
                        <!-- Search -->
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
                            </svg>
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Search task..."
                                class="pl-8 pr-4 py-2 text-xs bg-white border border-gray-200 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:border-indigo-300 w-48 transition-all"
                            />
                        </div>
                    </div>
                </div>

                <!-- Card grid -->
                <div
                    v-if="filteredTasks.length"
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4"
                >
                    <TaskCard
                        v-for="t in filteredTasks"
                        :key="t.id"
                        :task="t"
                        @click="goToTask(t.id)"
                        class="cursor-pointer"
                    />
                </div>

                <!-- Empty state -->
                <div v-else class="flex flex-col items-center justify-center py-20 text-gray-400">
                    <svg class="w-12 h-12 mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <p class="text-sm font-medium">No tasks found</p>
                    <p class="text-xs mt-1">Try adjusting your filters or search query</p>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>