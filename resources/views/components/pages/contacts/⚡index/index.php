<?php

use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('common.contacts.page_titles.index')]
class extends Component {

    use WithPagination;

    #[\Livewire\Attributes\Url(except: '')]
    public string $search = '';

    #[\Livewire\Attributes\Url(as: 'sort')]
    public string $column = 'last_name';

    #[\Livewire\Attributes\Url(as: 'order')]
    public string $order = 'asc';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $column): void
    {
        $this->resetPage();

        if ($this->column === $column) {
            $this->order = $this->order === 'asc' ? 'desc' : 'asc';
        } else {
            $this->column = $column;
            $this->order = 'asc';
        }
    }

    #[Computed]
    public function contacts(): LengthAwarePaginator
    {
        $secondary_sort = $this->column === 'last_name' ? 'first_name' : 'last_name';

        return auth()->user()->contacts()
            ->with('exams')
            ->where(function ($query) {
            $term = '%' . $this->search . '%';

            $query->where('first_name', 'like', $term)
                ->orWhere('last_name', 'like', $term)
                ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", [$term])
                ->orWhereRaw("CONCAT(last_name, ' ', first_name) LIKE ?", [$term]);
        })->reorder()
            ->orderBy($this->column, $this->order)
            ->orderBy($secondary_sort, $this->order)
            ->paginate(10);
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
