<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Work extends Model
{
    protected $fillable = [
        'genre',
        'title',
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
        return $this->hasMany(WorkFlow::class)->orderBy('sort_order');
    }
}