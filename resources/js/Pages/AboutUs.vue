<template>
    <public-layout title="من نحن">
        <div class="w-full">

            <div class="bg-white my-32">
                <div class="md:pt-6 md:px-6  sm:pt-6 sm:px-6">

                    <div class="flex justify-center mb-10 text-5xl font-extrabold items-center font-kufi" v-html="templates.attributes.title">
                    </div>
                    <div class="flex justify-center items-center text-lg font-semibold font-naksh" v-html="templates.attributes.description">

                    </div>
                </div>
            </div>

        </div>


    </public-layout>
</template>

<script>
import {defineComponent} from 'vue'
import AppLayout from "@/Layouts/AppLayout";
import JetLabel from "@/Jetstream/Label";
import JetButton from "@/Jetstream/Button";
import JetInput from "@/Jetstream/Input";
import JetValidationErrors from "@/Jetstream/ValidationErrors";
import CustomInput from "@/Jetstream/CustomInput";
import PublicLayout from "@/Layouts/PublicLayout";


export default defineComponent({
    components: {
        AppLayout,
        PublicLayout,
        JetLabel,
        JetButton,
        JetValidationErrors,
        JetInput,
        CustomInput
    },
    data() {
        return {}
    },
    props: {
        templates: Object,
        errors: Object
    },
    mounted() {
        console.log(this.templates);
    },
    methods: {}
})

</script>

<style scoped>

</style>
