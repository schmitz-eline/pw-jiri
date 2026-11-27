<x-layouts.auth title="{{ __('common.login.page_title') }}">
    <main class="auth__main-content">
        <x-auth.heading-and-logo heading="{{ __('common.login.heading') }}"/>
        <x-auth.desc>{{ __('common.login.description') }}</x-auth.desc>

        <x-form.form action="{{ route('login.store') }}" method="POST" class="auth__form">
            <x-form.input-w-label
                label="{{ __('common.form.labels.email') }}"
                type="email"
                name="email"
                id="email"
                placeholder="{{ __('common.form.placeholders.email') }}"
            />

            <div class="flex flex-col gap-3">
                <x-form.input-w-label
                    label="{{ __('common.form.labels.password') }}"
                    type="password"
                    name="password"
                    id="password"
                    placeholder="{{ __('common.form.placeholders.password') }}"
                />

                <x-auth.redirect-link href="{{ route('password.request') }}" class="auth__redirect">
                    {{ __('common.login.forgot_password') }}
                </x-auth.redirect-link>
            </div>

            <x-form.submit-btn class="btn--default">
                {{ __('common.actions.login') }}
            </x-form.submit-btn>
        </x-form.form>

        <p class="auth__redirect">
            {{ __('common.login.redirect') }}&nbsp;
            <x-auth.redirect-link href="{{ route('register') }}">
                {{ __('common.actions.register') }}
            </x-auth.redirect-link>
        </p>
    </main>
</x-layouts.auth>
