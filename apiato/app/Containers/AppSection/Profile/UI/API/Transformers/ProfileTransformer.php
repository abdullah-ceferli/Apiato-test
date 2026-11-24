<?php

namespace App\Containers\AppSection\Profile\UI\API\Transformers;

use App\Containers\AppSection\Profile\Models\Profile;
use App\Ship\Parents\Transformers\Transformer;

final class ProfileTransformer extends Transformer
{
    public function transform(Profile $profile): array
    {
        return [
            'id' => $profile->id,
            'full_name' => $profile->full_name,
            'profession' => $profile->profession,
            'short_bio' => $profile->short_bio,
            'about' => $profile->about,
            'email' => $profile->email,
            'phone' => $profile->phone,
            'location' => $profile->location,
            'avatar' => $profile->avatar_url,
            'github_url' => $profile->github_url,
            'linkedin_url' => $profile->linkedin_url,
        ];
    }
}
