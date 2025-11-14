<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Genre extends Model
{
    use SoftDeletes;

    protected $fillable = ['description', 'category_id'];

    public function movies()
    {
        return $this->belongsToMany(Movie::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
