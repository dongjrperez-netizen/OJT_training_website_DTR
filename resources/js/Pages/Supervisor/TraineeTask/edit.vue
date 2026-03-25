<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm, router } from '@inertiajs/vue3'
import { ref } from 'vue'
import axios from 'axios'

const props = defineProps({
    task:     Object,
    trainees: Array,
})

const form = useForm({
    task:               props.task.task,
    description:        props.task.description,
    trainee_ids:        props.task.assigned_trainees.map(t => t.id),
    priority:           props.task.priority,
    deadline:           props.task.deadline,
    status:             props.task.status,
    images:             [],
    deleted_image_ids:  [],
})

// Existing saved images (from DB)
const existingImages = ref(props.task.images ?? [])

// New image previews (not yet saved)
const newPreviews = ref([])

// --- Delete an already-saved image ---
const deletingImageId = ref(null)

const removeExistingImage = async (image) => {
    if (! confirm(`Remove "${image.original_name}"?`)) return

    deletingImageId.value = image.id

    try {
        await axios.delete(route('task.image.destroy', image.id))
        existingImages.value = existingImages.value.filter(i => i.id !== image.id)
    } catch {
        alert('Failed to delete image. Please try again.')
    } finally {
        deletingImageId.value = null
    }
}

// --- New image selection ---
const onImagesSelected = (e) => {
    const files     = Array.from(e.target.files)
    const valid     = files.filter(f => f.size <= 2 * 1024 * 1024)
    const oversized = files.filter(f => f.size > 2 * 1024 * 1024)

    if (oversized.length) {
        alert(`${oversized.map(f => f.name).join(', ')} exceeded 2MB and were skipped.`)
    }

    const merged    = [...(form.images ?? []), ...valid]
    form.images     = merged

    newPreviews.value = merged.map(f => ({
        name: f.name,
        size: (f.size / 1024).toFixed(1) + ' KB',
        url:  URL.createObjectURL(f),
    }))

    e.target.value = ''
}

const removeNewPreview = (index) => {
    newPreviews.value.splice(index, 1)
    const updated = Array.from(form.images)
    updated.splice(index, 1)
    form.images = updated
}

const submit = () => {
    form.transform((data) => ({
        ...data,
        _method: 'put'
    })).post(route('task.update', props.task.id), {
        forceFormData: true
    })
}

const priorityOptions = [
    { value: 'low',      label: 'Low',      dot: 'bg-emerald-400', text: 'text-emerald-600' },
    { value: 'medium',   label: 'Medium',   dot: 'bg-amber-400',   text: 'text-amber-600'   },
    { value: 'high',     label: 'High',     dot: 'bg-rose-500',    text: 'text-rose-600'    },
    { value: 'critical', label: 'Critical', dot: 'bg-red-600',     text: 'text-red-700'     },
]

const statusOptions = [
    { value: 'pending',     label: 'Pending'     },
    { value: 'in_progress', label: 'In Progress' },
    { value: 'completed',   label: 'Completed'   },
    { value: 'revision',    label: 'Revision'    },
]
</script>

