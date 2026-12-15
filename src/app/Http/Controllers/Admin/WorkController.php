<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Work;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkController extends Controller
{
    public function index(): View
    {
        $works = class_exists(Work::class)
            ? Work::query()->orderBy('sort_order')->orderByDesc('id')->get()
            : collect();

        return view('admin.works.index', [
            'works' => $works,
        ]);
    }

    public function create(): View
    {
        return view('admin.works.create');
    }

    public function store(Request $request): RedirectResponse
    {
        return redirect()->route('admin.works.index');
    }

    public function edit(Work $work): View
    {
        return view('admin.works.edit', [
            'work' => $work,
        ]);
    }

    public function update(Request $request, Work $work): RedirectResponse
    {
        return redirect()->route('admin.works.index');
    }

    public function destroy(Work $work): RedirectResponse
    {
        return redirect()->route('admin.works.index');
    }
}