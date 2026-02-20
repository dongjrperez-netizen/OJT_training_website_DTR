<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const props = defineProps({
    trainee:          Object,
    traineeHours:     Object,
    emergencyContact: Object,
})

const hoursForm = useForm({
    requiredhours: props.traineeHours?.requiredhours ?? '',
})

const contactForm = useForm({
    name:         props.emergencyContact?.name         ?? '',
    phonenumber:  props.emergencyContact?.phonenumber  ?? '',
    relationship: props.emergencyContact?.relationship ?? '',
    address:      props.emergencyContact?.address      ?? '',
})

const showContactForm = ref(false)
const isEditContact   = ref(!!props.emergencyContact)

const submitHours = () => {
    hoursForm.put(route('trainee.hours.update'), {
        preserveScroll: true,
    })
}

const submitContact = () => {
    if (props.emergencyContact) {
        contactForm.put(route('trainee.emergency.update', props.emergencyContact.id), {
            preserveScroll: true,
            onSuccess: () => { showContactForm.value = false }
        })
    } else {
        contactForm.post(route('trainee.emergency.store'), {
            preserveScroll: true,
            onSuccess: () => { showContactForm.value = false }
        })
    }
}

const progressPercent = computed(() => {
    const required = parseFloat(props.traineeHours?.requiredhours) || 0
    const current  = parseFloat(props.traineeHours?.currenthours)  || 0
    if (!required) return 0
    return Math.min(Math.round((current / required) * 100), 100)
})

const genderIcon = props.trainee?.gender?.toLowerCase() === 'female' ? '♀' : '♂'

const initials = computed(() => {
    if (!props.trainee?.name) return '?'
    return props.trainee.name.split(' ').map(n => n[0]).slice(0, 2).join('').toUpperCase()
})
</script>

