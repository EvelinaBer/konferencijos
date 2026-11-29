<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConferenceRequest;
use App\Models\Conference;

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
        return view('conferences.create');
    }

    /**
     * Store a newly created conference.
     */
    public function store(ConferenceRequest $request)
    {
        Conference::create($request->validated());

        return redirect()
            ->route('conferences.index')
            ->with('success', __('messages.conferences.messages.created'));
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
        return view('conferences.edit', compact('conference'));
    }

    /**
     * Update the conference.
     */
    public function update(ConferenceRequest $request, Conference $conference)
    {
        $conference->update($request->validated());

        return redirect()
            ->route('conferences.index')
            ->with('success', __('messages.conferences.messages.updated'));
    }

    /**
     * Remove the conference.
     */
    public function destroy(Conference $conference)
    {
        $conference->delete();

        return redirect()
            ->route('conferences.index')
            ->with('success', __('messages.conferences.messages.deleted'));
    }
}