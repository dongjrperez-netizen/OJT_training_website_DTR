<script setup>
import { ref, computed } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'


const props = defineProps({
    trainee: { type: Object, default: () => null },
    supervisor: { type: Object, default: () => null },
    supervisors: { type: Array, default: () => [] },
})

const form = useForm({
    trainee_id:            props.trainee?.id,
    supervisor_id:         props.supervisor?.id ?? null,
    password:              '',
    password_confirmation: '',
})

const selectedSupervisor = computed(() => {
    return props.supervisors.find(s => s.id === form.supervisor_id) ?? null
})

const getStatusClass = (status) => {
    if (!status) return 'bg-gray-100 text-gray-800'
    switch(status) {
        case 'active': return 'bg-green-100 text-green-800'
        case 'pending': return 'bg-yellow-100 text-yellow-800'
        default: return 'bg-gray-100 text-gray-800'
    }
}

const createAccount = () => {
    form.post(route('trainee.create-account'), {
        preserveScroll: true,
        onSuccess: () => {
            form.password = ''
            form.password_confirmation = ''
        },
    })
}

const getFileUrl = (path) => `/storage/${path}`
</script>

<template>
    <Head :title="trainee ? `Profile - ${trainee.name}` : 'Trainee Profile'" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">Intern Profile</h2>
        </template>

        <div v-if="trainee" class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                    
                    <div class="lg:col-span-2 space-y-6">
                        
                        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
                            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-6">Trainee Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase">Full Name</p>
                                    <p class="text-lg font-bold text-gray-900">{{ trainee.name }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase">Email</p>
                                    <p class="text-gray-800">{{ trainee.email ?? '—' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase">School</p>
                                    <p class="text-gray-800">{{ trainee.school ?? '—' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase">Status</p>
                                    <span :class="getStatusClass(trainee.status)" class="px-2 py-1 rounded-full text-xs font-medium capitalize inline-block mt-1">
                                        {{ trainee.status ?? 'unknown' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
                            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-6">Documents</h3>
                            <div v-if="trainee.documents && trainee.documents.length" class="space-y-3">
                                <div v-for="doc in trainee.documents" :key="doc.id" 
                                    class="border border-gray-100 bg-gray-50 rounded-xl p-4 flex items-center justify-between hover:border-blue-300 transition">
                                    <div class="flex items-center gap-3">
                                        <div class="bg-blue-100 text-blue-600 p-2 rounded-lg">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <span class="text-sm font-medium text-gray-700 capitalize">{{ doc.document_type?.replace('_', ' ') ?? 'Document' }}</span>
                                    </div>
                                    <a :href="getFileUrl(doc.file_path)" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm font-bold">View PDF</a>
                                </div>
                            </div>
                            <div v-else class="text-center py-6 text-sm text-gray-400 italic">No documents uploaded.</div>
                        </div>

                        <div class="pt-4">
                            <Link :href="route('trainee.index')" class="inline-flex items-center px-6 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-bold hover:bg-gray-300 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                Back
                            </Link>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                            <h3 class="text-sm font-bold text-gray-900 mb-4">Account Actions</h3>

                            <form @submit.prevent="createAccount" class="space-y-4">

                                <!-- Supervisor -->
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">
                                        Assign Supervisor
                                    </label>
                                    <select
                                        v-model="form.supervisor_id"
                                        class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm text-sm"
                                        required
                                    >
                                        <option :value="null" disabled>Select a supervisor</option>
                                        <option v-for="s in supervisors" :key="s.id" :value="s.id">
                                            {{ s.name }}
                                        </option>
                                    </select>
                                    <p v-if="form.errors.supervisor_id" class="text-red-500 text-xs mt-1">
                                        {{ form.errors.supervisor_id }}
                                    </p>
                                </div>

                                <!-- Auto Department -->
                                <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                                    <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Department</p>
                                    <span
                                        v-if="selectedSupervisor?.department"
                                        class="px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"
                                    >
                                        {{ selectedSupervisor.department }}
                                    </span>
                                    <span v-else class="text-xs text-gray-400 italic">
                                        — select a supervisor first
                                    </span>
                                </div>

                                <!-- Password -->
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Password</label>
                                    <input
                                        v-model="form.password"
                                        type="password"
                                        class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm text-sm"
                                        placeholder="••••••••"
                                        required
                                    />
                                    <p v-if="form.errors.password" class="text-red-500 text-xs mt-1">
                                        {{ form.errors.password }}
                                    </p>
                                </div>

                                <!-- Confirm Password -->
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Confirm Password</label>
                                    <input
                                        v-model="form.password_confirmation"
                                        type="password"
                                        class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm text-sm"
                                        placeholder="••••••••"
                                        required
                                    />
                                </div>

                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    :class="{ 'opacity-50': form.processing }"
                                    class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-xl hover:bg-blue-700 transition shadow-sm"
                                >
                                    {{ form.processing ? 'Activating...' : 'Activate Account' }}
                                </button>

                            </form>

                            <p class="text-[10px] text-gray-400 text-center mt-4 uppercase tracking-widest">
                                Credentials will be sent to {{ trainee.email }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div v-else class="py-12 text-center text-gray-500">
            <p>No trainee data found.</p>
        </div>
    </AuthenticatedLayout>
</template>