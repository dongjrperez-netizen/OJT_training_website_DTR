<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

// --- MOCK DATA ---
const user = ref({
    name: 'Juan Dela Cruz',
    id: 'INT-2026-0042',
    position: 'Full Stack Intern',
    email: 'juan.dc@company.com',
    phone: '+63 912 345 6789',
    emergency_contact: 'Maria Dela Cruz (Mother)',
    emergency_phone: '+63 999 888 7777',
    address: 'Davao City, Philippines'
});

const stats = [
    { name: 'Hours Rendered', value: '180', target: '600', color: 'text-blue-600' },
    { name: 'Tasks Completed', value: '12', target: '15', color: 'text-green-600' },
    { name: 'Remaining Days', value: '24', target: '60', color: 'text-purple-600' },
];

const tasks = ref([
    { id: 1, title: 'Refactor Auth Middleware', priority: 'High', deadline: 'Today' },
    { id: 2, title: 'API Documentation', priority: 'Medium', deadline: 'Feb 20' },
    { id: 3, title: 'Unit Testing - Payroll', priority: 'Low', deadline: 'Feb 22' },
]);

const recentLogs = [
    { date: 'Feb 16, 2026', in: '08:00 AM', out: '05:00 PM', status: 'On-time' },
    { date: 'Feb 15, 2026', in: '08:15 AM', out: '05:05 PM', status: 'Late' },
];

const isClockedIn = ref(false);
</script>

<template>
    <Head title="Modern Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <h2 class="font-extrabold text-2xl text-gray-900 tracking-tight">
                    Welcome back, {{ user.name.split(' ')[0] }}!
                </h2>
                <span class="text-sm font-medium bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full border border-indigo-100">
                    ID: {{ user.id }}
                </span>
            </div>
        </template>

        <div class="py-8 bg-gray-50/50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div v-for="stat in stats" :key="stat.name" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">{{ stat.name }}</p>
                        <div class="flex items-end gap-2 mt-1">
                            <p :class="['text-3xl font-black', stat.color]">{{ stat.value }}</p>
                            <p class="text-gray-400 text-sm mb-1 font-medium">/ {{ stat.target }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    
                    <div class="lg:col-span-8 space-y-8">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-indigo-700 p-6 rounded-2xl shadow-lg text-white relative overflow-hidden group">
                                <div class="relative z-10">
                                    <h3 class="text-lg font-bold">QR Station</h3>
                                    <p class="text-indigo-100 text-sm mb-4">Clock in/out via Camera</p>
                                    <button 
                                        @click="isClockedIn = !isClockedIn"
                                        class="w-full py-4 px-4 bg-white text-indigo-700 font-black rounded-xl hover:bg-indigo-50 transition transform active:scale-95 shadow-xl"
                                    >
                                        {{ isClockedIn ? 'SCAN TO CLOCK OUT' : 'SCAN TO CLOCK IN' }}
                                    </button>
                                </div>
                                <div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/></svg>
                                </div>
                            </div>

                            <div class="border-2 border-gray-200 border-dashed">
                                <h3 class="text-gray-800 font-bold mb-1">My Digital ID</h3>
                                <p class="text-gray-500 text-xs mb-4 text-center">Use this if the station scanner is active</p>
                                <div class="p-2 bg-gray-50 rounded-lg border border-gray-100 mb-4">
                                    <div class="w-24 h-24 bg-gray-200 flex items-center justify-center text-[10px] text-gray-400 font-mono text-center px-2">
                                        [ Generated QR Code ]
                                    </div>
                                </div>
                                <button class="text-indigo-600 text-xs font-bold hover:underline">
                                    DOWNLOAD QR CODE (.PNG)
                                </button>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                                <h3 class="font-bold text-gray-800">Pending Tasks</h3>
                                <button class="text-xs font-bold text-indigo-600">Open Task Board</button>
                            </div>
                            <div class="divide-y divide-gray-100">
                                <div v-for="task in tasks" :key="task.id" class="p-4 flex items-center justify-between hover:bg-gray-50 transition">
                                    <div class="flex items-center gap-4">
                                        <div :class="task.priority === 'High' ? 'bg-red-500' : 'bg-blue-500'" class="w-2 h-2 rounded-full"></div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-800">{{ task.title }}</p>
                                            <p class="text-xs text-gray-400">Due: {{ task.deadline }}</p>
                                        </div>
                                    </div>
                                    <button class="p-2 hover:bg-white rounded-lg border border-transparent hover:border-gray-200 transition">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100">
                                <h3 class="font-bold text-gray-800">Recent Activity Logs</h3>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-left">
                                    <thead class="bg-gray-50 text-gray-400 text-[10px] uppercase font-bold tracking-widest">
                                        <tr>
                                            <th class="px-6 py-3">Date</th>
                                            <th class="px-6 py-3">Time In</th>
                                            <th class="px-6 py-3">Time Out</th>
                                            <th class="px-6 py-3 text-right">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        <tr v-for="log in recentLogs" :key="log.date" class="text-sm">
                                            <td class="px-6 py-4 font-medium text-gray-700">{{ log.date }}</td>
                                            <td class="px-6 py-4 text-gray-500">{{ log.in }}</td>
                                            <td class="px-6 py-4 text-gray-500">{{ log.out }}</td>
                                            <td class="px-6 py-4 text-right">
                                                <span :class="log.status === 'On-time' ? 'text-green-600 bg-green-50' : 'text-orange-600 bg-orange-50'" class="px-2 py-1 rounded text-[10px] font-black uppercase">
                                                    {{ log.status }}
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-4 space-y-6">
                        
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 font-bold text-xl">
                                    {{ user.name.charAt(0) }}
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 leading-tight">{{ user.name }}</h3>
                                    <p class="text-xs text-gray-500">{{ user.position }}</p>
                                </div>
                            </div>
                            
                            <h4 class="text-[10px] font-black text-gray-400 uppercase mb-3 tracking-tighter">Personal Details</h4>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-xs text-gray-400 font-medium">Employee ID</span>
                                    <span class="text-xs text-gray-700 font-bold">{{ user.id }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-xs text-gray-400 font-medium">Home Address</span>
                                    <span class="text-xs text-gray-700 font-bold text-right">{{ user.address }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                            <h4 class="text-[10px] font-black text-gray-400 uppercase mb-4 tracking-tighter">Contact Channels</h4>
                            <div class="space-y-4">
                                <div>
                                    <p class="text-[10px] text-gray-400 font-bold">Email Address</p>
                                    <p class="text-sm text-indigo-600 font-medium">{{ user.email }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-gray-400 font-bold">Mobile Number</p>
                                    <p class="text-sm text-gray-800 font-medium">{{ user.phone }}</p>
                                </div>
                                <div class="pt-4 border-t border-gray-50">
                                    <p class="text-[10px] text-gray-400 font-bold mb-1">Emergency Contact</p>
                                    <p class="text-sm text-gray-800 font-bold">{{ user.emergency_contact }}</p>
                                    <p class="text-xs text-gray-500 mt-1">{{ user.emergency_phone }}</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Custom Scrollbar for better UX on lists */
::-webkit-scrollbar {
    width: 4px;
}
::-webkit-scrollbar-track {
    background: transparent;
}
::-webkit-scrollbar-thumb {
    background: #e2e8f0;
    border-radius: 10px;
}
</style>