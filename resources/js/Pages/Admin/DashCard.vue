<script setup>
import Pagination from '@/Components/Pagination.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import DashCardCreateUpdateModal from '@/Components/Modals/DashCardCreateUpdateModal.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ModalTransition from '@/Transitions/ModalTransition.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { debounce } from '@/Composables/debounce';
import BounceTransition from '@/Transitions/BounceTransition.vue';

    const props = defineProps({
        dash_cards: Object,
        search_item: String,
    })

    const modal_open = ref(false);
    const confirm_modal_open = ref(false);
    const dash_card = ref(null);
    const state = ref('');
    const page = usePage();
    const search = ref(props.search_item);

    //edit and create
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
        dash_card.value = data;
    }

    function confirm_modal_close(){
        confirm_modal_open.value = false;
    }

    function _confirm_modal_open(data){
        confirm_modal_open.value = true;
        dash_card.value = data;
    }

    //search
    watch(search, debounce(function(new_v){
        router.get(route('dash_card.index'), {
            search_item : new_v,
        }, {
            preserveState: true,
        });
    }), 300);

</script>
<template>
    <Head title="Dash Card" />
    <AuthenticatedLayout>
        <BounceTransition>
            <div v-if="$page.props.flash.message" class="fixed top-12 right-4 z-50 p-5">
                <div class="p-3 text-sm text-blue-900 rounded-lg bg-white shadow-md shadow-blue-500 dark:bg-gray-900 dark:text-white" role="alert">
                    <span class="font-sans font-semibold">{{ $page.props.flash.message }}</span>
                </div>
            </div>
        </BounceTransition>
        <div class="mx-auto w-9/12 mt-10 overflow-hidden overflow-y-auto px-2">
            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
                <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                    <div class="lg:w-2/3 md:w-2/3 sm:w-1/3">
                        <form class="flex items-center gap-2">
                            <label for="simple-search" class="sr-only">Search</label>
                            <div class="relative w-1/3 mt-1">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input type="text" v-model="search" id="dash_card_search" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search">
                            </div>
                        </form>
                    </div>
                </div>
                <div class="relative overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs uppercase text-white bg-green-700 dark:bg-green-600 dark:text-gray-100">
                            <tr class="text-center">
                                <th scope="col" class="px-6 py-3">ID</th>
                                <th scope="col" class="px-6 py-3">Image</th>
                                <th scope="col" class="px-6 py-3">Card Label</th>
                                <th scope="col" class="px-6 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(card, index) in dash_cards.data" class="text-center border-b dark:border-gray-700" :key="card.id">
                                <td scope="row" class="px-6 py-3">{{ index + 1 }}</td>
                                <th class="flex items-center justify-center px-3 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    <img :src="card.image_path" class="w-18 h-16 rounded-md"/>
                                </th>
                                <th class="px-6 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ card.card_label }}</th>
                                <td class="gap-1 px-6 py-3">
                                    <button @click="_modal_open('edit', card)" class="text-yellow-400 hover:text-yellow-800 rounded-lg focus:outline-none dark:text-yellow-400 dark:hover:text-yellow-100 mr-1" type="button">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                                            <path d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-8.4 8.4a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32l8.4-8.4Z" />
                                            <path d="M5.25 5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3V13.5a.75.75 0 0 0-1.5 0v5.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V8.25a1.5 1.5 0 0 1 1.5-1.5h5.25a.75.75 0 0 0 0-1.5H5.25Z" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <Pagination :items="dash_cards"/>
        </div>
        <ModalTransition>
            <DashCardCreateUpdateModal v-if="modal_open"
                @modal_close="modal_close"
                :state="state"
                :dash_card="dash_card"
            />
        </ModalTransition>
    </AuthenticatedLayout>
</template>
