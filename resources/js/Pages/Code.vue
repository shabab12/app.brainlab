<template>
    <app-layout :title="__('codes')">
        <div class="w-full">
            <div class="bg-white mt-60">
                <div class="md:pt-6 md:px-6  sm:pt-6 sm:px-6">
                    <div class="flex justify-center items-center">
                        <form @submit.prevent="submit" class=" md:w-full md:mx-96 ">
                            <div class="my-6">
                                <custom-input id="code" type="text"
                                              class="form-control font-kufi form-input form-input-bordered w-full py-6"
                                              v-model="form.code"/>
                            </div>
                            <div class="flex items-center justify-end mt-4">
                                <jet-button class="mt-5 px-3 py-4 font-kufi" @click="submit" :class="{ 'opacity-25': form.processing }"
                                            :disabled="form.processing">{{ __('submit') }}
                                </jet-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>


    </app-layout>
</template>

<script>
import {defineComponent} from 'vue'
import AppLayout from "@/Layouts/AppLayout";
import JetLabel from "@/Jetstream/Label";
import JetButton from "@/Jetstream/Button";
import JetInput from "@/Jetstream/Input";
import JetValidationErrors from "@/Jetstream/ValidationErrors";
import CustomInput from "@/Jetstream/CustomInput";


export default defineComponent({
    components: {
        AppLayout,
        JetLabel,
        JetButton,
        JetValidationErrors,
        JetInput,
        CustomInput
    },
    data() {
        return {
            form: this.$inertia.form({
                code: ''
            })
        }
    },
    props: {
        errors: Object
    },
    methods: {
        submit() {
            this.form.post(this.route('codes.store'));
        },
    }
})

</script>

<style scoped>

</style>
