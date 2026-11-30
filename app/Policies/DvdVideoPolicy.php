<?php

namespace App\Policies;

use App\Models\DvdVideo;
use App\Models\User;

class DvdVideoPolicy
{
    public function view(User $user, DvdVideo $video): bool
    {
        return $video->user_id === $user->id;
    }

    public function update(User $user, DvdVideo $video): bool
    {
        return $video->user_id === $user->id;
    }

    public function delete(User $user, DvdVideo $video): bool
    {
        return $video->user_id === $user->id;
    }
}
