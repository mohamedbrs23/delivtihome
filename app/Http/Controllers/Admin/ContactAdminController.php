<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactMessage;

class ContactAdminController extends Controller
{
    // Liste tous les messages
    public function index()
    {
         $this->checkAdmin();
        $messages = ContactMessage::latest()->paginate(10); // pagination 10 par page
        return view('admin.messages.index', compact('messages'));
    }

    // Voir un message en détail
    public function show($id)
    {
         $this->checkAdmin();
        $message = ContactMessage::findOrFail($id);
        return view('admin.messages.show', compact('message'));
    }

    // Supprimer un message
    public function destroy($id)
    {
         $this->checkAdmin();
        $message = ContactMessage::findOrFail($id);
        $message->delete();

        return redirect()->route('admin.messages.index')
                         ->with('success', 'Message supprimé avec succès !');
    }
    private function checkAdmin()
{
    if (!session('admin_logged')) {
        redirect()->route('admin.login')->send();
    }
}

}
