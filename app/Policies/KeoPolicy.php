<?php

namespace App\Policies;

use App\Models\Keo;
use App\Models\User;

class KeoPolicy
{
    public function huy(User $u, Keo $k): bool
    {
        return $k->laDaiDien($u, 'a') && $k->trang_thai === 'dang_tim';
    }

    public function baoKetQua(User $u, Keo $k): bool
    {
        return $k->laDoiDau() && ($k->laDaiDien($u, 'a') || $k->laDaiDien($u, 'b'));
    }
}
