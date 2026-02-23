<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const showPassword = ref(false);
const showConfirmPassword = ref(false);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    school: '',
    gender: '',
    address: '',
    phonenumber: '',
    // Document uploads
    resume: null,
    consent_form: null,
    endorsement_letter: null,
});

const passwordStrength = computed(() => {
    const p = form.password;
    if (!p) return { score: 0, label: '', color: '' };
    let score = 0;
    if (p.length >= 8) score++;
    if (/[A-Z]/.test(p)) score++;
    if (/[0-9]/.test(p)) score++;
    if (/[^A-Za-z0-9]/.test(p)) score++;
    const levels = [
        { score: 1, label: 'Weak', color: '#ef4444' },
        { score: 2, label: 'Fair', color: '#f97316' },
        { score: 3, label: 'Good', color: '#eab308' },
        { score: 4, label: 'Strong', color: '#22c55e' },
    ];
    return levels.find(l => l.score === score) || { score: 0, label: '', color: '' };
});

const passwordsMatch = computed(() => {
    return form.password_confirmation && form.password === form.password_confirmation;
});

const submit = () => {
    form.post(route('application.store'), {
        forceFormData: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 flex items-center justify-center p-6">

        <!-- Decorative background elements -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-600/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-violet-600/10 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-indigo-900/5 rounded-full blur-3xl"></div>
        </div>

        <div class="relative w-full max-w-2xl">

            <!-- Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-indigo-600 shadow-lg shadow-indigo-500/30 mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-white tracking-tight">Intern Registration</h1>
                <p class="text-slate-400 mt-1 text-sm">OJT Internship Program Application</p>
            </div>

            <!-- Card -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl shadow-2xl p-8">

                <form @submit.prevent="submit" enctype="multipart/form-data" class="space-y-6">

                    <!-- Section: Personal Info -->
                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-widest text-indigo-400 mb-4">Personal Information</h3>
                        <div class="space-y-4">

                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Full Name</label>
                                <input
                                    v-model="form.name"
                                    type="text"
                                    placeholder="Juan dela Cruz"
                                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                                    :class="{'border-red-500 ring-1 ring-red-500': form.errors.name}"
                                >
                                <p v-if="form.errors.name" class="text-red-400 text-xs mt-1">{{ form.errors.name }}</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-slate-300 mb-1">Email Address</label>
                                    <input
                                        v-model="form.email"
                                        type="email"
                                        placeholder="juan@email.com"
                                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                                        :class="{'border-red-500 ring-1 ring-red-500': form.errors.email}"
                                    >
                                    <p v-if="form.errors.email" class="text-red-400 text-xs mt-1">{{ form.errors.email }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-300 mb-1">Phone Number</label>
                                    <input
                                        v-model="form.phonenumber"
                                        type="text"
                                        placeholder="09XX XXX XXXX"
                                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                                        :class="{'border-red-500 ring-1 ring-red-500': form.errors.phonenumber}"
                                    >
                                    <p v-if="form.errors.phonenumber" class="text-red-400 text-xs mt-1">{{ form.errors.phonenumber }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-slate-300 mb-2">Gender</label>
                                    <div class="flex gap-2">
                                        <label v-for="option in ['Male', 'Female', 'Other']" :key="option"
                                            class="flex-1 flex items-center justify-center gap-1.5 cursor-pointer rounded-xl border px-2 py-2.5 transition-all duration-200 text-sm font-medium select-none"
                                            :class="form.gender === option
                                                ? 'bg-indigo-600/30 border-indigo-500 text-indigo-300 ring-1 ring-indigo-500'
                                                : 'bg-white/5 border-white/10 text-slate-400 hover:border-indigo-500/40 hover:text-slate-300'"
                                        >
                                            <input type="radio" v-model="form.gender" :value="option" class="sr-only">
                                            <span v-if="option === 'Male'">♂</span>
                                            <span v-else-if="option === 'Female'">♀</span>
                                            <span v-else>○</span>
                                            {{ option }}
                                        </label>
                                    </div>
                                    <p v-if="form.errors.gender" class="text-red-400 text-xs mt-1">{{ form.errors.gender }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-300 mb-2">School / University</label>
                                    <select
                                        v-model="form.school"
                                        class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                                        :class="{'border-red-500 ring-1 ring-red-500': form.errors.school}"
                                    >
                                        <option value="" disabled class="text-slate-500">Select School</option>
                                        <option value="STI">STI</option>
                                        <option value="Holy Cross">Holy Cross</option>
                                        <option value="UM">UM</option>
                                    </select>
                                    <p v-if="form.errors.school" class="text-red-400 text-xs mt-1">{{ form.errors.school }}</p>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Home Address</label>
                                <textarea
                                    v-model="form.address"
                                    rows="2"
                                    placeholder="Street, Barangay, City, Province"
                                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition resize-none"
                                    :class="{'border-red-500 ring-1 ring-red-500': form.errors.address}"
                                ></textarea>
                                <p v-if="form.errors.address" class="text-red-400 text-xs mt-1">{{ form.errors.address }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-white/10"></div>

                    <!-- Section: Account Security -->
                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-widest text-indigo-400 mb-4">Account Security</h3>
                        <div class="space-y-4">

                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Password</label>
                                <div class="relative">
                                    <input
                                        v-model="form.password"
                                        :type="showPassword ? 'text' : 'password'"
                                        placeholder="Create a strong password"
                                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 pr-12 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                                        :class="{'border-red-500 ring-1 ring-red-500': form.errors.password}"
                                    >
                                    <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white transition">
                                        <svg v-if="!showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <svg v-else class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                        </svg>
                                    </button>
                                </div>

                                <!-- Password strength indicator -->
                                <div v-if="form.password" class="mt-2">
                                    <div class="flex gap-1 mb-1">
                                        <div v-for="i in 4" :key="i" class="h-1 flex-1 rounded-full transition-all duration-300"
                                            :style="{ backgroundColor: i <= passwordStrength.score ? passwordStrength.color : 'rgba(255,255,255,0.1)' }">
                                        </div>
                                    </div>
                                    <p class="text-xs" :style="{ color: passwordStrength.color }">{{ passwordStrength.label }} password</p>
                                </div>

                                <p v-if="form.errors.password" class="text-red-400 text-xs mt-1">{{ form.errors.password }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Confirm Password</label>
                                <div class="relative">
                                    <input
                                        v-model="form.password_confirmation"
                                        :type="showConfirmPassword ? 'text' : 'password'"
                                        placeholder="Repeat your password"
                                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 pr-12 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                                        :class="{
                                            'border-red-500 ring-1 ring-red-500': form.errors.password_confirmation,
                                            'border-green-500 ring-1 ring-green-500': passwordsMatch
                                        }"
                                    >
                                    <button type="button" @click="showConfirmPassword = !showConfirmPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white transition">
                                        <svg v-if="!showConfirmPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <svg v-else class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                        </svg>
                                    </button>
                                </div>
                                <p v-if="passwordsMatch" class="text-green-400 text-xs mt-1 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    Passwords match
                                </p>
                                <p v-if="form.errors.password_confirmation" class="text-red-400 text-xs mt-1">{{ form.errors.password_confirmation }}</p>
                            </div>

                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-white/10"></div>

                    <!-- Section: Required Documents -->
                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-widest text-indigo-400 mb-1">Required Documents</h3>
                        <p class="text-slate-500 text-xs mb-4">PDF format only</p>

                        <div class="space-y-4">

                            <div v-for="doc in [
                                { key: 'resume', label: 'Resume / CV', desc: 'Your latest curriculum vitae' },
                                { key: 'consent_form', label: 'Parental Consent Form', desc: 'Signed parental consent' },
                                { key: 'endorsement_letter', label: 'Endorsement Letter', desc: 'From your school/department' },
                            ]" :key="doc.key">
                                <label class="block text-sm font-medium text-slate-300 mb-1">
                                    {{ doc.label }}
                                    <span class="text-slate-500 font-normal ml-1">— {{ doc.desc }}</span>
                                </label>
                                <div class="relative flex items-center bg-white/5 border border-white/10 rounded-xl overflow-hidden hover:border-indigo-500/50 transition"
                                    :class="{'border-red-500': form.errors[doc.key]}">
                                    <label :for="doc.key" class="flex items-center gap-3 w-full cursor-pointer px-4 py-2.5">
                                        <svg class="w-5 h-5 text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-slate-400 text-sm truncate">
                                            {{ form[doc.key] ? form[doc.key].name : 'Choose PDF file...' }}
                                        </span>
                                    </label>
                                    <input
                                        :id="doc.key"
                                        type="file"
                                        accept=".pdf"
                                        class="absolute inset-0 opacity-0 cursor-pointer"
                                        @input="form[doc.key] = $event.target.files[0]"
                                    >
                                </div>
                                <p v-if="form.errors[doc.key]" class="text-red-400 text-xs font-medium mt-1">{{ form.errors[doc.key] }}</p>
                            </div>

                        </div>
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full bg-indigo-600 hover:bg-indigo-500 disabled:bg-indigo-800 disabled:cursor-not-allowed text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/40 flex items-center justify-center gap-2"
                    >
                        <svg v-if="form.processing" class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        {{ form.processing ? 'Submitting Application...' : 'Create Intern Account' }}
                    </button>

                    <p class="text-center text-slate-500 text-xs">
                        Already have an account?
                        <a href="/login" class="text-indigo-400 hover:text-indigo-300 transition">Sign in here</a>
                    </p>

                </form>
            </div>
        </div>
    </div>
</template>