<template>
    <app-layout title="المقاييس المتاحة">
        <div v-if="message" class="alert">
            {{ message }}
        </div>
        <div class="bg-white mt-12" v-if="availableQuizzes[0]">
            <div class="mx-36">
                <div class="flex items-center mr-32 mb-5">
                    <jet-label class="text-[#FB6B10] text-3xl font-kufi "> إسم صاحب الحساب :</jet-label>
                    <div class="font-extrabold text-3xl font-naksh mx-4">{{ authenticatedUser.name }}</div>
                </div>
                <div class="flex items-center mr-32 mb-5">
                    <jet-label class="text-[#FB6B10] text-3xl font-kufi"> إسم المستشار :</jet-label>
                    <div class="font-extrabold text-3xl mx-4 font-naksh">{{ authenticatedUser.counselor ? authenticatedUser.counselor.name : '-' }}</div>
                </div>
                <div class="flex items-center mr-32 mb-5">
                    <jet-label class="text-[#FB6B10] text-3xl font-kufi"> تاريخ التسجيل :</jet-label>
                    <div class="font-extrabold text-3xl mx-4 font-naksh">{{ moment(authenticatedUser.created_at) }}</div>
                </div>
            </div>
            <div class="grid md:grid-cols-2 grid-cols-1 md:gap-x-8">
                <div v-for="availableQuiz in availableQuizzes" class="flex justify-center">
                    <div class="bg-[#E4E2D4] shadow-xl w-96 my-16">
                        <img class="mb-5 w-full h-60 p-6" :src="availableQuiz.quiz.take_test_icon ? '../storage/' + availableQuiz.quiz.take_test_icon
                            : 'https://thumbs.dreamstime.com/z/no-thumbnail-image-placeholder-forums-blogs-websites-148010362.jpg'"
                             alt="">
                        <div class="mx-2 text-3xl tracking-wide leading-loose font-kufi mb-1 text-center px-6"><a
                            href="#"> {{ availableQuiz.quiz.name }}</a></div>
                        <div class="mx-12">
                            <div class="flex justify-center">
                                <div class="flex justify-center">
                                    <div class="py-2 px-2">
                                        <button
                                            class="bg-[#B2384F] font-kufi hover:bg-[#C67E86] shadow-gray-400 shadow-inner text-white text-lg font-bold py-2 px-4 rounded-2xl">
                                            <a :href="route('take-quiz.show' , availableQuiz.id)">
                                                <div>{{ __('take_quiz') }}</div>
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
        <div v-else class="bg-white flex justify-center mt-80">
            <div class="text-dark text-5xl font-kufi">
                لا يوجد إختبارات متاحة حالياً
            </div>
        </div>
    </app-layout>
</template>

<script>
import {defineComponent} from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue';
import Welcome from '@/Jetstream/Welcome.vue';
import {Link} from '@inertiajs/inertia-vue3';
import moment from "moment";

export default defineComponent({
    components: {
        AppLayout,
        Welcome,
        Link
    },
    props: {
        authenticatedUser: Object,
        availableQuizzes: Object,
        quizzes: Object,
        message: null
    },
    mounted() {
        console.log(this.availableQuizzes);
    },
    methods: {
        moment(date) {
            return moment(date).format("DD/MM/YYYY");
        },
    }
})
</script>

<style scoped>
#top-circle {
    height: 100px;
    width: 200px;
    border-radius: 150px 150px 0 0;
}

#bot-circle {
    height: 100px;
    width: 200px;
    border-radius: 150px 150px 0 0;
}
</style>
