<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $notesCount = $user->notes()->count();
        $categoriesCount = $user->categories()->count();
        $filesCount = $user->files()->count();

        $deadlineNotes = $user->notes()
            ->where('is_completed', false)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<=', Carbon::today()->addDays(3))
            ->orderBy('due_date', 'asc')
            ->get();

        return view('home', [
            'notesCount' => $notesCount,
            'categoriesCount' => $categoriesCount,
            'filesCount' => $filesCount,
            'deadlineNotes' => $deadlineNotes,
            'today' => Carbon::today(),
        ]);
    }
}
