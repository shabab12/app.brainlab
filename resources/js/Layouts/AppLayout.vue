<template>
    <div class="flex flex-col h-screen">
        <Head :title="title"/>

        <jet-banner/>

        <div class="flex-grow">
            <!-- This example requires Tailwind CSS v2.0+ -->
            <nav class="bg-gradient-to-b from-[#0629AB] to-[#79C9FC]">
                <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
                    <div class="relative flex items-center h-16">
                        <div class="absolute inset-y-0 left-0 flex items-center lg:hidden">
                            <!-- Mobile menu button-->
                            <div class="-mr-2 flex items-center lg:hidden">
                                <button @click="showingNavigationDropdown = ! showingNavigationDropdown"
                                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                        <path
                                            :class="{'hidden': showingNavigationDropdown, 'inline-flex': ! showingNavigationDropdown }"
                                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6h16M4 12h16M4 18h16"/>
                                        <path
                                            :class="{'hidden': ! showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }"
                                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="flex-1 flex items-center lg:justify-around sm:justify-start">
                            <Link class="m-0 p-0">
                                <div class="hidden mx-4 lg:-my-px lg:ml-5 lg:flex">
                                    <Link :href="route('dashboard')">
                                        <jet-application-mark class="px-3 py-2"/>
                                    </Link>
                                </div>
                            </Link>
                            <div class="hidden md:block sm:ml-6">
                                <div class="flex text-lg items-center space-x-4">
                                    <div class="hidden mx-4 space-x-8 lg:-my-px lg:ml-10 lg:flex">
                                        <jet-nav-link class="text-lg font-kufi" :href="route('dashboard')" :active="route().current('dashboard')
                                        || route().current('quiz-submission.show')">
                                            {{ __('quizzes') }}
                                        </jet-nav-link>
                                    </div>
                                    <div class="hidden space-x-8 lg:-my-px lg:mx-10 lg:flex">
                                        <jet-nav-link class="text-lg font-kufi" :href="route('codes.index')"
                                                      :active="route().current('codes.index')">
                                            {{ __('codes') }}
                                        </jet-nav-link>
                                    </div>
                                    <div class="hidden space-x-8 lg:-my-px lg:mx-10 lg:flex">
                                        <jet-nav-link class="text-lg font-kufi" :href="route('contact-us.index')"
                                                      :active="route().current('contact-us.index')">
                                            {{ __('contact_us') }}
                                        </jet-nav-link>
                                    </div>
                                    <div class="hidden space-x-8 lg:-my-px lg:mx-10 lg:flex">
                                        <jet-nav-link class="text-lg font-kufi" :href="route('quiz.reports.index')"
                                                      :active="route().current('quiz.reports.index')">
                                            {{ __('reports') }}
                                        </jet-nav-link>
                                    </div>
                                    <div class="hidden space-x-8 lg:-my-px lg:mx-10 lg:flex">
                                        <jet-nav-link class="text-lg font-kufi" as="button" @click="logout">
                                            {{ __('logout') }}
                                        </jet-nav-link>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <slot name="below_navbar_image"></slot>

                </div>

                <!-- Mobile menu, show/hide based on menu state. -->
                <div class="lg:hidden" id="mobile-menu">

                    <!-- Responsive Navigation Menu -->
                    <div :class="{'block': showingNavigationDropdown, 'hidden': ! showingNavigationDropdown}"
                         class="lg:hidden">
                        <div class="pt-2 pb-3 space-y-1">
                            <jet-responsive-nav-link :href="route('dashboard')" :active="route().current('dashboard')">
                                {{ __('quizzes') }}
                            </jet-responsive-nav-link>
                            <div class="pt-2 pb-3 space-y-1">
                                <jet-responsive-nav-link :href="route('codes.index')"
                                                         :active="route().current('codes')">
                                    {{ __('codes') }}
                                </jet-responsive-nav-link>
                            </div>
                            <div class="pt-2 pb-3 space-y-1">
                                <jet-responsive-nav-link :href="route('contact-us.index')"
                                                         :active="route().current('contact-us.index')">
                                    {{ __('contact_us') }}
                                </jet-responsive-nav-link>
                            </div>
                            <div class="pt-2 pb-3 space-y-1">
                                <jet-responsive-nav-link :href="route('quiz.reports.index')"
                                                         :active="route().current('quiz.reports.index')">
                                    {{ __('reports') }}
                                </jet-responsive-nav-link>
                            </div>
                            <div class="pt-2 pb-3 space-y-1">
                                <jet-responsive-nav-link @click="logout">
                                    {{ __('logout') }}
                                </jet-responsive-nav-link>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Page Heading -->
            <header class="bg-gray-300 shadow" v-if="$slots.header">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <slot name="header"></slot>
                </div>
            </header>

            <!-- Page Content -->
            <main class=" flex-grow bg-white">
                <slot></slot>
            </main>
        </div>
        <footer class="bg-gradient-to-b from-[#0629AB] to-[#79C9FC]" aria-labelledby="footer-heading">
            <h2 id="footer-heading" class="sr-only">Footer</h2>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-center text-white items-center my-3">
                    <div v-html="footer.footer" class="font-kufi font-bold text-2xl"></div>
                </div>
            </div>
        </footer>

    </div>
</template>

<script>
import {defineComponent} from 'vue'
import JetApplicationMark from '@/Jetstream/ApplicationMark.vue'
import JetBanner from '@/Jetstream/Banner.vue'
import JetDropdown from '@/Jetstream/Dropdown.vue'
import JetDropdownLink from '@/Jetstream/DropdownLink.vue'
import JetNavLink from '@/Jetstream/NavLink.vue'
import JetResponsiveNavLink from '@/Jetstream/ResponsiveNavLink.vue'
import JetLabel from '@/Jetstream/Label.vue'
import {Head, Link} from '@inertiajs/inertia-vue3';

export default defineComponent({
    props: {
        title: String,
        templates:''
    },

    components: {
        Head,
        JetApplicationMark,
        JetBanner,
        JetDropdown,
        JetDropdownLink,
        JetNavLink,
        JetResponsiveNavLink,
        Link,
        JetLabel
    },

    data() {
        return {
            showingNavigationDropdown: false,
        }
    },
    mounted() {
    },
    methods: {
        switchToTeam(team) {
            this.$inertia.put(route('current-team.update'), {
                'team_id': team.id
            }, {
                preserveState: false
            })
        },

        logout() {
            this.$inertia.post(route('logout'));
        },
        log() {
        }
    },
    computed: {
        footer() {
            return JSON.parse(this.$page.props.footer.footer_text.attributes);
        }
    }
})
</script>
