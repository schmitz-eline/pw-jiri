<?php

namespace App\Http\Controllers;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = auth()->user()->contacts()->orderBy('last_name')->get();
        return view('contacts.index', compact('contacts'));
    }
}
