<template>
    <app-layout :title="availableQuiz.quiz.name">
        <div class="py-12 pb-30">
            <div class="sm:px-6 lg:px-8">
                <div class="flex justify-center">
                    <div class="bg-white w-3/4 overflow-hidden shadow-xl p-20 relative">
                        <div v-if="availableQuiz.quiz.type_id === 1">
                            <div id="top-circle1" class="absolute top-0 left-0 rotate-[135deg] -translate-x-20"
                                 style="background-color: #204056"></div>
                            <div id="bot-circle1" class="absolute bottom-0 right-0  translate-x-20 bg-red-400"></div>
                        </div>
                        <div v-if="availableQuiz.quiz.type_id === 2">
                            <div id="top-circle2" class="absolute top-0 left-0 rotate-[135deg] -translate-x-20"
                                 style="background-color: #FF6600"></div>
                            <div id="bot-circle2" class="absolute bottom-0 right-0  translate-x-20 bg-red-400" style="background-color: #FF6600"></div>
                        </div>
                        <div v-if="availableQuiz.quiz.type_id === 3">
                            <div id="top-circle3" class="absolute top-0 left-0 rotate-[135deg] -translate-x-20"
                                 style="background-color: #FFCC00"></div>
                            <div id="bot-circle3" class="absolute bottom-0 right-0  translate-x-20 bg-red-400" style="background-color: #FFCC00"></div>
                        </div>
                        <div v-if="availableQuiz.quiz.type_id === 4">
                            <div id="top-circle4" class="absolute top-0 left-0 rotate-[135deg] -translate-x-20"
                                 style="background-color: #941CEB"></div>
                            <div id="bot-circle4" class="absolute bottom-0 right-0  translate-x-20 bg-red-400" style="background-color: #941CEB"></div>
                        </div>
                        <div v-if="availableQuiz">
                            <div class="text-3xl leading-7 font-kufi text-center">
                                {{ availableQuiz.quiz.name }}
                            </div>
                            <div class="border-2 mt-3 " style="border-color: #204056">
                                <img class="w-full" :src="availableQuiz.quiz.image ? '../storage/'+ availableQuiz.quiz.image
                                : 'https://thumbs.dreamstime.com/z/no-thumbnail-image-placeholder-forums-blogs-websites-148010362.jpg'" alt="">
                                <div v-if="availableQuiz.quiz.type_id === 1" class="py-3 px-6 flex items-center" style="background-color: #204056">
                                    <div class="text-3xl leading-7 font-kufi text-white">تعريف عن المقياس</div>
                                </div>
                                <div v-if="availableQuiz.quiz.type_id === 2" class="py-3 px-6 flex items-center" style="background-color: #00AAA0">
                                    <div class="text-3xl leading-7 font-kufi text-white">تعريف عن المقياس</div>
                                </div>
                                <div v-if="availableQuiz.quiz.type_id === 3" class="py-3 px-6 flex items-center" style="background-color: #FFCC00">
                                    <div class="text-3xl leading-7 font-kufi text-white">تعريف عن المقياس</div>
                                </div>
                                <div v-if="availableQuiz.quiz.type_id === 4" class="py-3 px-6 flex items-center" style="background-color: #941CEB">
                                    <div class="text-3xl leading-7 font-kufi text-white">تعريف عن المقياس</div>
                                </div>
                            </div>
                            <div class="border rounded-b-3xl" style="border-color: #204056">
                                <div class="py-2 px-6">
                                    <div class="my-4 text-lg font-naksh text-gray-500 w-full"
                                         v-html="availableQuiz.quiz.description">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-center">
                            <div class="py-2 px-6 my-8">
                                <button v-if="availableQuiz.quiz.type_id === 1"
                                    class="bg-[#F65A5B] text-white text-3xl font-kufi py-4 px-14  rounded-full ">
                                    <a :href="route('quiz-submission.create' , [availableQuiz.id , availableQuiz.quiz.id , availableQuiz.quiz.questions[0].order ?? 1])">
                                        <div>{{ __('take_quiz') }}</div>
                                    </a>
                                </button>
                                <button v-if="availableQuiz.quiz.type_id === 2"
                                    class="bg-[#FF6600] text-white text-3xl font-kufi py-4 px-14  rounded-full ">
                                    <a :href="route('quiz-submission.create' , [availableQuiz.id , availableQuiz.quiz.id , availableQuiz.quiz.questions[0].order ?? 1])">
                                        <div>{{ __('take_quiz') }}</div>
                                    </a>
                                </button>
                                <button v-if="availableQuiz.quiz.type_id === 3"
                                    class="bg-[#FFCC00] text-white text-3xl font-kufi py-4 px-14  rounded-full ">
                                    <a :href="route('quiz-submission.create' , [availableQuiz.id , availableQuiz.quiz.id , availableQuiz.quiz.questions[0].order ?? 1])">
                                        <div>{{ __('take_quiz') }}</div>
                                    </a>
                                </button>
                                <button v-if="availableQuiz.quiz.type_id === 4"
                                    class="bg-[#003399] text-white text-3xl font-kufi py-4 px-14  rounded-full ">
                                    <a :href="route('quiz-submission.create' , [availableQuiz.id , availableQuiz.quiz.id , availableQuiz.quiz.questions[0].order ?? 1])">
                                        <div>{{ __('take_quiz') }}</div>
                                    </a>
                                </button>
                            </div>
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
import Welcome from '@/Jetstream/Welcome.vue';
import {Link} from '@inertiajs/inertia-vue3';

export default defineComponent({
    components: {
        AppLayout,
        Welcome,
        Link
    },
    props: {
        availableQuiz: Object,
    },
    mounted() {
    },
})
</script>

<style scoped>
#top-circle1 {
    height: 100px;
    width: 200px;
    border-radius: 150px 150px 0 0;
}

#bot-circle1 {
    height: 100px;
    width: 200px;
    border-radius: 150px 150px 0 0;
}
#top-circle2 {
    height: 100px;
    width: 200px;
    border-radius: 150px 150px 0 0;
}

#bot-circle2 {
    height: 100px;
    width: 200px;
    border-radius: 150px 150px 0 0;
}
#top-circle3 {
    height: 100px;
    width: 200px;
    border-radius: 150px 150px 0 0;
}

#bot-circle3 {
    height: 100px;
    width: 200px;
    border-radius: 150px 150px 0 0;
}
#top-circle4 {
    height: 100px;
    width: 200px;
    border-radius: 150px 150px 0 0;
}

#bot-circle4 {
    height: 100px;
    width: 200px;
    border-radius: 150px 150px 0 0;
}
</style>
