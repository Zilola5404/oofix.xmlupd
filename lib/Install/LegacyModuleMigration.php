<?php

namespace Oofix\Xmlupd\Install;

use Bitrix\Main\Config\Option;
use Bitrix\Main\ModuleManager;

/**
 * Миграция с предыдущих идентификаторов решения при установке/обновлении до 2.0.0.
 * Таблицы b_xmldoc_* сохраняются без переименования (обратная совместимость).
 */
final class LegacyModuleMigration
{
    /** @return list<string> */
    private static function legacyModuleIds(): array
    {
        return [
            'ooofix' . '.' . 'xmlupd',
            'ooofix' . '.' . 'vendor' . '.' . 'xml',
            'vendor' . '.' . 'xmldoc',
        ];
    }

    /**
     * Переименование MODULE_ID ooofix.xmlupd → oofix.xmlupd (2.0.6+).
     */
    public static function migrateModuleIdentity(string $targetModuleId): void
    {
        $previousId = 'ooofix' . '.' . 'xmlupd';
        if ($previousId === $targetModuleId || !ModuleManager::isModuleInstalled($previousId)) {
            return;
        }

        if (!ModuleManager::isModuleInstalled($targetModuleId)) {
            ModuleManager::registerModule($targetModuleId);
        }

        self::migrateOptions($targetModuleId);
        ModuleManager::unRegisterModule($previousId);
    }

    public static function migrateOptions(string $targetModuleId): void
    {
        $defaultsFile = dirname(__DIR__, 2) . '/default_option.php';
        if (!is_file($defaultsFile)) {
            return;
        }

        include $defaultsFile;
        if (empty($oofix_xmlupd_default_option) || !is_array($oofix_xmlupd_default_option)) {
            return;
        }

        $marker = '__OOFIX_XMLUPD_UNSET__';

        foreach (array_keys($oofix_xmlupd_default_option) as $name) {
            if (Option::get($targetModuleId, $name, $marker) !== $marker) {
                continue;
            }

            foreach (self::legacyModuleIds() as $legacyId) {
                $legacyValue = Option::get($legacyId, $name, $marker);
                if ($legacyValue !== $marker && $legacyValue !== '') {
                    Option::set($targetModuleId, $name, $legacyValue);
                    break;
                }
            }
        }
    }

    public static function cleanupLegacyArtifacts(): void
    {
        foreach ([
            '/bitrix/js/vendor/xmldoc',
            '/bitrix/js/ooofix/xmlupd',
            '/bitrix/css/ooofix/xmlupd',
            '/bitrix/css/ooofix/vendorxml',
            '/crm/ooofix_xmlupd',
            '/local/activities/xmldocgenerateupd',
            '/bitrix/activities/xmldocgenerateupd',
            '/local/activities/ooofixxmlupdgenerate',
            '/bitrix/activities/ooofixxmlupdgenerate',
        ] as $relPath) {
            $path = $_SERVER['DOCUMENT_ROOT'] . $relPath;
            if (is_dir($path)) {
                DeleteDirFilesEx($relPath);
            }
        }

        foreach ([
            'vendor_xml_generate.php',
            'ooofix_vendor_xml_generate.php',
            'ooofix_vendor_xml_settings_api.php',
            'ooofix_xmlupd_generate.php',
            'ooofix_xmlupd_settings_api.php',
        ] as $toolName) {
            $path = $_SERVER['DOCUMENT_ROOT'] . '/bitrix/tools/' . $toolName;
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    public static function unregisterLegacyModules(): void
    {
        foreach (self::legacyModuleIds() as $legacyId) {
            if (ModuleManager::isModuleInstalled($legacyId)) {
                ModuleManager::unRegisterModule($legacyId);
            }
        }
    }

    public static function run(string $targetModuleId): void
    {
        self::migrateModuleIdentity($targetModuleId);
        self::migrateOptions($targetModuleId);
        self::unregisterLegacyModules();
    }
}
