<template>
    <div class="flex flex-col h-screen">
        <Head :title="title"/>

        <jet-banner/>

        <div class="flex-grow">
            <!-- This example requires Tailwind CSS v2.0+ -->
            <nav class="bg-gradient-to-b from-[#0629AB] to-[#79C9FC]">
                <div class="w-full mx-auto px-2 sm:px-6 lg:px-8 flex">
                    <div class="relative flex items-center h-24">
                        <div class="absolute inset-y-0 left-0 flex items-center lg:hidden">
                            <!-- Mobile menu button-->
                        </div>
                        <div class="flex-1 flex items-center lg:justify-start sm:justify-start">
                            <Link class="m-0 p-0">
                                <div class="hidden mx-4 lg:-my-px lg:flex">
                                    <Link  :href="route('home.index')">
                                        <jet-application-mark  class="px-3 py-2" />
                                    </Link>
                                </div>
                            </Link>
                        </div>
                    </div>
                    <slot name="below_navbar_image"></slot>
                </div>
            </nav>
            <!-- Page Heading -->
            <header class="bg-white shadow" v-if="$slots.header">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <slot name="header"></slot>
                </div>
            </header>

            <!-- Page Content -->
            <main class="bg-white">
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
import {Head, Link} from '@inertiajs/inertia-vue3';

export default defineComponent({
    props: {
        title: String,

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
    },

    data() {
        return {
            showingNavigationDropdown: false,
        }
    },
    mounted(){
        console.log(this.title)
    },
    methods: {
        switchToTeam(team) {
            this.$inertia.put(route('current-team.update'), {
                'team_id': team.id
            }, {
                preserveState: false
            })
        },
        //visit home page inertia route
        visitHome() {
            this.$inertia.visit('/');
        },

        logout() {
            this.$inertia.post(route('logout'));
        },
        log() {
            console.log("clicked");

        },
        //redirect to a non inertia route
        redirect() {
            this.$inertia.visit('/nova');
        },
    },
    computed: {
        footer() {
            return JSON.parse(this.$page.props.footer.footer_text.attributes);
        }
    }
})
</script>
