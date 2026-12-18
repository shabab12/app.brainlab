<template>
    <app-layout title="التقارير">

        <div class="my-32" v-if="quizReports[0]">
            <div class="bg-white overflow-hidden py-2 px-4">
                <div class="flex items-center mr-32 mb-5">
                    <jet-label class="text-[#FB6B10] text-3xl font-kufi"> إسم صاحب الحساب :</jet-label>
                    <div class="font-naksh text-3xl mx-4">{{ user.name }}</div>
                </div>
                <div class="flex items-center mr-32 mb-5">
                    <jet-label class="text-[#FB6B10] text-3xl font-kufi"> إسم المستشار :</jet-label>
                    <div class="font-naksh text-3xl mx-4">{{ user.counselor ? user.counselor.name : '-'}}</div>
                </div>
                <div class="flex items-center mr-32 mb-5">
                    <jet-label class="text-[#FB6B10] text-3xl font-kufi"> تاريخ التسجيل :</jet-label>
                    <div class="font-naksh text-3xl mx-4">{{ moment(user.created_at) }}</div>
                </div>
                <div class="grid md:grid-cols-2 grid-cols-1 md:gap-x-8">
                    <div v-for="quizReport in quizReports" class="flex justify-center">
                        <div v-if="quizReport.view_results" class="bg-[#E4E2D4] shadow-xl w-96 my-16">
                            <img class="mb-5 w-full h-60 p-6" :src="quizReport?.quiz?.show_result_icon ? '../storage/' + quizReport?.quiz?.show_result_icon
                            : 'https://thumbs.dreamstime.com/z/no-thumbnail-image-placeholder-forums-blogs-websites-148010362.jpg'" alt="">
                            <div class="mx-2 text-3xl font-kufi mb-1 text-center px-6 leading-loose"><a
                                href="#">نتيجة {{ quizReport?.quiz?.name }}</a></div>
                            <div class="mx-12">
                                <div class="flex justify-center">
                                    <div class="flex justify-center">
                                        <div class="py-2 px-2">
                                            <button class="bg-[#B2384F] hover:bg-[#C67E86] font-kufi shadow-gray-400 shadow-inner text-white text-lg font-bold py-2 px-4 rounded-2xl">
                                                <a :href="route('quiz.reports.show' , quizReport.id)">
                                                    <div class="font-kufi">{{ __('review_report') }}</div>
                                                </a>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div v-else class="bg-white flex justify-center mt-80 mb-[480px]">
            <div class="text-dark text-5xl font-kufi">
                لا يوجد تقارير متاحة حالياً
            </div>
        </div>
    </app-layout>
</template>
z
<script>
import {defineComponent} from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue';
import {Link} from "@inertiajs/inertia-vue3";
import JetLabel from "@/Jetstream/Label";
import moment from 'moment'

export default defineComponent({
    components: {
        AppLayout,
        Link,
        JetLabel
    },
    props: {
        user: Object,
        quizReports: Object
    },
    methods: {
        moment(date) {
            return moment(date).format("DD/MM/YYYY");
        },
    },
    mounted() {
        console.log(this.user);
    }
})
</script>
