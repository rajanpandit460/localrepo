<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function getUser($rajan)
    {
        return view('admin.layouts.demo', ['var' => $rajan]);
    }
}   