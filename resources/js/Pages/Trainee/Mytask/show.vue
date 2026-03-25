<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm, router } from '@inertiajs/vue3'
import DeleteModal from '@/Components/DeleteModal.vue'
import { ref } from 'vue'

const props = defineProps({
    task: Object,
})

const getStatusConfig = (status) => ({
    pending:     { label: 'Pending',       class: 'bg-gray-100 text-gray-600 border border-gray-200'           },
    in_progress: { label: 'In Progress',   class: 'bg-blue-50 text-blue-600 border border-blue-200'            },
    checking:    { label: 'For Checking',  class: 'bg-purple-50 text-purple-600 border border-purple-200'      },
    completed:   { label: 'Done',          class: 'bg-emerald-50 text-emerald-600 border border-emerald-200'   },
    revision:    { label: 'Revision',      class: 'bg-orange-50 text-orange-600 border border-orange-200'      },
}[status] ?? { label: status, class: 'bg-gray-100 text-gray-500' })

const getPriorityConfig = (priority) => ({
    low:      { label: '● LOW',      class: 'text-emerald-600' },
    medium:   { label: '● MEDIUM',   class: 'text-amber-500'   },
    high:     { label: '● HIGH',     class: 'text-rose-500'    },
    critical: { label: '● CRITICAL', class: 'text-red-700'     },
}[priority] ?? { label: priority, class: 'text-gray-500' })

const isOverdue = (deadline) => {
    if (!deadline) return false
    return new Date(deadline) < new Date()
}

const form = useForm({ 
    status: props.task.status,
    output_images: [],
    link: props.task.link || ''
})

const updateStatus = (status) => {
    form.status = status
    form.put(route('mytask.updateStatus', props.task.id))
}

const isEditingLink = ref(false)
const saveLink = () => {
    form.put(route('mytask.updateLink', props.task.id), {
        onSuccess: () => {
            isEditingLink.value = false
        }
    })
}

// File upload
const isDragging = ref(false)
const previews = ref([])

const handleFiles = (files) => {
    const valid = Array.from(files).filter(f => f.size <= 2 * 1024 * 1024)
    const oversized = Array.from(files).filter(f => f.size > 2 * 1024 * 1024)
    
    if (oversized.length) {
        alert(`${oversized.map(f => f.name).join(', ')} exceeded 2MB and were skipped.`)
    }
    
    form.output_images.push(...valid)
    previews.value.push(...valid.map(f => ({
        name: f.name,
        size: (f.size / 1024).toFixed(1) + ' KB',
        url: URL.createObjectURL(f)
    })))
}

const onDrop = (e) => {
    isDragging.value = false
    handleFiles(e.dataTransfer.files)
}

const onFileInput = (e) => handleFiles(e.target.files)

const removeFile = (index) => {
    previews.value.splice(index, 1)
    form.output_images.splice(index, 1)
}

const submitFiles = () => {
    form.post(route('mytask.uploadOutput', props.task.id), {
        forceFormData: true,
        onSuccess: () => {
            previews.value = []
            form.output_images = []
        }
    })
}

const showDeleteModal = ref(false)
const imageToDelete = ref(null)

const confirmDeleteOutput = (image) => {
    imageToDelete.value = image
    showDeleteModal.value = true
}

const deleteOutputForm = useForm({})
const handleDeleteOutput = () => {
    deleteOutputForm.delete(route('mytask.deleteOutput', imageToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            showDeleteModal.value = false
            imageToDelete.value = null
        }
    })
}

const status   = getStatusConfig(props.task.status)
const priority = getPriorityConfig(props.task.priority)
</script>

