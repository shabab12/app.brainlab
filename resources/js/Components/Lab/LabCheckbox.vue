<template>
    <label :for="id" class="inline-flex cursor-pointer items-center gap-3 text-[15px] text-lab-ink/80 lg:text-[16px]">
        <input :id="id" type="checkbox" :name="name" :checked="checked"
               @change="$emit('update:checked', $event.target.checked)"
               class="h-5 w-5 shrink-0 cursor-pointer rounded border-lab-ink accent-[#111] focus:ring-2 focus:ring-lab-primary">
        <span><slot/></span>
    </label>
</template>

<script>
import {defineComponent} from 'vue'

export default defineComponent({
    props: {
        id: {type: String, required: true},
        name: {type: String, default: null},
        checked: {type: Boolean, default: false},
    },
    emits: ['update:checked'],
})
</script>
