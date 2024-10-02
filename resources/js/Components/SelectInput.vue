<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
    id: String,
    value: Array,
    nameProp: String,
    title: String,
    modelValue: [String, Number],  // Accept the v-model value from the parent
});

const emit = defineEmits(['update:modelValue']);  // Define the emit function to notify parent of changes

const model = ref(props.modelValue);  // Bind the model to the passed-in value
const searchQuery = ref('');
const showDropdown = ref(false);

const filteredOptions = computed(() => {
    return props.value.filter(v => v[props.nameProp].includes(searchQuery.value));
});

function toggleDropdown() {
    showDropdown.value = !showDropdown.value;
}

function selectOption(option) {
    model.value = !option ? option : option.id;
    showDropdown.value = false;
    emit('update:modelValue', model.value);  // Emit the selected value to the parent component
}

// Watch for changes in the modelValue prop to keep the local model in sync
watch(() => props.modelValue, (newVal) => {
    model.value = newVal;
});

// For click outside to close the select
function handleClickOutside(event) {
    if (!event.target.closest('.custom-select')) {
        showDropdown.value = false;
    }
}

document.addEventListener('click', handleClickOutside);
</script>

<template>
    <div class="relative custom-select w-full">
        <button
            type="button"
            class="flex justify-between items-center w-full p-2 font-arial bg-white border border-gray-300 rounded-md shadow-sm text-gray-900 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500"
            @click="toggleDropdown"
        >
            <span v-if="!model">{{ title }}</span>
            <span v-else>{{ value.find(v => v.id === model)?.[nameProp] }}</span>
            <svg class="w-4 h-4 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
        <div v-if="showDropdown" class="font-arial absolute z-10 mt-2 w-full bg-white border border-gray-300 rounded-md shadow-lg dark:bg-gray-800 dark:border-gray-700">
            <input
                type="text"
                v-model="searchQuery"
                placeholder="Search..."
                class="w-full px-4 py-2 border-b border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500"
            />
            <div class="max-h-60 overflow-auto">
                <div
                    @click="selectOption(null)"
                    class="px-4 py-2 cursor-pointer hover:bg-gray-200 dark:hover:bg-gray-700"
                >
                    Select your option...
                </div>
                <div
                    v-for="option in filteredOptions"
                    :key="option.id"
                    @click="selectOption(option)"
                    class="px-4 py-2 cursor-pointer hover:bg-gray-200 dark:hover:bg-gray-700"
                >
                    {{ option[nameProp] }}
                </div>
            </div>
        </div>
    </div>
</template>
