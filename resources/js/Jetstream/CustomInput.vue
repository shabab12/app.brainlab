<template>
    <input class="border-gray-300 bg-gray-100 rounded-md focus:ring focus:ring-opacity-50 shadow-sm" placeholder="إكتب هنا" :value="modelValue" @input="$emit('update:modelValue', $event.target.value)" ref="input">
</template>

<script>
import { defineComponent } from 'vue'

export default defineComponent({
    props: ['modelValue'],

    emits: ['update:modelValue'],

    methods: {
        focus() {
            this.$refs.input.focus()
        }
    }
})
</script>
