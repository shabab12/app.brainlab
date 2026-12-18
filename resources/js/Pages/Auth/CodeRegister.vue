<template>
    <lab-shell title="تسجيل">
        <lab-card title="تسجيل">
            <form @submit.prevent="submit" class="lab-form-tight flex flex-col gap-3 lg:gap-5" novalidate>
                <lab-field id="name" label="الاسم بالكامل" v-model="form.name"
                           autocomplete="name" required autofocus :error="form.errors.name"/>

                <lab-field id="email" label="البريد الالكتروني" type="email" v-model="form.email" dir="ltr"
                           autocomplete="email" inputmode="email" required :error="form.errors.email"/>

                <lab-field id="phone" label="الجوال" type="tel" v-model="form.phone" dir="ltr"
                           autocomplete="tel" inputmode="tel" required :error="form.errors.phone"/>

                <lab-field id="password" label="كلمة المرور" type="password" v-model="form.password" dir="ltr"
                           autocomplete="new-password" required toggle :error="form.errors.password"/>

                <lab-field id="password_confirmation" label="تاكيد كلمة المرور" type="password" dir="ltr"
                           v-model="form.password_confirmation" autocomplete="new-password" required
                           :error="form.errors.password_confirmation"/>

                <lab-field id="code" label="الكود" v-model="form.code" dir="ltr"
                           autocomplete="one-time-code" required :error="form.errors.code"/>

                <div v-if="$page.props.jetstream.hasTermsAndPrivacyPolicyFeature" class="pt-1">
                    <lab-checkbox id="terms" name="terms" v-model:checked="form.terms">
                        اوافق علي
                        <a target="_blank" :href="route('terms.show')" class="underline underline-offset-4 hover:text-lab-link">الاحكام والشروط</a>
                        و<a target="_blank" :href="route('policy.show')" class="underline underline-offset-4 hover:text-lab-link">سياسة الخصوصية</a>
                    </lab-checkbox>
                    <p v-if="form.errors.terms" class="mt-2 text-sm text-red-600">{{ form.errors.terms }}</p>
                </div>

                <button type="submit" :disabled="form.processing"
                        class="h-[52px] w-full rounded-xl bg-lab-primary text-[19px] font-bold text-white transition hover:bg-lab-primary-dark focus:outline-none focus-visible:ring-4 focus-visible:ring-lab-primary/40 disabled:opacity-60 lg:h-[58px] lg:rounded-xl lg:text-[22px]">
                    {{ form.processing ? 'جارٍ إنشاء الحساب…' : 'إنشاء حساب' }}
                </button>

                <p class="text-[16px] text-lab-ink lg:text-[17px]">
                    لديك حساب سابق ؟
                    <Link :href="route('login.choice')" class="mr-2 font-bold text-lab-link underline underline-offset-4 hover:text-lab-primary-dark">ادخل الان</Link>
                </p>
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

    data() {
        return {
            form: this.$inertia.form({
                name: '',
                email: '',
                password: '',
                code: '',
                phone: '',
                role: 'student',
                password_confirmation: '',
                terms: false,
            }),
        }
    },

    methods: {
        submit() {
            this.form.post(this.route('register.code.store'), {
                onFinish: () => this.form.reset('password', 'password_confirmation'),
            })
        },
    },
})
</script>

<style scoped>
@media (max-width: 1023px) and (max-height: 720px) {
    .lab-form-tight {
        gap: 8px;
    }

    .lab-form-tight button[type=submit] {
        height: 44px;
    }
}
</style>
