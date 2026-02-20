<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm, router } from '@inertiajs/vue3'

const props = defineProps({
    trainees: Array,
})

const form = useForm({
    task:        '',
    description: '',
    trainee_ids: [],
    // Status is removed from here as it's handled by the backend default
    priority:    '',
    deadline:    '',
})

const submit = () => {
    form.post(route('task.store'))
}
</script>

<template>
    <Head title="Add Task" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">Create New Task</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <div class="space-y-6 bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide">Task Name</label>
                            <input v-model="form.task" type="text"
                                class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                            <div v-if="form.errors.task" class="text-red-500 text-sm mt-1">{{ form.errors.task }}</div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide">Description</label>
                            <textarea v-model="form.description" rows="5"
                                class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                            <div v-if="form.errors.description" class="text-red-500 text-sm mt-1">{{ form.errors.description }}</div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide">Deadline</label>
                                <input v-model="form.deadline" type="date"
                                    class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                <div v-if="form.errors.deadline" class="text-red-500 text-sm mt-1">{{ form.errors.deadline }}</div>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide">Priority</label>
                                <select v-model="form.priority"
                                    class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Select</option>
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                    <option value="critical">Critical</option>
                                </select>
                                <div v-if="form.errors.priority" class="text-red-500 text-sm mt-1">{{ form.errors.priority }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                            <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide mb-4">Assign To</label>
                            
                            <div class="border border-gray-200 rounded-lg divide-y divide-gray-100 max-h-80 overflow-y-auto">
                                <label v-for="trainee in trainees" :key="trainee.id"
                                    class="flex items-center px-4 py-3 hover:bg-gray-50 cursor-pointer transition">
                                    <input type="checkbox" :value="trainee.id" v-model="form.trainee_ids"
                                        class="h-5 w-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                                    <span class="ml-3 text-sm font-medium text-gray-700">{{ trainee.name }}</span>
                                </label>
                                <div v-if="!trainees.length" class="p-4 text-center text-gray-400 text-sm">
                                    No active trainees found.
                                </div>
                            </div>
                            <div v-if="form.errors.trainee_ids" class="text-red-500 text-sm mt-1">{{ form.errors.trainee_ids }}</div>
                        </div>

                        <div class="flex items-center justify-end gap-4 mt-8">
                            <button type="button" @click="router.visit(route('task.index'))"
                                class="text-sm font-semibold text-gray-600 hover:text-gray-800">
                                Discard
                            </button>
                            <button type="submit" :disabled="form.processing"
                                class="px-8 py-3 bg-black text-white rounded-lg font-bold text-sm hover:bg-gray-800 transition disabled:opacity-50">
                                {{ form.processing ? 'Saving...' : 'Create Task' }}
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>