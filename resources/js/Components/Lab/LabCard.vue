<template>
    <div class="mx-auto w-full max-w-[540px] lg:mr-0 lg:ml-auto lg:rounded-[28px] lg:border lg:border-lab-line lg:bg-white/55 lg:px-10 lg:py-16 lg:backdrop-blur-[2px]">
        <h1 v-if="title" class="lab-card-title mb-4 text-center text-[24px] font-normal text-lab-ink lg:mb-10 lg:text-[34px]">
            <span class="lg:hidden">{{ mobileTitle || title }}</span>
            <span class="hidden lg:inline">{{ title }}</span>
        </h1>
        <slot/>
    </div>
</template>

<script>
import {defineComponent} from 'vue'

export default defineComponent({
    props: {
        title: {type: String, default: ''},
        mobileTitle: {type: String, default: ''},
    },
})
</script>

<style scoped>
@media (max-width: 1023px) and (max-height: 720px) {
    .lab-card-title {
        margin-bottom: 4px;
        font-size: 20px;
    }
}
</style>
