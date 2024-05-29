<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Chatbody from '@/Pages/Chatbody.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import TypeWriter from '@/Components/TypeWriter.vue';
import { nextTick, ref, watch } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import ThemeSwitcher from '@/Components/ThemeSwitcher.vue';

const trigger_effect = ref(true);

defineProps({
    history_date : {
        type: Object,
    },
})

const form = useForm({
    message: null,
    chatMessages: [],
    url: null,
})

function submit(url){
    form.url = url;
    trigger_effect.value = true;
    form.post(route('send_msg'), {
        preserveScroll: true,
        onSuccess: (res) => {
            form.reset('message', 'url');
            handleMessage(res.props.answer, res.props.message, res.props.topic_id);
        },
    })
}

function handleMessage(reply, chat, topic_id) {
    form.chatMessages.push({ userMessage: chat, serverMessage: reply, topicID: topic_id });
}

// watch(form.chatMessages, async () => {
//     await nextTick();
//     chatBody.value.scrollTop = chatBody.value.scrollHeight;
// }, { deep: true });

function switch_chat(id){
    trigger_effect.value = false;
    router.get(route('dashboard'), {
        topic_id : id
    }, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: (res) => {
            form.chatMessages = [];
            (res.props.history_chat).forEach(val => {
                form.chatMessages.push({ userMessage: val.question, serverMessage: val.answer, topicID: val.history_topic_id });
            });
        }
    });
}
</script>

<template>
    <Head title="Dashboard" />
    <!-- <template v-if="route().current('dashboard')">
        <AuthenticatedLayout
            :history_date="history_date"
            @change_chat="switch_chat"
            @clear-chat="form.chatMessages = []"
            :topic_id="form.chatMessages.length > 0 ? parseInt(form.chatMessages[0]['topicID']) : null"
            :chatMessages = "form.chatMessages"
        >
            <Chatbody
                :form = form
                @submit_chat = "submit"
                :trigger_effect = trigger_effect
            />
        </AuthenticatedLayout>
    </template> -->
    <template>
        <div class="h-screen bg-gray-100 dark:bg-gray-900 flex flex-col">
            <header class="bg-white dark:bg-gray-800">
                <div class="max-w-full flex justify-between items-center py-2 shadow-md shadow-green-300 dark:shadow-green-500">
                    <Link href="/">
                        <ApplicationLogo class="w-25 h-12 dark:fill-green-600 fill-green-500 text-gray-500 hover:text-green-600 animate-disco-light ml-10" />
                    </Link>
                    <div class="flex flex-row items-center justify-center gap-3 mr-10">
                        <!-- <Link
                            :href="'/'"
                            class="text-sm rounded-full p-2 text-white font-arial dark:text-white bg-orange-500 dark:bg-orange-600 border border-transparent hover:border-orange-300 dark:hover:border-orange-700 transition duration-200 hover:text-white dark:hover:text-white focus:outline-none"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                            </svg>
                        </Link> -->
                        <ThemeSwitcher />
                    </div>
                </div>
            </header>
            <Chatbody
                :form = form
                @submit_chat = "submit"
                :trigger_effect = trigger_effect
            />
        </div>
    </template>
</template>
