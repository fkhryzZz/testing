<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoteController extends Controller
{
    /**
     * Menampilkan halaman utama catatan harian.
     */
    public function index(): View
    {
        $notes = Note::latest()->get();

        return view('notes.index', compact('notes'));
    }

    /**
     * Menyimpan catatan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Note::create($validated);

        return redirect()->route('notes.index')->with('success', 'Catatan berhasil ditambahkan!');
    }

    /**
     * Menghapus catatan dari database.
     */
    public function destroy(Note $note): RedirectResponse
    {
        $note->delete();

        return redirect()->route('notes.index')->with('success', 'Catatan berhasil dihapus!');
    }
}
