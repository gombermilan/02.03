<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class felszereles extends Model
{
    protected $table = "felszereles";
    protected $primaryKey = 'id';
    public $incrementing = false;
    public $timestamps = false;
    public function kolcsonzes(){
        return $this->hasMany(kolcsonzes::class, 'felszerelesId');
    }

    public function kategoria(){
        return $this->belongsTo(kategoria::class, 'id');
    }
}
