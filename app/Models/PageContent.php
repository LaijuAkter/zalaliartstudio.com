<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageContent extends Model
{
    use HasFactory;

    // protected $guarded = [];
    protected $fillable = [
    'cat_id',
    'name',
    'size',
    'materials',
    'color',
    'details',
    'price',
    'img',
    'image_only',
];

    // Accessor for image URL
    public function getImgAttribute($value)
    {
        if ($value) {
            return asset('public/backend/page_content/images/' . $value);
        }
        return null;
    }

    // Optional: Relationship with Category
    public function category()
    {
        return $this->belongsTo(Category::class, 'cat_id');
    }
    
}
