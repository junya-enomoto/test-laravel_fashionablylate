<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ContactRequest;
use App\Models\User;
use App\Models\Category;
use App\Models\Contact;

class ContactController extends Controller
{
    public function showForm()
    {
        return view('register'); 
    }

    public function store(RegisterRequest $request)
    {
        User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->password),
        ]);
        session()->flash('register', '登録しました');
        return redirect('/register');
    }

    public function showConfirm()
    {
        $categories = Category::all();
        return view('confirm',['categories' => $categories]);
    }
    
    public function confirm(ContactRequest $request)
    {   
        $validatedData = $request->validated();

        $category = \App\Models\Category::find($validatedData['category_id']);

        $telParts = [
        $validatedData['tel_part1'] ?? '',
        $validatedData['tel_part2'] ?? '',
        $validatedData['tel_part3'] ?? ''
        ];
        
        $contactTel = array_filter($telParts) ? implode('-', $telParts) : '';

        $validatedData['tel'] = $contactTel;

        return view('show', [
            'contact' => $validatedData,
            'category' => $category,
        ]);
    }

    public function confirmStore(Request $request)
    {
        $validatedData = $request->all();

        Contact::create([
            'category_id' => $validatedData['category_id'],
            'first_name' => $validatedData['first_name'],
            'last_name' => $validatedData['last_name'],
            'gender' => $validatedData['gender'],
            'email' => $validatedData['email'],
            'tel' => $validatedData['tel'],
            'address' => $validatedData['address'],
            'building' => $validatedData['building'],
            'detail' => $validatedData['detail'],
        ]);

        return redirect()->route('thanks');
    }

    public function thanks()
    {
        return view('thanks');
    }
}