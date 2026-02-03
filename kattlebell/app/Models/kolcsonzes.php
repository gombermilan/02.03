<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kolcsonzes extends Model
{
    protected $table = "kolcsonzes";
    protected $primaryKey = 'id';
    public $incrementing = true;
    public function vendeg(){
        return $this->belongsTo(vendeg::class, 'id');
    }

    public function felszereles(){
        return $this->belongsTo(felszereles::class, 'id');
    }
}
