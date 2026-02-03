<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distributor extends Model
{
    protected $fillable = [
    'nama_distributor',
    'alamat_distributor',
    'notelpon_distributor',
];
}
