<script setup>
import { useForm } from '@inertiajs/vue3';
import { defineEmits ,defineProps, ref , onMounted , onBeforeUnmount } from 'vue';

import InputError from '@/Components/InputError.vue';
import ValidateTransition from '@/Transitions/ValidateTransition.vue';

import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
const props = defineProps({
  option: {
    type: Object,
    required: true,
  },
  answerId: {
    type: Number,
    required: true,
  } ,
  state : String    
});


const emit = defineEmits(['modal_close']);
const form = useForm({
    name: props.option ? ( props.option.name ?  props.option.name : ''): '',
    option_answer: props.option ? ( props.option.option_answer ?  props.option.option_answer : ''): '',
    answer_id: props.answerId
});

function submitNewOption() {
   
    // form.post(route('option.store'), {
    //     onSuccess: () => {
    //          form.reset();
             
         
    //          emit('modal_close');
            
    //         // Optionally, reset the form or close the modal
    //         form.reset(); // if you want to reset the form fields
    //         _close_optionCreate();
    //     },
    //     onError: () => {
    //         console.log('Failed to submit form');
    //     }
    // });

    props.state  == 'create' ? form.post(route('option.store'), {
            onSuccess: () => {
                emit('modal_close');
            }
        }) : form.patch(route('option.update', props.option.id), {
            onSuccess: () => {
                emit('modal_close');
            }
        });

}
    const content = ref('');

 function addDarkModeStyles() {
        const style = document.createElement('style');
        style.id = 'tinymce-dark-mode';
        style.innerHTML = `
            .tox-editor-header {
                background-color: #323b4b !important;
                color: #ffffff !important;
            }

            .tox .tox-tinymce {
                background-color: #111827 !important;
            }

            .tox .tox-toolbar, .tox .tox-menubar {
                background-color: #323b4b !important;
                color: #ffffff !important;
            }
            .tox-mbtn{
                background-color: #323b4b !important;
                color: #ffffff !important;
            }
            .tox .tox-statusbar {
                background-color: #323b4b !important;
                color: #ffffff !important;
            }
        `;
        document.head.appendChild(style);
    };

    const initializeTinyMCE = () => {
        const darkMode = localStorage.getItem('dark_mode');
        const darkModeStyle = `
            .mce-content-body {
                background-color: #111827 !important;
                color: #ffffff !important;
            }
        `

        if (darkMode == 'true') {
            addDarkModeStyles();
        }
        tinymce.init({
            selector: '#tinymce',
            skin: false,
            content_css: false,
            branding: false,
            content_style: darkMode == 'true' ? darkModeStyle : '',
            plugins: 'lists', // Include image plugin
            toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | table | image', // Add image button to toolbar
            setup: (editor) => {
                editor.on('change', () => {
                    form.option_answer = editor.getContent();
                });

                // Add image handler
                editor.ui.registry.addButton('image', {
                    icon: 'image',
                    tooltip: 'Insert image',
                    onAction: () => {
                        openImageUploader(editor);
                    }
                });
            },
        });
    };


    function openImageUploader(editor) {
        var input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');

        input.onchange = function () {
            var file = this.files[0];
            if (file) {
                var reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = function (e) {
                    var base64Url = e.target.result;
                    editor.insertContent('<img src="' + base64Url + '">');
                };
            }
        };
        input.click();
    }

    onMounted(() => {
        initializeTinyMCE();
        const style = document.createElement('style');
        style.innerHTML = `
            .tox-statusbar__path {
                display: none !important;
            }
            .tox-promotion {
                display: none !important;
            }`;
        document.head.appendChild(style);
    });

    onBeforeUnmount(() => {
        if (tinymce.get('tinymce')) {
            tinymce.get('tinymce').remove();
        }
    });


</script>

<template>
  <div class=" ">
     <div class="rounded-lg  bg-white shadow-md w-auto p-4  flex flex-col ">

     
                                   
                                    <div class="flex items-center gap-1">
                                <InputLabel for="Title" value="Option" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.keyword" />
                                </ValidateTransition>
                            </div>
                                <TextInput
                                type="text"
                                id="name"
                                v-model="form.name"
                                class="mt-1 block w-full"
                                placeholder="Type keyword"
                                @input="form.clearErrors('keyword')"
                                required
                            />
                            <div class="flex items-center gap-1  mt-8">
                                <InputLabel for="name" value="Option Answer" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.name" />
                                </ValidateTransition>
                            </div>
                            <textarea
                                v-model="form.option_answer"
                                id="tinymce"
                                cols="30"
                                rows="10"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            </textarea>
                                   

                            
                        
                           
    <div
    class=" flex justify-content-between gap-x-4 "
    >
      <button 
 type="button" class="flex items-center justify-center text-white bg-blue-500 hover:bg-blue-600 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800"
    
     @click="submitNewOption">
     {{props.state  == 'create' ?  'create' : 'edit'}}
     </button>
    <button @click="$emit('modal_close')"
    class="flex items-center justify-center text-white bg-blue-500 hover:bg-blue-600 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800"
    >Cancel</button>
    </div>
  </div>
  </div>
</template>
