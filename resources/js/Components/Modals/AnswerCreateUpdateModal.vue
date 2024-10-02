<script setup>
    import InputError from '@/Components/InputError.vue';
    import InputLabel from '@/Components/InputLabel.vue';
    import TextInput from '@/Components/TextInput.vue';
    import ValidateTransition from '@/Transitions/ValidateTransition.vue';
    import { useForm } from '@inertiajs/vue3';
    import SelectInput from '../SelectInput.vue';
    import { onBeforeUnmount, onMounted, ref } from 'vue';

    const props = defineProps({
        state: String,
        answer: Object,
        parent_categories: Object,
        child_categories: Object,
        sub_categories: Object,
    })


    const emit = defineEmits(['modal_close']);

    const form = useForm({
        name: props.answer ? (props.answer.name ? props.answer.name : '') : '',
        keyword: props.answer ? (props.answer.keyword ? props.answer.keyword : '') : '',
        parent_category_id: props.answer ? (props.answer.parent_category_id ? props.answer.parent_category_id : '') : '',
        child_category_id: props.answer ? (props.answer.child_category_id ? props.answer.child_category_id : '') : '',
        sub_category_id: props.answer ? (props.answer.sub_category_id ? props.answer.sub_category_id : '') : '',
    })

    function submit(state, id){
        state == 'create' ? form.post(route('answer.store'), {
            onSuccess: () => {
                emit('modal_close');
            }
        }) : form.patch(route('answer.update', id), {
            onSuccess: () => {
                emit('modal_close');
            }
        });
    }
    const content = ref('');
    function addDarkModeStyles() {
        const style = document.createElement('style');
        style.id = 'tinymce-dark-mode';
        style.innerHTML = `
            .tox-editor-header {
                background-color: #323b4b !important;
                color: #ffffff !important;
            }

            .tox .tox-tinymce {
                background-color: #111827 !important;
            }

            .tox .tox-toolbar, .tox .tox-menubar {
                background-color: #323b4b !important;
                color: #ffffff !important;
            }
            .tox-mbtn{
                background-color: #323b4b !important;
                color: #ffffff !important;
            }
            .tox .tox-statusbar {
                background-color: #323b4b !important;
                color: #ffffff !important;
            }
        `;
        document.head.appendChild(style);
    }

    const initializeTinyMCE = () => {
        const darkMode = localStorage.getItem("dark_mode");
        const darkModeStyle = `
                    .mce-content-body {
                        background-color: #111827 !important;
                        color: #ffffff !important;
                    }
                `;

        if (darkMode == "true") {
            addDarkModeStyles();
        }
        tinymce.init({
            selector: "#tinymce",
            skin: false,
            content_css: false,
            branding: false,
            content_style: darkMode == "true" ? darkModeStyle : "",
            plugins: "lists", // Include image plugin
            toolbar: "undo redo | formatselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | table | image", // Add image button to toolbar
            setup: (editor) => {
                editor.on("change", () => {
                    form.name = editor.getContent();
                });

                // Add image handler
                editor.ui.registry.addButton("image", {
                    icon: "image",
                    tooltip: "Insert image",
                    onAction: () => {
                    openImageUploader(editor);
                    },
                });
            },
        });
    };

    function openImageUploader(editor) {
        var input = document.createElement("input");
        input.setAttribute("type", "file");
        input.setAttribute("accept", "image/*");

        input.onchange = function () {
            var file = this.files[0];
            if (file) {
                var reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = function (e) {
                    var base64Url = e.target.result;
                    editor.insertContent('<img src="' + base64Url + '">');
                };
            }
        };
        input.click();
    }

    onMounted(() => {
        initializeTinyMCE();
        const style = document.createElement("style");
        style.innerHTML = `
                    .tox-statusbar__path {
                        display: none !important;
                    }
                    .tox-promotion {
                        display: none !important;
                    }`;
        document.head.appendChild(style);
    });

    onBeforeUnmount(() => {
        if (tinymce.get("tinymce")) {
            tinymce.get("tinymce").remove();
        }
    });
