<?php

namespace App\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
final readonly class Action implements Hook
{
    public function __construct(
        public string $hook,
        public int $priority = 10,
        public int $acceptedArgs = 1,
    ) {
    }

    public function register(callable $callback): void
    {
        add_action($this->hook, $callback, $this->priority, $this->acceptedArgs);
    }
}
