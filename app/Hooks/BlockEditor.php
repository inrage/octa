<?php

namespace App\Hooks;

use App\Attributes\Action;

class BlockEditor
{
    #[Action('init')]
    public function hideBlockDirectory(): void
    {
        remove_action('enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets');
    }
}
