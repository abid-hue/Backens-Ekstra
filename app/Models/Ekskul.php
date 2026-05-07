<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ekskul extends Model
{
    /** @use HasFactory<\Database\Factories\EkskulFactory> */
    use HasFactory;
    protected $fillable = ['nama','deskripsi','jadwal','tempat','pembina'];

public function pendaftarans()
{
    return $this->hasMany(Pendaftaran::class);
}
}
