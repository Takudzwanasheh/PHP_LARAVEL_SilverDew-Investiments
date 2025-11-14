<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestsModel extends Model
{
    /** @use HasFactory<\Database\Factories\RequestsModelFactory> */
    use HasFactory;

    protected $fillable = [
        'FName',
        'Email',
        'Subject',
        'Message',
    ];
}
