<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;
    protected $fillable = ['name','nationality','bio','birth_date',];
    protected $casts = ['birht_date' => 'date'];

    public function book(){
        return $this->hasMany(Book::class);
    }
}
