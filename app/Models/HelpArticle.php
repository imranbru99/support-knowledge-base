<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HelpArticle extends Model
{
    protected $table = 'help_articles';

    protected $fillable = ['title', 'body', 'product', 'published'];

    protected $casts = ['published' => 'boolean'];
}
