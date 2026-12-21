<?php

use App\Models\Exam;
use App\Models\Participation;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('common.exams.implementations.page_title')]
class extends Component {

    public Exam $exam;
    public Participation $participation;

    use AuthorizesRequests;
};
