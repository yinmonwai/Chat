<script setup>
    defineProps({
        id: String,
        value: Array,
        nameProp: String,
        title: String,
    })

    const model = defineModel();
</script>
<template>
    <select
        class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full text-gray-800 font-medium text-sm"
        :id="id"
        v-model="model"
    >
        <option value="" class="dark:text-gray-500 text-gray-500 font-arial text-sm">{{ title }}</option>
        <option v-for="v in value" class="dark:text-gray-200 text-gray-800 font-arial text-sm" :value="v.id" :key="v.id">{{ v[nameProp] }}</option>
    </select>
</template>
