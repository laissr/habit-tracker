<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function index(): View
    {
        return view('home');
    }

    public function dashboard(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $habits = $user->habits()->get();

        return view('dashboard', compact('habits'));
    }
}