<?php

namespace App\Hooks;

use App\Attributes\Action;
use App\Attributes\Filter;

class BlockEditor
{
    #[Filter('should_load_separate_core_block_assets')]
    public function loadCoreBlockAssetsTogether(): bool
    {
        return false;
    }

    #[Action('init')]
    public function hideBlockDirectory(): void
    {
        remove_action('enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets');
    }
}
