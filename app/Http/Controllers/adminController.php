<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class adminController extends Controller
{
    public function index()
    {
        return view("admin.main");
    }
    public function addUser()
    {
        return view("admin.addUser");
    }
    public function editUser()
    {
        return view("admin.editUser");
    }
}
