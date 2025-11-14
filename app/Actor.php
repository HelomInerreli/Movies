<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Actor extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'country_id'];

    public function movies()
    {
        return $this->belongsToMany(Movie::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
