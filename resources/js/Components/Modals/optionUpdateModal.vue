<script setup>
import { useForm } from '@inertiajs/vue3';
import { defineEmits ,defineProps, ref } from 'vue';


const props = defineProps({
  option: {
    type: Array,
    required: true,
  },
  answerId: {
    type: Number,
    required: true,
  }
});
const name = ref('');
const option_answer = ref('');

const emit = defineEmits(['close']);
const form = useForm({
    name: '',
    option_answer: '',
    answer_id: props.answerId
});

function submitNewOption() {
     form.name = name.value;
    form.option_answer = option_answer.value;
    form.post(route('option.store'), {
        onSuccess: () => {
             form.reset();
             name.value = '';
             option_answer.value = '';
            console.log('pass');
            // Optionally, reset the form or close the modal
            form.reset(); // if you want to reset the form fields
            _close_optionCreate();
        },
        onError: () => {
            console.log('Failed to submit form');
        }
    });
}


</script>

<template>
  <div>
     <div class="mb-4 flex  flex-col justify-center">
                
                <input id="input" type="text" v-model="name" placeholder="Name" class=" mx-auto px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                  
                  <input id="input" type="text" v-model="option_answer" placeholder="Answer" class="mt-3  mx-auto px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
    <button 
 type="button" class="flex items-center justify-center text-white bg-blue-500 hover:bg-blue-600 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800"
    
     @click="submitNewOption">Submit</button>
    <button @click="$emit('close')">Cancel</button>
  </div>
</template>
