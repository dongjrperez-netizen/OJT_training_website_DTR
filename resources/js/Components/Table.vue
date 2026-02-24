<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
    columns: Array,
    items: Array,
    showSearch: {
        type: Boolean,
        default: true
    }
})

const searchQuery = ref('')

const filteredItems = computed(() => {
    if (!props.showSearch || !searchQuery.value) return props.items
    
    const query = searchQuery.value.toLowerCase()
    return props.items.filter(item => {
        return props.columns.some(column => 
            String(item[column.key]).toLowerCase().includes(query)
        )
    })
})
</script>

<template>
    <div class="w-full font-sans antialiased">
        <div v-if="showSearch" class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            
            <div class="flex flex-1 items-center gap-4">
                <div class="relative w-full max-w-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    
                    <input 
                        v-model="searchQuery"
                        type="text" 
                        placeholder="Search records..." 
                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-black focus:border-black sm:text-sm transition duration-150 ease-in-out shadow-sm"
                    />
                    
                    <button 
                        v-if="searchQuery"
                        @click="searchQuery = ''"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
                    >
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>

            <div v-if="$slots.headerAction" class="flex items-center">
                <slot name="headerAction"></slot>
            </div>
        </div>

        <div class="overflow-hidden bg-white shadow-md rounded-lg border border-gray-200">
            <table class="min-w-full text-sm text-left text-gray-700 border-collapse">
                <thead class="bg-orange-900 text-white text-xs uppercase tracking-wider">
                    <tr>
                        <th v-for="column in columns" :key="column.key" class="px-6 py-4 font-semibold">
                            {{ column.label }}
                        </th>
                        <th v-if="$slots.actions" class="px-6 py-4 font-semibold text-center">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 text-black">
                    <tr 
                        v-for="item in filteredItems" 
                        :key="item.id"
                        class="transition-colors duration-200 hover:bg-blue-50/50"
                    >
                        <td v-for="column in columns" :key="column.key" class="px-6 py-4 whitespace-nowrap">
                            <slot :name="`cell-${column.key}`" :item="item">
                                {{ item[column.key] }}
                            </slot>
                        </td>

                        <td v-if="$slots.actions" class="px-6 py-4 text-center">
                            <slot name="actions" :item="item"></slot>
                        </td>
                    </tr>

                    <tr v-if="filteredItems.length === 0">
                        <td 
                            :colspan="columns.length + ($slots.actions ? 1 : 0)" 
                            class="text-center py-12 text-gray-400 italic"
                        >
                            No records found.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-4 px-2">
            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">
                Showing {{ filteredItems.length }} results
            </p>
        </div>
    </div>
</template>