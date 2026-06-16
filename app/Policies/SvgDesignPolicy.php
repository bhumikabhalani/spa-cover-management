<?php

namespace App\Policies;

use App\Models\SvgDesign;
use App\Models\User;

class SvgDesignPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, SvgDesign $svgDesign): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, SvgDesign $svgDesign): bool
    {
        return true;
    }

    public function delete(User $user, SvgDesign $svgDesign): bool
    {
        return true;
    }
}
