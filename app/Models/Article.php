<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Author;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Article extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'author_id',
        'content',
        'image',
        'category_id',
        'meta_description',
        'meta_title',
    ];


public function author(): BelongsTo{
    return $this->belongsTo(Author::class, 'author_id');
}

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }
}
