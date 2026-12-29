<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemilik extends Model
{
    protected $table = 'pemiliks';
    protected $fillable = ['user_id', 'nama_pemilik', 'no_hp', 'alamat'];

    public function kucings()
    {
        return $this->hasMany(Kucing::class);
    }
}