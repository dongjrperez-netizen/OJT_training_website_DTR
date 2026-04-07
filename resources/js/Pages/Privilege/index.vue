<script setup>
import { ref } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm, Link } from '@inertiajs/vue3'
import Table from '@/Components/Table.vue'

const props = defineProps({
    items: Object
})

const columns = [
    { key: 'name',    label: 'Name' },
    { key: 'role',    label: 'Role' },
    { key: 'actions', label: 'Actions' },
]

const showModal  = ref(false)
const isEdit     = ref(false)
const currentId  = ref(null)

const form = useForm({
    name:    '',
    role:    '',
    actions: '',
})

const openAdd = () => {
    isEdit.value    = false
    currentId.value = null
    form.reset()
    showModal.value = true
}

const openEdit = (item) => {
    isEdit.value    = true
    currentId.value = item.id
    form.name       = item.name
    form.role       = item.role
    form.actions    = item.actions
    showModal.value = true
}

const closeModal = () => {
    showModal.value = false
    isEdit.value    = false
    currentId.value = null
    form.reset()
    form.clearErrors()
}

const submit = () => {
    if (isEdit.value) {
        form.put(`/privileges/${currentId.value}`, {
            onSuccess: () => closeModal()
        })
    } else {
        form.post('/privileges', {
            onSuccess: () => closeModal()
        })
    }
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
            <h2 class="font-semibold text-xl text-black leading-tight">Privileges</h2>
        </template>

        <div class="py-3">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <Table
                        :columns="columns"
                        :items="items.data"
                        :show-search="true"
                    >
                        <!-- <template #headerAction>
                            <button @click="openAdd"
                                class="px-4 py-2 bg-blue-600 text-white text-xs rounded-lg hover:bg-blue-700">
                                Add Privilege
                            </button>
                        </template> -->

                        <!-- Role badge -->
                        <template #cell-role="{ item }">
                            <span class="text-xs font-bold px-2 py-1 rounded-full"
                                :class="{
                                    'bg-indigo-100 text-indigo-700': item.role === 'admin',
                                    'bg-blue-100 text-blue-700':     item.role === 'supervisor',
                                    'bg-gray-100 text-gray-600':     !['admin','supervisor'].includes(item.role),
                                }">
                                {{ item.role }}
                            </span>
                        </template>

                        <!-- Actions badge -->
                        <template #cell-actions="{ item }">
                            <span class="text-xs text-gray-600">{{ item.actions }}</span>
                        </template>

                        <!-- Edit / Delete -->
                        <template #actions="{ item }">
                            <div class="flex gap-2 justify-center">
                                <button @click="openEdit(item)"
                                    class="px-3 py-1 bg-green-500 text-white text-xs rounded hover:bg-green-600">
                                    Edit
                                </button>
                                <button @click="deletePrivilege(item.id)"
                                    class="px-3 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600">
                                    Delete
                                </button>
                            </div>
                        </template>
                    </Table>

                    <!-- Pagination -->
                    <div class="mt-6 flex flex-wrap justify-center gap-1">
                        <template v-for="(link, key) in items.links" :key="key">
                            <div v-if="link.url === null"
                                class="mr-1 mb-1 px-4 py-2 text-sm leading-4 text-gray-400 border rounded cursor-default"
                                v-html="link.label" />
                            <Link v-else
                                :href="link.url"
                                class="mr-1 mb-1 px-4 py-2 text-sm leading-4 border rounded hover:bg-gray-100"
                                :class="{ 'bg-blue-600 text-white hover:bg-blue-700': link.active }"
                                v-html="link.label" />
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL -->
        <div v-if="showModal"
            class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 px-4">
            <div class="bg-white w-full max-w-md p-6 rounded-xl shadow-lg">
                <h3 class="text-lg font-semibold mb-4 text-gray-800">
                    {{ isEdit ? 'Edit Privilege' : 'Add Privilege' }}
                </h3>

                <form @submit.prevent="submit" class="space-y-4">

                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Privilege Name</label>
                        <input v-model="form.name" type="text"
                            placeholder="e.g. Manage Trainees"
                            class="w-full rounded-lg border-gray-300 shadow-sm text-sm" />
                        <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">
                            {{ form.errors.name }}
                        </div>
                    </div>

                    <!-- Role -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <select v-model="form.role"
                            class="w-full rounded-lg border-gray-300 shadow-sm text-sm">
                            <option value="">Select Role</option>
                            <option value="admin">Admin</option>
                            <option value="supervisor">Supervisor</option>
                        </select>
                        <div v-if="form.errors.role" class="text-red-500 text-xs mt-1">
                            {{ form.errors.role }}
                        </div>
                    </div>

                    <!-- Actions -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Actions</label>
                        <input v-model="form.actions" type="text"
                            placeholder="e.g. view, create, edit, delete"
                            class="w-full rounded-lg border-gray-300 shadow-sm text-sm" />
                        <p class="text-[11px] text-gray-400 mt-1">
                            Separate multiple actions with commas
                        </p>
                        <div v-if="form.errors.actions" class="text-red-500 text-xs mt-1">
                            {{ form.errors.actions }}
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="closeModal"
                            class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200">
                            Cancel
                        </button>
                        <button type="submit" :disabled="form.processing"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 disabled:opacity-60">
                            {{ isEdit ? 'Update' : 'Save' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </AuthenticatedLayout>
</template>