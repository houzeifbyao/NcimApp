<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function showAnnonce()
    {
        $articles = Article::all();
        return view('pagesadmin.listannonce', compact('articles'));
    }

    public function formation(){
        $articles = Article::all();
        return view('Formation',compact('articles'));
    }

    public function contact(){
        return view('contact');
    }

    public function Home(){
        return view('Home');
    }

    public function createAnnonce()
    {
        return view('pagesadmin.sendAnnonce');
    }


    public function storeAnnonce(Request $request)
    {
        $request->validate([
            'titre' => 'required',
            'date' => 'required',
            'description' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $article = new Article();
        $article->image = $request->input('image');
        $article->titre = $request->input('titre');
        $article->date = $request->input('date');
        $article->description = $request->input('description');

        // if ($request->hasFile('image')) {
        //     $file_name_image = $request->image->store("articlesImages");
        //     $article->image = $file_name_image;
        // }

        if ($request->hasFile('image')) {
            $file_image = $request->file('image');
            $file_name_image = "images" . time() . '_' . $file_image->getClientOriginalName();
            $file_image->move(public_path('articlesImages'), $file_name_image);
            $article->image = $file_name_image;
        }
        $article->save();
        return back()->with('success', 'Article ajouté avec succès');
    }


    public function destroyAnnonce($id)
    {
        $article = Article::find($id);
        if (!$article) {
            return back()->with('error', 'L\'article n\'existe pas.');
        }
        if ($article->image) {
            Storage::delete('public/articlesImages/' . $article->image);
        }
        $article->delete();
        return back()->with("success", "Article supprimé");
    }

    public function updateAnnonce(Request $request, $id)
    {
        $request->validate([
            'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $article = Article::find($id);

        if (!$article) {
            return back()->with('error', 'Article non trouvé');
        }

        if ($request->hasFile('image')) {
            $file_name_image = $request->image->store("articlesImages");
            $oldImagePath = public_path($article->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
            $article->image = $file_name_image;
        }

        $article->titre = $request->input('titre');
        $article->date = $request->input('date');
        $article->description = $request->input('description');

        $article->save();

        return back()->with('success', 'Article mis à jour avec succès');
    }
}
