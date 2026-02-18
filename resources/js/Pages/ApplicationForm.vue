<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    // password: '', // Keep this so they can set a password for when they get approved
    school: '',
    gender: '',   // Added
    address: '',  // Added
    phonenumber: '', // Added
    // Document uploads
    resume: null,
    consent_form: null,
    endorsement_letter: null,
});

const submit = () => {
    form.post(route('application.store'), {
        forceFormData: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <div class="max-w-2xl mx-auto p-8 bg-white shadow-md rounded-lg my-10 border border-gray-100">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">OJT Internship Application</h2>

        <form @submit.prevent="submit" enctype="multipart/form-data">
            <div class="grid grid-cols-1 gap-4">
                
                <div>
                    <label class="block font-medium">Full Name</label>
                    <input v-model="form.name" type="text" class="w-full border rounded p-2" :class="{'border-red-500': form.errors.name}">
                    <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium">Email</label>
                        <input v-model="form.email" type="email" class="w-full border rounded p-2" :class="{'border-red-500': form.errors.email}">
                        <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</div>
                    </div>
                    <div>
                        <label class="block font-medium">Phone Number</label>
                        <input v-model="form.phonenumber" type="text" class="w-full border rounded p-2" :class="{'border-red-500': form.errors.phonenumber}">
                        <div v-if="form.errors.phonenumber" class="text-red-500 text-xs mt-1">{{ form.errors.phonenumber }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium">Gender</label>
                        <select v-model="form.gender" class="w-full border rounded p-2" :class="{'border-red-500': form.errors.gender}">
                            <option value="" disabled>Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                        <div v-if="form.errors.gender" class="text-red-500 text-xs mt-1">{{ form.errors.gender }}</div>
                    </div>
                    <div>
                        <label class="block font-medium">School / University</label>
                        <input v-model="form.school" type="text" class="w-full border rounded p-2" :class="{'border-red-500': form.errors.school}">
                        <div v-if="form.errors.school" class="text-red-500 text-xs mt-1">{{ form.errors.school }}</div>
                    </div>
                </div>

                <div>
                    <label class="block font-medium">Home Address</label>
                    <textarea v-model="form.address" class="w-full border rounded p-2" rows="2" :class="{'border-red-500': form.errors.address}"></textarea>
                    <div v-if="form.errors.address" class="text-red-500 text-xs mt-1">{{ form.errors.address }}</div>
                </div>

                <div class="mt-6 border-t pt-4 bg-gray-50 p-4 rounded-lg">
                    <h3 class="font-semibold mb-3 text-indigo-700">Required Documents (PDF ONLY)</h3>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Resume / CV</label>
                        <input type="file" @input="form.resume = $event.target.files[0]" class="block w-full text-sm mt-1" accept=".pdf">
                        <div v-if="form.errors.resume" class="text-red-600 text-xs font-bold mt-1">{{ form.errors.resume }}</div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium">Parental Consent Form</label>
                        <input type="file" @input="form.consent_form = $event.target.files[0]" class="block w-full text-sm mt-1" accept=".pdf">
                        <div v-if="form.errors.consent_form" class="text-red-600 text-xs font-bold mt-1">{{ form.errors.consent_form }}</div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium">Endorsement Letter</label>
                        <input type="file" @input="form.endorsement_letter = $event.target.files[0]" class="block w-full text-sm mt-1" accept=".pdf">
                        <div v-if="form.errors.endorsement_letter" class="text-red-600 text-xs font-bold mt-1">{{ form.errors.endorsement_letter }}</div>
                    </div>
                </div>

                <button type="submit" :disabled="form.processing" class="bg-indigo-600 text-white py-3 px-4 rounded-lg font-bold hover:bg-indigo-700 transition">
                    {{ form.processing ? 'Uploading PDF files...' : 'Submit Application' }}
                </button>
            </div>
        </form>
    </div>
</template>