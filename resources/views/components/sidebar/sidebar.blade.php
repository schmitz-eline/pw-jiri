<nav class="app__sidebar">
    <x-ui.logo-link
        href="{{ route('dashboard') }}"
        title="{{ __('common.link_titles.back_dashboard') }}"
        text_color="text-linen"
        logo_color="var(--color-dusty-taupe)"
    />

    <ul class="sidebar__menu">
        <li class="sidebar__menu__group">
            <span>{{ __('common.sidebar.group_titles.nav') }}</span>
            <ul>
                <li>
                    <x-sidebar.link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                        <x-icons.dashboard width="16" height="16" color="var(--color-pale-oak)"/>
                        {{ __('common.sidebar.links.dashboard') }}
                    </x-sidebar.link>
                </li>
                <li>
                    <x-sidebar.link href="{{ route('exams.index') }}" :active="request()->routeIs('exams.*', 'evaluation.*')">
                        <x-icons.date width="16" height="16" color="var(--color-pale-oak)"/>
                        {{ __('common.sidebar.links.exams') }}
                    </x-sidebar.link>
                </li>
                <li>
                    <x-sidebar.link href="{{ route('projects.index') }}" :active="request()->routeIs('projects.*')">
                        <x-icons.project width="16" height="14" color="var(--color-pale-oak)"/>
                        {{ __('common.sidebar.links.projects') }}
                    </x-sidebar.link>
                </li>
                <li>
                    <x-sidebar.link href="{{ route('contacts.index') }}" :active="request()->routeIs('contacts.*')">
                        <x-icons.contacts width="16" height="14" color="var(--color-pale-oak)"/>
                        {{ __('common.sidebar.links.contacts') }}
                    </x-sidebar.link>
                </li>
            </ul>
        </li>

        <li class="sidebar__menu__group">
            <span>{{ __('common.sidebar.group_titles.account') }}</span>
            <ul>
                <li>
                    <x-sidebar.link href="{{ route('settings') }}" :active="request()->routeIs('settings')">
                        <x-icons.settings width="16" height="16" color="var(--color-pale-oak)"/>
                        {{ __('common.sidebar.links.settings') }}
                    </x-sidebar.link>
                </li>
                <li>
                    <x-form.form action="{{ route('logout') }}" method="POST">
                        <x-form.submit-btn class="sidebar__link">
                            <x-icons.logout width="16" height="16" color="var(--color-pale-oak)"/>
                            {{ __('common.actions.logout') }}
                        </x-form.submit-btn>
                    </x-form.form>
                </li>
            </ul>
        </li>
    </ul>
</nav>
