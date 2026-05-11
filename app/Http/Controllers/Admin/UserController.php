<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::query()->with('schoolClass')->latest()->get(),
            'classes' => SchoolClass::query()->orderBy('name')->get(),
        ]);
    }
}
