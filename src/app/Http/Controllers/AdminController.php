<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Category;

class AdminController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $contacts = Contact::paginate(7);
        return view('admin',compact('contacts','categories'),['showModal' => true]); 
    }

    public function search(Request $request)
    {
        $categories = Category::all();

        $contacts = Contact::query()
            ->searchByKeyword($request->input('keyword'))
            ->searchByGender($request->input('gender'))
            ->searchByCategory($request->input('category_id'))
            ->searchByDate($request->input('date'))
            ->paginate(7);

        return view('admin', compact('contacts', 'categories'), ['showModal' => true]);
    }

    public function modal()
    {
        return view('livewire/contact-detail',['showModal' => true]);
    }

}