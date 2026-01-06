<?php

namespace App\Http\Controllers;

use App\Models\student_info;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {

        //Statement
        return view('welcome');
    }

    public function show($id)
    {
        return view('about', ['data' => $id]);
    }

    public function test()
    {
        return view('test');
    }

    public function crud()
    {
        return view('crud');
    }
    public function insert(Request $req)
    {
        // $email =  $req->email;
        // $contact =  $req->contact;
        // $address =  $req->address;

        //Model Object
        $tabl = new student_info();       
        $tabl::create($req->all());
        
    }
}
