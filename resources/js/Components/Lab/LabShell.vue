<template>
    <div dir="rtl" class="lab-fit bg-white font-plex text-lab-ink flex flex-col overflow-hidden lg:grid lg:grid-cols-[minmax(0,1fr)_minmax(0,1.04fr)] lg:overflow-visible">
        <Head :title="title"/>

        <section class="relative overflow-hidden lg:order-1 lg:min-h-screen"
                 :class="mobileHero ? 'flex-none' : 'flex-1 min-h-0 overflow-y-auto lg:overflow-hidden'">
            <div class="lab-blob pointer-events-none absolute" aria-hidden="true"></div>

            <Link :href="route('home.index')"
                  class="absolute top-4 right-5 z-20 lg:top-8 lg:right-12"
                  :class="mobileHero ? 'hidden lg:block' : ''">
                <img src="/images/v2/logo.png" alt="BrainLab مختبر الشخصية" class="lab-logo h-10 w-auto lg:h-[60px]">
            </Link>

            <div class="lab-content relative z-10 flex min-h-full w-full flex-col justify-center px-5 lg:px-12 lg:py-28"
                 :class="mobileHero ? 'lab-content--hero pt-5' : 'lab-content--plain pt-16'">
                <slot/>
            </div>
        </section>

        <aside class="lab-hero relative lg:order-2 lg:sticky lg:top-0 lg:block lg:h-screen"
               :class="mobileHero ? 'order-first flex-1 min-h-[140px]' : 'hidden'">
            <picture>
                <source media="(min-width: 1024px)" srcset="/images/v2/hero.jpg">
                <img src="/images/v2/hero-sm.jpg" alt=""
                     class="absolute inset-0 h-full w-full object-cover object-[70%_32%] lg:object-center">
            </picture>
            <Link v-if="mobileHero" :href="route('home.index')" class="lab-hero-logo absolute top-4 right-4 z-10 lg:hidden">
                <img src="/images/v2/logo.png" alt="BrainLab مختبر الشخصية" class="h-10 w-auto">
            </Link>
        </aside>

        <lab-whatsapp class="fixed bottom-6 left-6 hidden lg:flex"/>
        <lab-whatsapp class="lab-whatsapp-mobile fixed left-4 flex lg:hidden"/>
    </div>
</template>

<script>
import {defineComponent} from 'vue'
import {Head, Link} from '@inertiajs/inertia-vue3'
import LabWhatsapp from '@/Components/Lab/LabWhatsapp.vue'

export default defineComponent({
    components: {Head, Link, LabWhatsapp},
    props: {
        title: {type: String, default: 'مختبر الشخصية'},
        mobileHero: {type: Boolean, default: false},
    },
})
</script>

<style scoped>
.lab-hero {
    background: linear-gradient(90deg, #373159 0%, #533061 100%);
}

.lab-hero-logo {
    padding: 4px 8px;
    border-radius: 12px;
    background: radial-gradient(closest-side, rgba(255, 255, 255, .92), rgba(255, 255, 255, .55) 70%, rgba(255, 255, 255, 0));
}

/* The soft lavender sail behind the content, drawn from the mockups' top-left corner. */
.lab-blob {
    top: -12%;
    left: -6%;
    width: 62%;
    height: 82%;
    background: linear-gradient(180deg, #e9e5ff 0%, #f3f1ff 55%, rgba(250, 249, 255, 0) 100%);
    border-radius: 0 46% 18% 0 / 0 28% 12% 0;
    transform: skewX(-21deg);
    transform-origin: top left;
}

@media (max-width: 1023px) {
    /* Phones: the page is exactly one screen tall; the hero image gives up space instead of the page scrolling. */
    .lab-fit {
        height: 100vh;
        height: 100dvh;
    }

    .lab-content {
        padding-bottom: max(20px, env(safe-area-inset-bottom));
    }

    .lab-blob {
        top: -4%;
        left: -18%;
        width: 70%;
        height: 60%;
    }

    /* Phones: the button sits at the very bottom-left of the screen. */
    .lab-whatsapp-mobile {
        bottom: max(12px, env(safe-area-inset-bottom));
    }

    /* Hero pages reserve a strip under the content for it; the hero image shrinks to make room. */
    .lab-content--hero {
        padding-bottom: calc(max(12px, env(safe-area-inset-bottom)) + 64px);
    }

    /* The sign-up form has no hero to give up space, so it ends on a short right-aligned line
       and the button sits beside that line instead, clear of the submit button above. */
    .lab-content--plain {
        padding-bottom: max(32px, env(safe-area-inset-bottom));
    }
}

@media (max-width: 1023px) and (max-height: 720px) {
    .lab-content--plain {
        padding-top: 40px;
        padding-bottom: max(28px, env(safe-area-inset-bottom));
    }

    .lab-whatsapp-mobile {
        bottom: max(8px, env(safe-area-inset-bottom));
        width: 40px;
        height: 40px;
    }

    .lab-logo {
        height: 32px;
    }
}

@media (min-width: 1024px) {
    .lab-fit {
        min-height: 100vh;
    }
}
</style>
