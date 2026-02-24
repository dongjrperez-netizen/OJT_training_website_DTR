<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});
</script>

<template>
    <Head title="Web Daily Time Record" />

    <div class="min-h-screen bg-gray-50 flex flex-col items-center justify-between py-12 px-4">
        
        <div class="flex flex-col items-center">
           <div class="bg-white px-10 py-4 rounded-full shadow-md border border-gray-50 mb-12 flex items-center justify-center">
                <img 
                    src="/storage/logo/rwebsolution.png" 
                    alt="Web Solutions Corp" 
                    class="h-12 w-auto object-contain"
                >
            </div>

            <div class="text-center">
                <div class="flex items-center justify-center gap-4 mb-4">
                    <img 
                        src="/storage/logo/OJT.png" 
                        alt="OJT Logo" 
                        class="h-20 w-auto object-contain"
                    >
                    <h1 class="text-4xl font-extrabold text-[#1a1a1a] tracking-tight">
                        Web Daily Time Record
                    </h1>
                </div>

                <p class="text-gray-500 text-xl leading-relaxed">
                    Efficient time tracking and attendance management system <br class="hidden md:block">
                    designed for modern workplaces
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full max-w-4xl mt-12">

            <!-- Intern Card -->
            <div class="bg-white p-10 rounded-3xl shadow-sm border border-gray-100 flex flex-col items-center text-center relative pt-20">
                <div class="absolute -top-12 left-1/2 -translate-x-1/2">
                    <img src="/storage/logo/icons8-student-94 1.png" alt="Intern Icon" class="h-24 w-auto">
                </div>

                <h2 class="text-2xl font-bold text-gray-800 mb-2 mt-4">Intern (OJT)</h2>
                <p class="text-gray-400 text-sm leading-relaxed mb-10 px-2">
                    Access your time records, track attendance and manage your training schedule.
                </p>

                <div class="w-full space-y-4 mt-auto">
                    <Link
                        :href="route('login')"
                        class="w-full flex items-center justify-center gap-2 py-3.5 bg-gradient-to-r from-orange-400 to-orange-600 text-white font-bold rounded-xl shadow-md hover:opacity-90 transition"
                    >
                        Login <span class="text-lg">→</span>
                    </Link>

                    <Link
                        v-if="canRegister"
                        :href="route('application.index')"
                        class="w-full block py-3.5 bg-white text-orange-400 font-semibold rounded-xl border border-gray-100 shadow-sm hover:bg-gray-50 transition"
                    >
                        Create Account +
                    </Link>
                </div>
            </div>

            <!-- Supervisor Card -->
            <div class="bg-white p-10 rounded-3xl shadow-sm border border-gray-100 flex flex-col items-center text-center relative pt-20">
                <div class="absolute -top-12 left-1/2 -translate-x-1/2">
                    <img src="/storage/logo/icons8-manager-94 1.png" alt="Supervisor Icon" class="h-24 w-auto">
                </div>

                <h2 class="text-2xl font-bold text-gray-800 mb-2 mt-4">Supervisor</h2>
                <p class="text-gray-400 text-sm leading-relaxed mb-10 px-2">
                    Monitor team attendance, approve time records, and manage trainee schedules.
                </p>

                <div class="w-full space-y-4 mt-auto">
                    <Link
                        :href="route('login')"
                        class="w-full flex items-center justify-center gap-2 py-3.5 bg-gradient-to-r from-orange-400 to-orange-600 text-white font-bold rounded-xl shadow-md hover:opacity-90 transition"
                    >
                        Login <span class="text-lg">→</span>
                    </Link>

                    <!-- Invisible placeholder to match Intern card's two-button height -->
                    <div class="w-full py-3.5 invisible">placeholder</div>
                </div>
            </div>

        </div>

        <div class="mt-20 flex flex-col items-center gap-6">
            <div class="w-full h-px bg-gray-200 max-w-3xl mb-4"></div>
            <div class="flex gap-4">
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 transition">f</a>
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 transition">📸</a>
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 text-white hover:bg-black transition text-xs font-bold">X</a>
            </div>
        </div>

    </div>
</template>