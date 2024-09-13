<script setup>
import { ref, computed } from "vue";
import OptionCreateModal from '@/Components/Modals/OptionCreateModal.vue';
import { defineProps ,defineEmits } from 'vue';
import { router, useForm, usePage } from '@inertiajs/vue3';


// Define props with options and answerId
const props = defineProps({
  options: {
    type: Array,
    required: true,
  },
  answer: {
    type:Object,
    required: true,
  } 
});
    const page = usePage();


    const modal_open = ref(false);
    const option = ref(null);
    const state = ref(null);
      function modal_close(){
        modal_open.value = false;
        state.value = '';

        setTimeout(() => {
            page.props.flash.message = null;
        }, 3000);
    }


function _modal_open(value, data){
        modal_open.value = true;
        state.value = value;
        option.value = data;
    }


// const emit = defineEmits(['close', 'option-created']);



const optionCreate = ref(false);

// Function to close the option creation modal
function _close_optionCreate(){
    optionCreate.value = false;
}

// Function to open the option creation modal
function _open_optionCreate(){
    optionCreate.value = true;
}

// Computed property to filter options based on answerId
const filteredOptions = computed(() => {
  return props.options.filter(option => option.answer_id === props.answer.id);
});

function deleteOption(id){
      router.delete(route('option.destroy', id));
}
//   function _confirm_modal_open(data){
//         confirm_modal_open.value = true;
//         answer.value = data;
//     }


</script>

<template>
    <div id="confirm-modal" tabindex="-1" class="bg-black inset-0 bg-opacity-50 flex
     w-screen
      overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center md:inset-0 h-full">
        <div class="relative  w-5/12 max-h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700  pb-3  w-full">
             


              <div class="flex items-center justify-between p-1  md:p-4 border-b rounded-t dark:border-gray-900 bg-green-700 dark:bg-green-600">
                    <h3 class="text-lg font-semibold text-white dark:text-gray-200">
                           <h1 class="">{{ props.answer.keyword }}</h1>
                    </h3>
                    <button type="button" @click="$emit('_option_modal_close')" class="text-gray-200 bg-transsub  hover:text-gray-100 rounded-lg text-sm w-8 h-2 ms-auto inline-flex justify-center items-center dark:hover:bg-green-700 dark:hover:text-gray-100" data-modal-toggle="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>

                <div>
                   
             <div class="flex justify-end m-3 ">


                    <button type="button" @click="_modal_open('create', null)" class="flex mt-2 items-center justify-center text-white bg-blue-500 hover:bg-blue-600 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                            <svg class="h-5 w-5 mr-1" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path clip-rule="evenodd" fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
                            </svg>  Add Option
                        </button>
            </div>
            
                   
                </div>
               

                <div class=" m-3 text-center">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs uppercase text-white  bg-green-700 dark:bg-green-600 dark:text-gray-100">
                            <tr class="text-center">
                              
                                <th scope="col" class="px-6 py-3">No</th>
                                <th scope="col" class="px-6 py-3 text-start">Option</th>
                                
                                
                                <th scope="col" class="px-6 py-3 text-cente">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(option , index ) in filteredOptions" :key="option.id" class="text-center border-b dark:border-gray-700  ">
                               
                                <td class="px-6 py-3  font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ index+1 }}</td>
                                <td class="px-6 py-3 text-start  font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ option.name }}</td>
                              

                                <!-- <td class="px-6 py-3">{{ option.option_answer }}</td> -->
                                <td class="px-6 py-3">
                                    
                                <div class=" flex justify-center   ">
                                        
                                   
                                      <button  @click="_modal_open('edit',option)" class="text-yellow-400 hover:text-yellow-800 rounded-lg focus:outline-none dark:text-yellow-400 dark:hover:text-yellow-100 mr-1" type="button">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                                            <path d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-8.4 8.4a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32l8.4-8.4Z" />
                                            <path d="M5.25 5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3V13.5a.75.75 0 0 0-1.5 0v5.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V8.25a1.5 1.5 0 0 1 1.5-1.5h5.25a.75.75 0 0 0 0-1.5H5.25Z" />
                                        </svg>
                                    </button>
                                     <button   @click="deleteOption(option.id)" class="text-red-500 hover:text-red-800 rounded-lg focus:outline-none dark:text-red-500 dark:hover:text-red-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                                            <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                    
                                        
                                </div>

                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
             
      
            </div>
        </div> 
        <OptionCreateModal v-if="modal_open" 
          @modal_close="modal_close"
            :state = state
         :answerId="props.answer.id" 
    :option='option'
              class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"

 />
   <!-- <OptionCreateModal v-if="true" @close="optionCreate = false"  :answerId="props.answerId"
              class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"

 /> -->
    </div>
</template>
