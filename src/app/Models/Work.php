<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Work extends Model
{
    use HasFactory;

    protected $fillable = [
        'genre',
        'title',
        'status',
        'about',
        'point',
        'type',
        'duration_start',
        'duration_end',
        'tools',
        'target',
        'purpose',
        'information_architecture',
        'design',
        'list_image_path',
        'detail_image_path',
        'is_featured',
        'sort_order',
        'url',
        'tech_stack',
        'github_url',
    ];

    protected function casts(): array
    {
        return [
            'tools' => 'array',
            'tech_stack' => 'array',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function flows(): HasMany
    {
        return $this->hasMany(WorkFlow::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * 新しい作品が先頭（TOP）に来る並び順
     */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('id');
    }

    /**
     * 公開済み作品のみ
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    protected function duration(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes): ?string {
                $start = trim((string) ($attributes['duration_start'] ?? ''));
                $end = trim((string) ($attributes['duration_end'] ?? ''));

                if ($start !== '' && $end !== '') {
                    return "{$start}-{$end}";
                }

                if ($start !== '') {
                    return $start;
                }

                if ($end !== '') {
                    return $end;
                }

                return is_string($value) && $value !== '' ? $value : null;
            },
        );
    }
}