<template>
    <Head title="Edit Task" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <button @click="router.visit(route('task.index'))" class="text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <div>
                    <h2 class="font-semibold text-xl text-black leading-tight">Edit Task</h2>
                    <div class="w-10 h-0.5 bg-orange-500 rounded-full mt-0.5"></div>
                </div>
            </div>
        </template>

        <div class="py-6 bg-gray-50 min-h-screen">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                    <!-- LEFT -->
                    <div class="lg:col-span-2 space-y-4">

                        <!-- Task Name -->
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                            <label class="block text-[10px] font-black text-black uppercase tracking-widest mb-2">Task Name</label>
                            <input v-model="form.task" type="text" placeholder="Enter task name..."
                                class="w-full text-sm font-semibold text-gray-800 placeholder-gray-300 border-0 border-b border-gray-100 focus:border-orange-400 focus:ring-0 pb-2 bg-transparent transition-colors outline-none"/>
                            <p v-if="form.errors.task" class="text-red-500 text-[11px] mt-1.5 font-medium">{{ form.errors.task }}</p>
                        </div>

                        <!-- Description -->
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                            <label class="block text-[10px] font-black text-black uppercase tracking-widest mb-2">Description</label>
                            <textarea v-model="form.description" rows="5" placeholder="Describe what needs to be done..."
                                class="w-full text-sm text-gray-700 placeholder-gray-300 border-0 focus:ring-0 bg-transparent resize-none outline-none leading-relaxed"></textarea>
                            <p v-if="form.errors.description" class="text-red-500 text-[11px] mt-1 font-medium">{{ form.errors.description }}</p>
                        </div>

                        <!-- Deadline + Priority -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                                <label class="block text-[10px] font-black text-black uppercase tracking-widest mb-2">Deadline</label>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <input v-model="form.deadline" type="date"
                                        class="flex-1 text-sm font-semibold text-gray-700 border-0 focus:ring-0 bg-transparent outline-none"/>
                                </div>
                                <p v-if="form.errors.deadline" class="text-red-500 text-[11px] mt-1.5 font-medium">{{ form.errors.deadline }}</p>
                            </div>

                            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                                <label class="block text-[10px] font-black text-black uppercase tracking-widest mb-3">Priority</label>
                                <div class="flex flex-wrap gap-2">
                                    <button v-for="p in priorityOptions" :key="p.value" type="button" @click="form.priority = p.value"
                                        class="flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase border transition-all"
                                        :class="form.priority === p.value
                                            ? `border-current ${p.text} shadow-sm ring-1 ring-current ring-opacity-20`
                                            : 'border-gray-200 text-gray-400 hover:border-gray-300'">
                                        <span :class="p.dot" class="w-1.5 h-1.5 rounded-full"></span>
                                        {{ p.label }}
                                    </button>
                                </div>
                                <p v-if="form.errors.priority" class="text-red-500 text-[11px] mt-2 font-medium">{{ form.errors.priority }}</p>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                            <label class="block text-[10px] font-black text-black uppercase tracking-widest mb-3">Status</label>
                            <div class="flex flex-wrap gap-2">
                                <button v-for="s in statusOptions" :key="s.value" type="button" @click="form.status = s.value"
                                    class="px-3 py-1.5 rounded-lg text-[10px] font-black uppercase border transition-all"
                                    :class="form.status === s.value
                                        ? 'bg-gray-800 text-white border-gray-800'
                                        : 'border-gray-200 text-gray-400 hover:border-gray-300'">
                                    {{ s.label }}
                                </button>
                            </div>
                            <p v-if="form.errors.status" class="text-red-500 text-[11px] mt-2 font-medium">{{ form.errors.status }}</p>
                        </div>

                        <!-- Images -->
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                            <label class="block text-[10px] font-black text-black uppercase tracking-widest mb-1">
                                Attachments
                                <span class="ml-1 text-gray-400 font-normal normal-case tracking-normal">(max 2MB each)</span>
                            </label>
                            <p class="text-[11px] text-gray-400 mb-3">JPG, PNG, GIF, WEBP accepted</p>

                            <!-- Existing saved images -->
                            <div v-if="existingImages.length" class="mb-4">
                                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Saved images</p>
                                <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                                    <div v-for="img in existingImages" :key="img.id"
                                        class="relative group/img rounded-xl overflow-hidden border border-gray-100 aspect-square bg-gray-50">
                                        <!-- Use plain img src — works with asset() paths -->
                                        <img :src="img.url" :alt="img.original_name" class="w-full h-full object-cover"/>
                                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover/img:opacity-100 transition-opacity flex flex-col items-center justify-center gap-1 p-1">
                                            <p class="text-white text-[9px] font-semibold text-center line-clamp-2">{{ img.original_name }}</p>
                                            <p class="text-white/70 text-[9px]">{{ (img.size / 1024).toFixed(1) }} KB</p>
                                        </div>
                                        <!-- Delete spinner or X -->
                                        <button type="button" @click.stop="removeExistingImage(img)"
                                            :disabled="deletingImageId === img.id"
                                            class="absolute top-1 right-1 w-5 h-5 bg-red-500 hover:bg-red-600 text-white rounded-full text-[10px] font-bold flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition-opacity disabled:opacity-60">
                                            <svg v-if="deletingImageId === img.id" class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                                            </svg>
                                            <span v-else>✕</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Upload new images -->
                            <label class="flex flex-col items-center justify-center w-full h-24 border-2 border-dashed border-gray-200 rounded-xl cursor-pointer hover:border-orange-300 hover:bg-orange-50 transition-colors group">
                                <svg class="w-6 h-6 text-gray-300 group-hover:text-orange-400 transition-colors mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-xs text-gray-400 group-hover:text-orange-500 font-medium transition-colors">Add more images</span>
                                <input type="file" accept="image/*" multiple class="hidden" @change="onImagesSelected"/>
                            </label>

                            <!-- New previews -->
                            <div v-if="newPreviews.length" class="mt-3">
                                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">New — not saved yet</p>
                                <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                                    <div v-for="(img, i) in newPreviews" :key="i"
                                        class="relative group/img rounded-xl overflow-hidden border border-orange-100 aspect-square bg-orange-50">
                                        <img :src="img.url" :alt="img.name" class="w-full h-full object-cover"/>
                                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover/img:opacity-100 transition-opacity flex flex-col items-center justify-center gap-1 p-1">
                                            <p class="text-white text-[9px] font-semibold text-center line-clamp-2">{{ img.name }}</p>
                                            <p class="text-white/70 text-[9px]">{{ img.size }}</p>
                                        </div>
                                        <button type="button" @click.stop="removeNewPreview(i)"
                                            class="absolute top-1 right-1 w-5 h-5 bg-red-500 hover:bg-red-600 text-white rounded-full text-[10px] font-bold flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition-opacity">
                                            ✕
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <p v-if="form.errors.images" class="text-red-500 text-[11px] mt-2 font-medium">{{ form.errors.images }}</p>
                        </div>

                    </div>

                    <!-- RIGHT: Assign + Status + Actions -->
                    <div class="space-y-4">

                        <!-- Assign To -->
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                            <div class="px-5 py-4 border-b border-gray-100">
                                <p class="text-[10px] font-black text-black uppercase tracking-widest">Assign To</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ form.trainee_ids.length }} selected</p>
                            </div>
                            <div class="divide-y divide-gray-50 max-h-72 overflow-y-auto">
                                <label v-for="trainee in trainees" :key="trainee.id"
                                    class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 cursor-pointer transition-colors">
                                    <input type="checkbox" :value="trainee.id" v-model="form.trainee_ids"
                                        class="w-4 h-4 rounded border-gray-300 text-orange-500 focus:ring-orange-400"/>
                                    <span class="w-7 h-7 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-[10px] font-black flex-shrink-0">
                                        {{ trainee.name.charAt(0).toUpperCase() }}
                                    </span>
                                    <span class="text-xs font-semibold text-gray-700 truncate">{{ trainee.name }}</span>
                                </label>
                                <div v-if="!trainees.length" class="px-5 py-8 text-center text-gray-400">
                                    <p class="text-2xl mb-1">👤</p>
                                    <p class="text-xs font-medium">No active trainees</p>
                                </div>
                            </div>
                            <p v-if="form.errors.trainee_ids" class="px-5 pb-3 text-red-500 text-[11px] font-medium">{{ form.errors.trainee_ids }}</p>
                        </div>

                        <!-- Actions -->
                        <div class="flex flex-col gap-2">
                            <button type="submit" :disabled="form.processing"
                                class="w-full py-3 bg-black text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-gray-800 transition disabled:opacity-50 flex items-center justify-center gap-2">
                                <svg v-if="form.processing" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                                </svg>
                                {{ form.processing ? 'Saving...' : 'Save Changes' }}
                            </button>
                            <button type="button" @click="router.visit(route('task.index'))"
                                class="w-full py-3 bg-white text-gray-500 text-xs font-bold rounded-xl border border-gray-200 hover:bg-gray-50 transition">
                                Discard
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>