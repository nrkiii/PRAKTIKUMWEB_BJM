<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';
<<<<<<< HEAD
    protected $guarded = ['id'];        
=======
    protected $guarded = ['id'];
>>>>>>> c1298ca (Menambahkan folder inventaris)
    public $timestamps = false;
}
