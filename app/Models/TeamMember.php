<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TeamMember extends Model
{
    /** @use HasFactory<\Database\Factories\TeamMemberFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'role',
        'bio',
        'image_path',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'is_leadership',
        'order',
    ];

    protected $casts = [
        'is_leadership' => 'boolean',
    ];
}
