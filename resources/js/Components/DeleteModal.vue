<script setup>
defineProps({
    show:        { type: Boolean, default: false },
    title:       { type: String,  default: 'Delete Item' },
    message:     { type: String,  default: 'Are you sure you want to delete this item? This action cannot be undone.' },
    processing:  { type: Boolean, default: false },
})

const emit = defineEmits(['confirm', 'cancel'])
</script>

<template>
    <Teleport to="body">
        <Transition name="modal">
            <div
                v-if="show"
                class="fixed inset-0 z-50 flex items-center justify-center p-4"
            >
                <!-- Backdrop -->
                <div
                    class="absolute inset-0 bg-black/40"
                    @click="emit('cancel')"
                ></div>

                <!-- Modal -->
                <div class="relative bg-white rounded-2xl shadow-xl border border-gray-100 w-full max-w-sm p-6 space-y-5">

                    <!-- Icon -->
                    <div class="flex items-center justify-center">
                        <div class="w-14 h-14 rounded-full bg-red-50 flex items-center justify-center">
                            <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Text -->
                    <div class="text-center space-y-1.5">
                        <h3 class="text-base font-black text-gray-900">{{ title }}</h3>
                        <p class="text-xs text-gray-400 leading-relaxed">{{ message }}</p>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3">
                        <button
                            type="button"
                            @click="emit('cancel')"
                            :disabled="processing"
                            class="flex-1 py-2.5 rounded-xl border border-gray-200 bg-white text-xs font-bold text-gray-600 hover:bg-gray-50 transition disabled:opacity-50"
                        >
                            Cancel
                        </button>
                        <button
                            type="button"
                            @click="emit('confirm')"
                            :disabled="processing"
                            class="flex-1 py-2.5 rounded-xl bg-red-500 text-white text-xs font-black hover:bg-red-600 transition disabled:opacity-50 flex items-center justify-center gap-1.5"
                        >
                            <svg v-if="processing" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                            </svg>
                            {{ processing ? 'Deleting...' : 'Delete' }}
                        </button>
                    </div>

                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<style scoped>
.modal-enter-active, .modal-leave-active {
    transition: all 0.2s ease;
}
.modal-enter-from, .modal-leave-to {
    opacity: 0;
}
.modal-enter-from .relative,
.modal-leave-to .relative {
    transform: scale(0.95) translateY(8px);
}
.modal-enter-active .relative,
.modal-leave-active .relative {
    transition: all 0.2s ease;
}
</style>