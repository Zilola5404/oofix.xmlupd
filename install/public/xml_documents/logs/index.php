<?php

require dirname(__DIR__) . '/bootstrap.php';

use Oofix\Xmlupd\Admin\LogPageRenderer;
use Oofix\Xmlupd\Portal\PortalPageController;

PortalPageController::boot('logs', 'Логи', static function (): void {
    LogPageRenderer::render();
});
