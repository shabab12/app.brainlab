<template>
    <app-layout :title="quiz.name">
        <!-- This example requires Tailwind CSS v2.0+ -->
        <div v-if="showModal == true" class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title"
             role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div
                    class="relative inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-5xl sm:w-full sm:p-6">
                    <div>

                        <div>
                            <div class="flex w-full items-center h-full">
                                <div
                                    class="bg-[#003399] p-3 w-full border border-r-[20px] border-r-[#FFCC00] rounded-r-md">
                                    <h2 class="text-lg text-white font-kufi flex justify-content-start tracking-tight sm:text-2xl">
                                        لقد قمت بإعطاء تقييم عالي للعبارات التالية و الأن نود منك ان تختار خمسة منها فقط
                                        تعتقد انها الأكثر أهمية
                                    </h2>
                                </div>
                            </div>

                        </div>
                        <div v-for="(skill , index) in skillsData">
                            <div class="mt-3 flex items-center w-full bg-white p-4 w-full text-white mb-2">
                                <input type="checkbox" class="p-4 mx-4 rounded-md" @click="addSkill(index)"
                                       :key="index"
                                       :disabled="skillForm.chosenSkills.length > 4 && skill.disabled == true">
                                <span class="text-lg text-[#000000] font-kufi" v-html="skill.question.question"></span>
                            </div>

                        </div>
                    </div>

                    <div v-show="skillForm.chosenSkills.length < 5"
                         class="flex justify-center mt-6 text-red-500 font-kufi">
                        يجب ان تختار خمس مهارات
                    </div>
                    <div v-show="errors.chosenSkills" class="flex justify-center mt-6 text-red-500 font-kufi">
                        يجب ان تختار خمس مهارات
                    </div>
                    <div class="mt-5 sm:mt-6 self-end">
                        <jet-button
                            class="mx-1 px-4 py-2 font-kufi"
                            @click="saveSkillsFromModal"> لقد إنتهيت
                        </jet-button>
                    </div>

                </div>
            </div>
        </div>

        <div class="bg-white ">
            <div class="sm:px-6 lg:px-8">
                <div class="flex justify-center items-center">
                    <div v-if="quiz.type_id == 1"
                         class="bg-white w-2/3 overflow-hidden px-20  py-10 animate__animated animate__bounceIn ">
                        <div class="py-6">
                            <div class="space-y-4 lg:space-y-0 pb-5 mb-10" :key="quizSubmission">
                                <div class="space-y-5 sm:space-y-4  mb-5">
                                    <h2 class="text-3xl font-extrabold flex justify-content-start tracking-tight sm:text-2xl body-font font-kufi"
                                        v-html="quiz.questions[questionOrder - 1].question">
                                    </h2>
                                    <div class="flex p-5 ">
                                        <div class="ml-10 flex justify-center  w-full border rounded-md "
                                             v-for="answer in quiz.questions[questionOrder - 1].answers">
                                            <div class="w-4 rounded-r-md bg-[#0f4063]"
                                                 :class="answerIdExists(answer.id) ? 'bg-green-500'  : form.answer_id == answer.id ? ' bg-[#f65a5b]' : ''">
                                            </div>
                                            <jet-label :for="'answer'+answer.id" class="w-full flex items-center"
                                                       :class="answerIdExists(answer.id) ? 'bg-green-500'  : form.answer_id == answer.id ? ' bg-indigo-900' : 'bg-red-400'">
                                                <div class="flex items-center w-full px-10 py-16 rounded-l-md "
                                                     :class="answerIdExists(answer.id) ? 'bg-green-500'  : form.answer_id == answer.id ? ' bg-indigo-900' : 'bg-red-400'">

                                                    <jet-label
                                                        class="text-xl flex items-center  text-center font-naksh text-white hover:cursor-pointer "
                                                        :for="'answer'+answer.id" v-html="answer.answer">

                                                    </jet-label>
                                                    <input :id="'answer'+answer.id" :name="'answer' + answer.id"
                                                           type="radio"
                                                           :key="answer.id"
                                                           :value="answer.id"
                                                           v-model="form.answer_id"
                                                           :checked="answerIdExists(answer.id)"
                                                           class="focus:ring-cyan-500  mx-4 text-cyan-600
                                                                border-gray-3i00 hidden">
                                                </div>
                                            </jet-label>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="text-red-500" v-if="errors.answer_id"> {{ errors.answer_id }}</div>
                            <div class="flex justify-end">
                                <jet-button v-if="questionId != quiz.questions[0].id" class="mx-1 font-kufi px-4 py-2"
                                            @click="previousSubmit">{{ __('previous') }}
                                </jet-button>
                                <jet-button v-if="questionId == quiz.questions[quiz.questions.length - 1].id"
                                            @click="saveAndSubmit" class="px-4 font-kufi py-2"
                                            :class="isLoading ? 'disabled cursor-not-allowed' : ''">{{ __('save') }}
                                    <svg v-if="isLoading"
                                         class="w-8 h-8 mr-2 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                                         viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                            fill="currentColor"/>
                                        <path
                                            d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                            fill="currentFill"/>
                                    </svg>
                                </jet-button>
                                <jet-button
                                    v-if="questionId <= quiz.questions[quiz.questions.length - 1].id && questionId != quiz.questions[quiz.questions.length - 1].id"
                                    class="mx-1 px-4 font-kufi py-2"
                                    @click="nextSubmit">{{ __('next') }}
                                </jet-button>
                            </div>
                        </div>
                    </div>
                    <div v-if="quiz.type_id == 2"
                         class="bg-white w-2/3 overflow-hidden px-20 py-10
                          animate__animated animate__bounceIn">
                        <div class="mx-auto py-6">
                            <div class="space-y-12 lg:space-y-0 pb-5 mb-10" :key="quizSubmission">
                                <div class="space-y-5 sm:space-y-4  mb-5">
                                    <div>
                                        <div class="flex w-full items-center">
                                            <div
                                                class="bg-[#462167]  border border-r-[20px] border-r-[#FF6600] p-3 w-full rounded-l-md">
                                                <h2 class="text-lg text-white font-extrabold flex justify-content-start tracking-tight sm:text-2xl font-kufi"
                                                    v-html="quiz.questions[questionOrder - 1].question">
                                                </h2>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="">
                                        <div class="flex justify-center w-full"
                                             v-for="answer in quiz.questions[questionOrder - 1].answers">
                                            <jet-label :for="'answer' + answer.id" class="w-full">
                                                <div class="flex justify-center items-center w-full px-2 py-2 border
                                                    rounded-full mb-5 relative"
                                                     :class="answerIdExists(answer.id) ? 'bg-red-500'  :form.answer_id == answer.id ?  'bg-[#00AAA0]' : ''">
                                                    <div v-html="answer.emoji"
                                                         class="absolute sm:right-8 md:right-8 lg:right-8 xl:right-20 right-8">

                                                    </div>
                                                    <jet-label class="text-xl font-naksh  hover:cursor-pointer "
                                                               :for="'answer'+answer.id" v-html="answer.answer"
                                                               :class="form.answer_id == answer.id ? 'text-white' : 'text-black'">

                                                    </jet-label>
                                                    <input :id="'answer'+answer.id" :name="'answer' + answer.id"
                                                           type="radio"
                                                           :key="answer.id"
                                                           :value="answer.id"
                                                           v-model="form.answer_id"
                                                           :checked="answerIdExists(answer.id)"
                                                           class="focus:ring-cyan-500  mx-4 text-cyan-600
                                                       border-gray-300 hidden">
                                                </div>
                                            </jet-label>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div v-if="errors.answer_id" class="text-red-500"> {{ errors.answer_id }}</div>
                            <div class="flex justify-end">
                                <jet-button v-if="questionId != quiz.questions[0].id"
                                            class="mx-1 font-kufi px-4 py-2 bg-[#462167] hover:bg-[#462167]"
                                            @click="previousSubmit">{{ __('previous') }}
                                </jet-button>
                                <jet-button v-if="questionId == quiz.questions[quiz.questions.length - 1].id"
                                            @click="saveAndSubmit"
                                            class="px-4 py-2 font-kufi bg-[#462167] hover:bg-[#462167]"
                                            :class="isLoading ? 'disabled cursor-not-allowed' : ''">{{ __('save') }}
                                    <svg v-if="isLoading"
                                         class="w-8 h-8 mr-2 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                                         viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                            fill="currentColor"/>
                                        <path
                                            d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                            fill="currentFill"/>
                                    </svg>
                                </jet-button>
                                <jet-button
                                    v-if="questionId <= quiz.questions[quiz.questions.length - 1].id && questionId != quiz.questions[quiz.questions.length - 1].id"
                                    class="mx-1 px-4 font-kufi py-2 bg-[#462167] hover:bg-[#462167]"
                                    @click="nextSubmit">{{ __('next') }}
                                </jet-button>
                            </div>
                        </div>


                    </div>
                    <div v-if="quiz.type_id == 3"
                         class="bg-white w-2/3 overflow-hidden px-20 py-10 animate__animated animate__bounceIn">
                        <div class="mx-auto py-6">
                            <div class="space-y-12 lg:space-y-0 pb-5 mb-10" :key="quizSubmission">
                                <div class="space-y-5 sm:space-y-4  mb-5">
                                    <div>
                                        <div class="flex w-full items-center h-full">
                                            <div
                                                class="bg-[#003399] p-3 w-full border border-r-[20px] border-r-[#FFCC00] rounded-r-md">
                                                <h2 class="text-lg text-white font-kufi flex justify-content-start tracking-tight sm:text-2xl"
                                                    v-html="quiz.questions[questionOrder - 1].question">
                                                </h2>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="">
                                        <div class="flex justify-center w-full"
                                             v-for="answer in quiz.questions[questionOrder - 1].answers">
                                            <jet-label :for="'answer' + answer.id" class="w-full">
                                                <div class="flex justify-center items-center w-full px-2 py-2 border
                                                    rounded-full mb-5 relative"
                                                     :class="answerIdExists(answer.id) ? 'bg-red-500'  :form.answer_id == answer.id ?  'bg-[#FFCC00]' : ''">
                                                    <div v-html="answer.emoji"
                                                         class="absolute sm:right-8 md:right-8 lg:right-8 xl:right-20 right-8">

                                                    </div>
                                                    <jet-label class="text-xl hover:cursor-pointer font-naksh"
                                                               :class="form.answer_id == answer.id ? 'text-white' : 'text-black'"
                                                               :for="'answer'+answer.id" v-html="answer.answer">

                                                    </jet-label>
                                                    <input :id="'answer'+answer.id" :name="'answer' + answer.id"
                                                           type="radio"
                                                           :key="answer.id"
                                                           :value="answer.id"
                                                           v-model="form.answer_id"
                                                           :checked="answerIdExists(answer.id)"
                                                           class="focus:ring-cyan-500  mx-4 text-cyan-600
                                                       border-gray-300 hidden">
                                                </div>
                                            </jet-label>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="text-red-500" v-if="errors.answer_id"> {{ errors.answer_id }}</div>
                            <div class="flex justify-end">
                                <jet-button v-if="questionId != quiz.questions[0].id"
                                            class="bg-[#003399] hover:bg-[#003399] mx-1 px-4 py-2"
                                            @click="PreviousSubmitThird">{{ __('previous') }}
                                </jet-button>
                                <jet-button v-if="questionId == quiz.questions[quiz.questions.length - 1].id"
                                            @click="saveAndSubmitThird"
                                            class="px-4 py-2 bg-[#003399] hover:bg-[#003399]"
                                            :class="isLoading ? 'disabled cursor-not-allowed' : ''">{{ __('save') }}
                                    <svg v-if="isLoading"
                                         class="w-8 h-8 mr-2 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                                         viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                            fill="currentColor"/>
                                        <path
                                            d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                            fill="currentFill"/>
                                    </svg>
                                </jet-button>
                                <jet-button
                                    v-if="questionId <= quiz.questions[quiz.questions.length - 1].id && questionId != quiz.questions[quiz.questions.length - 1].id"
                                    class="mx-1 px-4 py-2 bg-[#003399] hover:bg-[#003399]"
                                    @click="nextSubmitThird">{{ __('next') }}
                                </jet-button>
                            </div>
                        </div>

                    </div>
                    <div v-if="quiz.type_id == 4"
                         class="bg-white w-2/3 overflow-hidden shadow-xl px-20 py-10 animate__animated animate__bounceIn">
                        <div class="mx-auto py-6">
                            <div class="space-y-12 lg:space-y-0 pb-5 mb-10" :key="quizSubmission">
                                <div class="space-y-5 sm:space-y-4  mb-5">
                                    <div>
                                        <div class="flex w-full items-center">
                                            <div
                                                class="bg-[#941CEB] border border-r-[20px] border-r-[#EB2AA1] p-3 w-full rounded-l-md">
                                                <h2 class="text-lg text-white font-extrabold flex justify-content-start tracking-tight font-kufi sm:text-2xl"
                                                    v-html="quiz.questions[questionOrder - 1].most_phrase">
                                                </h2>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="">
                                        <div class="flex justify-center w-full"
                                             v-for="answer in quiz.questions[questionOrder - 1].answers">
                                            <jet-label :for="'most'+answer.id" class="w-full">
                                                <div class="flex justify-center items-center w-full px-2 py-2 border
                                             rounded-full mb-5"
                                                     :class="answerIdExists(answer.id) ? 'bg-red-500'  :form2.answer1_id == answer.id ? 'bg-[#EB2AA1]'
                                                     :form2.answer2_id == answer.id ? 'bg-gray-300' : ''">
                                                    <div v-html="answer.emoji" class="">

                                                    </div>
                                                    <jet-label class="text-xl  hover:cursor-pointer mx-20 font-naksh"
                                                               :class="form2.answer1_id == answer.id ? 'text-white' : 'text-black'"
                                                               :for="'most'+answer.id" v-html="answer.answer">

                                                    </jet-label>
                                                    <input :id="'most'+answer.id" :name="'most' + answer.id"
                                                           type="radio"
                                                           :key="'most'+answer.id"
                                                           :value="answer.id"
                                                           v-model="form2.answer1_id"
                                                           :disabled="form2.answer2_id == answer.id && form2.answer2_id != null"
                                                           :checked="answerIdExists(answer.id)"
                                                           class="focus:ring-cyan-500  mx-4 text-cyan-600
                                                       border-gray-300 hidden bg-gray-300">
                                                </div>
                                            </jet-label>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex w-full items-center">
                                            <div
                                                class="bg-[#941CEB] border border-r-[20px] border-r-[#EB2AA1] p-3 w-full rounded-l-md">
                                                <h2 class="text-lg text-white font-kufi flex justify-content-start tracking-tight sm:text-4xl"
                                                    v-html="quiz.questions[questionOrder - 1].least_phrase">

                                                </h2>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="">
                                        <div class="flex justify-center w-full"
                                             v-for="answer in quiz.questions[questionOrder - 1].answers">
                                            <jet-label :for="'least'+answer.id" class="w-full">
                                                <div class="flex justify-center items-center w-full px-2 py-2
                                             rounded-full mb-5"
                                                     :class="answerIdExists(answer.id) ? 'bg-red-500'  :form2.answer2_id == answer.id ? 'bg-[#EB2AA1]'
                                                     :form2.answer1_id == answer.id ? 'bg-gray-300' : ''">
                                                    <div v-html="answer.emoji" class="">

                                                    </div>
                                                    <jet-label
                                                        class="text-xl font-naksh text-black hover:cursor-pointer mx-20"
                                                        :class="form2.answer2_id == answer.id ? 'text-white' : 'text-black'"
                                                        :for="'least'+answer.id" v-html="answer.answer">

                                                    </jet-label>
                                                    <input :id="'least'+answer.id" :name="'least' + answer.id"
                                                           type="radio"
                                                           :key="'least'+answer.id"
                                                           :value="answer.id"
                                                           :disabled="form2.answer1_id == answer.id && form2.answer1_id != null"
                                                           v-model="form2.answer2_id"
                                                           :checked="answerIdExists(answer.id)"
                                                           class="focus:ring-cyan-500  mx-4 text-cyan-600 border-gray-300 hidden">
                                                </div>
                                            </jet-label>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="text-red-500" v-if="errors.answer1_id"> {{ errors.answer1_id }}</div>
                            <div class="text-red-500" v-if="errors.answer2_id"> {{ errors.answer2_id }}</div>
                            <div class="flex justify-end">
                                <jet-button v-if="questionId != quiz.questions[0].id"
                                            class="mx-1 font-kufi px-4 py-2 bg-[#941CEB]"
                                            @click="previousSubmitFourth">{{ __('previous') }}
                                </jet-button>
                                <jet-button v-if="questionId == quiz.questions[quiz.questions.length - 1].id"
                                            @click="saveAndSubmitFourth" class="px-4 font-kufi py-2 bg-[#941CEB]"
                                            :class="isLoading ? 'disabled cursor-not-allowed' : ''">{{ __('save') }}
                                    <svg v-if="isLoading"
                                         class="w-8 h-8 mr-2 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                                         viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                            fill="currentColor"/>
                                        <path
                                            d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                            fill="currentFill"/>
                                    </svg>
                                </jet-button>
                                <jet-button
                                    v-if="questionId <= quiz.questions[quiz.questions.length - 1].id && questionId != quiz.questions[quiz.questions.length-1].id"
                                    class="mx-1 px-4 font-kufi py-2 bg-[#941CEB]"
                                    @click="nextSubmitFourth">{{ __('next') }}
                                </jet-button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </app-layout>
