<template>
    <app-layout :title="'تقرير ' + quizReport.quiz.name">
        <div class="justify-content-center">
            <div class="bg-white sm:px-12" v-if="quizReport.symbol_report_id !== null">
                <div class="max-w-7xl mx-auto sm:py-24 sm:px-12 lg:px-8">
                    <div class="flex items-center mb-6">
                        <img class="w-10 h-10" :src="quizReport.quiz.report_icon ? quizReport.quiz.report_icon :
                        'https://thumbs.dreamstime.com/z/no-thumbnail-image-placeholder-forums-blogs-websites-148010362.jpg'"
                             alt="">
                        <h2 class="mr-4 text-3xl font-kufi"> {{ quizReport.quiz.name }}</h2>
                    </div>
                    <div class=" p-4 w-fit">
                        <div class="mt-2 flex text-[#462167] font-kufi text-lg">
                            إسم المستخدم: {{ user.name }}
                        </div>
                        <div class="mt-2 flex text-[#462167] font-kufi text-lg">
                            تاريخ اخذ المقياس : {{ moment(quizReport.created_at) }}
                        </div>
                    </div>
                    <div v-if="quizReport.quiz.type.id == 1" class="bg-[#F65A5B] my-3 text-white text-xl font-kufi p-4 rounded-t-md">
                        ما هو نمط شخصيتك
                    </div>
                    <div v-if="quizReport.quiz.type.id === 4"
                         class="bg-[#941CEB] my-3 text-white text-xl font-kufi p-4 rounded-t-md">
                        ما هو نمط سلوكك
                    </div>


                    <div class="text-[#462167] text-xl font-kufi mb-2 py-3" v-html=" quizReport.quiz.report_text ?? 'يُظهر المقياس أنك تمتلك القدرات التالية'">

                    </div>
                    <div class="flex justify-center text-5xl text-[#003399] font-kufi mb-4">
                        {{ quizReport.symbol_report.symbol_name }}
                    </div>
