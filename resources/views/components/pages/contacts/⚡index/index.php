<?php

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('common.contacts.page_titles.index')]
class extends Component {

    use AuthorizesRequests;

    public string $search = '';

    public array $sorts = [
        'last_name' => 'asc',
        'first_name' => 'asc'
    ];

    public string $primary_sort = 'last_name';

    public function sortBy(string $column): void
    {
        if (!array_key_exists($column, $this->sorts)) {
            return;
        }

        $this->sorts[$column] = $this->sorts[$column] === 'asc' ? 'desc' : 'asc';
        $this->primary_sort = $column;
    }

    #[Computed]
    public function contacts(): Collection
    {
        $secondary_sort = $this->primary_sort === 'last_name' ? 'first_name' : 'last_name';

        return auth()->user()->contacts()->where(function ($query) {
            $term = '%' . $this->search . '%';

            $query->where('first_name', 'like', $term)
                ->orWhere('last_name', 'like', $term)
                ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", [$term])
                ->orWhereRaw("CONCAT(last_name, ' ', first_name) LIKE ?", [$term]);
        })->reorder()
            ->orderBy($this->primary_sort, $this->sorts[$this->primary_sort])
            ->orderBy($secondary_sort, $this->sorts[$secondary_sort])
            ->get();
    }

    public function delete(string $id): void
    {
        $contact = auth()->user()->contacts()->findOrFail($id);
        $this->authorize('delete', $contact);
        $contact->delete();
        $this->dispatch(
            'success-message',
            message: __('common.modal_messages.contact_deleted')
        );
    }
};
