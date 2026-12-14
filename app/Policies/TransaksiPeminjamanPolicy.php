<?php

namespace App\Policies;

use App\Models\TransaksiPeminjaman;
use App\Models\User;

class TransaksiPeminjamanPolicy
{
    /** Admin boleh semua; anggota hanya data miliknya sendiri. */
    private function owns(User $user, TransaksiPeminjaman $t): bool
    {
        return $user->isAdmin() || $t->user_id === $user->id;
    }

    public function view(User $user, TransaksiPeminjaman $t): bool
    {
        return $this->owns($user, $t);
    }

    public function update(User $user, TransaksiPeminjaman $t): bool
    {
        return $this->owns($user, $t);
    }

    public function delete(User $user, TransaksiPeminjaman $t): bool
    {
        return $this->owns($user, $t);
    }
}
