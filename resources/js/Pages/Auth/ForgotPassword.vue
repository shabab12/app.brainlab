<template>
    <lab-shell title="هل نسيت كلمة السر" mobile-hero>
        <lab-card>
            <div v-if="status" class="flex flex-col items-center py-6 text-center" role="status">
                <span class="flex h-20 w-20 items-center justify-center rounded-full bg-lab-primary text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-9 w-9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 13l2.5-7.5A2 2 0 018.4 4h7.2a2 2 0 011.9 1.5L20 13v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 13h4l1.5 2.5h5L16 13h4M9 8h6M9.5 10.5h5"/>
                    </svg>
                </span>
                <h1 class="mt-10 text-[30px] text-lab-ink">تصفح ايميلك الخاص</h1>
                <p class="mt-8 max-w-sm text-[20px] leading-relaxed text-lab-muted">
                    لقد أرسلنا رابط إعادة ضبط كلمة السر إلى بريدك الالكتروني، تصفحه الآن
                </p>
                <Link :href="route('login')" class="mt-10 text-[17px] font-bold text-lab-link underline underline-offset-4">العودة لتسجيل الدخول</Link>
            </div>

            <template v-else>
                <h1 class="text-center text-[24px] text-lab-ink lg:text-[34px]">هل نسيت كلمة السر</h1>
                <p class="mx-auto mt-3 max-w-sm text-center text-[16px] leading-relaxed text-lab-muted lg:mt-4 lg:text-[18px]">
                    ادخل البريد الالكتروني الذي تريد استرجاع كلمة السر عليه
                </p>

                <form @submit.prevent="submit" class="mt-6 flex flex-col gap-4 lg:mt-10 lg:gap-6" novalidate>
                    <lab-field id="email" label="البريد الالكتروني" type="email" v-model="form.email" dir="ltr"
                               autocomplete="email" inputmode="email" required autofocus :error="form.errors.email"/>

                    <button type="submit" :disabled="form.processing"
                            class="h-[52px] w-full rounded-xl bg-lab-primary text-[19px] lg:text-[22px] font-bold text-white transition hover:bg-lab-primary-dark focus:outline-none focus-visible:ring-4 focus-visible:ring-lab-primary/40 disabled:opacity-60 lg:h-[58px] lg:rounded-xl">
                        {{ form.processing ? 'جارٍ الإرسال…' : 'اعادة ضبط كلمة السر' }}
                    </button>

                    <Link :href="route('login')" class="text-center text-[17px] text-lab-ink underline underline-offset-4 hover:text-lab-link">العودة لتسجيل الدخول</Link>
                </form>
            </template>
        </lab-card>
    </lab-shell>
</template>

<script>
import {defineComponent} from 'vue'
import {Link} from '@inertiajs/inertia-vue3'
import LabShell from '@/Components/Lab/LabShell.vue'
import LabCard from '@/Components/Lab/LabCard.vue'
import LabField from '@/Components/Lab/LabField.vue'

export default defineComponent({
    components: {LabShell, LabCard, LabField, Link},

    props: {
        status: String,
    },

    data() {
        return {
            form: this.$inertia.form({email: ''}),
        }
    },

    methods: {
        submit() {
            this.form.post(this.route('password.email'))
        },
    },
})
</script>
