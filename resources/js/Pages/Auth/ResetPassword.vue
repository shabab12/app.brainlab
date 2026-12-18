<template>
    <lab-shell title="اعادة ضبط كلمة السر" mobile-hero>
        <lab-card title="اعادة ضبط كلمة السر">
            <form @submit.prevent="submit" class="flex flex-col gap-4 lg:gap-6" novalidate>
                <lab-field id="email" label="البريد الالكتروني" type="email" v-model="form.email" dir="ltr"
                           autocomplete="email" inputmode="email" required :error="form.errors.email"/>

                <lab-field id="password" label="كلمة المرور الجديدة" type="password" v-model="form.password" dir="ltr"
                           autocomplete="new-password" required autofocus toggle :error="form.errors.password"/>

                <lab-field id="password_confirmation" label="تاكيد كلمة المرور" type="password" dir="ltr"
                           v-model="form.password_confirmation" autocomplete="new-password" required
                           :error="form.errors.password_confirmation"/>

                <button type="submit" :disabled="form.processing"
                        class="h-[52px] w-full rounded-xl bg-lab-primary text-[19px] lg:text-[22px] font-bold text-white transition hover:bg-lab-primary-dark focus:outline-none focus-visible:ring-4 focus-visible:ring-lab-primary/40 disabled:opacity-60 lg:h-[58px] lg:rounded-xl">
                    {{ form.processing ? 'جارٍ الحفظ…' : 'حفظ كلمة السر الجديدة' }}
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

export default defineComponent({
    components: {LabShell, LabCard, LabField},

    props: {
        email: String,
        token: String,
    },

    data() {
        return {
            form: this.$inertia.form({
                token: this.token,
                email: this.email,
                password: '',
                password_confirmation: '',
            }),
        }
    },

    methods: {
        submit() {
            this.form.post(this.route('password.update'), {
                onFinish: () => this.form.reset('password', 'password_confirmation'),
            })
        },
    },
})
</script>
