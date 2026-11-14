<?php

namespace App\Http\Controllers;

class ExamController extends Controller
{
    public function index() {
        $exams = auth()->user()->exams()->orderByDesc('date')->get();
        return view('exams.index', compact('exams'));
    }
}
