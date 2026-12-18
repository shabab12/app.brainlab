<template>
    <div class="lab-field flex flex-col gap-1.5 lg:gap-2">
        <div class="flex items-center justify-between">
            <label :for="id" class="text-[15px] text-lab-ink/80 lg:text-[18px]">{{ label }}</label>
            <button v-if="type === 'password' && toggle" type="button" @click="revealed = !revealed"
                    class="flex items-center gap-2 text-[15px] text-lab-muted hover:text-lab-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-lab-primary rounded">
                <span>{{ revealed ? 'اخفاء' : 'اظهار' }}</span>
                <svg v-if="revealed" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.1A9.8 9.8 0 0112 5c5 0 9 4.5 10 7-.4 1-1.2 2.3-2.4 3.5M6.2 6.2C4.2 7.6 2.7 9.6 2 12c1 2.5 5 7 10 7 1.6 0 3.1-.4 4.4-1.1"/>
                </svg>
                <svg v-else xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12c1-2.5 5-7 10-7s9 4.5 10 7c-1 2.5-5 7-10 7S3 14.5 2 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>
        <input :id="id"
               :type="inputType"
               :value="modelValue"
               @input="$emit('update:modelValue', $event.target.value)"
               :autocomplete="autocomplete"
               :required="required"
               :autofocus="autofocus"
               :dir="dir"
               :inputmode="inputmode"
               :aria-invalid="error ? 'true' : null"
               :aria-describedby="error ? id + '-error' : null"
               class="lab-input h-12 w-full rounded-xl border bg-white/70 px-4 text-[16px] text-lab-ink outline-none transition focus:bg-white focus:ring-4 focus:ring-lab-primary/25 lg:h-[54px] lg:rounded-xl"
               :class="error ? 'border-red-400 focus:border-red-400' : 'border-lab-field lg:border-lab-line focus:border-lab-primary'">
        <p v-if="error" :id="id + '-error'" class="text-sm text-red-600">{{ error }}</p>
    </div>
</template>

<script>
import {defineComponent} from 'vue'

export default defineComponent({
    props: {
        id: {type: String, required: true},
        label: {type: String, required: true},
        modelValue: {type: [String, Number], default: ''},
        type: {type: String, default: 'text'},
        error: {type: String, default: ''},
        autocomplete: {type: String, default: null},
        required: {type: Boolean, default: false},
        autofocus: {type: Boolean, default: false},
        toggle: {type: Boolean, default: false},
        dir: {type: String, default: null},
        inputmode: {type: String, default: null},
    },
    emits: ['update:modelValue'],
    data() {
        return {revealed: false}
    },
    computed: {
        inputType() {
            return this.type === 'password' && this.revealed ? 'text' : this.type
        },
    },
})
</script>

<style scoped>
/* Short phones (e.g. iPhone SE) – keep long forms within one screen. */
@media (max-width: 1023px) and (max-height: 720px) {
    .lab-field {
        gap: 4px;
    }

    .lab-input {
        height: 40px;
    }
}
</style>
