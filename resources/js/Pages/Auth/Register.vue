<template>
    <public-layout>
        <div class="py-12 pb-30">
            <div class="bg-white overflow-hidden py-2 px-4">
                <div class="flex justify-center items-center">
                    <div dir="rtl">
                        <Head title="Accept Invitation"/>
                        <jet-validation-errors class="mb-4"/>

                        <form @submit.prevent="submit">
                            <div>
                                <jet-label for="name" :value="__('name')" class="block font-kufi mb-2"/>
                                <jet-input id="name" type="text" class="form-control font-kufi form-input form-input-bordered w-full"
                                           v-model="form.name" required autofocus
                                           autocomplete="name"/>
                            </div>

                            <div class="mt-4">
                                <jet-label for="email" :value="__('email')" class="block font-kufi mb-2"/>
                                <jet-input id="email" type="email"
                                           class="form-control form-input font-kufi form-input-bordered w-full"
                                           :value="email" disabled required/>
                            </div>
                            <div class="mt-4">
                                <jet-label for="phone" :value="__('phone')" class="block font-kufi mb-2"/>
                                <jet-input id="phone" type="text"
                                           class="form-control form-input font-kufi form-input-bordered w-full"
                                           v-model="form.phone" required/>
                            </div>

                            <div class="mt-4">
                                <jet-label for="password" :value="__('password')" class="block font-kufi mb-2"/>
                                <jet-input id="password" type="password"
                                           class="form-control form-input font-kufi form-input-bordered w-full"
                                           v-model="form.password"
                                           required
                                           autocomplete="new-password"/>
                            </div>

                            <div class="mt-4">
                                <jet-label for="password_confirmation" :value="__('password_confirm')"
                                           class="block font-kufi mb-2"/>
                                <jet-input id="password_confirmation" type="password"
                                           class="form-control form-kufi form-input-bordered w-full"
                                           v-model="form.password_confirmation" required autocomplete="new-password"/>
                            </div>

                            <div class="mt-4" v-if="$page.props.jetstream.hasTermsAndPrivacyPolicyFeature">
                                <jet-label for="terms" class="block font-kufi mb-2">
                                    <div class="flex items-center">
                                        <jet-checkbox name="terms" id="terms" v-model:checked="form.terms"/>

                                        <div class="mx-2">
                                            {{ __('i_agree_to') }} <a target="_blank" :href="route('terms.show')"
                                                                      class="underline font-kufi text-sm text-[#FF6600]">{{
                                                __('terms_and_conditions')
                                            }}
                                        </a> {{ __('and') }} <a target="_blank" :href="route('policy.show')"
                                                                class="underline font-kufi text-sm text-[#FF6600] ">
                                            {{ __('privacy_policy') }}
                                        </a>
                                        </div>
                                    </div>
                                </jet-label>
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <Link :href="route('login')" class="underline font-kufi text-sm text-gray-600 hover:text-gray-900">

                                </Link>

                                <jet-button class="my-4 btn btn-default font-kufi btn-primary"
                                            :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    {{ __('accept_invitation') }}
                                </jet-button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </public-layout>
</template>

<script>
import {defineComponent} from 'vue'
import JetAuthenticationCard from '@/Jetstream/AuthenticationCard.vue'
import JetAuthenticationCardLogo from '@/Jetstream/AuthenticationCardLogo.vue'
import JetButton from '@/Jetstream/Button.vue'
import JetInput from '@/Jetstream/Input.vue'
import JetCheckbox from '@/Jetstream/Checkbox.vue'
import JetLabel from '@/Jetstream/Label.vue'
import JetValidationErrors from '@/Jetstream/ValidationErrors.vue'
import {Head, Link} from '@inertiajs/inertia-vue3';
import PublicLayout from "@/Layouts/PublicLayout";

export default defineComponent({
    components: {
        Head,
        PublicLayout,
        JetAuthenticationCard,
        JetAuthenticationCardLogo,
        JetButton,
        JetInput,
        JetCheckbox,
        JetLabel,
        JetValidationErrors,
        Link,
    },
    props: {
        email: '',
        invitation: Object,
    },
    data() {
        return {

            form: this.$inertia.form({
                name: '',
                email: this.email,
                password: '',
                phone: '',
                role: this.invitation.role,
                password_confirmation: '',
                terms: false,
            })
        }
    },

    methods: {
        submit() {
            this.form.post(this.route('accept-invitation.store'));
        }
    },

})
</script>
