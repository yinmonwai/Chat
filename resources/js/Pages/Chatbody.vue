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
    <div class="bg-transparent overflow-y-scroll flex-grow max-w-4xl w-full mx-auto">
        <div class="bg-transparent p-7 overflow-y-auto" id="chat_body">
            <div class="flex flex-col gap-4 justify-center" v-if="form.chatMessages.length == 0">
                <div class="dark:text-green-100 text-green-800 mt-6">
                    <h1 class="text-4xl font-extrabold leading-tight">
                        {{ 'မင်္ဂလာပါ ' + ($page.props.auth.user ? $page.props.auth.user.name : '') + '။' }}
                    </h1>
                    <p class="text-lg mt-2">
                        ငါ မင်းကို ဘယ်လိုကူညီရမလဲ...
                    </p>
                </div>
                <img src="/style_images/doa.png" class="w-36 h-36 rounded-full mt-2 mx-auto object-cover shadow-lg border-2 border-gray-300 dark:border-green-500" alt="doa">
            </div>
            <div v-for="(chat, index) in form.chatMessages" :key="index">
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
                    <div class="dark:bg-green-600 bg-green-500 text-white p-3 rounded-lg shadow-md shadow-gray-700">
                        <TypeWriter :text="chat.serverMessage" :trigger="trigger_effect" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="flex items-center justify-center gap-3 mb-8 w-7/12 mx-auto" v-if="form.chatMessages.length == 0">
        <a href="https://www.doa.gov.mm" class="flex flex-col items-center gap-5 w-1/4 p-9 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out transform hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="စပါးနှင့်အခြားနှံစားသီးနှံများ">
            <!-- <h5 class="text-sm font-semibold text-green-900 dark:text-green-300 truncate" title="စပါးနှင့်အခြားနှံစားသီးနှံများ">စပါးနှင့်အခြားနှံစားသီးနှံများ</h5> -->
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-12 dark:text-blue-500 text-blue-700">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />
            </svg>
            <!-- <img class="rounded-full w-12 h-12" src="/style_images/rice.png" alt="" title="စပါးနှင့်အခြားနှံစားသီးနှံများ"> -->
        </a>
        <a href="https://www.doa.gov.mm/fes" class="flex flex-col items-center gap-5 w-1/4 p-9 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out transform hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="ပဲမျိုးစုံ">
            <!-- <h5 class="text-sm font-semibold text-green-900 dark:text-green-300 truncate" title="ပဲမျိုးစုံ">ပဲမျိုးစုံ</h5> -->
            <img class="rounded-full w-12 h-12" src="/style_images/rice.png" alt="" title="စပါးနှင့်အခြားနှံစားသီးနှံများ">
            <!-- <img class="rounded-full w-12 h-12" src="/style_images/bean.png" alt="" title="ပဲမျိုးစုံ"> -->
        </a>
        <a href="https://www.doa.gov.mm/mis_market/index.php?route=market/weekly_crop_price_by_seller&filter_seller=4" class="flex flex-col items-center gap-5 w-1/4 p-9 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out transform hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="ဆီထွက်သီးနှံများ">
            <!-- <h5 class="text-sm font-semibold text-green-900 dark:text-green-300 truncate" title="ဆီထွက်သီးနှံများ">ဆီထွက်သီးနှံများ</h5> -->
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-12 dark:text-green-400 text-green-700">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <!-- <img class="rounded-full w-12 h-12" src="/style_images/oil.png" alt="" title="ဆီထွက်သီးနှံများ"> -->
        </a>
        <a href="https://www.doa.gov.mm/elibrary_new" class="flex flex-col items-center gap-5 w-1/4 p-9 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out transform hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="ဥယျာဉ်ခြံသီးနှံများ">
            <!-- <h5 class="text-sm font-semibold text-green-900 dark:text-green-300 truncate" title="ဥယျာဉ်ခြံသီးနှံများ">ဥယျာဉ်ခြံသီးနှံများ</h5> -->
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-12 dark:text-red-500 text-red-700">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
            </svg>

            <!-- <img class="rounded-full w-12 h-12" src="/style_images/garden.png" alt="" title="ဥယျာဉ်ခြံသီးနှံများ"> -->
        </a>
        <!-- <a href="https://www.doa.gov.mm/fes/index.php?route=cms/category&path=13_20" class="flex flex-col items-center gap-5 w-1/5 p-5 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out transform hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="စက်မှုကုန်ကြမ်းသီးနှံများ">
            <h5 class="text-sm font-semibold text-green-900 dark:text-green-300 truncate" title="စက်မှုကုန်ကြမ်းသီးနှံများ">စက်မှုကုန်ကြမ်းသီးနှံများ</h5>
            <img class="rounded-full w-12 h-12" src="/style_images/raw.png" alt="" title="စက်မှုကုန်ကြမ်းသီးနှံများ">
        </a> -->
    </div>
    <form @submit.prevent="submit(route().current())" class="flex items-center justify-center gap-2 w-7/12 mx-auto">
        <input type="text" v-model="form.message" placeholder="Type your message here..." class="w-full bg-gray-100 dark:bg-gray-700 text-black dark:text-white rounded-full px-4 py-2 focus:outline-none focus:ring-blue-600 dark:focus:ring-blue-500" />
        <button type="submit" :disabled="form.processing" class="bg-green-500 text-white px-3 py-3 rounded-full hover:bg-green-600 focus:outline-none focus-visible:ring focus-visible:ring-green-500 dark:bg-green-600 dark:hover:bg-green-700 dark:focus-visible:ring dark:focus-visible:ring-green-700">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
            </svg>
        </button>
    </form>
    <footer class="py-3 text-center text-sm text-gray-600 dark:text-gray-400">
        © 2024 Thu Ta. All rights reserved.
    </footer>
</template>
