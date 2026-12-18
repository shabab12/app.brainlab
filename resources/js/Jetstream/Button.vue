<template>
    <button :type="type" class="px-4 py-2 inline-flex items-center bg-[#FF6600] border border-transparent text-sm text-white uppercase tracking-widest hover:bg-[#EE6E14] active:bg-[#EE6E14] disabled:opacity-25 transition">
        <slot></slot>
    </button>
</template>

<script>
    import { defineComponent } from 'vue'

    export default defineComponent({
        props: {
            type: {
                type: String,
                default: 'submit',
            },
        }
    })
</script>
