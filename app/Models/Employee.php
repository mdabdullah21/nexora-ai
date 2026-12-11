<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = ['code', 'name', 'initials', 'department', 'team', 'role', 'email', 'status', 'joined_at'];
}
