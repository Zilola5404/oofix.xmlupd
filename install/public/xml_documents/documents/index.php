<?php

require dirname(__DIR__) . '/bootstrap.php';

use Oofix\Xmlupd\Admin\DocumentsPageRenderer;
use Oofix\Xmlupd\Portal\PortalPageController;

PortalPageController::boot('documents', 'Документы', static function (): void {
    DocumentsPageRenderer::render();
});
