<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name'];

    /**
     * Relazione 1-N: una categoria ha molti annunci.
     */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    /**
     * Nome della categoria nella lingua corrente: $category->translated_name
     * Nel database il nome è in italiano e fa da chiave in lang/{lingua}/ui.php.
     */
    protected function translatedName(): Attribute
    {
        return Attribute::get(fn () => __("ui.categories.{$this->name}"));
    }
}
