<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const props = defineProps({
    trainee:          Object,
    traineeHours:     Object,
    emergencyContact: Object,
})

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
})

const personalForm = useForm({
    first_name: props.trainee?.first_name ?? '',
    last_name: props.trainee?.last_name ?? '',
    middle_name: props.trainee?.middle_name ?? '',
    gender: props.trainee?.gender ?? '',
    school_id: props.trainee?.school_id ?? '',
    school: props.trainee?.school ?? '',
    course: props.trainee?.course ?? '',
    phonenumber: props.trainee?.phonenumber ?? '',
    address: props.trainee?.address ?? '',
})

const contactForm = useForm({
    name:         props.emergencyContact?.name         ?? '',
    phonenumber:  props.emergencyContact?.phonenumber  ?? '',
    relationship: props.emergencyContact?.relationship ?? '',
    address:      props.emergencyContact?.address      ?? '',
})

const activeTab     = ref('personal')
const showContactForm = ref(false)

const submitPersonalInfo = () => {
    personalForm.put(route('trainee.personal.update'), {
        preserveScroll: true,
    })
}

const submitPassword = () => {
    passwordForm.put(route('trainee.password.update'), {
        preserveScroll: true,
        onSuccess: () => {
            passwordForm.reset()
        },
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

const initials = computed(() => {
    const parts = [props.trainee?.first_name, props.trainee?.last_name]
    return parts.filter(Boolean).map(n => n[0]).join('').toUpperCase() || '?'
})

const fullName = computed(() => {
    return [props.trainee?.first_name, props.trainee?.middle_name, props.trainee?.last_name]
        .filter(Boolean).join(' ')
})

const navItems = [
    { key: 'personal',   label: 'Personal Info',    sub: 'Name, Contact, Address',    icon: 'user' },
    { key: 'account',    label: 'Account Details',  sub: 'Role, Department, ID',       icon: 'briefcase' },
    { key: 'password',   label: 'Change Password',  sub: 'Security & authentication',  icon: 'lock' },
]
</script>

<template>
    <Head title="Settings" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Settings</h2>
        </template>

        <div class="py-8 bg-gray-50 min-h-screen">
            <div class="max-w-5xl mx-auto px-4">
                <div class="flex gap-6 items-start">

                    <!-- ── Sidebar ── -->
                    <aside class="w-56 flex-shrink-0 space-y-3">

                        <!-- Profile card -->
                        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-5 text-center shadow-lg">
                            <!-- Avatar -->
                            <div class="w-16 h-16 rounded-full bg-orange-500 flex items-center justify-center mx-auto mb-3 shadow-md">
                                <span class="text-white text-xl font-black">{{ initials }}</span>
                            </div>
                            <p class="text-white font-bold text-sm leading-tight">{{ fullName }}</p>
                            <p class="text-gray-400 text-xs mt-0.5">
                                {{ trainee?.position ?? 'Intern (OJT)' }}
                            </p>
                            <div class="flex items-center justify-center gap-1.5 mt-3">
                                <span class="px-2.5 py-0.5 bg-orange-500 text-white text-xs font-bold rounded-full">
                                    Student
                                </span>
                                <span class="flex items-center gap-1 px-2.5 py-0.5 bg-green-500/20 text-green-400 text-xs font-bold rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-400 inline-block"></span>
                                    Active
                                </span>
                            </div>
                        </div>

                        <!-- Nav -->
                        <nav class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <button
                                v-for="item in navItems"
                                :key="item.key"
                                @click="activeTab = item.key"
                                class="w-full flex items-center gap-3 px-4 py-3.5 text-left transition-all group border-b border-gray-50 last:border-0"
                                :class="activeTab === item.key
                                    ? 'bg-orange-500 text-white'
                                    : 'text-gray-600 hover:bg-gray-50'"
                            >
                                <!-- Icon -->
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 transition-all"
                                    :class="activeTab === item.key ? 'bg-white/20' : 'bg-gray-100 group-hover:bg-orange-50'">
                                    <!-- user icon -->
                                    <svg v-if="item.icon === 'user'" class="w-4 h-4"
                                        :class="activeTab === item.key ? 'text-white' : 'text-orange-400'"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <!-- briefcase icon -->
                                    <svg v-if="item.icon === 'briefcase'" class="w-4 h-4"
                                        :class="activeTab === item.key ? 'text-white' : 'text-blue-400'"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <!-- lock icon -->
                                    <svg v-if="item.icon === 'lock'" class="w-4 h-4"
                                        :class="activeTab === item.key ? 'text-white' : 'text-gray-400'"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold leading-tight truncate"
                                        :class="activeTab === item.key ? 'text-white' : 'text-gray-700'">
                                        {{ item.label }}
                                    </p>
                                    <p class="text-xs mt-0.5 truncate"
                                        :class="activeTab === item.key ? 'text-white/70' : 'text-gray-400'">
                                        {{ item.sub }}
                                    </p>
                                </div>

                                <!-- Arrow -->
                                <svg v-if="activeTab !== item.key" class="w-4 h-4 text-gray-300 flex-shrink-0"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </nav>
                    </aside>

                    <!-- ── Main Content ── -->
                    <div class="flex-1 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                        <!-- ── Personal Info Tab ── -->
                        <div v-if="activeTab === 'personal'" class="p-8">
                            <form @submit.prevent="submitPersonalInfo" class="space-y-5">
                                <!-- Row 1: First / Last / Middle -->
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">First Name</label>
                                        <input
                                            v-model="personalForm.first_name"
                                            type="text"
                                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                        />
                                        <p v-if="personalForm.errors.first_name" class="text-red-500 text-xs mt-1">
                                            {{ personalForm.errors.first_name }}
                                        </p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Last Name</label>
                                        <input
                                            v-model="personalForm.last_name"
                                            type="text"
                                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                        />
                                        <p v-if="personalForm.errors.last_name" class="text-red-500 text-xs mt-1">
                                            {{ personalForm.errors.last_name }}
                                        </p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Middle Name</label>
                                        <input
                                            v-model="personalForm.middle_name"
                                            type="text"
                                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                        />
                                    </div>
                                </div>

                                <!-- Row 2: Gender / Student Number / School -->
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Gender</label>
                                        <select
                                            v-model="personalForm.gender"
                                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition appearance-none"
                                        >
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                        <p v-if="personalForm.errors.gender" class="text-red-500 text-xs mt-1">
                                            {{ personalForm.errors.gender }}
                                        </p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Student Number</label>
                                        <input
                                            v-model="personalForm.school_id"
                                            type="text"
                                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                        />
                                        <p v-if="personalForm.errors.school_id" class="text-red-500 text-xs mt-1">
                                            {{ personalForm.errors.school_id }}
                                        </p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">School</label>
                                        <input
                                            v-model="personalForm.school"
                                            type="text"
                                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                        />
                                        <p v-if="personalForm.errors.school" class="text-red-500 text-xs mt-1">
                                            {{ personalForm.errors.school }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Row 3: Course / Phone / Address -->
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Course</label>
                                        <input
                                            v-model="personalForm.course"
                                            type="text"
                                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                        />
                                        <p v-if="personalForm.errors.course" class="text-red-500 text-xs mt-1">
                                            {{ personalForm.errors.course }}
                                        </p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Phone Number</label>
                                        <input
                                            v-model="personalForm.phonenumber"
                                            type="text"
                                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                        />
                                        <p v-if="personalForm.errors.phonenumber" class="text-red-500 text-xs mt-1">
                                            {{ personalForm.errors.phonenumber }}
                                        </p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Address</label>
                                        <input
                                            v-model="personalForm.address"
                                            type="text"
                                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                        />
                                        <p v-if="personalForm.errors.address" class="text-red-500 text-xs mt-1">
                                            {{ personalForm.errors.address }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Save -->
                                <div class="flex justify-end pt-2">
                                    <button
                                        type="submit"
                                        :disabled="personalForm.processing"
                                        class="px-8 py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold rounded-xl transition active:scale-95 shadow-sm shadow-orange-200 disabled:opacity-60"
                                    >
                                        {{ personalForm.processing ? 'Saving...' : 'Save Changes' }}
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- ── Account Details Tab ── -->
                        <div v-if="activeTab === 'account'" class="p-8">
                            <div class="mb-8">
                                <h3 class="text-xl font-bold text-gray-900">Account Details</h3>
                                <p class="text-sm text-gray-400 mt-0.5">Role, department and OJT hours</p>
                            </div>

                            <!-- Info grid -->
                            <div class="grid grid-cols-2 gap-4 mb-8">
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Email</p>
                                    <p class="text-sm font-semibold text-gray-700">{{ trainee?.email ?? '—' }}</p>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Position</p>
                                    <p class="text-sm font-semibold text-gray-700">{{ trainee?.department?.name ?? '—' }}</p>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Status</p>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold"
                                        :class="trainee?.status === 'active' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'">
                                        <span class="w-1.5 h-1.5 rounded-full"
                                            :class="trainee?.status === 'active' ? 'bg-green-500' : 'bg-yellow-500'"></span>
                                        {{ trainee?.status ?? 'Pending' }}
                                    </span>
                                </div>
                            </div>

                            <!-- OJT Hours -->
                            <div class="border-t border-gray-100 pt-6">
                                <h4 class="text-sm font-bold text-gray-700 mb-4">OJT Hours</h4>

                                <div class="grid grid-cols-3 gap-3 mb-5">
                                    <div class="text-center bg-indigo-50 rounded-xl p-4 border border-indigo-100">
                                        <p class="text-2xl font-black text-indigo-600">{{ trainee?.ojt_hours ?? '—' }}</p>
                                        <p class="text-xs text-indigo-400 font-semibold mt-1">Required</p>
                                    </div>
                                    <div class="text-center bg-emerald-50 rounded-xl p-4 border border-emerald-100">
                                        <p class="text-2xl font-black text-emerald-600">{{ traineeHours?.currenthours ?? '0' }}</p>
                                        <p class="text-xs text-emerald-400 font-semibold mt-1">Completed</p>
                                    </div>
                                    <div class="text-center bg-orange-50 rounded-xl p-4 border border-orange-100">
                                        <p class="text-2xl font-black text-orange-500">{{ (trainee?.ojt_hours ?? 0) - (traineeHours?.currenthours ?? 0) }}</p>
                                        <p class="text-xs text-orange-400 font-semibold mt-1">Remaining</p>
                                    </div>
                                </div>

                                <div v-if="trainee?.ojt_hours" class="mb-5">
                                    <div class="flex justify-between text-xs text-gray-400 mb-1.5">
                                        <span class="font-medium">Progress</span>
                                        <span class="font-bold text-orange-500">{{ Math.min(Math.round(((traineeHours?.currenthours ?? 0) / trainee.ojt_hours) * 100), 100) }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-2">
                                        <div class="h-2 rounded-full bg-gradient-to-r from-orange-400 to-orange-500 transition-all duration-500"
                                            :style="{ width: Math.min(Math.round(((traineeHours?.currenthours ?? 0) / trainee.ojt_hours) * 100), 100) + '%' }"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ── Change Password Tab ── -->
                        <div v-if="activeTab === 'password'" class="p-8">
                            <div class="mb-8">
                                <h3 class="text-xl font-bold text-gray-900">Change Password</h3>
                                <p class="text-sm text-gray-400 mt-0.5">Keep your account secure</p>
                            </div>

                            <form @submit.prevent="submitPassword" class="space-y-4 max-w-sm">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Current Password</label>
                                    <input 
                                        v-model="passwordForm.current_password"
                                        type="password" 
                                        placeholder="••••••••"
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition" 
                                    />
                                    <p v-if="passwordForm.errors.current_password" class="text-red-500 text-xs mt-1">
                                        {{ passwordForm.errors.current_password }}
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">New Password</label>
                                    <input 
                                        v-model="passwordForm.password"
                                        type="password" 
                                        placeholder="••••••••"
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition" 
                                    />
                                    <p v-if="passwordForm.errors.password" class="text-red-500 text-xs mt-1">
                                        {{ passwordForm.errors.password }}
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Confirm New Password</label>
                                    <input 
                                        v-model="passwordForm.password_confirmation"
                                        type="password" 
                                        placeholder="••••••••"
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition" 
                                    />
                                    <p v-if="passwordForm.errors.password_confirmation" class="text-red-500 text-xs mt-1">
                                        {{ passwordForm.errors.password_confirmation }}
                                    </p>
                                </div>
                                <div class="pt-1">
                                    <button 
                                        type="submit"
                                        :disabled="passwordForm.processing"
                                        class="px-8 py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold rounded-xl transition active:scale-95 shadow-sm shadow-orange-200 disabled:opacity-60">
                                        {{ passwordForm.processing ? 'Updating...' : 'Update Password' }}
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>