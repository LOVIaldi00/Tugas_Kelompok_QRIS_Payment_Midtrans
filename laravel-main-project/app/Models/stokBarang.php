<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class stokBarang extends Model
{
    use HasFactory;
    protected $table = 'stokBarang'; // nama tabel
}
