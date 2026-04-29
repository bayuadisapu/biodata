<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        // Only admin can see the inbox
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $messages = \App\Models\ContactMessage::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.messages.index', compact('messages'));
    }

    public function show($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $message = \App\Models\ContactMessage::findOrFail($id);
        
        // Mark as read if it was unread
        if ($message->status === 'unread') {
            $message->status = 'read';
            $message->save();
        }

        return view('pages.messages.show', compact('message'));
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $message = \App\Models\ContactMessage::findOrFail($id);
        $message->delete();

        return redirect()->route('messages.index')->with('success', 'Pesan berhasil dihapus.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        \App\Models\ContactMessage::create([
            'user_id' => auth()->id(),
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Pesan Anda telah terkirim ke administrator. Kami akan segera menghubungi Anda.');
    }
}
