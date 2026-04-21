<?php

namespace App\Http\Controllers;
use App\Models\Message;
use Illuminate\Http\Request;

class messageController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'entreprise' => 'required|string|max:255',
        'tel' => 'required|string|max:20',
        'email' => 'required|email|max:255',
        'message' => 'required|string',
    ]);

    $Messagerie = new Message();
    $Messagerie->nom = $request->input('nom');
    $Messagerie->entreprise = $request->input('entreprise');
    $Messagerie->tel = $request->input('tel');
    $Messagerie->email = $request->input('email');
    $Messagerie->message = $request->input('message');
    $Messagerie->etatMessage = 1;
    $Messagerie->save();


    $Messagerie = Message::where('etatMessage', 1)->get();
    return redirect()->route('contact', ['Messagerie' => $Messagerie])->with('success', 'Le message a été envoyé avec succès.');
}


}
