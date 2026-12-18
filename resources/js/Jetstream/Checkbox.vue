<template>
    <input type="checkbox" :value="value" v-model="proxyChecked"
           class="rounded border-[#FF6600] text-[#FF6600] shadow-sm focus:border-[#FF6600] focus:ring focus:ring-[#FF6600] focus:ring-opacity-50">
</template>

<script>
import { defineComponent } from 'vue'

export default defineComponent({
    emits: ['update:checked'],

    props: {
        checked: {
            type: [Array, Boolean],
            default: false,
        },
        value: {
            default: null,
        },
    },

    computed: {
        proxyChecked: {
            get() {
                return this.checked;
            },

            set(val) {
                this.$emit("update:checked", val);
            },
        },
    },
})
</script>
