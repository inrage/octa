<?php

namespace App\Attributes;

interface Hook
{
    public function register(callable $callback): void;
}
