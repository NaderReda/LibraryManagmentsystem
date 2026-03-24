<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    protected $fillable = ['title','isbn','description','published_year',
    'total_copies','available_copies','price',
    'author_id','category_id',];

    protected $casts = ['price' => 'decimal:2'];

    public function author(){
        return $this->belongsTo(Author::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function borrows(){
        return $this->hasMany(Borrow::class);
    }

    // Scope: الكتب المتاحة فقط
    public function scopeAvailable($query){
        return $query->where('available_copies', '>', 0);
    }
}
