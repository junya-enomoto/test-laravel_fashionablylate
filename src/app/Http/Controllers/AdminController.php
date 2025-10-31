<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Category;
use Illuminate\Support\Facades\Response;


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

        $query = Contact::query()
            ->searchByKeyword($request->input('keyword'))
            ->searchByGender($request->input('gender'))
            ->searchByCategory($request->input('category_id'))
            ->searchByDate($request->input('date'));

        $contacts = $query->paginate(7);

        return view('admin', compact('contacts', 'categories'), ['showModal' => true]);
    }

    public function modal()
    {
        return view('livewire/contact-detail',['showModal' => true]);
    }

    public function export(Request $request)
    {
        $keyword = $request->input('keyword');
        $gender  = $request->input('gender');
        $category_id = $request->input('category_id');
        $date = $request->input('date');

        $query = Contact::with('category');

        if ($keyword) 
            {
                $query->searchByKeyword($keyword);
            }
        if ($gender !== null && $gender !== '00')
            {
                $query->searchByGender($gender);
            }
        if ($category_id) 
            {
                $query->searchByCategory($category_id);
            }
        if ($date)
            {
                $query->searchByDate($date);
            }

        $contacts = $query->get();

        $headers = 
        [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=contacts.csv",
            "Pragma" => "no-cache",
            "Cache-Control" => "no-store, no-cache, must-revalidate",
            "Expires" => "0"
        ];

        $columns = 
        [
            mb_convert_encoding('名前', 'SJIS', 'UTF-8'),
            mb_convert_encoding('性別', 'SJIS', 'UTF-8'),
            mb_convert_encoding('メール', 'SJIS', 'UTF-8'),
            mb_convert_encoding('お問い合わせの種類', 'SJIS', 'UTF-8'),
        ];

        $callback = function() use ($contacts, $columns) 
        {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

                foreach ($contacts as $contact) 
                {
                    $gender = '';
                    if ($contact->gender == 1) $gender = '男性';
                    elseif ($contact->gender == 2) $gender = '女性';
                    elseif ($contact->gender == 3) $gender = 'その他';

                    fputcsv($file, 
                    [
                        mb_convert_encoding($contact->first_name . ' ' . $contact->last_name, 'SJIS', 'UTF-8'),
                        mb_convert_encoding($gender, 'SJIS', 'UTF-8'),
                        mb_convert_encoding($contact->email, 'SJIS', 'UTF-8'),
                        mb_convert_encoding($contact->category->content, 'SJIS', 'UTF-8'),
                    ]);
                }
            fclose($file);
        };
        return Response::stream($callback, 200, $headers);
    }
}