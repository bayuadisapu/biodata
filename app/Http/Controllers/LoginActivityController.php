<?php

namespace App\Http\Controllers;

use App\Models\LoginActivity;
use Illuminate\Http\Request;

class LoginActivityController extends Controller
{
    public function index()
    {
        $activities = LoginActivity::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('activities.index', compact('activities'));
    }

    public function userIndex()
    {
        $activities = LoginActivity::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('activities.user_index', compact('activities'));
    }
}
