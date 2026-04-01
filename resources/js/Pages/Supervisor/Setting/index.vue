<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const props = defineProps({
    supervisor: Object,
})

const activeTab = ref('info')

const infoForm = useForm({
    name:    props.supervisor?.name    ?? '',
    email:   props.supervisor?.email   ?? '',
    phone:   props.supervisor?.phone   ?? '',
    address: props.supervisor?.address ?? '',
})

const passwordForm = useForm({
    current_password:      '',
    password:              '',
    password_confirmation: '',
})

const submitInfo = () => {
    infoForm.put(route('supervisor.settings.info'), { preserveScroll: true })
}

const submitPassword = () => {
    passwordForm.put(route('supervisor.settings.password'), {
        preserveScroll: true,
        onSuccess: () => passwordForm.reset(),
    })
}

const initials = computed(() => {
    return (props.supervisor?.name ?? '?')
        .split(' ')
        .map(n => n[0])
        .slice(0, 2)
        .join('')
        .toUpperCase()
})

const navItems = [
    { key: 'info',     label: 'Basic Information', sub: 'Name',                    icon: 'user'     },
    { key: 'contact',  label: 'Contact Info',       sub: 'Email, Mobile',           icon: 'phone'    },
    { key: 'password', label: 'Change Password',    sub: 'Security & authentication', icon: 'lock'   },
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

                    <!-- Sidebar -->
                    <aside class="w-56 flex-shrink-0 space-y-3">

                        <!-- Profile card -->
                        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-5 text-center shadow-lg">
                            <div class="w-16 h-16 rounded-full bg-orange-500 flex items-center justify-center mx-auto mb-3 shadow-md">
                                <span class="text-white text-xl font-black">{{ initials }}</span>
                            </div>
                            <p class="text-white font-bold text-sm leading-tight">{{ supervisor?.name }}</p>
                            <p class="text-gray-400 text-xs mt-0.5">{{ supervisor?.department?.name ?? 'Supervisor' }}</p>
                            <div class="flex items-center justify-center gap-1.5 mt-3">
                                <span class="px-2.5 py-0.5 bg-orange-500 text-white text-xs font-bold rounded-full">
                                    Supervisor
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
                                :class="activeTab === item.key ? 'bg-orange-500 text-white' : 'text-gray-600 hover:bg-gray-50'"
                            >
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 transition-all"
                                    :class="activeTab === item.key ? 'bg-white/20' : 'bg-gray-100 group-hover:bg-orange-50'">
                                    <!-- user icon -->
                                    <svg v-if="item.icon === 'user'" class="w-4 h-4"
                                        :class="activeTab === item.key ? 'text-white' : 'text-orange-400'"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <!-- phone icon -->
                                    <svg v-if="item.icon === 'phone'" class="w-4 h-4"
                                        :class="activeTab === item.key ? 'text-white' : 'text-orange-400'"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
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

                                <svg v-if="activeTab !== item.key" class="w-4 h-4 text-gray-300 flex-shrink-0"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </nav>
                    </aside>

                    <!-- Main Content -->
                    <div class="flex-1 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                        <!-- Basic Information -->
                        <div v-if="activeTab === 'info'" class="p-8">
                            <div class="mb-6">
                                <h3 class="text-xl font-bold text-gray-900">Basic Information</h3>
                                <p class="text-sm text-gray-400 mt-0.5">Update your display name</p>
                            </div>
                            <form @submit.prevent="submitInfo" class="space-y-5 max-w-sm">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Full Name</label>
                                    <input
                                        v-model="infoForm.name"
                                        type="text"
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                    />
                                    <p v-if="infoForm.errors.name" class="text-red-500 text-xs mt-1">{{ infoForm.errors.name }}</p>
                                </div>
                                <div class="pt-1">
                                    <button type="submit" :disabled="infoForm.processing"
                                        class="px-8 py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold rounded-xl transition active:scale-95 shadow-sm shadow-orange-200 disabled:opacity-60">
                                        {{ infoForm.processing ? 'Saving...' : 'Save Changes' }}
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Contact Information -->
                        <div v-if="activeTab === 'contact'" class="p-8">
                            <div class="mb-6">
                                <h3 class="text-xl font-bold text-gray-900">Contact Information</h3>
                                <p class="text-sm text-gray-400 mt-0.5">Email, mobile number and address</p>
                            </div>
                            <form @submit.prevent="submitInfo" class="space-y-5 max-w-sm">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Email</label>
                                    <input
                                        v-model="infoForm.email"
                                        type="email"
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                    />
                                    <p v-if="infoForm.errors.email" class="text-red-500 text-xs mt-1">{{ infoForm.errors.email }}</p>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Mobile Number</label>
                                    <input
                                        v-model="infoForm.phone"
                                        type="text"
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                    />
                                    <p v-if="infoForm.errors.phone" class="text-red-500 text-xs mt-1">{{ infoForm.errors.phone }}</p>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Address</label>
                                    <input
                                        v-model="infoForm.address"
                                        type="text"
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                    />
                                    <p v-if="infoForm.errors.address" class="text-red-500 text-xs mt-1">{{ infoForm.errors.address }}</p>
                                </div>
                                <div class="pt-1">
                                    <button type="submit" :disabled="infoForm.processing"
                                        class="px-8 py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold rounded-xl transition active:scale-95 shadow-sm shadow-orange-200 disabled:opacity-60">
                                        {{ infoForm.processing ? 'Saving...' : 'Save Changes' }}
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Change Password -->
                        <div v-if="activeTab === 'password'" class="p-8">
                            <div class="mb-6">
                                <h3 class="text-xl font-bold text-gray-900">Change Password</h3>
                                <p class="text-sm text-gray-400 mt-0.5">Keep your account secure</p>
                            </div>
                            <form @submit.prevent="submitPassword" class="space-y-4 max-w-sm">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Current Password</label>
                                    <input v-model="passwordForm.current_password" type="password" placeholder="••••••••"
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"/>
                                    <p v-if="passwordForm.errors.current_password" class="text-red-500 text-xs mt-1">{{ passwordForm.errors.current_password }}</p>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">New Password</label>
                                    <input v-model="passwordForm.password" type="password" placeholder="••••••••"
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"/>
                                    <p v-if="passwordForm.errors.password" class="text-red-500 text-xs mt-1">{{ passwordForm.errors.password }}</p>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Confirm New Password</label>
                                    <input v-model="passwordForm.password_confirmation" type="password" placeholder="••••••••"
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"/>
                                    <p v-if="passwordForm.errors.password_confirmation" class="text-red-500 text-xs mt-1">{{ passwordForm.errors.password_confirmation }}</p>
                                </div>
                                <div class="pt-1">
                                    <button type="submit" :disabled="passwordForm.processing"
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
