<script setup>
import TypeWriter from '@/Components/TypeWriter.vue';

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
    emit('submit_chat', url);
}
</script>

<template>
    <div class="bg-transparent overflow-y-scroll flex-grow max-w-4xl w-full mx-auto overscroll-none">
        <div class="bg-transparent py-3" id="chat_body">

            <div class="flex flex-col gap-10 justify-center" v-if="form.chatMessages.length == 0">
                <div class="dark:text-green-100 text-green-800 mt-6 mx-5 md:mx-auto">
                    <h1 class="md:text-4xl text-2xl font-extrabold leading-tight">
                        {{ 'မင်္ဂလာပါ ' + ($page.props.auth.user ? $page.props.auth.user.name : '') + '။' }}
                    </h1>
                    <p class="text-lg mt-2 flex flex-row gap-2">
                        <span>➢</span>
                        စိုက်ပျိုး‌ရေးဦးစီးဌာန၏ e-Extension ကဏ္ဍမှကြိုဆိုပါတယ်။ လူကြီးမင်းလေ့လာလိုသောအကြောင်းအရာများကို အောက်ပါကဏ္ဍများတွင်ဝင်ရောက်လေ့လာနိုင်ပါတယ်...
                    </p>
                </div>
                <img src="/style_images/doa.png" class="w-10vw h-10vw rounded-full mt-2 mx-auto object-cover shadow-lg border-2 border-gray-300 dark:border-green-500 hidden md:block" alt="doa">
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
                        <TypeWriter :text="chat.serverMessage" :trigger="trigger_effect" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="gap-4 grid p-5 grid-cols-2 md:p-0 md:grid md:grid-cols-4 md:gap-4 md:mx-auto md:w-7/12" v-if="form.chatMessages.length == 0">
        <a href="https://www.doa.gov.mm" class="flex flex-col justify-center items-center gap-4 w-full p-5 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="စိုက်ပျိုးရေးကဏ္ဍစုံလင် DOA Website">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-9 dark:text-blue-500 text-blue-700" title="စိုက်ပျိုးရေးကဏ္ဍစုံလင် DOA Website">
                <path d="M21.721 12.752a9.711 9.711 0 0 0-.945-5.003 12.754 12.754 0 0 1-4.339 2.708 18.991 18.991 0 0 1-.214 4.772 17.165 17.165 0 0 0 5.498-2.477ZM14.634 15.55a17.324 17.324 0 0 0 .332-4.647c-.952.227-1.945.347-2.966.347-1.021 0-2.014-.12-2.966-.347a17.515 17.515 0 0 0 .332 4.647 17.385 17.385 0 0 0 5.268 0ZM9.772 17.119a18.963 18.963 0 0 0 4.456 0A17.182 17.182 0 0 1 12 21.724a17.18 17.18 0 0 1-2.228-4.605ZM7.777 15.23a18.87 18.87 0 0 1-.214-4.774 12.753 12.753 0 0 1-4.34-2.708 9.711 9.711 0 0 0-.944 5.004 17.165 17.165 0 0 0 5.498 2.477ZM21.356 14.752a9.765 9.765 0 0 1-7.478 6.817 18.64 18.64 0 0 0 1.988-4.718 18.627 18.627 0 0 0 5.49-2.098ZM2.644 14.752c1.682.971 3.53 1.688 5.49 2.099a18.64 18.64 0 0 0 1.988 4.718 9.765 9.765 0 0 1-7.478-6.816ZM13.878 2.43a9.755 9.755 0 0 1 6.116 3.986 11.267 11.267 0 0 1-3.746 2.504 18.63 18.63 0 0 0-2.37-6.49ZM12 2.276a17.152 17.152 0 0 1 2.805 7.121c-.897.23-1.837.353-2.805.353-.968 0-1.908-.122-2.805-.353A17.151 17.151 0 0 1 12 2.276ZM10.122 2.43a18.629 18.629 0 0 0-2.37 6.49 11.266 11.266 0 0 1-3.746-2.504 9.754 9.754 0 0 1 6.116-3.985Z" />
            </svg>
            <h5 class="flex flex-col gap-1 w-full text-sm font-semibold text-green-900 dark:text-green-300 truncate pb-1 text-center" title="စိုက်ပျိုးရေးကဏ္ဍစုံလင် DOA Website">
                <span>စိုက်ပျိုးရေးကဏ္ဍစုံလင်</span>
                <span>DOA Website</span>
            </h5>
        </a>
        <a href="https://www.doa.gov.mm/fes" class="flex flex-col items-center gap-4 w-full p-5 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="စိုက်ပျိုးနည်းပညာများ">
            <img class="rounded-full w-9 h-9" src="/style_images/rice.png" alt="" title="စိုက်ပျိုးနည်းပညာများ">
            <h5 class="flex flex-col gap-1 w-full text-sm font-semibold text-green-900 dark:text-green-300 truncate pb-1 text-center" title="စိုက်ပျိုးနည်းပညာများ">
                <span>စိုက်ပျိုးရေး</span>
                <span>နည်းပညာများ</span>
            </h5>
        </a>
        <a href="https://www.doa.gov.mm/mis_market/index.php?route=market/weekly_crop_price_by_seller&filter_seller=4" class="flex flex-col items-center gap-4 w-full p-5 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="စိုက်ပျိုးရေးစျေးကွက် သတင်းအချက်အလက်များ">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-9 dark:text-green-400 text-green-700" title="စိုက်ပျိုးရေးစျေးကွက် သတင်းအချက်အလက်များ">
                <path d="M10.464 8.746c.227-.18.497-.311.786-.394v2.795a2.252 2.252 0 0 1-.786-.393c-.394-.313-.546-.681-.546-1.004 0-.323.152-.691.546-1.004ZM12.75 15.662v-2.824c.347.085.664.228.921.421.427.32.579.686.579.991 0 .305-.152.671-.579.991a2.534 2.534 0 0 1-.921.42Z" />
                <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 6a.75.75 0 0 0-1.5 0v.816a3.836 3.836 0 0 0-1.72.756c-.712.566-1.112 1.35-1.112 2.178 0 .829.4 1.612 1.113 2.178.502.4 1.102.647 1.719.756v2.978a2.536 2.536 0 0 1-.921-.421l-.879-.66a.75.75 0 0 0-.9 1.2l.879.66c.533.4 1.169.645 1.821.75V18a.75.75 0 0 0 1.5 0v-.81a4.124 4.124 0 0 0 1.821-.749c.745-.559 1.179-1.344 1.179-2.191 0-.847-.434-1.632-1.179-2.191a4.122 4.122 0 0 0-1.821-.75V8.354c.29.082.559.213.786.393l.415.33a.75.75 0 0 0 .933-1.175l-.415-.33a3.836 3.836 0 0 0-1.719-.755V6Z" clip-rule="evenodd" />
            </svg>
            <h5 class="w-full text-sm font-semibold text-green-900 dark:text-green-300 truncate pb-1 text-center flex flex-col gap-1" title="စိုက်ပျိုးရေးစျေးကွက် သတင်းအချက်အလက်များ">
                <span>စိုက်ပျိုးရေးစျေးကွက်</span>
                <span>သတင်းအချက်အလက်များ</span>
            </h5>
        </a>
        <a href="https://www.doa.gov.mm/elibrary_new" class="flex flex-col items-center gap-4 w-full p-5 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="စာအုပ်များဖတ်ရှုရန် e-library">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-9 dark:text-red-500 text-red-700" title="စာအုပ်များဖတ်ရှုရန် e-library">
                <path d="M11.25 4.533A9.707 9.707 0 0 0 6 3a9.735 9.735 0 0 0-3.25.555.75.75 0 0 0-.5.707v14.25a.75.75 0 0 0 1 .707A8.237 8.237 0 0 1 6 18.75c1.995 0 3.823.707 5.25 1.886V4.533ZM12.75 20.636A8.214 8.214 0 0 1 18 18.75c.966 0 1.89.166 2.75.47a.75.75 0 0 0 1-.708V4.262a.75.75 0 0 0-.5-.707A9.735 9.735 0 0 0 18 3a9.707 9.707 0 0 0-5.25 1.533v16.103Z" />
            </svg>
            <h5 class="w-full text-sm font-semibold text-green-900 dark:text-green-300 truncate pb-1 text-center flex flex-col gap-1" title="စာအုပ်များဖတ်ရှုရန် e-library">
                <span>စာအုပ်များဖတ်ရှုရန်</span>
                <span>e-library</span>
            </h5>
        </a>
    </div>

    <form @submit.prevent="submit(route().current())" class="flex flex-col items-center justify-center gap-3 md:w-7/12 md:mx-auto mx-5 md:p-0">
        <p class="text-lg dark:text-green-100 text-green-800 mt-4 mb-1 w-full flex flex-row gap-2" v-if="form.chatMessages.length == 0">
            <span>➢</span> ထပ်မံသိရှိလိုသောအကြောင်းအရာများကို Chatbot တွင်ဆက်လက်မေးမြန်းနိုင်ပါတယ်...
        </p>
        <div class="flex flex-row w-full gap-2 px-1 md:px-0">
            <input type="text" v-model="form.message" placeholder="Type your message here..." class="w-full bg-gray-100 dark:bg-gray-700 text-black dark:text-white rounded-full px-4 py-2 focus:outline-none focus:ring-blue-600 dark:focus:ring-blue-500" />
            <button type="submit" :disabled="form.processing" class="bg-green-500 text-white px-3 py-3 rounded-full hover:bg-green-600 focus:outline-none focus-visible:ring focus-visible:ring-green-500 dark:bg-green-600 dark:hover:bg-green-700 dark:focus-visible:ring dark:focus-visible:ring-green-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                </svg>
            </button>
        </div>
    </form>
    <footer class="py-1 text-center text-sm text-gray-600 dark:text-gray-400">
        Copyright © 2024 Department of Agriculture. All Rights Reserved.
    </footer>
</template>
