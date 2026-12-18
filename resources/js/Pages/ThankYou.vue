<template>
    <app-layout>
        <div class="flex-shrink-0 flex justify-center">
        </div>
        <div class="py-40 bg-white my-20 mx-16 border border-rounded-md shadow-xl">
            <div class="text-center">
                <h1 class="my-2 text-4xl font-extrabold text-gray-900 tracking-tight sm:text-5xl">{{ __('thank_you') }}</h1>
                <p class="my-2 mx-2 text-xl font-semibold text-base text-gray-800" v-html="message"></p>
                <div class="my-6">
                    <Link :href="route('dashboard')">
                        <div class="flex justify-center items-center">
                            <div class="text-cyan-700 font-semibold">
                                {{ __('dashboard') }}
                            </div>
                            <div class="mx-1 text-indigo-500">
                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                    </Link>
                </div>
            </div>
        </div>
    </app-layout>
</template>

<script>
import { defineComponent } from 'vue'
import AppLayout from "@/Layouts/AppLayout";
import { Link } from '@inertiajs/inertia-vue3';


export default defineComponent({
    components:{
        AppLayout,
        Link
    },
    props:{
        message:null
    }

})

</script>

<style scoped>

</style>
