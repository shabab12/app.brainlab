<template>
    <lab-shell title="الصفحة الرئيسية" mobile-hero>
        <div class="mx-auto w-full max-w-[540px] lg:mr-0 lg:ml-auto lg:max-w-[520px]">
            <p class="text-[30px] font-bold leading-tight text-lab-title lg:text-[64px]">مختبر الشخصية</p>
            <h1 class="mt-1 text-[34px] font-bold leading-tight text-lab-ink lg:mt-6 lg:text-[68px]">اكتشف عالمك</h1>

            <div class="mt-5 flex flex-col gap-3 lg:mt-14 lg:flex-row lg:gap-4">
                <Link :href="route('register.code')"
                      class="flex h-[54px] items-center lg:flex-1 justify-center rounded-xl border border-lab-primary bg-white/60 text-[19px] font-bold text-[#141640] transition hover:bg-white focus:outline-none focus-visible:ring-4 focus-visible:ring-lab-primary/40 lg:h-[58px] lg:text-[22px]">
                    تسجيل جديد
                </Link>
                <Link :href="route('counselor.login')"
                      class="flex h-[54px] items-center lg:flex-1 justify-center rounded-xl bg-lab-primary text-[19px] font-bold text-white transition hover:bg-lab-primary-dark focus:outline-none focus-visible:ring-4 focus-visible:ring-lab-primary/40 lg:h-[58px] lg:text-[22px]">
                    بوابة المستشارين
                </Link>
            </div>

            <p class="mt-5 text-[16px] text-lab-ink lg:mt-12 lg:text-[18px]">
                لديك حساب سابق ؟
                <Link :href="route('login.choice')" class="mr-2 font-bold text-lab-link underline underline-offset-4 hover:text-lab-primary-dark">ادخل من هنا</Link>
            </p>
        </div>
    </lab-shell>
</template>

<script>
import {defineComponent} from 'vue'
import {Link} from '@inertiajs/inertia-vue3'
import LabShell from '@/Components/Lab/LabShell.vue'

export default defineComponent({
    components: {LabShell, Link},
    props: {
        authenticatedUser: Object,
        availableQuizzes: Object,
        quizzes: Object,
        templates: null,
    },
})
</script>
