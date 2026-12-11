<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'accent_bg',
        'sort_order',
    ];

    /**
     * Use slug for category route binding.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Products belonging to this category.
     */
    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }
}
