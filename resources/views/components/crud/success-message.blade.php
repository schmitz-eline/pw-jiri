<div
    x-data="{
        show: false,
        message: '',
        timeout: null,

        showToast(message) {
            this.message = message;
            this.show = true;

            clearTimeout(this.timeout);

            this.timeout = setTimeout(() => {
                this.show = false;
            }, 4000);
        },

        init() {
            @if(session()->has('success-message'))
                const toast = @js(session('success-message'));
                this.showToast(toast.message);
            @endif
        }
    }"
    role="status"
    aria-live="polite"
    aria-atomic="true"

    x-on:success-message.window="showToast($event.detail.message)"
    x-show="show"
    x-cloak
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-x-10"
    x-transition:enter-end="opacity-100 translate-x-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-x-0"
    x-transition:leave-end="opacity-0 translate-x-10"
    class="fixed flex right-5 bottom-5 z-50"
>
    <div class="font-semibold text-2xl p-3 rounded-sm bg-tea-green block w-100">
        <p x-text="message"></p>
    </div>
</div>
