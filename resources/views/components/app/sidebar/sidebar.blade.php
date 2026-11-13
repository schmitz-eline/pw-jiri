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
                    <x-app.sidebar.link href="{{ route('dashboard') }}">
                        <x-icons.dashboard width="16" height="16" color="var(--color-pale-oak)"/>
                        {{ __('common.sidebar.links.dashboard') }}
                    </x-app.sidebar.link>
                </li>
                <li>
                    <x-app.sidebar.link href="#">
                        <x-icons.date width="16" height="16" color="var(--color-pale-oak)"/>
                        {{ __('common.sidebar.links.exams') }}
                    </x-app.sidebar.link>
                </li>
                <li>
                    <x-app.sidebar.link href="#">
                        <x-icons.project width="16" height="14" color="var(--color-pale-oak)"/>
                        {{ __('common.sidebar.links.projects') }}
                    </x-app.sidebar.link>
                </li>
                <li>
                    <x-app.sidebar.link href="#">
                        <x-icons.contacts width="16" height="14" color="var(--color-pale-oak)"/>
                        {{ __('common.sidebar.links.contacts') }}
                    </x-app.sidebar.link>
                </li>
            </ul>
        </li>

        <li class="sidebar__menu__group">
            <span>{{ __('common.sidebar.group_titles.account') }}</span>
            <ul>
                <li>
                    <x-app.sidebar.link href="#">
                        <x-icons.settings width="16" height="16" color="var(--color-pale-oak)"/>
                        {{ __('common.sidebar.links.settings') }}
                    </x-app.sidebar.link>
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
