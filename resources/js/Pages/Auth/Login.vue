<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    canResetPassword: { type: Boolean },
    status: { type: String },
    type: { type: String, default: 'ojt' }, // 'ojt' or 'supervisor'
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const showPassword = ref(false);

const isOJT = computed(() => props.type === 'ojt');
const pageTitle = computed(() => isOJT.value ? 'Login/Intern (OJT)' : 'Login/Supervisor');

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head :title="pageTitle" />

    <div class="min-h-screen flex bg-gray-100">

        <!-- LEFT PANEL -->
        <div class="flex-1 flex flex-col px-10 py-8 bg-gray-100 relative">

            <!-- Back Button -->
            <div class="mb-8">
                <Link href="/" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 transition">
                    ← Back
                </Link>
            </div>

            <!-- Welcome Text -->
            <div class="flex-1 flex flex-col justify-center max-w-sm mx-auto w-full">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-800 mb-1">Welcome back!</h1>
                    <p class="text-gray-400 text-sm">Login to access your account</p>
                </div>

                <!-- Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

                    <!-- Tab Label -->
                    <div class="mb-6">
                        <span class="text-xs font-bold tracking-widest text-gray-700 uppercase border-b-2 border-orange-500 pb-1">
                            LOG IN
                        </span>
                    </div>

                    <div v-if="status" class="mb-4 text-sm text-green-600 text-center">
                        {{ status }}
                    </div>

                    <form @submit.prevent="submit" class="space-y-4">

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input
                                v-model="form.email"
                                type="email"
                                placeholder="your.email@example.com"
                                required
                                autofocus
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition placeholder-gray-300"
                            />
                            <InputError class="mt-1" :message="form.errors.email" />
                        </div>

                        <!-- Password -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <div class="relative">
                                <input
                                    v-model="form.password"
                                    :type="showPassword ? 'text' : 'password'"
                                    placeholder="Enter your password"
                                    required
                                    class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition placeholder-gray-300 pr-10"
                                />
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                >
                                    <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 4.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>
                            <InputError class="mt-1" :message="form.errors.password" />
                        </div>

                        <!-- Remember + Forgot -->
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                                <Checkbox name="remember" v-model:checked="form.remember" />
                                Remember me
                            </label>
                            <Link
                                v-if="canResetPassword"
                                :href="route('password.request')"
                                class="text-sm text-orange-500 hover:text-orange-600 transition"
                            >
                                Forget Password?
                            </Link>
                        </div>

                        <!-- Submit -->
                        <button
                            type="submit"
                            :disabled="form.processing"
                            :class="{ 'opacity-60 cursor-not-allowed': form.processing }"
                            class="w-full py-3 rounded-xl bg-gradient-to-r from-orange-400 to-orange-600 text-white font-bold text-sm shadow-md hover:opacity-90 transition"
                        >
                            Login
                        </button>

                        <!-- Divider -->
                        <div v-if="isOJT" class="flex items-center gap-3 my-1">
                            <div class="flex-1 h-px bg-gray-100"></div>
                            <span class="text-xs text-gray-400">Or</span>
                            <div class="flex-1 h-px bg-gray-100"></div>
                        </div>

                        <!-- Register (Only for OJT) -->
                        <p v-if="isOJT" class="text-center text-sm text-gray-500">
                            Don't have an account?
                            <Link :href="route('application.index')" class="text-orange-500 font-medium hover:underline">
                                Create Account
                            </Link>
                        </p>

                    </form>
                </div>
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="hidden md:flex w-[45%] bg-gradient-to-br from-orange-400 via-orange-500 to-orange-600 flex-col items-end justify-start p-8 relative overflow-hidden">

                    <!-- Decorative circles -->
                    <div class="absolute bottom-0 left-0 w-72 h-72 bg-orange-300 opacity-30 rounded-full translate-y-1/3 -translate-x-1/3"></div>
                    <div class="absolute bottom-20 right-0 w-48 h-48 bg-orange-300 opacity-20 rounded-full translate-x-1/4"></div>

                    <!-- Logo pill -->
                    <div class="bg-white rounded-full px-10 py-4 flex items-center justify-center shadow-lg z-10 mb-auto 
                    w-[400px] h-[100px] border border-gray-50"> 
            <img 
               src="/images/logo/rwebsolution.png"
                alt="Logo" 
                class="h-full w-full object-contain" 
            /> 
        </div>

            <!-- Center content -->
            <div class="flex flex-col items-center justify-center flex-1 w-full z-10 text-center px-6">
                <div class="mb-6">
                    <!-- Clock icon -->
                    <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-extrabold text-white mb-3 leading-tight">Track Your Time Efficiently</h2>
                    <p class="text-white text-opacity-80 text-sm leading-relaxed">
                        Manage your internship hours, view attendance<br>records, and stay on top of your training<br>schedule.
                    </p>
                </div>
            </div>

        </div>
    </div>
</template>