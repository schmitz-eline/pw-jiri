<?php

namespace App\Http\Controllers;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = auth()->user()->projects()->orderBy('name')->get();
        return view('projects.index', compact('projects'));
    }
}
