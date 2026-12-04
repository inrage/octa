<?php

namespace App\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
final readonly class Cron implements Hook
{
    public function __construct(
        public string $hook,
        public string $recurrence,
    ) {
    }

    public function register(callable $callback): void
    {
        add_action($this->hook, $callback);
    }
}
