<template>
    <app-layout title="إتصل بنا">

        <div class="bg-white mx-4 mt-4">
            <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
                <div class="relative bg-white shadow-xl">
                    <h2 class="sr-only">{{ __('contact_us') }}</h2>

                    <div class="grid grid-cols-1 lg:grid-cols-3">
                        <!-- Contact information -->
                        <div class="relative overflow-hidden py-10 px-6 bg-cyan-700 sm:px-10 xl:p-12">
                            <div class="absolute inset-0 pointer-events-none sm:hidden" aria-hidden="true">
                                <svg class="absolute inset-0 w-full h-full" width="343" height="388"
                                     viewBox="0 0 343 388" fill="none" preserveAspectRatio="xMidYMid slice"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M-99 461.107L608.107-246l707.103 707.107-707.103 707.103L-99 461.107z"
                                          fill="url(#linear1)" fill-opacity=".1"/>
                                    <defs>
                                        <linearGradient id="linear1" x1="254.553" y1="107.554" x2="961.66" y2="814.66"
                                                        gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#fff"></stop>
                                            <stop offset="1" stop-color="#fff" stop-opacity="0"></stop>
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </div>
                            <div
                                class="hidden absolute top-0 right-0 bottom-0 w-1/2 pointer-events-none sm:block lg:hidden"
                                aria-hidden="true">
                                <svg class="absolute inset-0 w-full h-full" width="359" height="339"
                                     viewBox="0 0 359 339" fill="none" preserveAspectRatio="xMidYMid slice"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M-161 382.107L546.107-325l707.103 707.107-707.103 707.103L-161 382.107z"
                                          fill="url(#linear2)" fill-opacity=".1"/>
                                    <defs>
                                        <linearGradient id="linear2" x1="192.553" y1="28.553" x2="899.66" y2="735.66"
                                                        gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#fff"></stop>
                                            <stop offset="1" stop-color="#fff" stop-opacity="0"></stop>
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </div>
                            <div class="hidden absolute top-0 right-0 bottom-0 w-1/2 pointer-events-none lg:block"
                                 aria-hidden="true">
                                <svg class="absolute inset-0 w-full h-full" width="160" height="678"
                                     viewBox="0 0 160 678" fill="none" preserveAspectRatio="xMidYMid slice"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M-161 679.107L546.107-28l707.103 707.107-707.103 707.103L-161 679.107z"
                                          fill="url(#linear3)" fill-opacity=".1"/>
                                    <defs>
                                        <linearGradient id="linear3" x1="192.553" y1="325.553" x2="899.66" y2="1032.66"
                                                        gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#fff"></stop>
                                            <stop offset="1" stop-color="#fff" stop-opacity="0"></stop>
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-white">{{ __('contact') }}</h3>
                            <p class="mt-6 text-base text-cyan-50 max-w-3xl">{{ __('contact_text') }}</p>
                        </div>

                        <!-- Contact form -->
                        <div class="py-10 px-6 sm:px-10 lg:col-span-2 xl:p-12">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('send_us_a_message') }}</h3>
                            <jet-validation-errors class="mb-4"/>
                            <form @submit.prevent="submit"
                                  class="mt-6 grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-8">
                                <div>
                                    <jet-label for="first-name" :value="__('first_name')" class="block font-bold mb-2"/>
                                    <div class="mt-1">
                                        <jet-input id="first-name" type="text"
                                                   class="form-control form-input form-input-bordered w-full"
                                                   v-model="form.first_name"  autofocus
                                                   autocomplete="first-name"/>
                                    </div>
                                </div>
                                <div>
                                    <jet-label for="last-name" :value="__('last_name')" class="block font-bold mb-2"/>
                                    <div class="mt-1">
                                        <jet-input id="last-name" type="text"
                                                   class="form-control form-input form-input-bordered w-full"
                                                   v-model="form.last_name" />
                                    </div>
                                </div>
                                <div>
                                    <jet-label for="email" :value="__('email')" class="block font-bold mb-2"/>
                                    <div class="mt-1">
                                        <jet-input id="email" type="email"
                                                   class="form-control form-input form-input-bordered w-full"
                                                   v-model="form.email"/>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between">
                                        <label for="phone"
                                               class="block text-sm font-medium text-gray-900">{{ __('phone') }}</label>
                                        <span id="phone-optional" class="text-sm text-gray-500">{{
                                                __('optional')
                                            }}</span>
                                    </div>
                                    <div class="mt-1">
                                        <jet-input id="phone" type="number"
                                                   class="form-control form-input form-input-bordered w-full"
                                                   v-model="form.phone" />
                                    </div>
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="phone" class="block text-sm font-medium text-gray-900">{{__('message')}}</label>
                                    <div class="mt-1">
                                        <textarea id="message" name="message" rows="4"
                                                  class="py-3 px-4 block w-full shadow-sm text-gray-900 focus:ring-cyan-500 focus:border-cyan-500 border border-gray-300 rounded-md"
                                                  aria-describedby="message-max" v-model="form.message"></textarea>
                                    </div>
                                </div>
                                <div class="sm:col-span-2 sm:flex sm:justify-end">
                                    <jet-button class=" btn btn-default btn-primary bg-cyan-400 hover:bg-cyan-500" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                        {{ __('send') }}
                                    </jet-button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </app-layout>

</template>

<script>
import {defineComponent} from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue';
import JetButton from "@/Jetstream/Button";
import JetInput from "@/Jetstream/Input";
import JetLabel from "@/Jetstream/Label";
import JetValidationErrors from "@/Jetstream/ValidationErrors";
import {Link} from "@inertiajs/inertia-vue3";

export default defineComponent({
    components: {
        AppLayout,
        JetButton,
        JetInput,
        JetLabel,
        JetValidationErrors,
        Link,
    },
    data() {
        return {
            form: this.$inertia.form({
                first_name: '',
                last_name: '',
                email: '',
                phone: '',
                message: '',
            })
        };
    },
    methods:{
        submit(){
            this.form.post(this.route('contact-us.store'));
        }
    }
});
</script>

<style scoped>

</style>
