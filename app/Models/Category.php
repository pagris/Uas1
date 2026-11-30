<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'slug', 'description'])]
class Category extends Model
{
    public function games(): BelongsToMany
    {
        return $this->belongsToMany(Game::class, 'category_game', 'category_id', 'game_id');
    }
}
