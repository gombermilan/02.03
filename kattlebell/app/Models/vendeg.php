<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class vendeg extends Model
{
    protected $table = "vendeg";
    protected $primaryKey = 'id';
    public $incrementing = false;
    public function haviberlet(){
        return $this->hasMany(haviberlet::class, 'vendegId');
    }

    public function kolcsonzes(){
        return $this->hasMany(kolcsonzes::class, 'vendegId');
    }
}
