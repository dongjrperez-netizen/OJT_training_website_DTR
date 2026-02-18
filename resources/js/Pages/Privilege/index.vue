<script setup>
import { ref } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm, Link} from '@inertiajs/vue3'
import Table from '@/Components/Table.vue'

const props = defineProps({
    items: Object
})

const columns = [
    { key: 'name', label: 'Name' },
    { key: 'description', label: 'Description' },
]

const showModal = ref(false)
const isEdit = ref(false)
const currentId = ref(null)

const form = useForm({
    name: '',
    description: ''
})

const openAdd = () => {
    isEdit.value = false
    form.reset()
    showModal.value = true
}

const openEdit = (item) => {
    isEdit.value = true
    currentId.value = item.id
    form.name = item.name
    form.description = item.description
    showModal.value = true
}

const submit = () => {
    if (isEdit.value) {
        form.put(`/privileges/${currentId.value}`, {
            onSuccess: () => {
                closeModal()
            }
        })
    } else {
        form.post('/privileges', {
            onSuccess: () => {
                closeModal()
            }
        })
    }
}

const closeModal = () => {
    showModal.value = false
    isEdit.value = false
    currentId.value = null
    form.reset()
    form.clearErrors()
}



const deletePrivilege = (id) => {
    if (confirm('Are you sure you want to delete this privilege?')) {
        form.delete(`/privileges/${id}`)
    }
}


</script>

<template>
    <Head title="Privileges" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-black leading-tight">
                Privileges
            </h2>
        </template>

        <div class="py-3">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <Table 
                        :columns="columns" 
                        :items="items.data" 
                        :show-search="true"
                    >
                        <template #headerAction>
                            <button @click="openAdd" class="px-4 py-2 bg-blue-600 text-white text-xs rounded-lg hover:bg-blue-700">
                                Add Privilege
                            </button>
                        </template>

                        <!-- <template #actions="{ item }">
                            <div class="flex gap-2 justify-center">
                                <button @click="openEdit(item)" class="px-3 py-1 bg-green-500 text-white text-xs rounded hover:bg-green-600">
                                    Edit
                                </button>
                                <button @click="deletePrivilege(item.id)" class="px-3 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600">
                                    Delete
                                </button>
                            </div>
                        </template> -->
                    </Table>

                    <div class="mt-6 flex flex-wrap justify-center gap-1">
                        <template v-for="(link, key) in items.links" :key="key">
                            <div v-if="link.url === null" 
                                 class="mr-1 mb-1 px-4 py-2 text-sm leading-4 text-gray-400 border rounded cursor-default" 
                                 v-html="link.label" />
                            <Link v-else 
                                  :href="link.url" 
                                  class="mr-1 mb-1 px-4 py-2 text-sm leading-4 border rounded hover:bg-gray-100 focus:border-blue-500 focus:text-blue-500" 
                                  :class="{ 'bg-blue-600 text-white hover:bg-blue-700': link.active }" 
                                  v-html="link.label" />
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL -->
        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
            <div class="bg-white w-full max-w-md p-6 rounded-xl shadow-lg">

                <h3 class="text-lg font-semibold mb-4">
                    {{ isEdit ? 'Edit Privilege' : 'Add Privilege' }}
                </h3>

                <form @submit.prevent="submit">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Privilege Name
                        </label>
                        <input
                            v-model="form.name"
                            type="text"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                        />
                        <div v-if="form.errors.name" class="text-red-500 text-sm">
                            {{ form.errors.name }}
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Description
                        </label>
                        <input
                            v-model="form.description"
                            type="text"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                        />
                        <div v-if="form.errors.description" class="text-red-500 text-sm">
                            {{ form.errors.description }}
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button 
                            type="button"
                            @click="closeModal"
                            class="px-4 py-2 bg-gray-300 rounded-lg"
                        >
                            Cancel
                        </button>

                        <button 
                            type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg"
                            :disabled="form.processing"
                        >
                            {{ isEdit ? 'Update' : 'Save' }}
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </AuthenticatedLayout>
</template>
