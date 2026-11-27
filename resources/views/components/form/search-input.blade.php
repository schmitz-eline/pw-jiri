<form action="#" method="GET" class="search-form">
    <label for="search" class="sro">{{ __('common.form.labels.search') }}</label>
    <input
        type="search"
        id="search"
        name="search"
        wire:model.live="search"
        placeholder="{{ __('common.form.placeholders.search') }}"
    />
    <x-icons.search width="20" height="20" color="var(--color-dusty-taupe)"/>
</form>
