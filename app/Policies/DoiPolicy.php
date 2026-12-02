<?php

namespace App\Policies;

use App\Models\Doi;
use App\Models\ThanhVienDoi;
use App\Models\User;

class DoiPolicy
{
    public function quanLy(User $u, Doi $doi): bool
    {
        return $doi->laDoiTruong($u);
    }

    public function duyetThanhVien(User $u, Doi $doi): bool
    {
        return $doi->laDoiTruong($u);
    }

    public function roi(User $u, Doi $doi, ThanhVienDoi $tv): bool
    {
        return (int) $tv->user_id === $u->id || $doi->laDoiTruong($u);
    }
}
