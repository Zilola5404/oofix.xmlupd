<?php

use Bitrix\Main\Loader;
use Oofix\Xmlupd\Admin\ModuleAccess;
use Oofix\Xmlupd\Admin\SettingsPageController;
use Oofix\Xmlupd\Admin\SettingsPageRenderer;

$module_id = 'oofix.xmlupd';

Loader::includeModule('main');

global $APPLICATION;

if ($APPLICATION->GetGroupRight($module_id) < 'R') {
    $APPLICATION->AuthForm('Доступ запрещён');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $APPLICATION->GetGroupRight($module_id) < 'W') {
    $APPLICATION->AuthForm('Доступ запрещён');
}

ModuleAccess::ensureModuleLoaded();

SettingsPageRenderer::registerAdminAssets();

SettingsPageController::renderPage([
    'layout'  => 'admin',
]);
