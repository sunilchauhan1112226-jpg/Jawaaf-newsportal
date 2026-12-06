<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Author extends Model

{
    protected $table = 'authors';

    protected $fillable = [
        'name',
        'image',
    ];


    public function articles(): HasMany
    {
          return $this->hasMany(Article::class, 'author_id');
    }
}
