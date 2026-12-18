@if (count(\Laravel\Nova\Nova::resourcesForNavigation(request())))
    <h3 class="flex items-center font-normal text-white mb-6 text-base no-underline">
        <svg class="sidebar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
            <path fill="var(--sidebar-icon)"
                  d="M3 1h4c1.1045695 0 2 .8954305 2 2v4c0 1.1045695-.8954305 2-2 2H3c-1.1045695 0-2-.8954305-2-2V3c0-1.1045695.8954305-2 2-2zm0 2v4h4V3H3zm10-2h4c1.1045695 0 2 .8954305 2 2v4c0 1.1045695-.8954305 2-2 2h-4c-1.1045695 0-2-.8954305-2-2V3c0-1.1045695.8954305-2 2-2zm0 2v4h4V3h-4zM3 11h4c1.1045695 0 2 .8954305 2 2v4c0 1.1045695-.8954305 2-2 2H3c-1.1045695 0-2-.8954305-2-2v-4c0-1.1045695.8954305-2 2-2zm0 2v4h4v-4H3zm10-2h4c1.1045695 0 2 .8954305 2 2v4c0 1.1045695-.8954305 2-2 2h-4c-1.1045695 0-2-.8954305-2-2v-4c0-1.1045695.8954305-2 2-2zm0 2v4h4v-4h-4z"
            />
        </svg>
        <span class="sidebar-label">{{ __('Resources') }}</span>
    </h3>

    @if(auth()->user()->role == 'super_admin')
        <ul class="list-reset mb-8">
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'types'
                }
            }" class="text-white text-justify no-underline dim" dusk="types-resource-link">
                    {{__('label.types')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'quizzes'
                }
            }" class="text-white text-justify no-underline dim" dusk="quizzes-resource-link">
                    {{__('label.available_quizzes')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'domains'
                }
            }" class="text-white text-justify no-underline dim" dusk="domains-resource-link">
                    {{__('label.domains')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'symbols'
                }
            }" class="text-white text-justify no-underline dim" dusk="symbols-resource-link">
                    {{__('label.symbols')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'skills'
                }
            }" class="text-white text-justify no-underline dim" dusk="skills-resource-link">
                    {{__('label.skills')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'domain-reports'
                }
            }" class="text-white text-justify no-underline dim" dusk="domain-reports-resource-link">
                    {{__('label.domain_reports')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'symbol-reports'
                }
            }" class="text-white text-justify no-underline dim" dusk="symbol-reports-resource-link">
                    {{__('label.symbol_reports')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'quiz-submissions'
                }
            }" class="text-white text-justify no-underline dim" dusk="quiz-submissions-resource-link">
                    {{__('label.quiz_submissions')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'codes'
                }
            }" class="text-white text-justify no-underline dim" dusk="codes-resource-link">
                    {{__('label.codes')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'teams'
                }
            }" class="text-white text-justify no-underline dim" dusk="teams-resource-link">
                    {{__('label.teams')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'users'
                }
            }" class="text-white text-justify no-underline dim" dusk="users-resource-link">
                    {{__('label.users')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'invitations'
                }
            }" class="text-white text-justify no-underline dim" dusk="invitations-resource-link">
                    {{__('label.invitations')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'quiz-invitations'
                }
            }" class="text-white text-justify no-underline dim" dusk="quiz-invitations-resource-link">
                    {{__('label.quiz_invitations')}}
                </router-link>
            </li>
        </ul>
    @endif
    @if(auth()->user()->role == 'team_owner')
        <ul class="list-reset mb-8">
            <li class="leading-tight mb-4 ml-8 text-sm">
                <a href="/nova/resources/teams/{{auth()->user()->team_id}}"
                   class="text-white text-justify no-underline dim">
                    {{__('label.my_team')}}
                </a>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'users'
                }
            }" class="text-white text-justify no-underline dim" dusk="users-resource-link">
                    {{__('label.users')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'codes'
                }
            }" class="text-white text-justify no-underline dim" dusk="codes-resource-link">
                    {{__('label.codes')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'invitations'
                }
            }" class="text-white text-justify no-underline dim" dusk="invitations-resource-link">
                    {{__('label.invitations')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'quiz-submissions'
                }
            }" class="text-white text-justify no-underline dim" dusk="quiz-submissions-resource-link">
                    {{__('label.quiz_submissions')}}
                </router-link>
            </li>
        </ul>
    @endif
    @if(auth()->user()->role == 'counselor')
        <ul class="list-reset mb-8">
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'users'
                }
            }" class="text-white text-justify no-underline dim" dusk="users-resource-link">
                    {{__('label.users')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'codes'
                }
            }" class="text-white text-justify no-underline dim" dusk="codes-resource-link">
                    {{__('label.codes')}}
                </router-link>
            </li>
            <li class="leading-tight mb-4 ml-8 text-sm">
                <router-link :to="{
                name: 'index',
                params:{
                    resourceName: 'quiz-submissions'
                }
            }" class="text-white text-justify no-underline dim" dusk="quiz-submissions-resource-link">
                    {{__('label.quiz_submissions')}}
                </router-link>
            </li>
        </ul>
    @endif


@endif
