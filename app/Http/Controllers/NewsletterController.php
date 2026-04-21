<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\NewsletterRequest;
use App\Models\Newsletter;
use PhpParser\Node\Stmt\TryCatch;

class NewsletterController extends Controller
{

    // Ajouter une newsletter
    // public function createNewsletter (Newsletter $newsletters, $request){
    //     Newsletter::create([
    //         'email' => $request->email,
    //     ]);
    //         return redirect()->back()->with('success', 'votre email à bien été enregistré');
    // }
    public function createNewsletter(Request $request) {
    $existingEmail = Newsletter::where('email', $request->email)->first();
   
    if ($existingEmail) {
        return redirect()->back()->with('failure', 'Cet email est déjà enregistré.');
    }

    Newsletter::create([
        'email' => $request->email,
    ]);

    return redirect()->back()->with('success', 'Votre email a bien été enregistré.');
}



    // Afficher une newsletter
    public function showNewsletter()
    {
        $abonnes = Newsletter::all();
        return view('pagesadmin.newsletter', ['newsletter' => $abonnes]);
    }


    public function pagesadmin(){

        return view('layouts.pagesadmin');
    }
}
