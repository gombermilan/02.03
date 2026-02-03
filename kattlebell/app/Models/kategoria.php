<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kategoria extends Model
{
    protected $table = "kategoria";
    protected $primaryKey = 'id';
    public $incrementing = false;
    public function felszereles(){
        return $this->hasMany(felszereles::class, 'kategoriaId');
    }
}
