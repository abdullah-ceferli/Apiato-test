<?php

namespace App\Containers\AppSection\Profile\Models;

use App\Ship\Parents\Models\Model;

final class Profile extends Model
{
    protected $fillable = ['full_name', 'profession', 'short_bio', 'about', 'email', 'phone', 'location', 'avatar', 'github_url', 'linkedin_url'];

    protected $casts = [

    ];

    protected function avatarUrl(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::get(
            fn (): string => $this->avatar
                ? \Illuminate\Support\Facades\Storage::disk('public')->url($this->avatar)
                : asset('assets/images/travelista/user-img/user-info.png'),
        );
    }
}
