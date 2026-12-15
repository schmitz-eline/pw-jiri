<?php

use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('common.exams.page_titles.index')]
class extends Component {

    #[\Livewire\Attributes\Url(except: '')]
    public string $search = '';

    #[Computed]
    public function pastExams(): Collection
    {
        return auth()->user()->pastExams()
            ->withCount(['students', 'evaluators', 'assignments'])
            ->where('name', 'like', '%' . $this->search . '%')
            ->get();
    }

    #[Computed]
    public function upcomingExams(): Collection
    {
        return auth()->user()->upcomingExams()
            ->withCount(['students', 'evaluators', 'assignments'])
            ->where('name', 'like', '%' . $this->search . '%')
            ->get();
    }

    #[Computed]
    public function ongoingExams(): Collection
    {
        return auth()->user()->ongoingExams()
            ->withCount(['students', 'evaluators', 'assignments'])
            ->where('name', 'like', '%' . $this->search . '%')
            ->get();
    }

    #[Computed]
    public function draftExams(): Collection
    {
        return auth()->user()->draftExams()
            ->withCount(['students', 'evaluators', 'assignments'])
            ->where('name', 'like', '%' . $this->search . '%')
            ->get();
    }
};
