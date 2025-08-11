<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_number', // Nomor meja
        'is_occupied',  // Status meja
    ];

    // Jika diperlukan, kita bisa menambahkan relasi ke model lain, seperti Order
}