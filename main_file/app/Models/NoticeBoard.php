<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoticeBoard extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'attachment',
        'parent_id',
        'owner_id',
        'target_roles',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'target_roles' => 'array', // <--- THIS IS THE CRITICAL FIX for whereJsonContains
    ];

    // Assuming you have a relationship to the User model (creator)
    public function creator()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    // Assuming you have a relationship to the Owner/Company User model
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}