<!--                    <div class="bg-[#23B9E2]"></div>-->
<!--                    <div class="bg-[#4EE223]"></div>-->
<!--                    <div class="bg-[#E22350]"></div>-->
<!--                    <div class="bg-[#E223C8]"></div>-->
<!--                    <div class="bg-[#8F1C1F]"></div>-->
<!--                    <div class="bg-[#2923E2]"></div>-->
<!--                    <div class="bg-[#FF6600]"></div>-->
<!--                    <div class="bg-[#941CEB]"></div>-->
                    <div v-for="(analaytic , index) in analaytics">
                        <div class="my-4 text-xl font-naksh" v-html="analaytic.description"></div>
                        <div class="flex items-center">
                            <div class="w-full items-center bg-gray-200 rounded-full mb-1">
                                <div class="py-4 px-2" :class="'bg-['+colors[index] +']'"
                                     :style="'width: ' +(analaytic.count/30) * 100 + '%'"></div>
                            </div>
                            <div class="px-2 font-kufi">
                                {{ analaytic.count }}
                            </div>
                        </div>
                    </div>
                    <div v-for="attribute in symbolReport" class="mb-8">
                        <div v-if="quizReport.quiz.type.id === 1" class="bg-[#F65A5B] my-3 text-white font-kufi text-xl  p-4 rounded-t-md"
                             v-html="attribute.attributes.title">
                        </div>
                        <div v-if="quizReport.quiz.type.id === 4" class="bg-[#941CEB] my-3 text-white font-kufi text-xl  p-4 rounded-t-md"
                             v-html="attribute.attributes.title">
                        </div>
                        <div v-for="subtitle in attribute.attributes.subtitles">
                            <div class="text-[#462167] text-xl font-kufi mb-2 py-3"
                                 v-html="subtitle.attributes.subtitle">

                            </div>
                            <div v-for="point in subtitle.attributes.points"
                                 class="bg-[#F7F7F7] flex my-1 font-naksh text-md px-2 py-4">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    {{ point.attributes.point }}

                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="quizReport.symbol_report_id !== null && quizReport.symbol_report.file != null" class="text-center w-full bg-[#462167] my-5 rounded-md p-4">
                        <a :href="'/download/symbol-report/' + quizReport.symbol_report.id" class="w-full text-white font-kufi text-lg ">
                            إطلع من هنا على التقرير الخاص بك
                        </a>
                    </div>
                    <div class="flex justify-center items-center pt-8">
                        <Link :href="route('dashboard')" class="my-3 rounded-md p-4 bg-[#FF6600] text-center text-white text-lg font-kufi">
                            العودة للصفحة الرئيسية

                        </Link>

                    </div>
                </div>

            </div>

            <div class="bg-white sm:px-12" v-else-if="quizReport.domain_report_id !== null">
                <div class="max-w-7xl mx-auto sm:py-24 sm:px-12 lg:px-8">
                    <div class="flex items-center mb-6">
                        <img class="w-10 h-10" :src="quizReport.quiz.report_icon ? '../storage/'+ quizReport.quiz.report_icon :
                        'https://thumbs.dreamstime.com/z/no-thumbnail-image-placeholder-forums-blogs-websites-148010362.jpg'"
                             alt="">
                        <h2 class="mr-4 text-3xl font-kufi"> {{ quizReport.quiz.name }}</h2>
                    </div>
                    <div class=" p-4 w-fit">
                        <div class="mt-2 flex text-[#462167] text-lg font-kufi">
                            إسم المستخدم: {{ user.name }}
                        </div>
                        <div class="mt-2 flex text-[#462167] text-lg font-kufi">
                            تاريخ اخذ المقياس : {{ moment(quizReport.created_at) }}


                        </div>
                    </div>
                    <div v-if="quizReport.quiz.type.id === 2"
                         class="bg-[#FF6600] my-3 text-white text-xl font-kufi p-4 rounded-t-md">
                        ما هو ميولك المهني؟
                    </div>
                    <div v-if="quizReport.quiz.type.id === 3"
                         class="bg-[#003399] my-3 text-white text-xl font-kufi p-4 rounded-t-md">

                    </div>
                    <div class="text-[#462167] text-xl font-kufi mb-2 py-3" v-html=" quizReport.quiz.report_text ?? 'يُظهر المقياس أنك تمتلك القدرات التالية'">

                    </div>
                    <div class="flex justify-center text-5xl text-[#003399] font-kufi mb-4">
                        {{ quizReport.domain_report.domain_name }}
                    </div>
                    <div v-for="(analaytic , index) in analaytics">
                        <div class="my-4 text-xl font-naksh">{{ analaytic.description }}</div>
                        <div class="flex items-center">
                            <div class="w-full items-center bg-gray-200 rounded-full mb-1">
                                <div class="py-4 px-2" :class="'bg-['+colors[index] +']'"
                                     :style="'width: ' +(analaytic.count/questionCount) * 100 + '%'"></div>
                            </div>
                            <div class="px-2 text-lg font-kufi">
                                {{ analaytic.count }}
                            </div>
                        </div>
                    </div>

                    <div v-for="attribute in domainReport">
                        <div v-if="quizReport.quiz.type.id === 2"
                             class="bg-[#FF6600] my-3 text-white text-xl font-kufi p-4 rounded-t-md"
                             v-html="attribute.attributes.title">
                        </div>
                        <div v-if="quizReport.quiz.type.id === 3"
                             class="bg-[#003399] my-3 text-white text-xl font-kufi p-4 rounded-t-md"
                             v-html="attribute.attributes.title">
                        </div>
                        <div v-if="quizReport.quiz.type.id === 4"
                             class="bg-[#941CEB] my-3 text-white text-xl font-kufi p-4 rounded-t-md"
                             v-html="attribute.attributes.title">
                        </div>
                        <div v-for="subtitle in attribute.attributes.subtitles">
                            <div class="text-[#462167] text-xl font-kufi mb-2 py-3"
                                 v-html="subtitle.attributes.subtitle">

                            </div>
                            <div v-for="point in subtitle.attributes.points"
                                 class="bg-[#F7F7F7] flex my-1 font-kufi text-md px-2 py-4">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="mx-1">{{ point.attributes.point }}</div>
                            </div>
                        </div>
                    </div>
                    <div v-show="quizReport.quiz.type.id === 3">
                        <div class="bg-[#003399] my-3 text-white text-xl font-kufi p-4 rounded-t-md">
                            تعرف على مهاراتك المميزة
                        </div>
                        <div v-for="(skill , index) in skills">
                                <div class="flex items-center justify-between  bg-[#FFCC00] my-4 p-6 text-dark text-3xl font-semibold w-full">
                                    <div class="font-kufi">
                                        المهارة: {{ skill.skill }}
                                    </div>
                                    <div @click="title = skill.skill">
                                        <svg class="w-4 h-4 cursor-pointer" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>

                            <div v-show="title == skill.skill" class="bg-gray-100 p-3 my-2 text-lg font-naksh animate__slideOutDown" v-html="skill.description">
                            </div>
                        </div>
                    </div>
                    <div v-if="quizReport.domain_report_id !== null && quizReport.domain_report.file != null" class="text-center w-full bg-[#462167] my-3 rounded-md p-4">
                        <a :href="'/download/domain-report/' + quizReport.domain_report.id" class="w-full text-white text-lg font-kufi">
                            إطلع من هنا على التقرير الخاص بك
                        </a>
                    </div>
                    <div class="flex justify-center items-center pt-8">
                        <Link :href="route('dashboard')" class="my-3 rounded-md p-4 bg-[#FF6600] text-center text-white text-lg font-kufi">
                            العودة للصفحة الرئيسية
                        </Link>

                    </div>
                </div>
            </div>
            <div v-else class="bg-white sm:px-12">
                <div class="max-w-7xl mx-auto sm:py-24 sm:px-12 lg:px-8">
                    <div class="flex justify-center items-center mb-6">
                        <div class="text-gray-900 text-7xl font-kufi">عذراً التقرير خالي الأن</div>
                    </div>
                </div>
            </div>
        </div>
    </app-layout>

