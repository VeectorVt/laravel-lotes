<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lote extends Model
{
    public $timestamps = false;
    protected $fillable = ['quadra', 'lote', 'lote_num', 'status_lote'];
}