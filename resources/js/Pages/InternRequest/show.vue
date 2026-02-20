<script setup>
import { ref, computed, watch } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
    trainee: { type: Object, default: () => null },
    supervisor: { type: Object, default: () => null },
    supervisors: { type: Array, default: () => [] },
})

const selectedDepartment = ref(null)
const showConfirmModal = ref(false)

const form = useForm({
    trainee_id: props.trainee?.id,
    supervisor_id: props.supervisor?.id ?? null,
    password: '',
    password_confirmation: '',
})

const departments = computed(() => {
    const deps = props.supervisors.map(s => s.department)
    return [...new Set(deps)].filter(Boolean).sort()
})

const filteredSupervisors = computed(() => {
    if (!selectedDepartment.value) return []
    return props.supervisors.filter(s => s.department === selectedDepartment.value)
})

watch(selectedDepartment, () => {
    form.supervisor_id = null
})

const submitActivation = () => {
    form.post(route('trainee.create-account'), {
        preserveScroll: true,
        onSuccess: () => {
            showConfirmModal.value = false;
            form.reset('password', 'password_confirmation');
        },
    })
}
</script>

<template>
    <Head title="Intern Profile" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">Intern Profile</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
                             <div class="flex justify-between items-start mb-6">
                                 <div>
                                     <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-1">Intern Information</h3>
                                     <p class="text-2xl font-black text-gray-900">{{ trainee?.name }}</p>
                                 </div>
                                 <span :class="[
                                     'px-3 py-1 rounded-full text-xs font-bold uppercase tracking-tighter',
                                     trainee?.status === 'active' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'
                                 ]">
                                     {{ trainee?.status ?? 'Pending' }}
                                 </span>
                             </div>

                             <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">
                                 <div>
                                     <label class="text-[10px] font-bold text-gray-400 uppercase">Email Address</label>
                                     <p class="text-sm font-medium text-gray-800">{{ trainee?.email ?? '—' }}</p>
                                 </div>

                                 <div>
                                     <label class="text-[10px] font-bold text-gray-400 uppercase">School / University</label>
                                     <p class="text-sm font-medium text-gray-800">{{ trainee?.school ?? '—' }}</p>
                                 </div>

                                 <div>
                                     <label class="text-[10px] font-bold text-gray-400 uppercase">Gender</label>
                                     <p class="text-sm font-medium text-gray-800 capitalize">{{ trainee?.gender ?? '—' }}</p>
                                 </div>

                                 <div>
                                     <label class="text-[10px] font-bold text-gray-400 uppercase">Contact Number</label>
                                     <p class="text-sm font-medium text-gray-800">{{ trainee?.phonenumber ?? '—' }}</p>
                                 </div>

                                 <div class="md:col-span-2">
                                     <label class="text-[10px] font-bold text-gray-400 uppercase">Home Address</label>
                                     <p class="text-sm font-medium text-gray-800">{{ trainee?.address ?? '—' }}</p>
                                 </div>
                             </div>
                        </div>

                        <div v-if="trainee?.documents?.length" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
                            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Submitted Documents</h3>
                            <div class="grid grid-cols-1 gap-3">
                                <div v-for="doc in trainee.documents" :key="doc.id" class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border border-gray-100">
                                    <span class="text-sm font-medium text-gray-700 capitalize">{{ doc.document_type?.replace('_', ' ') }}</span>
                                    <a :href="`/storage/${doc.file_path}`" target="_blank" class="text-blue-600 text-xs font-bold hover:underline">View PDF</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                            <h3 class="text-sm font-bold text-gray-900 mb-4">Account Activation</h3>

                            <form @submit.prevent="showConfirmModal = true" class="space-y-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">1. Select Department</label>
                                    <select
                                        v-model="selectedDepartment"
                                        class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm text-sm"
                                        required
                                    >
                                        <option :value="null" disabled>Choose a department</option>
                                        <option v-for="dept in departments" :key="dept" :value="dept">{{ dept }}</option>
                                    </select>
                                </div>

                                <div v-if="selectedDepartment" class="space-y-2">
                                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">2. Select Supervisor</label>
                                    <div class="grid grid-cols-1 gap-2">
                                        <div 
                                            v-for="s in filteredSupervisors" 
                                            :key="s.id"
                                            @click="form.supervisor_id = s.id"
                                            :class="[
                                                'flex items-center p-3 rounded-xl border cursor-pointer transition',
                                                form.supervisor_id === s.id ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:bg-gray-50'
                                            ]"
                                        >
                                            <input
                                                type="radio"
                                                :value="s.id"
                                                v-model="form.supervisor_id"
                                                class="h-4 w-4 text-blue-600 border-gray-300"
                                            />
                                            <span class="ml-3 text-sm font-medium text-gray-700">{{ s.name }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div v-if="form.supervisor_id">
                                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Set Password</label>
                                    <input v-model="form.password" type="password" class="w-full border-gray-300 rounded-xl text-sm mb-2" placeholder="Password" required />
                                    <input v-model="form.password_confirmation" type="password" class="w-full border-gray-300 rounded-xl text-sm" placeholder="Confirm Password" required />
                                </div>

                                <button
                                    type="submit"
                                    :disabled="form.processing || !form.supervisor_id || !form.password"
                                    class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-xl hover:bg-blue-700 disabled:opacity-50 transition"
                                >
                                    Activate Account
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div v-if="showConfirmModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
            <div class="bg-white rounded-2xl p-6 max-w-sm w-full shadow-xl animate-in zoom-in duration-200">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Confirm Activation</h3>
                <p class="text-gray-500 text-sm mb-6">
                    Are you sure you want to activate the account for <strong>{{ trainee?.name }}</strong>? This will grant them access to the system.
                </p>
                
                <div class="flex space-x-3">
                    <button 
                        type="button"
                        @click="showConfirmModal = false" 
                        class="flex-1 py-2 text-sm font-semibold text-gray-600 bg-gray-100 rounded-xl hover:bg-gray-200 transition"
                    >
                        Cancel
                    </button>
                    <button 
                        type="button"
                        @click="submitActivation" 
                        :disabled="form.processing"
                        class="flex-1 py-2 text-sm font-semibold text-white bg-blue-600 rounded-xl hover:bg-blue-700 transition disabled:opacity-50"
                    >
                        {{ form.processing ? 'Activating...' : 'Yes, Activate' }}
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>