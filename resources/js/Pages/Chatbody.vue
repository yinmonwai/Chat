<script setup>
import TypeWriter from '@/Components/TypeWriter.vue';
import { ref, watch } from 'vue';

defineProps({
    form: {
        type: Object,
    },
    trigger_effect: {
        type: Boolean,
    }
})

const emit = defineEmits(['submit_chat']);
function submit(url){
    stop_typewriter.value = false;
    emit('submit_chat', url);
}

const buttonDisabled = ref(false);
const stop_typewriter = ref(false);

function handleTypewriterDone() {
    buttonDisabled.value = false;
}

function handleTypewriterunDone() {
    buttonDisabled.value = true;
}

function stop(){
    stop_typewriter.value = true;
}
</script>

<template>
   <div :class="['bg-transparent md:w-7/12 max-w-4xl w-full mx-auto overscroll-none', { 'overflow-y-scroll': form.chatMessages.length !== 0 }]">
        <div class="bg-transparent py-3" id="chat_body">

            <div class="flex flex-col gap-10 justify-center" v-if="form.chatMessages.length == 0">
                <div class="dark:text-green-100 text-green-800 mt-6 mx-5 md:mx-0">
                    <h1 class="md:text-4xl text-2xl font-extrabold leading-tight">
                        {{ 'မင်္ဂလာပါ ' + ($page.props.auth.user ? $page.props.auth.user.name : '') }}
                    </h1>
                    <p class="text-lg my-4 flex flex-row gap-2">
                        <span>➢</span>
                        <span class="flex flex-col">
                            <span>စိုက်ပျိုး‌ရေးဦးစီးဌာနမှကြိုဆိုပါတယ်။</span>
                            <span>လူကြီးမင်းလေ့လာလိုသောအကြောင်းအရာများကို အောက်ပါကဏ္ဍများတွင်ဝင်ရောက်လေ့လာနိုင်ပါတယ်...</span>
                        </span>
                    </p>
                </div>
                <!-- <img src="/style_images/doa.png" class="w-10vw h-10vw rounded-full mt-2 mx-auto object-cover shadow-lg border-2 border-gray-300 dark:border-green-500 hidden md:block" alt="doa"> -->
            </div>

            <!-- <div v-if="form.chatMessages.length == 0" class="md:mx-12">
                <div class="flex flex-row gap-1 mx-5">
                    <div class="flex-col w-1/12">
                        <img src="/style_images/doa.png" class="w-6vw h-6vw rounded-full mt-3 md:mt-3 mx-auto object-cover shadow-lg border-2 border-gray-300 dark:border-green-500" alt="doa">
                    </div>
                    <div class="w-3/4 md:text-4xl text-2xl font-extrabold p-3 leading-tight dark:text-white">
                        {{ 'မင်္ဂလာပါ ' + ($page.props.auth.user ? $page.props.auth.user.name : '') + '။' }}
                    </div>
                </div>
                <div class="dark:text-green-100 text-green-800 md:mt-4 px-5 md:p-0">
                    <p class="text-lg mt-2 flex flex-row gap-2">
                        <span>➢</span>
                        စိုက်ပျိုး‌ရေးဦးစီးဌာန၏ e-Extension ကဏ္ဍမှကြိုဆိုပါတယ်။ လူကြီးမင်းလေ့လာလိုသောအကြောင်းအရာများကို အောက်ပါကဏ္ဍများတွင်ဝင်ရောက်လေ့လာနိုင်ပါတယ်...
                    </p>
                </div>
            </div> -->

            <div v-for="(chat, index) in form.chatMessages" :key="index" class="px-7">
                <div v-if="chat.userMessage" class="flex items-center justify-end mb-4 gap-3">
                    <div class="bg-blue-500 dark:bg-blue-600 p-3 rounded-lg shadow-md shadow-gray-700 text-white">
                        <p class="text-sm">{{ chat.userMessage }}</p>
                    </div>
                    <img :src="$page.props.auth.user ? ($page.props.auth.user.avatar ? 'file/' + $page.props.auth.user.avatar : '/style_images/user.png') : '/style_images/user.png'" alt="User" class="h-8 w-8 rounded-full"/>
                </div>
                <div v-if="chat.serverMessage" class="flex flex-row items-center mb-4 gap-3 justify-start">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" class="w-8 h-8 dark:fill-blue-600 fill-blue-500 flex-shrink-0">
                        <path d="M320 0c17.7 0 32 14.3 32 32V96H472c39.8 0 72 32.2 72 72V440c0 39.8-32.2 72-72 72H168c-39.8 0-72-32.2-72-72V168c0-39.8 32.2-72 72-72H288V32c0-17.7 14.3-32 32-32zM208 384c-8.8 0-16 7.2-16 16s7.2 16 16 16h32c8.8 0 16-7.2 16-16s-7.2-16-16-16H208zm96 0c-8.8 0-16 7.2-16 16s7.2 16 16 16h32c8.8 0 16-7.2 16-16s-7.2-16-16-16H304zm96 0c-8.8 0-16 7.2-16 16s7.2 16 16 16h32c8.8 0 16-7.2 16-16s-7.2-16-16-16H400zM264 256a40 40 0 1 0 -80 0 40 40 0 1 0 80 0zm152 40a40 40 0 1 0 0-80 40 40 0 1 0 0 80zM48 224H64V416H48c-26.5 0-48-21.5-48-48V272c0-26.5 21.5-48 48-48zm544 0c26.5 0 48 21.5 48 48v96c0 26.5-21.5 48-48 48H576V224h16z"/>
                    </svg>
                    <div class="dark:bg-green-600 bg-green-500 p-3 rounded-lg shadow-md shadow-gray-700">
                        <TypeWriter :stop="stop_typewriter" :text="chat.serverMessage" :trigger="trigger_effect" @undone="handleTypewriterunDone"  @done="handleTypewriterDone"/>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="flex-grow">
        <div class="gap-4 grid p-5 grid-cols-2 md:p-0 md:grid md:grid-cols-4 md:gap-4 md:mx-auto md:w-7/12" v-if="form.chatMessages.length == 0">
            <a href="https://www.doa.gov.mm" class="flex flex-col justify-center items-center gap-4 w-full h-52 pb-4 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="စိုက်ပျိုးရေးကဏ္ဍစုံလင် DOA Website">
                <img class="w-full h-full object-cover object-center" src="/style_images/card1.png" alt="" title="စိုက်ပျိုးရေးကဏ္ဍစုံလင် DOA Website">
                <h5 class="flex flex-col gap-1 w-full text-sm font-semibold text-green-900 dark:text-green-300 pb-1 text-center" title="စိုက်ပျိုးရေးကဏ္ဍစုံလင် DOA Website">
                    <span>စိုက်ပျိုးရေးကဏ္ဍစုံလင်</span>
                    <span>DOA Website</span>
                </h5>
            </a>
            <a href="https://www.doa.gov.mm/fes" class="flex flex-col items-center gap-4 w-full h-52 pb-4 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="စိုက်ပျိုးနည်းပညာများ">
                <img class="w-full h-full object-cover object-center" src="/style_images/card2.png" alt="" title="စိုက်ပျိုးနည်းပညာများ">
                <h5 class="flex flex-col gap-1 w-full text-sm font-semibold text-green-900 dark:text-green-300 pb-1 text-center" title="စိုက်ပျိုးနည်းပညာများ">
                    <span>စိုက်ပျိုးရေး</span>
                    <span>နည်းပညာများ</span>
                </h5>
            </a>
            <a href="https://www.doa.gov.mm/mis_market/index.php?route=market/weekly_crop_price_by_seller&filter_seller=4" class="flex flex-col items-center gap-4 w-full h-52 pb-4 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="စိုက်ပျိုးရေးစျေးကွက် သတင်းအချက်အလက်များ">
                <img class="w-full h-full object-cover object-center" src="/style_images/card3.png" alt="" title="စိုက်ပျိုးရေးစျေးကွက် သတင်းအချက်အလက်များ">
                <h5 class="w-full text-sm font-semibold text-green-900 dark:text-green-300 pb-1 text-center flex flex-col gap-1" title="စိုက်ပျိုးရေးစျေးကွက် သတင်းအချက်အလက်များ">
                    <span>စိုက်ပျိုးရေးစျေးကွက်</span>
                    <span>သတင်းအချက်အလက်များ</span>
                </h5>
            </a>
            <a href="https://www.doa.gov.mm/elibrary_new" class="flex flex-col items-center gap-4 w-full h-52 pb-4 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="စာအုပ်များဖတ်ရှုရန် e-library">
                <img class="w-full h-full object-cover object-center" src="/style_images/card4.png" alt="" title="စာအုပ်များဖတ်ရှုရန် e-library">
                <h5 class="w-full text-sm font-semibold text-green-900 dark:text-green-300 pb-1 text-center flex flex-col gap-1" title="စာအုပ်များဖတ်ရှုရန် e-library">
                    <span>စာအုပ်များဖတ်ရှုရန်</span>
                    <span>e-library</span>
                </h5>
            </a>
        </div>
    </div>

    <form @submit.prevent="submit(route().current())" class="flex flex-col items-center justify-center gap-3 md:w-7/12 md:mx-auto mx-5 md:p-0 my-5">
        <div class="mb-1 w-full flex flex-col gap-2 justify-center md:mx-auto md:w-full mt-3" v-if="form.chatMessages.length == 0">
            <p class="text-lg dark:text-green-100 text-green-800 mt-2 flex flex-row gap-2">
                <span>➢</span>
                ထပ်မံသိရှိလိုသောအကြောင်းအရာများကို Chatbot တွင်ဆက်လက်မေးမြန်းနိုင်ပါတယ်...
            </p>
        </div>
        <div class="flex flex-row w-full gap-2 px-1 md:px-0">
            <input type="text" v-model="form.message" placeholder="Type your message here..." class="w-full bg-gray-100 dark:bg-gray-700 text-black dark:text-white rounded-full px-4 py-2 focus:outline-none focus:ring-blue-600 dark:focus:ring-blue-500" />
            <template class="flex flex-row">
                <button v-if="!buttonDisabled" type="submit" :disabled="buttonDisabled" class="bg-green-500 text-white px-3 py-3 rounded-full hover:bg-green-600 focus:outline-none focus-visible:ring focus-visible:ring-green-500 dark:bg-green-600 dark:hover:bg-green-700 dark:focus-visible:ring dark:focus-visible:ring-green-700">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                    </svg>
                </button>
                <button v-else type="button" @click="stop()" class="bg-green-500 text-white px-3 py-3 rounded-full hover:bg-green-600 focus:outline-none focus-visible:ring focus-visible:ring-green-500 dark:bg-green-600 dark:hover:bg-green-700 dark:focus-visible:ring dark:focus-visible:ring-green-700">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 7.5A2.25 2.25 0 0 1 7.5 5.25h9a2.25 2.25 0 0 1 2.25 2.25v9a2.25 2.25 0 0 1-2.25 2.25h-9a2.25 2.25 0 0 1-2.25-2.25v-9Z" />
                    </svg>
                </button>
            </template>
        </div>
    </form>
    <footer class="py-3 text-center text-xs text-gray-600 dark:text-gray-400">
        Copyright © 2024 Department of Agriculture. All Rights Reserved.
    </footer>
</template>
