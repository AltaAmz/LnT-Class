<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

// inheritence => class turunan mewariskan properties & methods dari induknya (extends)
class Items extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'stock',
        'category_id'
    ];

    // liat dari nama methodnya (category())
    public function category(): BelongsTo
    {
        return $this->belongsTo(ItemCategories::class);
    }
    // defaultnya items_id (liat dari nama class Items) karena itu define manual (item_id)
    public function detail(): HasOne
    {
        return $this->hasOne(ItemDetails::class, 'item_id');
    }
}