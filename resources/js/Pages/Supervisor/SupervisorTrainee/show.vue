<script setup>
import { ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
    trainee: { type: Object, required: true },
})

const showConfirmModal = ref(false)

const form = useForm({
    trainee_id: props.trainee.id,
})

const submitAccept = () => {
    form.post(route('supervisor.trainee.accept'), {
        preserveScroll: true,
        onSuccess: () => {
            showConfirmModal.value = false
        },
    })
}

const getStatusClass = (status) => {
    switch(status) {
        case 'active': return 'bg-green-100 text-green-700';
        case 'pending': return 'bg-yellow-100 text-yellow-700';
        case 'rejected': return 'bg-red-100 text-red-700';
        default: return 'bg-gray-100 text-gray-700';
    }
}
</script>

<template>
    <Head title="Trainee Details" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-black leading-tight">Trainee Details</h2>
                <Link :href="route('supervisortrainee.index')" class="text-sm text-blue-600 hover:underline font-semibold">
                    ← Back to List
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <!-- Main Content -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Personal Information -->
                        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-1">Personal Information</h3>
                                    <p class="text-2xl font-black text-gray-900">{{ trainee.full_name }}</p>
                                </div>
                                <span :class="[getStatusClass(trainee.status), 'px-3 py-1 rounded-full text-xs font-bold uppercase tracking-tighter']">
                                    {{ trainee.status }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase">First Name</label>
                                    <p class="text-sm font-medium text-gray-800">{{ trainee.first_name ?? '—' }}</p>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase">Last Name</label>
                                    <p class="text-sm font-medium text-gray-800">{{ trainee.last_name ?? '—' }}</p>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase">Middle Name</label>
                                    <p class="text-sm font-medium text-gray-800">{{ trainee.middle_name || '—' }}</p>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase">Gender</label>
                                    <p class="text-sm font-medium text-gray-800 capitalize">{{ trainee.gender ?? '—' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
                            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-6">Contact Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase">Email Address</label>
                                    <p class="text-sm font-medium text-gray-800">{{ trainee.email ?? '—' }}</p>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase">Phone Number</label>
                                    <p class="text-sm font-medium text-gray-800">{{ trainee.phone ?? '—' }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="text-[10px] font-bold text-gray-400 uppercase">Home Address</label>
                                    <p class="text-sm font-medium text-gray-800">{{ trainee.address ?? '—' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Academic Information -->
                        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
                            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-6">Academic Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase">School / University</label>
                                    <p class="text-sm font-medium text-gray-800">{{ trainee.school ?? '—' }}</p>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase">School ID</label>
                                    <p class="text-sm font-medium text-gray-800">{{ trainee.school_id ?? '—' }}</p>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase">Course</label>
                                    <p class="text-sm font-medium text-gray-800">{{ trainee.course ?? '—' }}</p>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase">OJT Working Hours</label>
                                    <p class="text-sm font-medium text-gray-800">{{ trainee.ojt_hours ?? '—' }} hours</p>
                                </div>
                            </div>
                        </div>

                        <!-- Documents -->
                        <div v-if="trainee.documents?.length" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
                            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Submitted Documents</h3>
                            <div class="grid grid-cols-1 gap-3">
                                <div v-for="doc in trainee.documents" :key="doc.id" class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border border-gray-100">
                                    <span class="text-sm font-medium text-gray-700 capitalize">{{ doc.document_type?.replace('_', ' ') }}</span>
                                    <a :href="`/storage/${doc.file_path}`" target="_blank" class="text-blue-600 text-xs font-bold hover:underline">View PDF</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <!-- Accept Form (Only for unassigned trainees) -->
                        <div v-if="!trainee.is_assigned" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                            <h3 class="text-sm font-bold text-gray-900 mb-4">Accept Trainee</h3>
                            <p class="text-xs text-gray-500 mb-4">
                                This trainee from {{ trainee.department?.name }} department is not yet assigned. Click below to accept and assign them to you.
                            </p>

                            <button
                                @click="showConfirmModal = true"
                                :disabled="form.processing"
                                class="w-full bg-green-600 text-white font-bold py-3 px-4 rounded-xl hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed transition"
                            >
                                Accept Trainee
                            </button>
                        </div>

                        <!-- Assignment Information (For assigned trainees) -->
                        <div v-else class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                            <h3 class="text-sm font-bold text-gray-900 mb-4">Assignment Details</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase">Department</label>
                                    <p class="text-sm font-medium text-gray-800">{{ trainee.department?.name ?? '—' }}</p>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase">Assigned Supervisor</label>
                                    <p class="text-sm font-medium text-gray-800">{{ trainee.supervisor?.name ?? 'Not Assigned' }}</p>
                                </div>
                                <div v-if="trainee.is_assigned_to_me" class="mt-4 p-3 bg-green-50 rounded-xl border border-green-200">
                                    <p class="text-xs text-green-700 font-semibold">✓ Assigned to you</p>
                                </div>
                                <div v-else class="mt-4 p-3 bg-blue-50 rounded-xl border border-blue-200">
                                    <p class="text-xs text-blue-700 font-semibold">Assigned to another supervisor</p>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Stats -->
                        <div class="bg-gradient-to-br from-orange-500 to-orange-600 p-6 rounded-2xl shadow-sm text-white">
                            <h3 class="text-xs font-bold uppercase tracking-widest mb-4 opacity-90">Application Summary</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm opacity-90">Status</span>
                                    <span class="text-sm font-bold capitalize">{{ trainee.status }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm opacity-90">Required Hours</span>
                                    <span class="text-sm font-bold">{{ trainee.ojt_hours }}h</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm opacity-90">Documents</span>
                                    <span class="text-sm font-bold">{{ trainee.documents?.length ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Confirm Modal -->
        <div v-if="showConfirmModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
            <div class="bg-white rounded-2xl p-6 max-w-sm w-full shadow-xl">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Confirm Accept</h3>
                <p class="text-gray-500 text-sm mb-6">
                    Are you sure you want to accept <strong>{{ trainee.full_name }}</strong>? They will be automatically assigned to you and granted access to the system.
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
                        @click="submitAccept" 
                        :disabled="form.processing"
                        class="flex-1 py-2 text-sm font-semibold text-white bg-green-600 rounded-xl hover:bg-green-700 transition disabled:opacity-50"
                    >
                        {{ form.processing ? 'Accepting...' : 'Yes, Accept' }}
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
