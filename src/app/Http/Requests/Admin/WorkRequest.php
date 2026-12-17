<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $tools = $this->normalizeTagInput($this->input('tools'));
        $techStack = $this->normalizeTagInput($this->input('tech_stack'));

        $this->merge([
            'tools' => $tools,
            'tech_stack' => $techStack,
        ]);
    }

    public function rules(): array
    {
        $isDraft = $this->input('action') === 'draft';
        $saveRequired = $isDraft ? 'nullable' : 'required';

        return [
            'action' => ['nullable', 'string', Rule::in(['draft', 'save'])],
            'title' => [$saveRequired, 'string', 'max:255'],
            'genre' => [
                $saveRequired,
                'string',
                Rule::in(['banners', 'illustrations', 'web-apps', 'others']),
            ],
            'type' => [$saveRequired, 'string', 'max:255'],
            'duration' => [$saveRequired, 'string', 'max:50'],
            'duration_start' => ['nullable', 'string', 'max:20'],
            'duration_end' => ['nullable', 'string', 'max:20'],
            'about' => ['nullable', 'string'],
            'point' => ['nullable', 'string'],
            'target' => ['nullable', 'string'],
            'purpose' => ['nullable', 'string'],
            'information_architecture' => ['nullable', 'string'],
            'design' => ['nullable', 'string'],
            'tools' => ['nullable', 'array'],
            'tools.*' => ['string', 'max:100'],
            'url' => ['nullable', 'url', 'max:2048'],
            'github_url' => ['nullable', 'url', 'max:2048'],
            'tech_stack' => ['nullable', 'array'],
            'tech_stack.*' => ['string', 'max:100'],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'thumbnail' => ['nullable', 'image', 'max:5120'],
            'flows' => ['nullable', 'array'],
            'flows.*.title' => ['nullable', 'string', 'max:255'],
            'flows.*.description' => ['nullable', 'string'],
            'flows.*.image' => ['nullable', 'image', 'max:5120'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'Title',
            'genre' => 'Genre',
            'about' => 'About',
            'point' => 'Point',
            'target' => 'Target',
            'purpose' => 'Purpose',
            'thumbnail' => 'Main Visual',
            'information_architecture' => 'Information Architecture',
            'design' => 'Design',
            'type' => 'Type',
            'duration' => 'Duration',
            'tools' => 'Tools',
            'url' => 'URL',
            'github_url' => 'GitHub',
            'tech_stack' => 'Tech Stack',
            'flows.*.title' => '画面名',
            'flows.*.description' => '説明',
            'flows.*.image' => 'モックアップ画像',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Titleを入力してください。',
            'title.max' => 'Titleは255文字以内で入力してください。',
            'genre.required' => 'Genreを選択してください。',
            'genre.in' => 'Genreの選択値が不正です。',
            'type.required' => 'Typeを入力してください。',
            'type.max' => 'Typeは255文字以内で入力してください。',
            'duration.required' => 'Durationを入力してください。',
            'duration.max' => 'Durationは50文字以内で入力してください。',
            'url.url' => 'URLは「https://...」の形式で入力してください。',
            'github_url.url' => 'GitHubは「https://...」の形式で入力してください。',
            'thumbnail.image' => 'Main Visualには画像ファイルを選択してください。',
            'thumbnail.max' => 'Main Visualのファイルサイズは5MB以下にしてください。',
            'flows.*.image.image' => 'モックアップ画像には画像ファイルを選択してください。',
            'flows.*.image.max' => 'モックアップ画像のファイルサイズは5MB以下にしてください。',
        ];
    }

    /**
     * カンマ（半角・全角）または改行区切りの文字列を配列に変換する
     */
    private function normalizeTagInput(mixed $value): ?array
    {
        if (is_array($value)) {
            $items = array_map(static fn ($item) => trim((string) $item), $value);
            $items = array_values(array_filter($items, static fn ($item) => $item !== ''));

            return $items;
        }

        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        $parts = preg_split('/[\r\n,、]+/u', $value) ?: [];
        $items = array_map(static fn ($item) => trim($item), $parts);
        $items = array_values(array_filter($items, static fn ($item) => $item !== ''));

        return $items;
    }
}