</template>

<script>
import {defineComponent} from 'vue'
import AppLayout from "@/Layouts/AppLayout";
import {Link} from "@inertiajs/inertia-vue3";
import moment from "moment";
import { ClockIcon, HomeIcon, MenuAlt1Icon, ViewListIcon, XIcon } from '@heroicons/vue/outline'
import 'animate.css';

export default defineComponent({
    components: {
        AppLayout,
        Link
    },
    data() {
        return {
            domainReport: this.quizReport.domain_report_id != null ? JSON.parse(this.quizReport.domain_report.report_json) : null,
            symbolReport: this.quizReport.symbol_report_id != null ? JSON.parse(this.quizReport.symbol_report.report_json) : null,
            skillReport: this.quizReport.skill_report_id != null ? JSON.parse(this.quizReport.skill_report.report_json) : null,
            title: this.skills ? this.skills[0].skill : null,
            colors: ['#23B9E2' , '#4EE223' , '#E22350' , '#E223C8' , '#8F1C1F' , '#2923E2' , '#FF6600' ,'#941CEB' , '#462167']
        }
    },
    props: {
        user: Object,
        quizReport: Object,
        analaytics: '',
        skills: null,
        questionCount:0
    },
    mounted() {
    },
    methods: {
        moment(date) {
            return moment(date).format("DD/MM/YYYY");
        },
        changeTitle(index) {
            this.title = index;
        },

    }
});
</script>

<style scoped>

</style>