<template>
    <Head :title="task.task" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <button
                    @click="router.visit(route('mytask.index'))"
                    class="text-gray-400 hover:text-gray-600 transition"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <div>
                    <h2 class="font-semibold text-xl text-black leading-tight">Task Details</h2>
                    <div class="w-10 h-0.5 bg-orange-500 rounded-full mt-0.5"></div>
                </div>
                <!-- <div class="ml-auto">
                    <button
                        @click="router.visit(route('mytask.index'))"
                        class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div> -->
            </div>
        </template>

        <div class="py-6 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                 <!-- Back link -->
                <button
                    @click="router.visit(route('mytask.index'))"
                    class="text-sm text-gray-400 hover:text-indigo-600 font-medium transition flex items-center gap-1 pb-4"
                >
                    ← Back to My Tasks
                </button>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                    <!-- LEFT SIDEBAR -->
                    <div class="space-y-4">
                        <!-- Assigned By -->
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                            <div class="flex items-center gap-2 mb-3">
                                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Assigned By</p>
                            </div>
                            <p class="text-sm font-bold text-gray-800">{{ task.assign_by_user }}</p>
                        </div>

                        <!-- Assigned Date -->
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                            <div class="flex items-center gap-2 mb-3">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Assigned Date</p>
                            </div>
                            <p class="text-sm font-bold text-emerald-600">{{ task.created_at }}</p>
                        </div>

                        <!-- Due Date -->
                        <div class="bg-white rounded-2xl border shadow-sm p-5"
                            :class="isOverdue(task.deadline) && task.status !== 'completed'
                                ? 'border-red-200 bg-red-50/30'
                                : 'border-gray-200'">
                            <div class="flex items-center gap-2 mb-3">
                                <svg class="w-4 h-4"
                                    :class="isOverdue(task.deadline) && task.status !== 'completed' ? 'text-red-500' : 'text-orange-400'"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-[10px] font-black uppercase tracking-widest"
                                    :class="isOverdue(task.deadline) && task.status !== 'completed' ? 'text-red-400' : 'text-gray-400'">
                                    Due Date
                                </p>
                            </div>
                            <p class="text-sm font-bold"
                                :class="isOverdue(task.deadline) && task.status !== 'completed' ? 'text-red-600' : 'text-orange-500'">
                                {{ task.deadline ?? '—' }}
                            </p>
                            <span v-if="isOverdue(task.deadline) && task.status !== 'completed'"
                                class="inline-block text-[9px] font-black text-red-500 mt-2 px-2 py-0.5 bg-red-100 rounded-full">OVERDUE</span>
                        </div>

                        <!-- Update Status -->
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Update Status</p>
                            <div class="flex flex-col gap-2">
                                <button
                                    v-for="s in [
                                        { key: 'pending',     label: 'Pending',       active: 'bg-yellow-100 text-yellow-700 border-yellow-200',     hover: 'hover:bg-yellow-50 hover:text-yellow-700' },
                                        { key: 'in_progress', label: 'In Progress',   active: 'bg-blue-100 text-blue-700 border-blue-200',           hover: 'hover:bg-blue-50 hover:text-blue-700'     },
                                        { key: 'checking',    label: 'For Checking',  active: 'bg-purple-100 text-purple-700 border-purple-200',     hover: 'hover:bg-purple-50 hover:text-purple-700' },
                                    ]"
                                    :key="s.key"
                                    @click="updateStatus(s.key)"
                                    :disabled="form.processing || task.status === s.key"
                                    class="w-full px-4 py-2.5 rounded-xl text-xs font-bold border transition"
                                    :class="task.status === s.key
                                        ? s.active
                                        : `bg-white text-gray-500 border-gray-200 ${s.hover}`"
                                >
                                    <span v-if="task.status === s.key" class="mr-1">✓</span>
                                    {{ s.label }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT MAIN CONTENT -->
                <div class="lg:col-span-2 space-y-4">

                <!-- MAIN CARD -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

                    <!-- Task title + badges -->
                    <div class="px-6 pt-6 pb-4">
                        <h1 class="text-lg font-black text-gray-900 leading-snug mb-2">
                            {{ task.task }}
                        </h1>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold border"
                                :class="status.class">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                {{ status.label }}
                            </span>
                            <span v-if="task.priority" class="text-[11px] font-black" :class="priority.class">
                                {{ priority.label }}
                            </span>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="px-6 pb-6 space-y-5">

                        <!-- Task Details box -->
                        <div class="bg-gray-50 rounded-xl border border-gray-100 p-4 space-y-4">

                            <!-- Task Details section -->
                            <div>
                                <p class="text-xs font-black text-gray-700 mb-1.5">Task Details:</p>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    {{ task.description || 'No description provided.' }}
                                </p>
                            </div>

                            <!-- Revision Notes (only if status is revision) -->
                            <div v-if="task.status === 'revision' && task.revision_note">
                                <p class="text-xs font-black text-gray-700 mb-1.5">Revision Notes From Supervisor:</p>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    {{ task.revision_note }}
                                </p>
                            </div>
                        </div>
                        <!-- My Output Link -->
                        <div class="space-y-2">
                            <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">My Output Link</p>
                            <div v-if="!isEditingLink" class="flex items-center gap-2">
                                <a v-if="form.link" :href="form.link" target="_blank" rel="noopener noreferrer"
                                    class="flex-1 flex items-center gap-2 bg-emerald-50 text-emerald-600 text-xs font-semibold px-3 py-2 rounded-lg border border-emerald-200 hover:bg-emerald-100 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                    </svg>
                                    {{ form.link }}
                                </a>
                                <div v-else class="flex-1 text-xs text-gray-400 italic px-3 py-2 bg-gray-50 rounded-lg border border-gray-200">
                                    No output link added yet
                                </div>
                                <button
                                    @click="isEditingLink = true"
                                    class="px-3 py-2 bg-white border border-gray-200 text-gray-600 text-xs font-semibold rounded-lg hover:bg-gray-50 transition flex items-center gap-1.5"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    {{ form.link ? 'Edit' : 'Add' }}
                                </button>
                            </div>
                            <div v-else class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                    </svg>
                                    <input
                                        v-model="form.link"
                                        type="url"
                                        placeholder="https://..."
                                        class="flex-1 text-sm text-gray-700 placeholder-gray-300 border border-gray-200 rounded-lg px-3 py-2 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-200 transition-colors outline-none"
                                    />
                                </div>
                                <div class="flex items-center gap-2">
                                    <button
                                        @click="saveLink"
                                        :disabled="form.processing"
                                        class="px-3 py-1.5 bg-emerald-500 text-white text-xs font-semibold rounded-lg hover:bg-emerald-600 transition disabled:opacity-50"
                                    >
                                        {{ form.processing ? 'Saving...' : 'Save' }}
                                    </button>
                                    <button
                                        @click="isEditingLink = false; form.link = task.link || ''"
                                        class="px-3 py-1.5 bg-white border border-gray-200 text-gray-600 text-xs font-semibold rounded-lg hover:bg-gray-50 transition"
                                    >
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Reference Images from Supervisor -->
                        <div v-if="task.reference_images?.length" class="space-y-2">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Reference Images from Supervisor</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                <a v-for="img in task.reference_images" :key="img.id"
                                    :href="img.current_image_url" target="_blank"
                                    class="relative group aspect-square rounded-xl overflow-hidden border border-gray-200 hover:border-orange-300 transition">
                                    <img :src="img.current_image_url" alt="Reference" class="w-full h-full object-cover"/>
                                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition flex items-center justify-center">
                                        <svg class="w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                        </svg>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Assigned Trainees -->
                        <div v-if="task.assigned_trainees?.length" class="space-y-2">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Assigned To</p>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    v-for="tr in task.assigned_trainees"
                                    :key="tr.id"
                                    class="flex items-center gap-1.5 bg-indigo-50 text-indigo-700 text-xs font-semibold px-3 py-1.5 rounded-full border border-indigo-100"
                                >
                                    <span class="w-4 h-4 rounded-full bg-indigo-200 flex items-center justify-center text-[9px] font-black">
                                        {{ tr.name.charAt(0).toUpperCase() }}
                                    </span>
                                    {{ tr.name }}
                                </span>
                            </div>
                        </div>

                        <!-- My Submitted Output -->
                        <div v-if="task.my_outputs?.length" class="space-y-2">
                            <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">My Submitted Output</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                <div v-for="img in task.my_outputs" :key="img.id"
                                    class="relative group aspect-square rounded-xl overflow-hidden border-2 border-emerald-200 hover:border-emerald-400 transition bg-emerald-50">
                                    <a :href="img.present_image_url" target="_blank" class="block w-full h-full">
                                        <img :src="img.present_image_url" alt="My Output" class="w-full h-full object-cover"/>
                                    </a>
                                    <div class="absolute top-1 right-1 bg-emerald-500 text-white text-[9px] font-black px-1.5 py-0.5 rounded">MINE</div>
                                    <button
                                        @click="confirmDeleteOutput(img)"
                                        class="absolute bottom-2 right-2 w-7 h-7 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-lg"
                                        title="Delete"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- File Upload -->
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Upload Your Output</p>

                            <label
                                class="block rounded-xl border-2 border-dashed transition-all cursor-pointer text-center py-6 px-4"
                                :class="isDragging
                                    ? 'border-orange-400 bg-orange-50'
                                    : 'border-gray-200 hover:border-orange-300 hover:bg-orange-50/30'"
                                @dragover.prevent="isDragging = true"
                                @dragleave="isDragging = false"
                                @drop.prevent="onDrop"
                            >
                                <input type="file" accept="image/*" class="hidden" multiple @change="onFileInput" />
                                <div class="flex flex-col items-center gap-1">
                                    <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center mb-1">
                                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                        </svg>
                                    </div>
                                    <p class="text-xs font-bold text-gray-600">Click or drag images here</p>
                                    <p class="text-[10px] text-gray-400">Max 2MB per image</p>
                                </div>
                            </label>

                            <!-- Preview list -->
                            <div v-if="previews.length" class="mt-3 space-y-2">
                                <div
                                    v-for="(file, i) in previews" :key="i"
                                    class="flex items-center gap-3 bg-gray-50 rounded-xl border border-gray-100 px-3 py-2.5"
                                >
                                    <img :src="file.url" class="w-10 h-10 rounded object-cover"/>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-bold text-gray-700 truncate">{{ file.name }}</p>
                                        <p class="text-[10px] text-gray-400">{{ file.size }}</p>
                                    </div>
                                    <button
                                        @click="removeFile(i)"
                                        class="text-gray-300 hover:text-red-400 transition text-xs"
                                    >✕</button>
                                </div>
                                <button
                                    @click="submitFiles"
                                    :disabled="form.processing"
                                    class="w-full py-2 bg-orange-500 text-white text-xs font-bold rounded-lg hover:bg-orange-600 transition disabled:opacity-50"
                                >
                                    {{ form.processing ? 'Uploading...' : 'Submit Output' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                </div>
            </div>
        
        </div>

        <!-- Delete Modal -->
        <DeleteModal
            :show="showDeleteModal"
            title="Delete Output Image"
            message="Are you sure you want to delete this output image? This action cannot be undone."
            :processing="deleteOutputForm.processing"
            @confirm="handleDeleteOutput"
            @cancel="showDeleteModal = false"
        />

    </div>
    </AuthenticatedLayout>
</template>