<template>
    <Link :href="'/'">
        <h2 class="text-xl font-bold">براين لاب</h2>
    </Link>
</template>

<script>
    import { defineComponent } from 'vue'
    import { Link } from '@inertiajs/inertia-vue3';

    export default defineComponent({
        components: {
            Link,
        },
    })
</script>
