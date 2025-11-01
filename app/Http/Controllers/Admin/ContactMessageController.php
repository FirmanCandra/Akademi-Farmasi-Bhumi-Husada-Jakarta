<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::latest()->paginate(20);
        return view('admin.messages.index', compact('messages'));
    }
    public function show(ContactMessage $message)
    {
        if (!$message->is_read) $message->update(['is_read' => true]);
        return view('admin.messages.show', compact('message'));
    }
    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('ok', 'Pesan dihapus.');
    }
    public function reply(Request $r, ContactMessage $message)
    {
        $r->validate(['reply' => 'required']);
        $message->update(['replied_at' => now()]);
        return back()->with('ok', 'Balasan dicatat.');
    }
    public function markRead(\App\Models\ContactMessage $message)
    {
        if (!$message->is_read) $message->update(['is_read' => true]);
        return back()->with('ok', 'Pesan ditandai dibaca.');
    }
}
