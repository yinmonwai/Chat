<script setup>
import { ref, onMounted, watch } from 'vue';

const props = defineProps({
    trigger: {
        type: Boolean,
        default: true,
    },
    text: {
        type: String,
        required: true
    },
    speed: {
        type: Number,
        default: 1
    },
    stop: {
        type: Boolean,
        default: false
    },
    options: {
        type: Array,
        default: [],
    }
});
const displayedText = ref('');
const displayedOptions = ref([]);
const emit = defineEmits(['done', 'undone', 'scroll_ini', 'enable_input', 'disable_input', 'option_send']);
let interval = null;
let optionInterval = null;

function typeWriterEffect() {
    let index = 0;
    emit('undone');
    interval = setInterval(() => {
        if (index < props.text.length) {
            const currentChar = props.text.charAt(index);

            if (currentChar === '<') {
                const nextChar = props.text.substring(index, props.text.indexOf('>', index) + 1);
                if (nextChar.startsWith('<img') || nextChar.startsWith('<a')) {
                    displayedText.value += nextChar;
                    index += nextChar.length;
                    return;
                }
            }
            displayedText.value += currentChar;
            index++;
            emit('scroll_ini');
            emit('disable_input');
        } else {
            clearInterval(interval);
            if (props.options.length == 0) {
                emit('done');
                emit('enable_input');
                return;
            }

            typeWriterEffectForOptions();
        }
    }, props.speed);
}

function typeWriterEffectForOptions() {
    let optionIndex = 0;
    displayedOptions.value = props.options.map(() => '');

    optionInterval = setInterval(() => {
        let allDone = true;
        props.options.forEach((option, i) => {
            if (optionIndex < option.name.length) {
                displayedOptions.value[i] += option.name.charAt(optionIndex);
                allDone = false;
                emit('scroll_ini');
                emit('disable_input');
            }
        });

        if (allDone) {
            clearInterval(optionInterval);
            emit('done');
            emit('enable_input');
        }

        optionIndex++;
    }, props.speed);
}

onMounted(() => {
    if (props.trigger) {
        typeWriterEffect();
        emit('undone');
    } else {
        displayedText.value = props.text;
        displayedOptions.value = props.options.map(option => option.name);
        emit('done');
    }
});

watch(() => props.stop, (v) => {
    if (v == true) {
        clearInterval(interval);
        clearInterval(optionInterval);
        emit('done');
    }
});
</script>

<style>
    #chatbody_container ul {
        list-style-type: disc;
    }
    #chatbody_container ol {
        list-style-type: decimal;
    }
</style>

<template>
    <div class="text-sm font-arial font-semibold text-white px-3 space-y-2 tracking-normal leading-loose" v-html="displayedText" id="chatbody_container">
    </div>
    <div v-if="displayedOptions.length != 0">
        <p class="text-sm font-arial font-semibold text-white px-3 space-y-2 tracking-normal leading-loose underline">ရွေးချယ်ပါ။</p>
        <ul>
            <li v-for="(option, index) in displayedOptions" :key="index">
                <a href="#" @click="$emit('option_send', props.options[index].id)" class="text-sm font-arial font-semibold text-yellow-200 px-3 space-y-2 tracking-normal leading-loose hover:underline">{{ option }}</a>
            </li>
        </ul>
    </div>
</template>
