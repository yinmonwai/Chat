<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import ValidateTransition from '@/Transitions/ValidateTransition.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

    const props = defineProps({
        state: String,
        dash_card: Object,
    })
    const preview_url = ref('');
    const emit = defineEmits(['modal_close']);

    const form = useForm({
        _method: 'patch',
        card_label : props.dash_card ? (props.dash_card.card_label ? props.dash_card.card_label : '') : '',
        card_link : props.dash_card ? (props.dash_card.card_link ? props.dash_card.card_link : '') : '',
        image_path : props.dash_card ? (props.dash_card.image_path ? props.dash_card.image_path : '') : '',
    })

    function upload(e){
        form.clearErrors('image_path');
        form.image_path = e.target.files[0];
        preview_url.value = URL.createObjectURL(form.image_path);
    }

    function submit(state, id){
        state == 'create' ? form.post(route('dash_card.store'), {
            onSuccess: () => {
                emit('modal_close');
            }
        }) : form.post(route('dash_card.update', id), {
            onSuccess: () => {
                emit('modal_close');
            }
        });
    }
</script>
<template>
    <div id="dash_card_modal" tabindex="-1" aria-hidden="true" class="flex bg-black bg-opacity-50 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full inset-0 h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                <div class="flex items-center justify-between p-4 md:p-4 border-b rounded-t dark:border-gray-900 bg-green-700 dark:bg-green-600">
                    <h3 class="text-lg font-semibold text-white dark:text-gray-200">
                        {{state == 'create' ? 'Create New' : 'Edit'}} Dash Card
                    </h3>
                    <button type="button" @click="$emit('modal_close')" class="text-gray-200 bg-transparent hover:bg-green-600 hover:text-gray-100 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-green-700 dark:hover:text-gray-100" data-modal-toggle="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form class="p-4 md:p-5" @submit.prevent="submit(state, dash_card ? dash_card.id : null)">
                    <div class="grid gap-4 mb-4 grid-cols-2">
                        <div class="col-span-2 flex flex-col gap-2">
                            <img class="w-20 h-20 rounded-full shadow-md dark:shadow-blue-600 shadow-blue-500" :src="preview_url ? preview_url : (form.image_path ? form.image_path : 'style_images/user.png')" alt="">
                            <div class="w-full">
                                <InputLabel for="image_path" value="Image" />
                                <input accept=".jpg, .png" @input="upload" class="block w-full mt-1 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-white dark:text-gray-200 focus:outline-none dark:bg-gray-900 dark:border-gray-700 dark:placeholder-gray-400" type="file">
                                <InputError :message="form.errors.image_path" />
                            </div>
                        </div>
                        <div class="col-span-2">
                            <div class="flex items-center gap-1">
                                <InputLabel for="card_label" value="Card Label" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.card_label" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="text"
                                id="card_label"
                                v-model="form.card_label"
                                class="mt-1 block w-full"
                                placeholder="Type card label"
                                @input="form.clearErrors('card_label')"
                                required
                            />
                        </div>
                        <div class="col-span-2">
                            <div class="flex items-center gap-1">
                                <InputLabel for="card_link" value="Card Link" />
                                <ValidateTransition>
                                    <InputError :message="form.errors.card_link" />
                                </ValidateTransition>
                            </div>
                            <TextInput
                                type="text"
                                id="card_link"
                                v-model="form.card_link"
                                class="mt-1 block w-full"
                                placeholder="Type card link"
                                @input="form.clearErrors('card_link')"
                                required
                            />
                        </div>
                    </div>
                    <button :disabled="form.processing" type="submit" class="text-white inline-flex items-center bg-blue-500 hover:bg-blue-600 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        <svg class="me-1 -ms-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path></svg>
                        {{ state == 'create' ? 'Add' : 'Update' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>
