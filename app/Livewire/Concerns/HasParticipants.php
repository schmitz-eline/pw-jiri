<?php

namespace App\Livewire\Concerns;

use App\Enums\ExamStatus;
use App\Models\Contact;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;

/**
 * @method void authorizeExamChange(string $ability)
 */
trait HasParticipants
{
    public string $students_search = '';

    public string $evaluators_search = '';

    private function searchContacts(string $term): Collection
    {
        $selected_ids = collect($this->form->students)->pluck('id')
            ->merge(
                collect($this->form->evaluators)->pluck('id')
            );

        return auth()->user()->contacts()
            ->whereNotIn('id', $selected_ids)
            ->where(function ($query) use ($term) {
            $query->where('first_name', 'like', $term)
                ->orWhere('last_name', 'like', $term)
                ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", [$term])
                ->orWhereRaw("CONCAT(last_name, ' ', first_name) LIKE ?", [$term]);
        })->orderBy('last_name')
            ->orderBy('first_name')
            ->limit(10)
            ->get();
    }

    #[Computed]
    public function availableStudents(): Collection
    {
        if (strlen(trim($this->students_search)) < 2) {
            return collect();
        }

        return $this->searchContacts(
            '%' . trim($this->students_search) . '%'
        );
    }

    #[Computed]
    public function availableEvaluators(): Collection
    {
        if (strlen(trim($this->evaluators_search)) < 2) {
            return collect();
        }

        return $this->searchContacts(
            '%' . trim($this->evaluators_search) . '%'
        );
    }

    public function addStudent(string $contact_id): void
    {
        $this->authorizeExamChange('updateParticipants');
        $this->addContact($contact_id, 'students');
    }

    public function addEvaluator(string $contact_id): void
    {
        $this->authorizeExamChange('updateParticipants');
        $this->addContact($contact_id, 'evaluators');
    }

    public function removeStudent(string $contact_id): void
    {
        $this->authorizeExamChange('updateParticipants');
        $this->removeContact($contact_id, 'students');
    }

    public function removeEvaluator(string $contact_id): void
    {
        $this->authorizeExamChange('updateParticipants');
        $this->removeContact($contact_id, 'evaluators');
    }

    private function addContact(string $contact_id, string $target): void
    {
        $contact = auth()->user()->contacts()->findOrFail($contact_id);

        if (collect($this->form->{$target})->contains('id', $contact->id)) {
            return;
        }

        $this->form->{$target}[] = [
            'id' => $contact->id,
            'full_name' => mb_strtoupper($contact->last_name, 'UTF-8') . ' ' . $contact->first_name,
            'email' => $contact->email,
            'participation_id' => null
        ];

        $this->students_search = '';
        $this->evaluators_search = '';
    }

    private function removeContact(string $contact_id, string $target): void
    {
        $this->authorizeExamChange('updateParticipants');

        $contact = collect($this->form->{$target})
            ->firstWhere('id', $contact_id);

        if (!$contact) {
            return;
        }

        if (
            $this->form->exam?->status === ExamStatus::Ongoing
            && !empty($contact['participation_id'])
        ) {
            return;
        }

        $this->form->{$target} = collect($this->form->{$target})
            ->reject(
                fn($student) => $student['id'] === $contact_id
            )
            ->values()
            ->toArray();
    }
}
