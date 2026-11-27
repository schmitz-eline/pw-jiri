<?php

use App\Models\Exam;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('common.exams.page_titles.edit')]
class extends Component {
    public Exam $exam;
};
