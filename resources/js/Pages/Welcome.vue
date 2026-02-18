<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <Head title="OJT DTR System" />

    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">

        <!-- Top Navigation -->
        <div class="flex justify-between items-center px-8 py-6">
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                OJT DTR System
            </h1>

            <div class="flex items-center gap-3">
                <Link
                    v-if="$page.props.auth.user"
                    :href="route('dashboard')"
                    class="px-5 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition"
                >
                    Dashboard
                </Link>

                <Link 
                    v-if="$page.props.auth.user"
                    href="/logout" 
                    method="post" 
                    as="button" 
                    class="px-5 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition"
                >
                    Logout
                </Link>

                <template v-else>
                    <Link
                        :href="route('login')"
                        class="px-5 py-2 bg-gray-800 text-white rounded-lg shadow hover:bg-gray-900 transition"
                    >
                        Login
                    </Link>
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="px-5 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition"
                    >
                        Register
                    </Link>
                </template>
            </div>
        </div>

        <!-- Hero Section -->
        <div class="text-center mt-16 px-6">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white">
                Track Your OJT Daily Time Records Effortlessly
            </h2>
            <p class="mt-4 text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Clock in/out, monitor tasks, manage trainees, and generate reports – all in one easy-to-use system.
            </p>

            <div class="mt-8 flex justify-center gap-4">
                <Link
                    :href="route('application.index')"
                    class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-lg hover:bg-indigo-700 hover:scale-105 transition transform duration-200"
                >
                    Apply for Internship
                </Link>
                
                <Link
                    v-if="!$page.props.auth.user"
                    :href="route('login')"
                    class="px-8 py-3 bg-white text-gray-800 font-bold rounded-xl shadow-md border border-gray-200 hover:bg-gray-50 transition"
                >
                    Member Login
                </Link>
            </div>
        </div>

        <!-- Feature Cards -->
        <div class="max-w-6xl mx-auto mt-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 px-6">

            <!-- Clock In/Out -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white">
                    Clock In / Out
                </h3>
                <p class="mt-3 text-gray-600 dark:text-gray-400 text-sm">
                    Scan QR code or manually clock in/out to log your working hours accurately.
                </p>
            </div>

            <!-- My Tasks -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white">
                    My Tasks
                </h3>
                <p class="mt-3 text-gray-600 dark:text-gray-400 text-sm">
                    View your assigned tasks and track progress throughout your OJT period.
                </p>
            </div>

            <!-- Trainee Management -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white">
                    Trainee List
                </h3>
                <p class="mt-3 text-gray-600 dark:text-gray-400 text-sm">
                    Supervisors can view all trainees, assign tasks, and monitor attendance.
                </p>
            </div>

            <!-- Reports -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white">
                    Reports & Monitoring
                </h3>
                <p class="mt-3 text-gray-600 dark:text-gray-400 text-sm">
                    Generate reports on trainee attendance, task completion, and daily logs.
                </p>
            </div>

        </div>

        <!-- Footer -->
        <div class="mt-20 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
            Laravel v{{ laravelVersion }} (PHP v{{ phpVersion }})
        </div>
    </div>
</template>

<style>
.bg-dots-darker {
    background-image: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(0,0,0,0.07)'/%3E%3C/svg%3E");
}
@media (prefers-color-scheme: dark) {
    .dark\:bg-dots-lighter {
        background-image: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(255,255,255,0.07)'/%3E%3C/svg%3E");
    }
}
</style>
