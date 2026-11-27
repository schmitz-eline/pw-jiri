<x-layouts.auth title="{{ __('common.request_password_reset_link.page_title') }}">
    <main class="auth__main-content">
        <x-auth.heading-and-logo heading="{{ __('common.request_password_reset_link.heading') }}"/>
        <x-auth.desc>{{ __('common.request_password_reset_link.description') }}</x-auth.desc>

        @if (session('status'))
            <p class="feedback">
                {{ session('status') }}
            </p>
        @endif

        <x-form.form action="{{ route('password.email') }}" method="POST" class="auth__form">
            <x-form.input-w-label
                label="{{ __('common.form.labels.email') }}"
                type="email"
                name="email"
                id="email"
                placeholder="{{ __('common.form.placeholders.email') }}"
            />

            <x-form.submit-btn class="btn--default">
                {{ __('common.actions.send_reset_link') }}
            </x-form.submit-btn>
        </x-form.form>
    </main>
</x-layouts.auth>
