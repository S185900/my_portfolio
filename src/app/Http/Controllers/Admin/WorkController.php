<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WorkRequest;
use App\Models\Work;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class WorkController extends Controller
{
    public function index(): View
    {
        $works = Work::query()
            ->latestFirst()
            ->get();

        return view('admin.works.index', [
            'works' => $works,
        ]);
    }

    public function create(): View
    {
        return view('admin.works.create');
    }

    public function store(WorkRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $isDraft = ($validated['action'] ?? 'save') === 'draft';
        $duration = $this->parseDuration($request->input('duration'));

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('works/thumbnails', 'public');
        }

        $work = DB::transaction(function () use ($request, $validated, $isDraft, $duration, $thumbnailPath) {
            $work = Work::create([
                'genre' => $validated['genre'] ?? 'others',
                'title' => $validated['title'] ?? '',
                'status' => $isDraft ? 'draft' : 'published',
                'about' => $validated['about'] ?? null,
                'point' => $validated['point'] ?? null,
                'type' => $validated['type'] ?? null,
                'duration_start' => $duration['duration_start'],
                'duration_end' => $duration['duration_end'],
                'tools' => $validated['tools'] ?? null,
                'target' => $validated['target'] ?? null,
                'purpose' => $validated['purpose'] ?? null,
                'information_architecture' => $validated['information_architecture'] ?? null,
                'design' => $validated['design'] ?? null,
                'list_image_path' => $thumbnailPath,
                'detail_image_path' => $thumbnailPath,
                'is_featured' => (bool) ($validated['is_featured'] ?? false),
                'sort_order' => $validated['sort_order'] ?? 0,
                'url' => $validated['url'] ?? null,
                'tech_stack' => $validated['tech_stack'] ?? null,
                'github_url' => $validated['github_url'] ?? null,
            ]);

            $this->syncFlows($work, $request->input('flows', []));

            return $work;
        });

        return redirect()
            ->route('admin.works.edit', $work)
            ->with('status', $isDraft ? '下書きを保存しました。' : '作品を保存しました。');
    }

    public function edit(Work $work): View
    {
        $work->load('flows');

        return view('admin.works.edit', [
            'work' => $work,
        ]);
    }

    public function update(WorkRequest $request, Work $work): RedirectResponse
    {
        $validated = $request->validated();
        $isDraft = ($validated['action'] ?? 'save') === 'draft';
        $duration = $this->parseDuration($request->input('duration'));

        $thumbnailPath = $work->list_image_path ?? $work->detail_image_path;
        if ($request->hasFile('thumbnail')) {
            if ($thumbnailPath) {
                Storage::disk('public')->delete($thumbnailPath);
            }
            $thumbnailPath = $request->file('thumbnail')->store('works/thumbnails', 'public');
        }

        DB::transaction(function () use ($request, $validated, $isDraft, $duration, $work, $thumbnailPath) {
            $work->update([
                'genre' => $validated['genre'] ?? $work->genre,
                'title' => $validated['title'] ?? $work->title,
                'status' => $isDraft ? 'draft' : 'published',
                'about' => $validated['about'] ?? null,
                'point' => $validated['point'] ?? null,
                'type' => $validated['type'] ?? null,
                'duration_start' => $duration['duration_start'],
                'duration_end' => $duration['duration_end'],
                'tools' => $validated['tools'] ?? null,
                'target' => $validated['target'] ?? null,
                'purpose' => $validated['purpose'] ?? null,
                'information_architecture' => $validated['information_architecture'] ?? null,
                'design' => $validated['design'] ?? null,
                'list_image_path' => $thumbnailPath,
                'detail_image_path' => $thumbnailPath,
                'is_featured' => array_key_exists('is_featured', $validated)
                    ? (bool) $validated['is_featured']
                    : $work->is_featured,
                'sort_order' => $validated['sort_order'] ?? $work->sort_order,
                'url' => $validated['url'] ?? null,
                'tech_stack' => $validated['tech_stack'] ?? null,
                'github_url' => $validated['github_url'] ?? null,
            ]);

            $this->syncFlows($work, $request->input('flows', []));
        });

        return redirect()
            ->route('admin.works.edit', $work)
            ->with('status', $isDraft ? '下書きとして保存しました。' : '作品を更新しました。');
    }

    public function destroy(Work $work): RedirectResponse
    {
        DB::transaction(function () use ($work) {
            foreach ([$work->list_image_path, $work->detail_image_path] as $path) {
                if ($path) {
                    Storage::disk('public')->delete($path);
                }
            }

            foreach ($work->flows as $flow) {
                if ($flow->image_path) {
                    Storage::disk('public')->delete($flow->image_path);
                }
            }

            $work->delete();
        });

        return redirect()
            ->route('admin.works.index')
            ->with('status', '作品を削除しました。');
    }

    /**
     * 「2026/03/01-2026/07/15」のような文字列を開始・終了に分割
     *
     * @return array{duration_start: ?string, duration_end: ?string}
     */
    private function parseDuration(mixed $duration): array
    {
        $raw = trim((string) $duration);

        if ($raw === '') {
            return [
                'duration_start' => null,
                'duration_end' => null,
            ];
        }

        $parts = preg_split('/\s*[-~〜–—－]\s*/u', $raw, 2) ?: [];
        $start = trim($parts[0] ?? '');
        $end = trim($parts[1] ?? '');

        return [
            'duration_start' => $start !== '' ? $start : null,
            'duration_end' => $end !== '' ? $end : null,
        ];
    }

    /**
     * 関連 User Flow を再構成して保存
     *
     * @param  array<int|string, mixed>  $flowsInput
     */
    private function syncFlows(Work $work, array $flowsInput): void
    {
        $existingFlows = $work->flows()->get()->keyBy('sort_order');

        foreach ($existingFlows as $flow) {
            if ($flow->image_path) {
                Storage::disk('public')->delete($flow->image_path);
            }
        }
        $work->flows()->delete();

        $sortOrder = 1;
        foreach ($flowsInput as $index => $row) {
            if (! is_array($row)) {
                continue;
            }

            $title = trim((string) ($row['title'] ?? ''));
            $description = trim((string) ($row['description'] ?? ''));
            $uploadedFile = request()->file("flows.{$index}.image");
            $existingFlow = $existingFlows->get((int) $index);

            $imagePath = null;
            if ($uploadedFile) {
                $imagePath = $uploadedFile->store('works/flows', 'public');
            } elseif ($existingFlow?->image_path && ($title !== '' || $description !== '')) {
                $imagePath = $existingFlow->image_path;
            }

            if ($title === '' && $description === '' && $imagePath === null) {
                continue;
            }

            $work->flows()->create([
                'image_path' => $imagePath,
                'page_title' => $title !== '' ? $title : null,
                'description' => $description !== '' ? $description : null,
                'sort_order' => $sortOrder,
            ]);

            $sortOrder++;
        }
    }
}