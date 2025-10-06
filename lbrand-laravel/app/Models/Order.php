<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        "omail",
        "oname",
        "oprice",
        "ocolor",
        "osize",
        "oquant",
        "message",
        "status"
    ];
}
