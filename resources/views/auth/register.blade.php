<x-layouts.auth title="{{ __('common.register.page_title') }}">
    <main class="auth__main-content">
        <x-auth.heading-and-logo heading="{{ __('common.register.heading') }}"/>
        <x-auth.desc>{{ __('common.register.description') }}</x-auth.desc>

        <x-form action="{{ route('register.store') }}" method="POST" class="auth__form">
            <x-form.input-w-label
                label="{{ __('common.form.labels.first_name') }}"
                type="text"
                name="first_name"
                id="first-name"
                placeholder="{{ __('common.form.placeholders.first_name') }}"
            />

            <x-form.input-w-label
                label="{{ __('common.form.labels.last_name') }}"
                type="text"
                name="last_name"
                id="last-name"
                placeholder="{{ __('common.form.placeholders.last_name') }}"
            />

            <x-form.input-w-label
                label="{{ __('common.form.labels.email') }}"
                type="email"
                name="email"
                id="email"
                placeholder="{{ __('common.form.placeholders.email') }}"
            />

            <x-form.input-w-label
                label="{{ __('common.form.labels.password') }}"
                type="password"
                name="password"
                id="password"
                placeholder="{{ __('common.form.placeholders.password') }}"
            />

            <x-form.input-w-label
                label="{{ __('common.form.labels.password_confirmation') }}"
                type="password"
                name="password_confirmation"
                id="password-confirmation"
                placeholder="{{ __('common.form.placeholders.password') }}"
            />

            <x-form.submit-btn class="btn--default">
                {{ __('common.actions.register') }}
            </x-form.submit-btn>
        </x-form>

        <p class="auth__redirect">
            {{ __('common.register.redirect') }}&nbsp;
            <x-auth.redirect-link href="{{ route('login') }}">
                {{ __('common.actions.login') }}
            </x-auth.redirect-link>
        </p>
    </main>
</x-layouts.auth>
