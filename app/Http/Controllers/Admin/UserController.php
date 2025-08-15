<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
public function index()
{
    // Query only customer role users
    $users = User::all();

    return view('admin.form.user', compact('users'));
}
}