</script>
<template>
    <div
        id="answer_modal"
        tabindex="-1"
        aria-hidden="true"
        class="flex bg-black bg-opacity-50 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full inset-0 h-full"
    >
        <div class="relative p-4 w-full max-h-full">
            <div class="relative mx-auto bg-white rounded-lg shadow dark:bg-gray-800 w-7/12">
                <div class="flex items-center justify-between p-4 md:p-4 border-b rounded-t dark:border-gray-900 bg-green-700 dark:bg-green-600">
                    <h3 class="text-lg font-semibold text-white dark:text-gray-200">
                        {{ state == "create" ? "Create New" : "Edit" }} Answer
                    </h3>
                    <button
                        type="button"
                        @click="$emit('modal_close')"
                        class="text-gray-200 bg-transsub hover:bg-green-600 hover:text-gray-100 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-green-700 dark:hover:text-gray-100"
                        data-modal-toggle="crud-modal"
                    >
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path
                                stroke="currentColor"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"
                            />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form class="p-4 md:p-5" @submit.prevent="submit(state, answer ? answer.id : null)">
                    <div class="mb-4">
                        <div class="flex justify-around w-full">
                            <div class="w-4/12">
                                <div class="flex items-center gap-1 my-2">
                                    <InputLabel for="parent_category" value="First Keyword" />
                                    <ValidateTransition>
                                        <InputError :message="form.errors.parent_category_id" />
                                    </ValidateTransition>
                                </div>

                                <SelectInput
                                    id="parent_catgory_id"
                                    :value="parent_categories"
                                    nameProp="name"
                                    v-model="form.parent_category_id"
                                    title="Select an option..."
                                />
                                <div class="flex items-center gap-1 my-2">
                                    <InputLabel for="child_category" value="Second Keyword" />
                                    <ValidateTransition>
                                        <InputError :message="form.errors.child_category_id" />
                                    </ValidateTransition>
                                </div>
                                <SelectInput
                                    id="child_catgory_id"
                                    :value="child_categories"
                                    nameProp="name"
                                    v-model="form.child_category_id"
                                    title="Select an option..."
                                />
                                <div class="flex items-center gap-1 my-2">
                                    <InputLabel for="sub_category" value="Third Keyword" />
                                    <ValidateTransition>
                                        <InputError :message="form.errors.sub_category_id" />
                                    </ValidateTransition>
                                </div>
                                <SelectInput
                                    id="sub_catgory_id"
                                    :value="sub_categories"
                                    nameProp="name"
                                    v-model="form.sub_category_id"
                                    title="Select an option..."
                                />
                            </div>

                            <div class="w-1/2">
                                <div class="flex items-center gap-1">
                                    <InputLabel for="Title" value="Title" />
                                    <ValidateTransition>
                                        <InputError :message="form.errors.keyword" />
                                    </ValidateTransition>
                                </div>
                                <TextInput
                                    type="text"
                                    id="keyword"
                                    v-model="form.keyword"
                                    class="mt-1 block w-full"
                                    placeholder="Type keyword"
                                    @input="form.clearErrors('keyword')"
                                    required
                                />
                                <div class="flex items-center gap-1 my-2">
                                    <InputLabel for="name" value="Name" />
                                    <ValidateTransition>
                                        <InputError :message="form.errors.name" />
                                    </ValidateTransition>
                                </div>
                                <textarea
                                    v-model="form.name"
                                    id="tinymce"
                                    cols="30"
                                    rows="10"
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                >
                                </textarea>
                            </div>
                        </div>
                    </div>
                    <button
                        :disabled="form.processing"
                        type="submit"
                        class="text-white inline-flex items-center bg-blue-500 hover:bg-blue-600 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                    >
                        <svg class="me-1 -ms-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ state == "create" ? "Add" : "Update" }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>
