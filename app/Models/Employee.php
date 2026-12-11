<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = ['code', 'name', 'initials', 'department', 'team', 'role', 'email', 'phone', 'status', 'joined_at', 'documents'];

    protected $casts = [
        'documents' => 'array',
    ];

    public static function requiredDocuments(): array
    {
        return [
            'nid' => 'National ID (NID)',
            'photo' => 'Passport Photo',
            'cv' => 'CV / Resume',
            'appointment' => 'Appointment Letter',
            'bank' => 'Bank Account Info',
            'tin' => 'TIN / Tax Certificate',
            'emergency' => 'Emergency Contact',
            'certificates' => 'Academic Certificates',
        ];
    }
}
