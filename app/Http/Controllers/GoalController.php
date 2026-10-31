<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Goal;

class GoalController extends Controller
{
    //
    public function activeGoals()
    {
        return auth()->user()->goals()->where('status', 'active')->orderBy('deadline')->get();
    }
}
