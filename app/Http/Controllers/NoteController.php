<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Notes;
use Illuminate\Http\Request;

class NoteController extends Controller
{

    public function index()
    {
        $note = Note::query()->orderBy('created_at', 'desc')->paginate();
        return view('note.Index', [
            'note' => $note,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('note.Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'note_title' => 'required|unique:notes,note_title',
            'notes' => 'required',
        ]);
        Note::create([
            'note_title' => $validated['note_title'],
            'notes' => $validated['notes'],
        ]);
        return redirect()->route('note.create')->with('message', "Inserted Successfully");
    }


    public function show(Note $note)
    {

        return view('note.view', [
            'id' => $note
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Note $note)
    {
        return view('note.Edit', [
            'note' => $note,
        ]);
    }

    public function update(Request $request, Note $note)
    {

        $validated = $request->validate([
            'note_title' => 'required',
            'notes' => 'required',
        ]);
        $note->update([
            'note_title' => $validated['note_title'],
            'notes' => $validated['notes'],
        ]);
        return redirect()->route('note.index')->with('message', "Data updated successfully");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Note $note)
    {
        $note->delete();
        return redirect()->route('note.index')->with('message', "Data deleted successfully");
    }
}
