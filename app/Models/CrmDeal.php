<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrmDeal extends Model
{
    protected $fillable = ['company', 'what', 'stage', 'amount_lakh', 'owner_initials', 'next_step', 'next_color'];
}
