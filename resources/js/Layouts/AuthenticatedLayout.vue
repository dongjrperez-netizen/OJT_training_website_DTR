<script setup>
import { Link } from '@inertiajs/vue3'
import { ref } from 'vue'

const sidebarOpen = ref(false)
</script>

<template>
  <div class="min-h-screen bg-gray-100 flex">

    <!-- MOBILE OVERLAY -->
    <div 
        v-if="sidebarOpen"
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
    ></div>

    <!-- SIDEBAR -->
    <aside
        :class="[
            'fixed lg:static inset-y-0 left-0 z-50 w-64 bg-white text-black flex flex-col transition-transform duration-300',
            sidebarOpen ? 'translate-x-0' : '-translate-x-full',
            'lg:translate-x-0'
        ]"
    >
        <div>
            <!-- Logo -->
            <div class="p-6 border-b border-gray-700 flex items-center justify-center">
                <img 
                    src="/images/logo/rwebsolution.png" 
                    alt="DTR Logo" 
                    class="w-auto h-auto max-h-16 object-contain"
                />
            </div>

            <!-- NAVIGATION -->
            <nav class="mt-6 space-y-2 px-4">

                <!-- Admmin Sidebar -->
                <Link href="/Admin/dashboard"
                    v-if="$page.props.auth.can.includes('Admin Dashboard')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    Dashboard
                </Link>
                <Link href="/employees"
                    v-if="$page.props.auth.can.includes('User Management')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    User Management
                </Link>
                <Link href="/task/index/admin"
                    v-if="$page.props.auth.can.includes('Intern Tasks')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    Trainee Task
                </Link>
                 <Link href="/admin/trainees"
                    v-if="$page.props.auth.can.includes('Intern Request')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    Trainees
                </Link>
                <Link href="/admin/dtr"
                    v-if="$page.props.auth.can.includes('Intern Date Time Records')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    Attendance 
                </Link>
                <Link href="/dtr/request/admin"
                    v-if="$page.props.auth.can.includes('Intern DRT Request')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    DTR Request
                </Link>
                <Link href="/admin/qr"
                    v-if="$page.props.auth.can.includes('QR Code')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    QR code
                </Link>



                <!-- SETTINGS -->
                <div v-if="$page.props.auth.can.includes('Roles') 
                            || $page.props.auth.can.includes('Privileges')
                            || $page.props.auth.can.includes('Settings')">

                    <div class="px-4 py-2 text-gray-400 uppercase text-xs mt-4">
                        Settings
                    </div>
                    <Link href="/roles"
                        v-if="$page.props.auth.can.includes('Roles')"
                        class="block px-8 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                        Roles
                    </Link>

                    <Link href="/privileges"
                        v-if="$page.props.auth.can.includes('Privileges')"
                        class="block px-8 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors" >
                        Privileges
                    </Link>
                    <Link href="/settings/admin"
                        v-if="$page.props.auth.can.includes('Settings')"
                        class="block px-8 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                        Setting
                    </Link>
                </div>

                
                <!-- Supervisor Sidebar -->
                <Link href="/supervisor"
                    v-if="$page.props.auth.can.includes('Supervisor Dashboard')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    Dashboard
                </Link>
                <Link href="/supervisor/trainee/index"
                    v-if="$page.props.auth.can.includes('View Interns')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    Trainees
                </Link>
                <Link href="/task/index"
                    v-if="$page.props.auth.can.includes('View Intern Tasks')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    Trainees Task
                </Link>
                <Link href="/supervisordtr"
                    v-if="$page.props.auth.can.includes('View Intern DTR')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    Attendance
                </Link>
                <Link href="/supervisor/dtr/requests"
                    v-if="$page.props.auth.can.includes('View Intern DTR Request')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    DTR Request
                </Link>
                <Link href="/supervisor/settings"
                    v-if="$page.props.auth.can.includes('Supervisor Settings')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    Settings
                </Link>
                <!-- End Supervisor sidebar-->

                
                <!-- Trainees sidebar -->
                 <Link href="/traineedashboard"
                    v-if="$page.props.auth.can.includes('Trainee Dashboard')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    Dashboard
                </Link
                >
                <Link href="/mytask"
                    v-if="$page.props.auth.can.includes('View Tasks')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    Task
                </Link>
                
                <Link href="/mylog"
                    v-if="$page.props.auth.can.includes('View Logs')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    My Log
                </Link>
                <Link href="/settings"
                    v-if="$page.props.auth.can.includes('View Settings')"
                    class="block px-4 py-2 rounded hover:bg-orange-500 hover:text-white transition-colors">
                    Settings
                </Link>
                
                <!-- End Trainees Dashboard -->




                <!-- MOBILE LOGOUT (only in sidebar) -->
                <div class="mt-6 lg:hidden">
                    <Link 
                        href="/logout" 
                        method="post" 
                        as="button" 
                        class="block w-full text-left px-4 py-2 rounded text-red-400 hover:bg-orange-800 hover:text-red-300 transition"
                    >
                        Logout
                    </Link>
                </div>

            </nav>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col">

        <!-- HEADER -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex justify-between items-center">

                <!-- HAMBURGER (Mobile Only) -->
                <button 
                    @click="sidebarOpen = true"
                    class="lg:hidden text-gray-600 focus:outline-none"
                >
                    ☰
                </button>

                <slot name="header" />

                <!-- USER INFO + LOGOUT -->
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600 font-medium">
                        {{ $page.props.auth.user.name }}
                    </span>

                    <Link 
                        href="/logout" 
                        method="post" 
                        as="button" 
                        class="text-sm text-red-400 hover:text-red-300 hover:bg-gray-100 px-3 py-1 rounded transition"
                    >
                        Logout
                    </Link>
                </div>

            </div>
        </header>

        <main class="p-6">
            <slot />
        </main>

    </div>

  </div>
</template>

