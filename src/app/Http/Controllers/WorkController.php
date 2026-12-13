<?php

namespace App\Http\Controllers;

use App\Models\Work;
use Illuminate\Database\Eloquent\Collection;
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

    public function banners(): View
    {
        $works = $this->worksByGenre('banner');

        return view('works.genre.banners', compact('works'));
    }

    public function illustrations(): View
    {
        $works = $this->worksByGenre('illustration');

        return view('works.genre.illustrations', compact('works'));
    }

    public function webApps(): View
    {
        $works = $this->worksByGenre('web_app', ['flows']);

        return view('works.genre.web-apps', compact('works'));
    }

    public function others(): View
    {
        $works = $this->worksByGenre('other');

        return view('works.genre.others', compact('works'));
    }

    /**
     * @param  array<int, string>  $with
     * @return Collection<int, Work>
     */
    private function worksByGenre(string $genre, array $with = []): Collection
    {
        $query = Work::query()
            ->where('genre', $genre) // 実際のDBの値に合わせて調整
            ->orderBy('sort_order')
            ->latest('id');

        if ($with !== []) {
            $query->with($with);
        }

        return $query->get();
    }
}