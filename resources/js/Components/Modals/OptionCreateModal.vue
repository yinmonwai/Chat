<script setup>
    import { useForm } from "@inertiajs/vue3";
    import { defineProps, ref, onMounted, onBeforeUnmount, reactive, computed } from "vue";
    import InputError from "@/Components/InputError.vue";
    import ValidateTransition from "@/Transitions/ValidateTransition.vue";
    import InputLabel from "@/Components/InputLabel.vue";
    import TextInput from "@/Components/TextInput.vue";
import SelectInput from '@/Components/SelectInput.vue'

    const props = defineProps({
        notPaginateAnswers: Array,
        option: { type: Object, required: true },
        answerId: { type: Number, required: true },
        state: String,
    });
const selectedAnswerID = ref(null);


    const emit = defineEmits(["modal_close"]);
    const form = useForm({
        name: props.option ? props.option.name || "" : "",
      
        answer_id: props.answerId, 
        linkedAnswer_id : selectedAnswerID.value
    });




    const searchKeyword = ref('');

    const notPaginateAnswers = ref(props.notPaginateAnswers);


    function addDarkModeStyles() {
        const style = document.createElement("style");
        style.id = "tinymce-dark-mode";
        style.innerHTML = `
            .tox-editor-header { background-color: #323b4b !important; color: #ffffff !important; }
            .tox .tox-tinymce { background-color: #111827 !important; }
            .tox .tox-toolbar, .tox .tox-menubar { background-color: #323b4b !important; color: #ffffff !important; }
            .tox-mbtn { background-color: #323b4b !important; color: #ffffff !important; }
            .tox .tox-statusbar { background-color: #323b4b !important; color: #ffffff !important; }
        `;
        document.head.appendChild(style);
    }

    const initializeTinyMCE = () => {
        const darkMode = localStorage.getItem("dark_mode");
        const darkModeStyle = `
            .mce-content-body { background-color: #111827 !important; color: #ffffff !important; }
        `;

        darkMode === "true" && addDarkModeStyles();

        // tinymce.init({
        //     selector: "#tinymce",
        //     skin: false,
        //     content_css: false,
        //     branding: false,
        //     content_style: darkMode === "true" ? darkModeStyle : "",
        //     plugins: "lists", // Include image plugin
        //     toolbar: "undo redo | formatselect | bold italic | bullist numlist | image",
        //     setup: (editor) => {
        //     editor.on("change", () => {
        //         form.option_answer = editor.getContent();
        //     });

        //     editor.ui.registry.addButton("image", {
        //         icon: "image",
        //         tooltip: "Insert image",
        //         onAction: () => openImageUploader(editor),
        //     });
        //     },
        // });
    };

    function openImageUploader(editor) {
        const input = document.createElement("input");
        input.setAttribute("type", "file");
        input.setAttribute("accept", "image/*");

        input.onchange = function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = function (e) {
                    editor.insertContent(`<img src="${e.target.result}">`);
                };
            }
        };
        input.click();
    }

    onMounted(() => {
        initializeTinyMCE();
        const style = document.createElement("style");
        style.innerHTML = `
            .tox-statusbar__path { display: none !important; }
            .tox-promotion { display: none !important; }
        `;
        document.head.appendChild(style);
    });

    onBeforeUnmount(() => {
        const editor = tinymce.get("tinymce");
        editor && editor.remove();
    });

function  findMySelf(){
   let me = props.notPaginateAnswers.filter((v) => {
        return v.id == props.answerId;
    });

     return me[0]['options'] ;
}
;

    console.log(findMySelf());

const searchKeywordFun = computed(() => {
    let getOptionsModels = findMySelf();
        let pluck  =getOptionsModels.map(el => el.linkedAnswer_id);
        console.log(pluck);
     
     
    return props.notPaginateAnswers.filter((v) => 
        (v.keyword.toLowerCase().includes(searchKeyword.value.toLowerCase()) 
        || v.parent_category?.name.toLowerCase().includes(searchKeyword.value.toLowerCase())  
        || v.child_category?.name.toLowerCase().includes(searchKeyword.value.toLowerCase())  
        || v.sub_category?.name.toLowerCase().includes(searchKeyword.value.toLowerCase())  

        ) 
        &&
        v.id != props.answerId 

        && 
       !pluck.includes(v.id)
    );
});



    function submitNewOption() {
        form.linkedAnswer_id = selectedAnswerID.value;
        emit("modal_close");
        props.state === "create"
        ? 

        form.post(route("option.store"), {
            
            onSuccess: () => emit("modal_close"),
        })
        : form.patch(route("option.update", props.option.id), {
            onSuccess: () => emit("modal_close"),
        });
    }
    
