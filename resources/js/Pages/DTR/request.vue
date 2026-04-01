<script setup>
import { ref } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm, router } from '@inertiajs/vue3'

const props = defineProps({
    dtrrequest: Array,
})

const formatDate = (dateString) => {
    if (!dateString) return 'N/A'
    const [y, m, d] = dateString.split('-')
    return new Date(y, m - 1, d).toLocaleDateString('en-US', {
        year: 'numeric', month: 'short', day: 'numeric'
    })
}

// ── Approve ────────────────────────────────────────────────
const approving = ref(null) // tracks which request id is being approved

const approve = (id) => {
    approving.value = id
    router.patch(route('dtr.request.approve', id), {}, {
        preserveScroll: true,
        onFinish: () => { approving.value = null },
    })
}

// ── Reject (with optional notes modal) ────────────────────
const rejectModal   = ref(false)
const rejectTarget  = ref(null)
const rejectForm    = useForm({ notes: '' })

const openReject = (request) => {
    rejectTarget.value  = request
    rejectForm.notes    = ''
    rejectModal.value   = true
}

const closeReject = () => {
    rejectModal.value  = false
    rejectTarget.value = null
    rejectForm.reset()
}

const submitReject = () => {
    rejectForm.patch(route('dtr.request.reject', rejectTarget.value.id), {
        preserveScroll: true,
        onSuccess: () => closeReject(),
    })
}
</script>

<template>
    <Head title="DTR Download Requests" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">DTR Download Requests</h2>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <!-- Cards grid -->
                <div v-if="dtrrequest.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <div v-for="request in dtrrequest" :key="request.id"
                         class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">

                        <!-- Card top bar -->
                        <div class="px-5 py-3 border-b border-gray-50 flex justify-between items-center">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                                #{{ request.id }}
                            </span>
                            <span :class="{
                                'bg-yellow-100 text-yellow-700': request.status === 'pending',
                                'bg-green-100  text-green-700':  request.status === 'approved',
                                'bg-red-100    text-red-700':    request.status === 'rejected',
                            }" class="px-3 py-1 rounded-full text-xs font-bold uppercase">
                                {{ request.status }}
                            </span>
                        </div>

                        <!-- Trainee info -->
                        <div class="p-5">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="h-10 w-10 rounded-full bg-red-100 flex items-center justify-center text-red-700 font-bold text-lg">
                                    {{ request.trainee?.name?.charAt(0) || '?' }}
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 leading-tight">{{ request.trainee?.name || 'Unknown Trainee' }}</h3>
                                    <p class="text-xs text-gray-500">{{ request.trainee?.school || 'N/A' }}</p>
                                </div>
                            </div>

                            <div class="space-y-2 border-t border-gray-50 pt-4">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Requested Period:</span>
                                    <span class="font-semibold text-gray-800 text-right">{{ formatDate(request.start_date) }} - {{ formatDate(request.end_date) }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Date Sent:</span>
                                    <span class="text-gray-800">{{ new Date(request.created_at).toLocaleDateString() }}</span>
                                </div>
                                <!-- Show notes if reviewed -->
                                <div v-if="request.notes && request.status !== 'pending'" class="flex justify-between text-sm">
                                    <span class="text-gray-500">Note:</span>
                                    <span class="text-gray-700 italic text-right max-w-[60%]">{{ request.notes }}</span>
                                </div>
                                <div v-if="request.reviewed_at" class="flex justify-between text-sm">
                                    <span class="text-gray-500">Reviewed:</span>
                                    <span class="text-gray-800">{{ new Date(request.reviewed_at).toLocaleDateString() }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Action buttons — only show for pending -->
                        <div class="px-5 py-4 bg-gray-50 border-t border-gray-100">
                            <div v-if="request.status === 'pending'" class="flex gap-2">
                                <button
                                    @click="approve(request.id)"
                                    :disabled="approving === request.id"
                                    class="flex-1 bg-green-600 hover:bg-green-700 disabled:opacity-50 text-white text-xs font-bold py-2 rounded-lg transition flex items-center justify-center gap-1"
                                >
                                    <svg v-if="approving === request.id" class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                    </svg>
                                    {{ approving === request.id ? 'Approving...' : 'Approve' }}
                                </button>
                                <button
                                    @click="openReject(request)"
                                    class="flex-1 bg-white border border-gray-300 hover:bg-red-50 hover:border-red-300 hover:text-red-600 text-gray-700 text-xs font-bold py-2 rounded-lg transition"
                                >
                                    Reject
                                </button>
                            </div>

                            <!-- Already reviewed -->
                            <div v-else class="text-center text-xs text-gray-400 py-1">
                                Reviewed by {{ request.reviewer?.name ?? 'Admin' }}
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Empty state -->
                <div v-else class="text-center py-20 bg-white rounded-xl border border-dashed border-gray-300">
                    <svg class="mx-auto w-10 h-10 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-gray-500 italic">No download requests found.</p>
                </div>

            </div>
        </div>

        <!-- ── Reject Modal ──────────────────────────────────── -->
        <Teleport to="body">
            <div v-if="rejectModal"
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
                 @click.self="closeReject">

                <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
                    <h3 class="text-base font-bold text-gray-900 mb-1">Reject Request</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        Rejecting DTR request for
                        <span class="font-semibold text-gray-700">{{ rejectTarget?.trainee?.name }}</span>
                        — {{ formatDate(rejectTarget?.start_date) }} to {{ formatDate(rejectTarget?.end_date) }}
                    </p>

                    <div class="mb-5">
                        <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">
                            Reason <span class="text-gray-400 font-normal normal-case">(optional)</span>
                        </label>
                        <textarea
                            v-model="rejectForm.notes"
                            rows="3"
                            placeholder="e.g. Incomplete logs for this month..."
                            class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-400 resize-none"
                        />
                        <p v-if="rejectForm.errors.notes" class="text-red-500 text-xs mt-1">{{ rejectForm.errors.notes }}</p>
                    </div>

                    <div class="flex gap-2">
                        <button @click="closeReject"
                            class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold py-2.5 rounded-xl transition">
                            Cancel
                        </button>
                        <button @click="submitReject" :disabled="rejectForm.processing"
                            class="flex-1 bg-red-600 hover:bg-red-700 disabled:opacity-50 text-white text-sm font-bold py-2.5 rounded-xl transition">
                            {{ rejectForm.processing ? 'Rejecting...' : 'Confirm Reject' }}
                        </button>
                    </div>
                </div>

            </div>
        </Teleport>

    </AuthenticatedLayout>
</template>