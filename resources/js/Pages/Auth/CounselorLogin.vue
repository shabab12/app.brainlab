<template>
    <lab-shell title="دخول المستشارين" mobile-hero>
        <lab-card title="دخول المستشارين">
            <p v-if="generalError" class="mb-6 rounded-xl bg-red-50 px-4 py-3 text-center text-sm text-red-700" role="alert">{{ generalError }}</p>

            <form @submit.prevent="submit" class="flex flex-col gap-4 lg:gap-6" novalidate>
                <lab-field id="email" label="البريد الالكتروني" type="email" v-model="form.email" dir="ltr"
                           autocomplete="email" inputmode="email" required autofocus :error="errors.email"/>

                <lab-field id="password" label="كلمة المرور" type="password" v-model="form.password" dir="ltr"
                           autocomplete="current-password" required toggle :error="errors.password"/>

                <div class="flex items-center justify-between gap-4">
                    <lab-checkbox id="remember" name="remember" v-model:checked="form.remember">ذكرني</lab-checkbox>
                    <a :href="novaPath + '/password/reset'"
                       class="text-[15px] text-lab-ink underline underline-offset-4 hover:text-lab-link lg:text-[17px]">
                        هل نسيت كلمة المرور
                    </a>
                </div>

                <button type="submit" :disabled="processing"
                        class="h-[52px] w-full rounded-xl bg-lab-primary text-[19px] font-bold text-white transition hover:bg-lab-primary-dark focus:outline-none focus-visible:ring-4 focus-visible:ring-lab-primary/40 disabled:opacity-60 lg:h-[58px] lg:rounded-xl lg:text-[22px]">
                    {{ processing ? 'جارٍ الدخول…' : 'دخول' }}
                </button>
            </form>
        </lab-card>
    </lab-shell>
</template>

<script>
import {defineComponent} from 'vue'
import LabShell from '@/Components/Lab/LabShell.vue'
import LabCard from '@/Components/Lab/LabCard.vue'
import LabField from '@/Components/Lab/LabField.vue'
import LabCheckbox from '@/Components/Lab/LabCheckbox.vue'

export default defineComponent({
    components: {LabShell, LabCard, LabField, LabCheckbox},

    props: {
        novaPath: {type: String, default: '/nova'},
    },

    data() {
        return {
            form: {email: '', password: '', remember: false},
            errors: {},
            generalError: '',
            processing: false,
        }
    },

    methods: {
        // Nova's own login endpoint answers JSON to AJAX calls, so its validation and throttling stay in charge.
        async submit() {
            this.processing = true
            this.errors = {}
            this.generalError = ''

            try {
                await window.axios.post(this.novaPath + '/login', {
                    email: this.form.email,
                    password: this.form.password,
                    remember: this.form.remember ? 'on' : '',
                }, {headers: {Accept: 'application/json'}})

                window.location.href = this.novaPath
            } catch (error) {
                const response = error.response
                if (response && response.status === 422) {
                    const fields = response.data.errors || {}
                    this.errors = Object.fromEntries(Object.entries(fields).map(([key, messages]) => [key, messages[0]]))
                } else if (response && response.status === 429) {
                    this.generalError = 'محاولات كثيرة، يرجى المحاولة بعد قليل.'
                } else if (response && response.status === 419) {
                    this.generalError = 'انتهت صلاحية الصفحة، يرجى تحديث الصفحة والمحاولة مرة أخرى.'
                } else {
                    this.generalError = 'تعذر تسجيل الدخول الآن، يرجى المحاولة مرة أخرى.'
                }
                this.form.password = ''
            } finally {
                this.processing = false
            }
        },
    },
})
</script>