<template>
    <Head title="Settings" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">Settings</h2>
        </template>

        <div class="py-8 bg-gray-50 min-h-screen">
            <div class="max-w-2xl mx-auto px-4 space-y-5">

                <!-- Profile Card -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <!-- Top accent bar -->
                    <div class="h-1.5 bg-gradient-to-r from-indigo-500 via-violet-500 to-purple-500"></div>

                    <div class="p-6">
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-5">Profile</p>

                        <div class="flex items-center gap-5">
                            <!-- Avatar -->
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center flex-shrink-0 shadow-md">
                                <span class="text-white text-xl font-black">{{ initials }}</span>
                            </div>

                            <div class="flex-1 min-w-0">
                                <h3 class="text-lg font-bold text-gray-900 truncate">{{ trainee?.name }}</h3>
                                <p class="text-sm text-gray-500 truncate">{{ trainee?.email }}</p>
                                <span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded-full text-xs font-bold"
                                    :class="trainee?.status === 'active' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'">
                                    <span class="w-1.5 h-1.5 rounded-full"
                                        :class="trainee?.status === 'active' ? 'bg-green-500' : 'bg-yellow-500'"></span>
                                    {{ trainee?.status ?? 'Pending' }}
                                </span>
                            </div>
                        </div>

                        <!-- Info Grid -->
                        <div class="mt-5 grid grid-cols-2 gap-3">
                            <div class="bg-gray-50 rounded-xl p-3">
                                <p class="text-xs text-gray-400 font-medium mb-0.5">Gender</p>
                                <p class="text-sm font-semibold text-gray-700">{{ trainee?.gender ?? '—' }}</p>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-3">
                                <p class="text-xs text-gray-400 font-medium mb-0.5">Phone</p>
                                <p class="text-sm font-semibold text-gray-700">{{ trainee?.phonenumber ?? '—' }}</p>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-3 col-span-2">
                                <p class="text-xs text-gray-400 font-medium mb-0.5">School</p>
                                <p class="text-sm font-semibold text-gray-700">{{ trainee?.school ?? '—' }}</p>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-3 col-span-2">
                                <p class="text-xs text-gray-400 font-medium mb-0.5">Address</p>
                                <p class="text-sm font-semibold text-gray-700">{{ trainee?.address ?? '—' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Required Hours Card -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="h-1.5 bg-gradient-to-r from-emerald-400 to-teal-500"></div>

                    <div class="p-6">
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-5">OJT Hours</p>

                        <!-- Hours Summary -->
                        <div class="grid grid-cols-3 gap-3 mb-5">
                            <div class="text-center bg-indigo-50 rounded-xl p-3">
                                <p class="text-2xl font-black text-indigo-600">{{ traineeHours?.requiredhours ?? '—' }}</p>
                                <p class="text-xs text-indigo-400 font-medium mt-0.5">Required</p>
                            </div>
                            <div class="text-center bg-emerald-50 rounded-xl p-3">
                                <p class="text-2xl font-black text-emerald-600">{{ traineeHours?.currenthours ?? '0' }}</p>
                                <p class="text-xs text-emerald-400 font-medium mt-0.5">Completed</p>
                            </div>
                            <div class="text-center bg-orange-50 rounded-xl p-3">
                                <p class="text-2xl font-black text-orange-500">{{ traineeHours?.remaininghours ?? '—' }}</p>
                                <p class="text-xs text-orange-400 font-medium mt-0.5">Remaining</p>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div v-if="traineeHours?.requiredhours" class="mb-5">
                            <div class="flex justify-between text-xs text-gray-400 mb-1.5">
                                <span>Progress</span>
                                <span class="font-bold text-indigo-600">{{ progressPercent }}%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5">
                                <div class="h-2.5 rounded-full bg-gradient-to-r from-indigo-500 to-violet-500 transition-all duration-500"
                                    :style="{ width: progressPercent + '%' }"></div>
                            </div>
                        </div>

                        <!-- Required Hours Input -->
                        <form @submit.prevent="submitHours">
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Set Required Hours
                            </label>
                            <div class="flex gap-2">
                                <input
                                    v-model="hoursForm.requiredhours"
                                    type="number"
                                    min="1"
                                    placeholder="e.g. 486"
                                    class="flex-1 rounded-xl border-gray-200 shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500"
                                />
                                <button
                                    type="submit"
                                    :disabled="hoursForm.processing"
                                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl transition disabled:opacity-60 active:scale-95">
                                    Save
                                </button>
                            </div>
                            <p v-if="hoursForm.errors.requiredhours" class="text-red-500 text-xs mt-1">
                                {{ hoursForm.errors.requiredhours }}
                            </p>
                        </form>
                    </div>
                </div>

                <!-- Emergency Contact Card -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="h-1.5 bg-gradient-to-r from-rose-400 to-pink-500"></div>

                    <div class="p-6">
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-5">Emergency Contact</p>

                        <!-- Contact exists — display it -->
                        <template v-if="emergencyContact && !showContactForm">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-xl bg-rose-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-bold text-gray-800">{{ emergencyContact.name }}</p>
                                    <p class="text-sm text-rose-500 font-medium">{{ emergencyContact.relationship }}</p>
                                    <p class="text-sm text-gray-500 mt-1">{{ emergencyContact.phonenumber }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5 truncate">{{ emergencyContact.address }}</p>
                                </div>
                            </div>
                            <button
                                @click="showContactForm = true"
                                class="mt-4 w-full py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-bold rounded-xl transition">
                                Edit Contact
                            </button>
                        </template>

                        <!-- No contact yet -->
                        <template v-else-if="!emergencyContact && !showContactForm">
                            <div class="text-center py-6">
                                <div class="w-14 h-14 bg-rose-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-7 h-7 text-rose-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                    </svg>
                                </div>
                                <p class="text-sm text-gray-500 font-medium">No emergency contact added</p>
                                <p class="text-xs text-gray-400 mt-1">Add someone we can contact in case of emergency</p>
                                <button
                                    @click="showContactForm = true"
                                    class="mt-4 px-5 py-2.5 bg-rose-500 hover:bg-rose-600 text-white text-sm font-bold rounded-xl transition active:scale-95">
                                    + Add Contact Person
                                </button>
                            </div>
                        </template>

                        <!-- Contact Form -->
                        <form v-if="showContactForm" @submit.prevent="submitContact" class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                                <input v-model="contactForm.name" type="text" placeholder="Juan Dela Cruz"
                                    class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:ring-rose-500 focus:border-rose-500" />
                                <p v-if="contactForm.errors.name" class="text-red-500 text-xs mt-1">{{ contactForm.errors.name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Relationship</label>
                                <input v-model="contactForm.relationship" type="text" placeholder="Parent, Sibling, Guardian..."
                                    class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:ring-rose-500 focus:border-rose-500" />
                                <p v-if="contactForm.errors.relationship" class="text-red-500 text-xs mt-1">{{ contactForm.errors.relationship }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                <input v-model="contactForm.phonenumber" type="text" placeholder="09XX XXX XXXX"
                                    class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:ring-rose-500 focus:border-rose-500" />
                                <p v-if="contactForm.errors.phonenumber" class="text-red-500 text-xs mt-1">{{ contactForm.errors.phonenumber }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                                <input v-model="contactForm.address" type="text" placeholder="Street, City, Province"
                                    class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:ring-rose-500 focus:border-rose-500" />
                                <p v-if="contactForm.errors.address" class="text-red-500 text-xs mt-1">{{ contactForm.errors.address }}</p>
                            </div>

                            <div class="flex gap-2 pt-1">
                                <button type="button" @click="showContactForm = false"
                                    class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-bold rounded-xl transition">
                                    Cancel
                                </button>
                                <button type="submit" :disabled="contactForm.processing"
                                    class="flex-1 py-2.5 bg-rose-500 hover:bg-rose-600 text-white text-sm font-bold rounded-xl transition disabled:opacity-60 active:scale-95">
                                    {{ emergencyContact ? 'Update' : 'Save Contact' }}
                                </button>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>