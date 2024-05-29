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
        <a href="https://www.doa.gov.mm/fes/index.php?route=cms/category&path=13_16" class="flex flex-col items-center gap-5 w-1/5 p-5 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out transform hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="စပါးနှင့်အခြားနှံစားသီးနှံများ">
            <h5 class="text-sm font-semibold text-green-900 dark:text-green-300 truncate" title="စပါးနှင့်အခြားနှံစားသီးနှံများ">စပါးနှင့်အခြားနှံစားသီးနှံများ</h5>
            <img class="rounded-full w-12 h-12" src="/style_images/rice.png" alt="" title="စပါးနှင့်အခြားနှံစားသီးနှံများ">
        </a>
        <a href="https://www.doa.gov.mm/fes/index.php?route=cms/category&path=13_17" class="flex flex-col items-center gap-5 w-1/5 p-5 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out transform hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="ပဲမျိုးစုံ">
            <h5 class="text-sm font-semibold text-green-900 dark:text-green-300 truncate" title="ပဲမျိုးစုံ">ပဲမျိုးစုံ</h5>
            <img class="rounded-full w-12 h-12" src="/style_images/bean.png" alt="" title="ပဲမျိုးစုံ">
        </a>
        <a href="https://www.doa.gov.mm/fes/index.php?route=cms/category&path=13_18" class="flex flex-col items-center gap-5 w-1/5 p-5 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out transform hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="ဆီထွက်သီးနှံများ">
            <h5 class="text-sm font-semibold text-green-900 dark:text-green-300 truncate" title="ဆီထွက်သီးနှံများ">ဆီထွက်သီးနှံများ</h5>
            <img class="rounded-full w-12 h-12" src="/style_images/oil.png" alt="" title="ဆီထွက်သီးနှံများ">
        </a>
        <a href="https://www.doa.gov.mm/fes/index.php?route=cms/category&path=13_19" class="flex flex-col items-center gap-5 w-1/5 p-5 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out transform hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="ဥယျာဉ်ခြံသီးနှံများ">
            <h5 class="text-sm font-semibold text-green-900 dark:text-green-300 truncate" title="ဥယျာဉ်ခြံသီးနှံများ">ဥယျာဉ်ခြံသီးနှံများ</h5>
            <img class="rounded-full w-12 h-12" src="/style_images/garden.png" alt="" title="ဥယျာဉ်ခြံသီးနှံများ">
        </a>
        <a href="https://www.doa.gov.mm/fes/index.php?route=cms/category&path=13_20" class="flex flex-col items-center gap-5 w-1/5 p-5 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out transform hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700" target="_blank" title="စက်မှုကုန်ကြမ်းသီးနှံများ">
            <h5 class="text-sm font-semibold text-green-900 dark:text-green-300 truncate" title="စက်မှုကုန်ကြမ်းသီးနှံများ">စက်မှုကုန်ကြမ်းသီးနှံများ</h5>
            <img class="rounded-full w-12 h-12" src="/style_images/raw.png" alt="" title="စက်မှုကုန်ကြမ်းသီးနှံများ">
        </a>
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
