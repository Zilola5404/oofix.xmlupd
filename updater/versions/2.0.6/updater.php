<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Loader;
use Bitrix\Main\ModuleManager;

$legacyModuleId = 'ooofix' . '.' . 'xmlupd';
$newModuleId = 'oofix' . '.' . 'xmlupd';

if (ModuleManager::isModuleInstalled($legacyModuleId)) {
    if (!ModuleManager::isModuleInstalled($newModuleId)) {
        ModuleManager::registerModule($newModuleId);
    }

    if (Loader::includeModule($newModuleId)
        && class_exists(\Oofix\Xmlupd\Install\LegacyModuleMigration::class)
    ) {
        \Oofix\Xmlupd\Install\LegacyModuleMigration::migrateModuleIdentity($newModuleId);
    } elseif (ModuleManager::isModuleInstalled($legacyModuleId)) {
        ModuleManager::unRegisterModule($legacyModuleId);
    }
}

if (!ModuleManager::isModuleInstalled($newModuleId)) {
    return;
}

$module = CModule::CreateModuleObject($newModuleId);
if ($module === null) {
    return;
}

if (method_exists($module, 'DoUpdate')) {
    $module->DoUpdate();
}
