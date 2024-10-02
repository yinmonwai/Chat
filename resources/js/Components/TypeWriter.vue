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
    }
});
const displayedText = ref('');
const emit = defineEmits(['done', 'undone', 'scroll_ini']);
let interval = null;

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
            emit('done');
            emit('enable_input');
        }
    }, props.speed);

};

onMounted(() => {
    if (props.trigger) {
        typeWriterEffect();
        emit('undone')
    } else {
        displayedText.value = props.text;
        emit('done');
    }
});

watch(() => props.stop, (v) => {
    console.log(props.stop, 'this');
    if (v == true) {
        clearInterval(interval);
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
</template>
