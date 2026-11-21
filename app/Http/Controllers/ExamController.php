<?php

namespace App\Http\Controllers;

use App\Models\Exam;

class ExamController extends Controller
{
    public function index() {
        $pastExams = auth()->user()->pastExams()->get();
        $upcomingExams = auth()->user()->upcomingExams()->get();
        $ongoingExams = auth()->user()->ongoingExams()->get();
        $draftExams = auth()->user()->draftExams()->get();

        return view(
            'exams.index',
            compact(
                'pastExams',
                'upcomingExams',
                'ongoingExams',
                'draftExams'
            )
        );
    }

    public function edit(Exam $exam)
    {
        return view('exams.edit', compact('exam'));
    }
}
