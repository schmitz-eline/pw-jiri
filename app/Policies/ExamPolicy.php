<?php

namespace App\Policies;

use App\Enums\ExamStatus;
use App\Models\Exam;
use App\Models\User;

class ExamPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Exam $exam): bool
    {
        return $user->id === $exam->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Exam $exam): bool
    {
        return $user->id === $exam->user_id
            && in_array(
                $exam->status,
                [
                    ExamStatus::Draft,
                    ExamStatus::Upcoming
                ],
                true
            );
    }

    /**
     * Determine whether the user can update the model participants.
     */
    public function updateParticipants(User $user, Exam $exam): bool
    {
        return $user->id === $exam->user_id
            && in_array(
                $exam->status,
                [
                    ExamStatus::Draft,
                    ExamStatus::Upcoming,
                    ExamStatus::Ongoing
                ],
                true
            );
    }

    /**
     * Determine whether the user can update the model status.
     */
    public function transition(User $user, Exam $exam): bool
    {
        return $user->id === $exam->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Exam $exam): bool
    {
        return $user->id === $exam->user_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Exam $exam): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Exam $exam): bool
    {
        return false;
    }
}
