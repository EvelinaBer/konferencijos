<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\Http\Request;

class ConferenceController extends Controller
{
    /**
     * Display a list of all conferences.
     */
    public function index()
    {
        $conferences = Conference::orderBy('date')->get();

        return view('conferences.index', compact('conferences'));
    }

    /**
     * Show the form for creating a new conference.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created conference.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display a single conference.
     */
    public function show(Conference $conference)
    {
        return view('conferences.show', compact('conference'));
    }

    /**
     * Show the form for editing a conference.
     */
    public function edit(Conference $conference)
    {
        //
    }

    /**
     * Update the conference.
     */
    public function update(Request $request, Conference $conference)
    {
        //
    }

    /**
     * Remove the conference.
     */
    public function destroy(Conference $conference)
    {
        //
    }
}