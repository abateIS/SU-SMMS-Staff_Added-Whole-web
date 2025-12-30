<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $table = 'staff';

    protected $fillable = [
        'user_id',
        'staff_id',
        'full_name',
        'email',
        'phone',
        'office_level',
        'region_id',
        'area_id',
        'status',
    ];

    /**
     * Relationship: Staff belongs to a User (login account)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
