<x-layouts.auth title="{{ __('common.reset_password.page_title') }}">
    <main class="auth__main-content">
        <x-auth.heading-and-logo heading="{{ __('common.reset_password.heading') }}"/>
        <x-auth.desc>{{ __('common.reset_password.description') }}</x-auth.desc>

        <x-form.form action="{{ route('password.update') }}" method="POST" class="auth__form">
            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <x-form.input-w-label
                label="{{ __('common.form.labels.email') }}"
                type="email"
                name="email"
                id="email"
                placeholder="{{ __('common.form.placeholders.email') }}"
            />

            <x-form.input-w-label
                label="{{ __('common.form.labels.new_password') }}"
                type="password"
                name="password"
                id="password"
                placeholder="{{ __('common.form.placeholders.password') }}"
            />

            <x-form.input-w-label
                label="{{ __('common.form.labels.new_password_confirmation') }}"
                type="password"
                name="password_confirmation"
                id="password-confirmation"
                placeholder="{{ __('common.form.placeholders.password') }}"
            />

            <x-form.submit-btn class="btn--default">
                {{ __('common.actions.reset_password') }}
            </x-form.submit-btn>
        </x-form.form>
    </main>
</x-layouts.auth>
