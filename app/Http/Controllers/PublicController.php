<?php

namespace App\Http\Controllers;

use App\Models\Dessert;

class PublicController extends Controller
{
    public function index()
    {
        $desserts = Dessert::latest()->get();
        $kategoris = Dessert::select('kategori')->distinct()->pluck('kategori');
        return view('public.index', compact('desserts', 'kategoris'));
    }
}