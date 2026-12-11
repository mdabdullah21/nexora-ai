<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiApproval extends Model
{
    protected $fillable = ['action_code', 'type', 'type_bg', 'type_fg', 'when_label', 'title', 'subtitle', 'why', 'plan_items', 'changes_summary', 'notifies_summary', 'status'];

    protected $casts = [
        'plan_items' => 'array',
    ];
}
