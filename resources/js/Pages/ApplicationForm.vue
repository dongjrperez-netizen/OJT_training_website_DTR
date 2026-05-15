<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    departments: {
        type: Array,
        default: () => [],
    },
    schools: {
        type: Array,
        default: () => [
            'STI',
            'Ateneo de Davao University',
            'University of the Philippines Mindanao',
            'Holy Cross of Davao College',
            'Davao del Norte State College',
            'Other',
        ],
    },
    success: {
        type: Boolean,
        default: false,
    },
});

const showSuccessModal = ref(props.success)

const currentStep = ref(1);
const totalSteps = 4;

const steps = [
    { number: 1, title: 'Department',    desc: 'Select the department you want to apply to.' },
    { number: 2, title: 'Personal Information',   desc: 'Provide your basic personal details to get started.' },
    { number: 3, title: 'Academic Information',   desc: 'Enter your school, course, and academic background.' },
    { number: 4, title: 'Contact Information',    desc: 'Add your active contact details so we can reach you easily.' },
];

const form = useForm({
    // Step 1
    dept_id: '',
    // Step 2
    first_name: '',
    last_name: '',
    middle_name: '',
    phone: '',
    gender: '',
    // Step 3
    school: '',
    school_id: '',
    course: '',
    ojt_hours: '',
    // Step 4
    address: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const stepErrors = ref({
    dept_id: '',
    first_name: '',
    last_name: '',
    phone: '',
    gender: '',
    school: '',
    school_id: '',
    course: '',
    ojt_hours: '',
    address: '',
    email: '',
    password: '',
    password_confirmation: '',
})

const validateStep = () => {
    // clear current step errors
    const clear = (...fields) => fields.forEach(f => stepErrors.value[f] = '')
    const set   = (f, msg) => stepErrors.value[f] = msg
    let valid = true

    if (currentStep.value === 1) {
        clear('dept_id')
        if (!form.dept_id) { set('dept_id', 'Please select a department.'); valid = false }
    }

    if (currentStep.value === 2) {
        clear('first_name', 'last_name', 'phone', 'gender')
        if (!form.first_name.trim())  { set('first_name', 'First name is required.'); valid = false }
        if (!form.last_name.trim())   { set('last_name',  'Last name is required.');  valid = false }
        if (!form.phone.trim())       { set('phone',      'Phone number is required.'); valid = false }
        if (!form.gender)             { set('gender',     'Please select a gender.'); valid = false }
    }

    if (currentStep.value === 3) {
        clear('school', 'school_id', 'course', 'ojt_hours')
        if (!form.school)             { set('school',     'Please select your school.'); valid = false }
        if (!form.school_id.trim())   { set('school_id',  'School ID is required.'); valid = false }
        if (!form.course.trim())      { set('course',     'Course is required.'); valid = false }
        if (!form.ojt_hours)          { set('ojt_hours',  'OJT hours is required.'); valid = false }
        else if (form.ojt_hours < 1)  { set('ojt_hours',  'OJT hours must be at least 1.'); valid = false }
    }

    if (currentStep.value === 4) {
        clear('address', 'email', 'password', 'password_confirmation')
        if (!form.address.trim())     { set('address',  'Address is required.'); valid = false }
        if (!form.email.trim())       { set('email',    'Email is required.'); valid = false }
        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) { set('email', 'Please enter a valid email.'); valid = false }
        if (!form.password)           { set('password', 'Password is required.'); valid = false }
        else if (form.password.length < 8) { set('password', 'Password must be at least 8 characters.'); valid = false }
        if (!form.password_confirmation)   { set('password_confirmation', 'Please confirm your password.'); valid = false }
        else if (form.password !== form.password_confirmation) { set('password_confirmation', 'Passwords do not match.'); valid = false }
    }

    return valid
}

function next() {
    if (!validateStep()) return
    if (currentStep.value < totalSteps) currentStep.value++
}
function back() {
    if (currentStep.value > 1) currentStep.value--
}
function submit() {
    if (!validateStep()) return
    form.post(route('application.store'), {
        onSuccess: () => {
            showSuccessModal.value = true
        },
        onError: (errors) => {
            // Map server errors into stepErrors and jump to the right step
            const stepMap = {
                1: ['dept_id'],
                2: ['first_name', 'last_name', 'phone', 'gender'],
                3: ['school', 'school_id', 'course', 'ojt_hours'],
                4: ['address', 'email', 'password', 'password_confirmation'],
            }
            Object.keys(errors).forEach(field => {
                if (stepErrors.value.hasOwnProperty(field)) {
                    stepErrors.value[field] = errors[field]
                }
            })
            // Navigate to the first step that has an error
            for (const [step, fields] of Object.entries(stepMap)) {
                if (fields.some(f => errors[f])) {
                    currentStep.value = parseInt(step)
                    break
                }
            }
        },
    })
}
</script>

<template>
    <Head title="Create Intern Account" />

    <div class="min-h-screen flex bg-gray-50 font-sans">

        <!-- ─── LEFT SIDEBAR ─── -->
        <aside class="hidden lg:flex flex-col w-72 xl:w-80 bg-white border-r border-gray-100 shadow-sm px-8 py-10 shrink-0">
            <!-- Logo -->
            <div class="mb-10">
                <div class="flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-orange-500 shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-800 uppercase tracking-widest leading-tight">Web Solutions Corp.</p>
                        <p class="text-[10px] text-gray-400 leading-tight">Web Dev & Digital Marketing</p>
                    </div>
                </div>
            </div>

            <!-- Steps -->
            <nav class="flex flex-col gap-1 flex-1">
                <div
                    v-for="step in steps"
                    :key="step.number"
                    class="flex items-start gap-4 px-3 py-3 rounded-xl transition-colors duration-200"
                    :class="currentStep === step.number ? 'bg-orange-50' : ''"
                >
                    <!-- Step circle -->
                    <div
                        class="flex items-center justify-center w-7 h-7 rounded-full shrink-0 text-xs font-bold border-2 mt-0.5 transition-all duration-300"
                        :class="
                            currentStep > step.number
                                ? 'bg-orange-500 border-orange-500 text-white'
                                : currentStep === step.number
                                    ? 'bg-white border-orange-500 text-orange-600'
                                    : 'bg-white border-gray-200 text-gray-400'
                        "
                    >
                        <svg v-if="currentStep > step.number" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span v-else>{{ step.number }}</span>
                    </div>
                    <!-- Label -->
                    <div>
                        <p
                            class="text-sm font-semibold leading-snug transition-colors duration-200"
                            :class="currentStep === step.number ? 'text-orange-600' : currentStep > step.number ? 'text-gray-700' : 'text-gray-400'"
                        >
                            {{ step.title }}
                        </p>
                        <p
                            class="text-xs leading-snug mt-0.5 transition-colors duration-200"
                            :class="currentStep === step.number ? 'text-orange-400' : 'text-gray-400'"
                        >
                            {{ step.desc }}
                        </p>
                    </div>
                </div>
            </nav>

            <!-- Bottom note -->
            <div class="mt-8 text-xs text-gray-400 text-center">
                Already have an account?
                <Link :href="route('login')" class="text-orange-500 font-semibold hover:underline">Sign in</Link>
            </div>
        </aside>

        <!-- ─── MAIN CONTENT ─── -->
        <main class="flex-1 flex flex-col items-center justify-start px-4 py-8 sm:py-12 overflow-y-auto">

            <!-- Back + Progress bar -->
            <div class="w-full max-w-xl mb-6">
                <div class="flex items-center justify-between mb-4">
                    <button
                        v-if="currentStep > 1"
                        type="button"
                        @click="back"
                        class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700 font-medium transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back
                    </button>
                    <div v-else class="w-16"></div>

                    <!-- Step dots / progress -->
                    <div class="flex items-center gap-1.5">
                        <div
                            v-for="s in totalSteps"
                            :key="s"
                            class="h-1.5 rounded-full transition-all duration-300"
                            :class="[
                                s === currentStep ? 'w-6 bg-orange-500' : s < currentStep ? 'w-4 bg-orange-300' : 'w-4 bg-gray-200'
                            ]"
                        ></div>
                    </div>

                    <div class="w-16 text-right text-xs text-gray-400 font-medium">{{ currentStep }}/{{ totalSteps }}</div>
                </div>
            </div>

            <!-- Card -->
            <div class="w-full max-w-xl">
                <!-- Heading -->
                <div class="text-center mb-8">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Create Intern Account</h1>
                    <p class="text-sm text-gray-500 mt-1">Fill in your details to get started</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">

                    <!-- ── Step label ── -->
                    <div class="mb-6 border-b border-gray-100 pb-4">
                        <p class="text-xs font-bold tracking-widest text-gray-800 uppercase">
                            {{ steps[currentStep - 1].title }}
                        </p>
                        <div class="mt-1.5 h-0.5 w-10 bg-orange-500 rounded-full"></div>
                    </div>

                    <!-- ── STEP 1 – Department ── -->
                    <div v-if="currentStep === 1" class="space-y-5">
                        <p class="text-sm text-gray-500">Which department would you like to apply to?</p>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Department <span class="text-orange-500">*</span>
                            </label>
                            <div class="relative">
                                <select
                                    v-model="form.dept_id"
                                    class="w-full appearance-none border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition pr-10"
                                    required
                                >
                                    <option value="" disabled>Select a department</option>
                                    <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
                                </select>
                                <svg class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                            <InputError :message="stepErrors.dept_id" class="mt-1.5" />
                        </div>
                    </div>

                    <!-- ── STEP 2 – Personal Information ── -->
                    <div v-else-if="currentStep === 2" class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">First Name <span class="text-orange-500">*</span></label>
                                <input
                                    v-model="form.first_name"
                                    type="text"
                                    placeholder="Enter your first name"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                    required
                                />
                                <InputError :message="stepErrors.first_name" class="mt-1.5" />
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Last Name <span class="text-orange-500">*</span></label>
                                <input
                                    v-model="form.last_name"
                                    type="text"
                                    placeholder="Enter your last name"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                    required
                                />
                                <InputError :message="stepErrors.last_name" class="mt-1.5" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Middle Name</label>
                            <input
                                v-model="form.middle_name"
                                type="text"
                                placeholder="Enter your middle name (optional)"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Phone Number <span class="text-orange-500">*</span></label>
                            <input
                                v-model="form.phone"
                                type="tel"
                                placeholder="+63 XXX XXX XXXX"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                required
                            />
                            <InputError :message="stepErrors.phone" class="mt-1.5" />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Gender <span class="text-orange-500">*</span></label>
                            <div class="flex gap-6 mt-1">
                                <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-700">
                                    <input type="radio" v-model="form.gender" value="Male" class="accent-orange-500 w-4 h-4" />
                                    Male
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-700">
                                    <input type="radio" v-model="form.gender" value="Female" class="accent-orange-500 w-4 h-4" />
                                    Female
                                </label>
                            </div>
                            <InputError :message="stepErrors.gender" class="mt-1.5" />
                        </div>
                    </div>

                    <!-- ── STEP 3 – Academic Information ── -->
                    <div v-else-if="currentStep === 3" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">School <span class="text-orange-500">*</span></label>
                            <div class="relative">
                                <select
                                    v-model="form.school"
                                    class="w-full appearance-none border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition pr-10"
                                    required
                                >
                                    <option value="" disabled>Enter your school/university name</option>
                                    <option v-for="school in schools" :key="school" :value="school">{{ school }}</option>
                                </select>
                                <svg class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                            <InputError :message="stepErrors.school" class="mt-1.5" />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">School ID <span class="text-orange-500">*</span></label>
                            <input
                                v-model="form.school_id"
                                type="text"
                                placeholder="Enter your school id"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                required
                            />
                            <InputError :message="stepErrors.school_id" class="mt-1.5" />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Course <span class="text-orange-500">*</span></label>
                            <input
                                v-model="form.course"
                                type="text"
                                placeholder="Enter your Course"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                required
                            />
                            <InputError :message="stepErrors.course" class="mt-1.5" />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">OJT Working Hours <span class="text-orange-500">*</span></label>
                            <input
                                v-model="form.ojt_hours"
                                type="number"
                                min="1"
                                placeholder="Enter your working hours"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                required
                            />
                            <InputError :message="stepErrors.ojt_hours" class="mt-1.5" />
                        </div>
                    </div>

                    <!-- ── STEP 4 – Contact Information ── -->
                    <div v-else-if="currentStep === 4" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Address <span class="text-orange-500">*</span></label>
                            <textarea
                                v-model="form.address"
                                rows="3"
                                placeholder="Enter your address"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition resize-none"
                                required
                            ></textarea>
                            <InputError :message="stepErrors.address" class="mt-1.5" />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email <span class="text-orange-500">*</span></label>
                            <input
                                v-model="form.email"
                                type="email"
                                placeholder="your.email@example.com"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                required
                            />
                            <p class="mt-1 text-xs text-gray-400">We'll use this for your account login</p>
                            <InputError :message="stepErrors.email" class="mt-1.5" />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password <span class="text-orange-500">*</span></label>
                            <input
                                v-model="form.password"
                                type="password"
                                placeholder="••••••••••"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                required
                            />
                            <p class="mt-1 text-xs text-gray-400">Must be at least 8 characters long</p>
                            <InputError :message="stepErrors.password" class="mt-1.5" />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Confirm Password <span class="text-orange-500">*</span></label>
                            <input
                                v-model="form.password_confirmation"
                                type="password"
                                placeholder="••••••••••••"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                required
                            />
                            <InputError :message="stepErrors.password_confirmation" class="mt-1.5" />
                        </div>
                    </div>

                </div>

                <!-- ── Next / Submit button ── -->
                <div class="mt-5 flex justify-end">
                    <button
                        v-if="currentStep < totalSteps"
                        type="button"
                        @click="next"
                        class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 active:bg-orange-700 text-white font-semibold text-sm px-7 py-2.5 rounded-xl shadow shadow-orange-200 transition-all duration-200"
                    >
                        Next
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <button
                        v-else
                        type="button"
                        @click="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 active:bg-orange-700 text-white font-semibold text-sm px-7 py-2.5 rounded-xl shadow shadow-orange-200 transition-all duration-200 disabled:opacity-60 disabled:cursor-not-allowed"
                    >
                        <span v-if="form.processing">Submitting...</span>
                        <span v-else>Submit</span>
                        <svg v-if="!form.processing" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>

                <!-- Mobile: already have account -->
                <p class="mt-6 text-center text-sm text-gray-500 lg:hidden">
                    Already have an account?
                    <Link :href="route('login')" class="text-orange-500 font-semibold hover:underline">Sign in</Link>
                </p>
            </div>
        </main>
    </div>

    <!-- Success Modal -->
    <Teleport to="body">
        <div v-if="showSuccessModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-sm p-8 text-center">
                <!-- Icon -->
                <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <h2 class="text-2xl font-extrabold text-gray-900 mb-2">Application Submitted!</h2>
                <p class="text-gray-500 text-sm leading-relaxed mb-6">
                    Your application has been received. Please wait for the admin to review and approve your account. We'll notify you once it's ready.
                </p>

                <Link
                    :href="route('welcome')"
                    class="block w-full py-3 bg-orange-500 hover:bg-orange-600 text-white font-bold rounded-xl transition active:scale-95"
                >
                    Back to Home
                </Link>
            </div>
        </div>
    </Teleport>
</template>