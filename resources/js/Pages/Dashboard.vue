<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import Chatbody from "@/Pages/Chatbody.vue";
import { Head, Link, router, useForm } from "@inertiajs/vue3";
import TypeWriter from "@/Components/TypeWriter.vue";
import { nextTick, ref, watch } from "vue";
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import ThemeSwitcher from "@/Components/ThemeSwitcher.vue";
import { onMounted } from 'vue';


const trigger_effect = ref(true);

const props = defineProps({
  dash_cards: {
    type: Object,
  },
  history_date: {
    type: Object,
  },
  canLogin: {
    type: Boolean,
  },
  canRegister: {
    type: Boolean,
  },
   history_chat: {
    type: Array,
    default: null, // Allows null as a valid value
  },


});

const form = useForm({
  option: null,
  message: null,
  chatMessages: [],
  url: null,
});

function submit(url) {
  form.url = url;
  trigger_effect.value = true;
  form.post(route("send_msg"), {
    preserveScroll: true,
    onSuccess: (res) => {
      form.reset("message", "url", "option");
      handleMessage(res.props.answer, res.props.message, res.props.topic_id);
    },
  });
}

function handleMessage(reply, chat, topic_id) {
  form.chatMessages.push({
    userMessage: chat,
    serverMessage: reply.name ?? reply,
    topicID: topic_id,
    messageOptions: reply.options,
  });
}

function switch_chat(id) {
  trigger_effect.value = false;
  router.get(
    route("dashboard"),
    {
      topic_id: id,
    },
    {
      preserveScroll: true,
      preserveState: true,
      onSuccess: (res) => {
        form.chatMessages = [];
        res.props.history_chat.forEach((val) => {
          form.chatMessages.push({
            userMessage: val.question,
            serverMessage: val.answer,
            topicID: val.history_topic_id,
            messageOptions: val.answer.options,
          });
        });
        console.log(form.chatMessages);
      },
    }
  );
}

onMounted(() => {
    if(props.history_chat){
 form.chatMessages = [];
        props.history_chat.forEach((val) => {
          form.chatMessages.push({
            userMessage: val.question,
            serverMessage: val.answer,
            topicID: val.history_topic_id,
            messageOptions: val.answer.options,
          });
        });
    }

});




</script>

<template>
  <Head title="Dashboard" />
  <template v-if="route().current('dashboard')">
    <AuthenticatedLayout
      :history_date="history_date"
      @change_chat="switch_chat"
      @clear-chat="form.chatMessages = []"
      :topic_id="
        form.chatMessages.length > 0
          ? parseInt(form.chatMessages[0]['topicID'])
          : null
      "
      :chatMessages="form.chatMessages"
    >
      <Chatbody
        :form="form"
        @submit_chat="submit"
        :trigger_effect="trigger_effect"
        :dash_cards="dash_cards"
      />
    </AuthenticatedLayout>
  </template>
  <template v-else>
    <div class="flex flex-col h-screen bg-gray-100 dark:bg-gray-900">
      <header class="bg-white dark:bg-gray-800">
        <div
          class="flex items-center justify-between max-w-full py-2 shadow-md shadow-green-300 dark:shadow-green-500"
        >
          <Link href="/">
            <ApplicationLogo
              class="ml-5 text-gray-500 w-36 h-14 dark:fill-green-600 fill-green-500 hover:text-green-600 animate-disco-light"
            />
          </Link>
          <div class="flex flex-row items-center justify-center gap-3 mr-10">
            <template v-if="canLogin">
              <Link
                v-if="
                  $page.props.auth.user &&
                  $page.props.auth.user.is_admin == false
                "
                :href="route('dashboard')"
                class="rounded-md px-4 py-2 text-white dark:text-white bg-green-500 dark:bg-green-600 border border-transparent hover:border-gray-300 dark:hover:border-gray-700 transition duration-200 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none focus-visible:ring-[#FF2D20] dark:focus-visible:ring-[#FF2D20]"
              >
                Dashboard
              </Link>
              <template v-else>
                <Link
                  :href="route('login')"
                  class="flex items-center justify-center px-4 py-2 text-white transition duration-200 bg-green-500 border border-transparent rounded-md font-arial dark:text-white dark:bg-green-600 hover:border-green-300 dark:hover:border-green-700 hover:text-white dark:hover:text-white focus:outline-none"
                >
                  <!-- Text for larger screens -->
                  <span class="hidden sm:block">Login</span>

                  <!-- Icon for mobile screens -->
                  <span class="block sm:hidden">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke-width="1.5"
                      stroke="currentColor"
                      class="size-5"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15M12 9l3 3m0 0-3 3m3-3H2.25"
                      />
                    </svg>
                  </span>
                </Link>

                <Link
                  v-if="canRegister"
                  :href="route('register')"
                  class="px-4 py-2 text-white transition duration-200 bg-green-500 border border-transparent rounded-md font-arial dark:text-white dark:bg-green-600 hover:border-green-300 dark:hover:border-green-700 hover:text-white dark:hover:text-white focus:outline-none"
                >
                  <!-- Text for larger screens -->
                  <span class="hidden sm:block">Register</span>

                  <!-- Icon for mobile screens -->
                  <span class="block sm:hidden">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke-width="1.5"
                      stroke="currentColor"
                      class="size-5"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z"
                      />
                    </svg>
                  </span>
                </Link>
              </template>
            </template>
            <ThemeSwitcher />
          </div>
        </div>
      </header>
      <Chatbody
        :form="form"
        @submit_chat="submit"
        :trigger_effect="trigger_effect"
        :dash_cards="dash_cards"
      />
    </div>
  </template>
</template>
