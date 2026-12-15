<?php

use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('common.projects.page_titles.index')]
class extends Component {

    #[\Livewire\Attributes\Url(except: '')]
    public string $search = '';

    #[Computed]
    public function projects(): Collection
    {
        return auth()->user()->projects()
            ->with('resources')
            ->withCount(['exams'])
            ->where('name', 'like', '%' . $this->search . '%')
            ->get();
    }
};
