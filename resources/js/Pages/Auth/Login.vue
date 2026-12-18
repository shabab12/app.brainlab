<template>
    <lab-shell title="دخول العملاء" mobile-hero>
        <lab-card title="دخول العملاء" mobile-title="دخول">
            <p v-if="status" class="mb-6 rounded-xl bg-green-50 px-4 py-3 text-center text-sm text-green-700">{{ status }}</p>

            <form @submit.prevent="submit" class="flex flex-col gap-4 lg:gap-6" novalidate>
                <lab-field id="email" label="البريد الالكتروني" type="email" v-model="form.email" dir="ltr"
                           autocomplete="email" inputmode="email" required autofocus :error="form.errors.email"/>

                <lab-field id="password" label="كلمة المرور" type="password" v-model="form.password" dir="ltr"
                           autocomplete="current-password" required toggle :error="form.errors.password"/>

                <div class="flex items-center justify-between gap-4">
                    <lab-checkbox id="remember" name="remember" v-model:checked="form.remember">ذكرني</lab-checkbox>
                    <Link v-if="canResetPassword" :href="route('password.request')"
                          class="text-[15px] text-lab-ink underline underline-offset-4 hover:text-lab-link lg:text-[17px]">
                        هل نسيت كلمة المرور
                    </Link>
                </div>

                <button type="submit" :disabled="form.processing"
                        class="h-[52px] w-full rounded-xl bg-lab-primary text-[19px] font-bold text-white transition hover:bg-lab-primary-dark focus:outline-none focus-visible:ring-4 focus-visible:ring-lab-primary/40 disabled:opacity-60 lg:h-[58px] lg:rounded-xl lg:text-[22px]">
                    {{ form.processing ? 'جارٍ الدخول…' : 'دخول' }}
                </button>
            </form>
        </lab-card>
    </lab-shell>
</template>

<script>
import {defineComponent} from 'vue'
import {Link} from '@inertiajs/inertia-vue3'
import LabShell from '@/Components/Lab/LabShell.vue'
import LabCard from '@/Components/Lab/LabCard.vue'
import LabField from '@/Components/Lab/LabField.vue'
import LabCheckbox from '@/Components/Lab/LabCheckbox.vue'

export default defineComponent({
    components: {LabShell, LabCard, LabField, LabCheckbox, Link},

    props: {
        canResetPassword: Boolean,
        status: String,
    },

    data() {
        return {
            form: this.$inertia.form({
                email: '',
                password: '',
                remember: false,
            }),
        }
    },

    methods: {
        submit() {
            this.form
                .transform(data => ({
                    ...data,
                    remember: this.form.remember ? 'on' : '',
                }))
                .post(this.route('login'), {
                    onFinish: () => this.form.reset('password'),
                })
        },
    },
})
</script>
