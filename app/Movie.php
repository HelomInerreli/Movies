<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Movie extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'year', 'release', 'runtime', 'director', 'imdb_votes'];

    public function actors()
    {
        return $this->belongsToMany(Actor::class);
    }

    public function genres()
    {
        return $this->belongsToMany(Genre::class);
    }

    public function productionCompanies()
    {
        return $this->belongsToMany(ProductionCompany::class, 'production_company_movie');
    }
}
