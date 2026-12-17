<?php

namespace App\Policies;

use App\Models\{Pesanan, User};

class PesananPolicy
{
    public function view(User $user, Pesanan $pesanan): bool
    {
        return $user->isAdmin() || $pesanan->pelanggan->user_id === $user->id;
    }
}
