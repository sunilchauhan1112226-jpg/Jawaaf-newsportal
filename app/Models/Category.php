<?php

namespace App\Models;

use App\Models\Article;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // Renders the relationship correctly

class Category extends Model
{
    /**
     * The attributes that are mass assignable.
     * Matches your migration columns exactly.
     */
    protected $fillable = [
        'title',
        'slug',
        'meta_dep',
        'meta_title',
    ];

    /**
     * Get the articles associated with this category.
     */
    public function articles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class);
    }
}