</template>

<script>
import {defineComponent, reactive} from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue';
import Welcome from '@/Jetstream/Welcome.vue';
import {Link} from '@inertiajs/inertia-vue3';
import JetLabel from "@/Jetstream/Label";
import JetButton from "@/Jetstream/Button";
import JetValidationErrors from "@/Jetstream/ValidationErrors";
import 'animate.css';
import JetCheckbox from "@/Jetstream/Checkbox";
import _ from "lodash";
import axios from 'axios';


export default defineComponent({
    setup(props) {
        const skillsData = reactive(props.skills);
        return {
            skillsData
        }
    },
    data() {
        return {
            show: true,

            form: this.$inertia.form({
                quiz_id: this.quiz.id,
                quiz_submission_id: this.quizSubmission.id,
                available_quiz_id: this.availableQuiz.id,
                questionId: this.quiz.questions[this.questionOrder - 1].id,
                answer_id: this.filteredAnswerSubmission().length ? this.filteredAnswerSubmission()[0].answer_id : null,
                next: false,
                previous: false,
                save: false,
            }),
            form2: this.$inertia.form({
                quiz_id: this.quiz.id,
                quiz_submission_id: this.quizSubmission.id,
                available_quiz_id: this.availableQuiz.id,
                questionId: this.quiz.questions[this.questionOrder - 1].id,
                answer1_id: null,
                answer2_id: null,
                next: false,
                previous: false,
                save: false,
            }),
            skillChosen: false,
            showModal: false,
            skillForm: this.$inertia.form({
                chosenSkills: [],
                quiz_submission_id: null
            }),
            isLoading: false
        }
    },
    components: {
        AppLayout,
        Welcome,
        Link,
        JetLabel,
        JetButton,
        JetValidationErrors,
        JetCheckbox
    },
    props: {
        quiz: Object,
        authenticatedUser: Object,
        quizSubmission: Object,
        availableQuiz: Object,
        questionId: null,
        questionOrder: null,
        skills: Object,
        errors: Object
    },
    mounted() {
        console.log(this.skills)
        this.$inertia.reload();
        _.forEach(this.skills, (skill) => {
            skill['disabled'] = false;
        });

        this.skillsData = this.skills;

    },
    methods: {
        addSkill(index) {
            //check if skill is already in array
            if (this.skillForm.chosenSkills.includes(this.skills[index].question.skill_id)) {
                //remove skill from array
                this.skillForm.chosenSkills.splice(this.skillForm.chosenSkills.indexOf(this.skills[index].question.skill_id), 1);
            } else {

                //add skill to array
                this.skillForm.chosenSkills.push(this.skills[index].question.skill_id);
            }

            if (this.skillForm.chosenSkills.length > 4) {
                _.forEach(this.skillsData, (skill) => {
                    let chosen = false;
                    _.forEach(this.skillForm.chosenSkills, (chosenSkill) => {
                        if (skill.question.skill_id == chosenSkill) {
                            chosen = true;
                        }
                    });
                    if (chosen) {
                        skill.disabled = false;
                    } else {
                        skill.disabled = true;
                    }
                });
            }
            //force update
            this.$forceUpdate();


            // log chosen skills
        },
        nextSubmit() {
            this.form.next = true;
            this.form.post(this.route('quiz-submission.store'), {
                preserveState: false
            });
        },
        previousSubmit() {
            this.form.previous = true;
            this.form.questionId = this.quiz.questions[this.questionOrder - 1].id
            this.form.post(this.route('quiz-submission.store'), {
                preserveState: false
            });
        },
        saveAndSubmit() {
            this.form.save = true;
            this.form.questionId = this.quiz.questions[this.questionOrder - 1].id;
            this.form.post(this.route('quiz-submission.store'));
        },
        nextSubmitFourth() {
            this.form2.next = true;
            this.form2.post(this.route('quiz-submission.fourth.store'), {
                preserveState: false
            });
        },
        nextSubmitThird() {
            this.form.next = true;
            this.form.post(this.route('quiz-submission.third.store'), {
                preserveState: false
            });
        },
        PreviousSubmitThird() {
            this.form.previous = true;
            this.form.post(this.route('quiz-submission.third.store'), {
                preserveState: false
            });
        },
        async saveAndSubmitThird() {
            this.isLoading = true;
            if (Object.keys(this.skills).length <= 5) {
                this.skillForm.chosenSkills = this.skills;
            }
            if (Object.keys(this.skillForm.chosenSkills).length <= 5 && Object.keys(this.skillForm.chosenSkills).length > 0) {
                await this.saveSkills();
                this.skillChosen = true;
            }
            if (Object.keys(this.skills).length > 30) {
                this.skillChosen = true;
            }
            if (this.skillChosen === true) {
                this.form.save = true;
                this.form.post(this.route('quiz-submission.third.store'));
            } else {
                this.showModal = true;
            }
        },
        previousSubmitFourth() {
            this.form2.previous = true;
            this.form2.questionId = this.quiz.questions[this.questionOrder - 1].id
            this.form2.post(this.route('quiz-submission.fourth.store'), {
                preserveState: false
            });
        },
        saveAndSubmitFourth() {
            this.form2.save = true;
            this.form2.questionId = this.quiz.questions[this.questionOrder - 1].id;
            this.form2.post(this.route('quiz-submission.fourth.store'));
        },
        filteredAnswerSubmission() {
            let id = this.questionId;
            let temp = this.quizSubmission.answer_submissions.filter(function (item) {
                return item.question_id == id;
            });
            return temp;
        },
        answerIdExists(answerId) {
            let temp = false;
            if (this.filteredAnswerSubmission().length) {
                temp = this.filteredAnswerSubmission()[0].answer_id == answerId ? true : false;
            } else {
                temp = false;
            }
            return temp;
        },
        saveSkills: async function () {
            this.skillForm.quiz_submission_id = this.quizSubmission.id;
            await axios.post('/save-skill', {
                chosenSkills: this.skillForm.chosenSkills,
                quiz_submission_id: this.skillForm.quiz_submission_id

            }).then(function (response) {
                this.form.save = true;
                this.form.post(this.route('quiz-submission.third.store'));
            }).catch(function (error) {
                    console.log(error);
                });
            ;
            // await this.skillForm.post(this.route('save-skill.store') , {
            //     preserveState: false,
            //     preserveScroll: false,
            //     onSuccess: () => {
            //         this.form.save = true;
            //         this.form.post(this.route('quiz-submission.third.store'));
            //     }
            // });
            this.skillChosen = true;
            this.showModal = false;

        },
        async saveSkillsFromModal() {
            this.skillForm.quiz_submission_id = this.quizSubmission.id;
            await this.skillForm.post(this.route('save-skill.store'), {
                preserveScroll: true,
                preserveState: true,
                resetOnSuccess: false,
                onFinish: () => {
                    this.form.save = true;
                    this.form.post(this.route('quiz-submission.third.store'));
                }
            });
            this.skillChosen = true;
            this.showModal = false;

        },
        shouldBeDisabled(id) {
            //lodash loop ton skillform.chosenSkills array

            return _.forEach(this.skillForm.chosenSkills, function (item) {
                if (item === id) {
                    return false;
                } else {
                    return true
                }
            });
        },
    },

});

</script>

<style scoped>

</style>