</script>

<template>
    <Transition name="fade">
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 overflow-y-auto overflow-x-hidden">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg pb-2 pt-0 pe-0 ps-0 w-full max-w-4xl transition-all duration-300">
                <!-- create or edit new option  -->
                <div class="flex items-center justify-between md:p-4 border-b rounded-t w-scren bg-green-700 dark:bg-green-600">
                    <h3 class="text-lg font-semibold text-green text-white dark:text-gray-200">
                        {{ state == "create" ? "Create New" : "Edit" }} Answer
                    </h3>
                    <button
                        type="button"
                        @click="$emit('modal_close')"
                        class="text-gray-200 bg-transsub hover:bg-green-600 hover:text-gray-100 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-green-700 dark:hover:text-gray-100"
                        data-modal-toggle="crud-modal"
                    >
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- create or edit new option  -->
                <div class="px-5 py-5">
                    <div class="mb-4">
                        <div class="flex items-center gap-1">
                            <InputLabel for="Title" value="Option" />
                            <ValidateTransition>
                                <InputError :message="form.errors.name" />
                            </ValidateTransition>
                        </div>
                        <TextInput
                            type="text"
                            id="name"
                            v-model="form.name"
                            class="mt-1 block w-full"
                            placeholder="Type keyword"
                            @input="form.clearErrors('name')"
                            required
                        />
                    </div>

                    <div class="mb-4">
                        <div class="flex items-center gap-1">
                            <InputLabel 
                            
                             for="name" value="Search Answer Keyword" />
                         
                        </div>
                     <TextInput 
   type="text"
   id="searchKeyword"
   v-model="searchKeyword"
   class="mt-1  block  w-48"
   placeholder="Type keyword"
   @input="searchKeywordFun()"
   required
/>

<!-- <select 
   class="mt-1  block  w-48 rounded  border-collapse"
v-model="selectedAnswerID"
>
<option v-for="item in searchKeywordFun" :key="item.id"
:value="item.id"

>
   
</option>

 


</select> -->

<div class="max-w-full mt-8 max-h-72 overflow-x-auto">
    <table class="min-w-full table-auto bg-white border border-gray-300 rounded-lg">
        <thead class="bg-gray-100 sticky top-0  ">
            <tr>
                <th class="px-4 py-2 text-left font-semibold text-gray-700"></th>

                <th class="px-4 py-2 text-left font-semibold text-gray-700">Index</th>
                <th class="px-4 py-2 text-left font-semibold text-gray-700">Keyword</th>
                <th class="px-4 py-2 text-left font-semibold text-gray-700">First Keyword</th>
                <th class="px-4 py-2 text-left font-semibold text-gray-700">Second Keyword</th>
                <th class="px-4 py-2 text-left font-semibold text-gray-700">Third Keyword</th>
            </tr>
        </thead>
        
        <tbody class="divide-y  divide-gray-200 overflow-y-auto max-h-64 ">
            <tr v-for="(item, index) in searchKeywordFun" :key="item.id" class=" bg-white cursor-pointer  hover:bg-gray-50"
            @click="selectedAnswerID = item.id" 
            
            >
                <td class="px-4 py-2 text-gray-700">

        <label class="inline-flex items-center ">
  <input type="radio"   :checked='selectedAnswerID == item.id ' @input="selectedAnswerID = item.id" >

</label>

                </td>

                <td class="px-4 py-2 text-gray-700">{{ index +1}}</td>
                <td class="px-4 py-2 text-gray-700">{{ item.keyword }}</td>
                <td class="px-4 py-2 text-gray-700">{{ item.parent_category?.name ?? '-' }}</td>
                <td class="px-4 py-2 text-gray-700">{{ item.child_category?.name ?? '-' }}</td>
                <td class="px-4 py-2 text-gray-700">{{ item.sub_category?.name ?? '-' }}</td>
            </tr>
        </tbody>
    </table>
</div>






                    </div>
      
                    

                    <div class="flex justify-start gap-2">
                        <button
                            type="button"
                            class="text-white bg-blue-500 hover:bg-blue-600 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                            @click="submitNewOption"
                        >
                        {{ state === "create" ? "Add" : "Update" }}
                        </button>
                        <button
                            type="button"
                            class="text-white bg-gray-500 hover:bg-gray-600 focus:ring-4 focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-600 dark:hover:bg-gray-700 dark:focus:ring-gray-800"
                            @click="$emit('modal_close')"
                        >
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </Transition>
</template>

<style scoped>
    .fade-enter-active, .fade-leave-active {
        transition: opacity 0.3s ease;
    }

    .fade-enter-from, .fade-leave-to {
        opacity: 0;
    }
</style>
