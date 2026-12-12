<?php

namespace App\Http\Controllers;

use App\Models\Work;
use Illuminate\View\View;

class WorkController extends Controller
{
    public function index(): View
    {
        $works = Work::query()
            ->orderBy('sort_order')
            ->latest('id')
            ->get();

        return view('works.index', compact('works'));
    }

    public function show(Work $work): View
    {
        $work->load('flows');

        return view('works.show', compact('work'));
    }
}