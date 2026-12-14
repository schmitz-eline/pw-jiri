@props([
    'contacts',
    'column',
    'order' => 'asc'
])

@if($contacts->isNotEmpty())
    <div class="table-container">
        <table>
            <caption class="sr-only">{{ __('common.contacts.table.caption') }}</caption>
            <thead>
            <tr>
                <th
                    scope="col"
                    aria-sort="{{ $column === 'last_name' ? (($order ?: 'asc') === 'asc' ? 'ascending' : 'descending') : 'none' }}"
                >
                    <button
                        type="button"
                        wire:click="sortBy('last_name')"
                        class="flex items-center gap-2 cursor-pointer"
                    >
                        {{ __('common.contacts.table.columns.last_name') }}
                        <span
                            aria-hidden="true"
                            class="{{ $column === 'last_name' ? 'bg-linen' : '' }} text-ash-brown text-[14px] p-1 rounded-lg"
                        >
                            {{ ($order ?: 'asc') === 'asc' ? 'A→Z' : 'Z→A' }}
                        </span>
                    </button>
                </th>
                <th
                    scope="col"
                    aria-sort="{{ $column === 'first_name' ? (($order ?: 'asc') === 'asc' ? 'ascending' : 'descending') : 'none' }}"
                >
                    <button
                        type="button"
                        wire:click="sortBy('first_name')"
                        class="flex items-center gap-2 cursor-pointer"
                    >
                        {{ __('common.contacts.table.columns.first_name') }}
                        <span
                            aria-hidden="true"
                            class="{{ $column === 'first_name' ? 'bg-linen' : '' }} text-ash-brown text-[14px] p-1 rounded-lg"
                        >
                            {{ ($order ?: 'asc') === 'asc' ? 'A→Z' : 'Z→A' }}
                        </span>
                    </button>
                </th>
                <th scope="col">{{ __('common.contacts.table.columns.email') }}</th>
                <th scope="col"><span class="sr-only">{{ __('common.contacts.table.columns.actions') }}</span></th>
            </tr>
            </thead>
            <tbody>
            @foreach($contacts as $contact)
                <tr wire:key="contact-{{ $contact->id }}">
                    <td>{{ $contact->last_name }}</td>
                    <td>{{ $contact->first_name }}</td>
                    <td>
                        <a
                            href="mailto:{{ $contact->email }}"
                            title="{{ __('common.contacts.table.aria_labels.email', ['full_name' => mb_strtoupper($contact->last_name, 'UTF-8') . ' ' . $contact->first_name]) }}"
                            aria-label="{{ __('common.contacts.table.aria_labels.email', ['full_name' => $contact->last_name . ' ' . $contact->first_name]) }}"
                            class="text-ash-brown underline"
                        >
                            {{ $contact->email }}
                        </a>
                    </td>
                    <td class="actions">
                        <a
                            href="{{ route('contacts.edit', $contact) }}"
                            wire:navigate
                            title="{{ __('common.contacts.table.aria_labels.show', ['full_name' => mb_strtoupper($contact->last_name,'UTF-8') . ' ' . $contact->first_name]) }}"
                            aria-label="{{ __('common.contacts.table.aria_labels.show', ['full_name' => $contact->last_name . ' ' . $contact->first_name]) }}"
                            class="block"
                        >
                            <x-icons.show width="28" height="28" color="var(--color-ash-brown)"
                                          bg="var(--color-linen)"/>
                        </a>

                        <x-ui.delete-btn-w-confirm-modal
                            message="{{ __('common.modal_messages.delete_contact') }}"
                            :action="'delete(\'' . $contact->id . '\')'"
                            title="{{ __('common.contacts.table.aria_labels.delete', ['full_name' => mb_strtoupper($contact->last_name, 'UTF-8') . ' ' . $contact->first_name]) }}"
                            aria-label="{{ __('common.contacts.table.aria_labels.delete', ['full_name' => $contact->last_name . ' ' . $contact->first_name]) }}"
                        >
                            <x-icons.trash width="28" height="28" color="var(--color-ash-brown)"
                                           bg="var(--color-soft-blush)"/>
                        </x-ui.delete-btn-w-confirm-modal>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@else
    <p class="secondary-title">{{ __('common.contacts.table.empty_text') }}</p>
@endif
