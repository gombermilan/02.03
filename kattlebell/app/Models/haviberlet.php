<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class haviberlet extends Model
{
    protected $table = "haviberlet";
    protected $primaryKey = 'id';
    public $timestamps = false;
    public $incrementing = false;
    public function vendeg(){
        return $this->belongsTo(vendeg::class, 'id');
    }
}
