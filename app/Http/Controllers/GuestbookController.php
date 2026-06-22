<?php

namespace App\Http\Controllers;

use App\Models\GuestbookEntry;
use Illuminate\Http\Request;

class GuestbookController extends Controller
{
    public function index()
    {
        $entries = GuestbookEntry::latest()->paginate(10);

        return view('guestbook.index', compact('entries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:150',
            'message' => 'required|string|max:1000',
        ]);

        GuestbookEntry::create($request->only(['name', 'email', 'message']));

        return redirect()->route('guestbook.index')
            ->with('success', 'Terima kasih, pesan Anda telah tercatat.');
    }
}
