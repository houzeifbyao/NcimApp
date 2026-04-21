<?php

namespace App\Http\Controllers;
use App\Models\Article;

use Illuminate\Http\Request;

class detailsController extends Controller
{
    public function php()
    {
           $phpArticles = Article::where('categorie', 'FORMATION EN PHP/LARAVEL')->get();
           return view('detailsphp',['phpArticles' => $phpArticles]);
    }

    public function flutter(){
        $flutterArticles = Article::where('categorie', 'FORMATION EN FLUTTER/DART')->get();
        return view('detailsflutter',[ 'flutterArticles' => $flutterArticles,]);
    }

    public function kotlin(){
        $kotlinArticles = Article::where('categorie', 'FORMATION EN KOTLIN')->get();
        return view('detailskotlin',['kotlinArticles' => $kotlinArticles]);
    }

    public function bureau(){
        $bureauArticles = Article::where('categorie', 'FORMATION EN BUREAUTIQUE')->get();
        return view('detailsbureau',['bureauArticles' => $bureauArticles,]);
    }

    public function intro(){
        $introArticles = Article::where('categorie', 'FORMATION EN INTRODUCTION A LA CYBER SECURITE')->get();
        return view('detailsintro',['introArticles' => $introArticles]);
    }

    public function camera(){
        $cameraArticles = Article::where('categorie', 'FORMATION EN CAMERA DE SURVEILLANCE')->get();
        return view('detailscamera',['cameraArticles' => $cameraArticles]);
    }

    public function reseaux(){
        $reseauxArticles = Article::where('categorie', 'FORMATION EN RESEAUX INFORMATIQUE')->get();
        return view('detailsreseaux',['reseauxArticles' => $reseauxArticles]);
    }

    public function spring(){
        $springArticles = Article::where('categorie', 'FORMATION EN JAVA/SPRING BOOT')->get();
        return view('detailsspring',['springArticles' => $springArticles]);
    }
}
