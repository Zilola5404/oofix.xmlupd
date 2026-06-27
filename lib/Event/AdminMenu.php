<?php

namespace Oofix\Xmlupd\Event;

use Oofix\Xmlupd\ModuleInfo;

/** Пункты меню админки (только административные страницы). */
class AdminMenu
{
    public static function onBuildGlobalMenu(array &$globalMenu, array &$moduleMenu): void
    {
        global $APPLICATION;

        if ($APPLICATION->GetGroupRight('oofix.xmlupd') < 'R') {
            return;
        }

        $moduleMenu[] = [
            'parent_menu' => 'global_menu_settings',
            'section'     => 'oofix_xmlupd',
            'sort'        => 1200,
            'text'        => 'XML УПД',
            'title'       => ModuleInfo::MODULE_TITLE,
            'icon'        => 'fileman_menu_icon',
            'page_icon'   => 'fileman_page_icon',
            'items_id'    => 'menu_oofix_xmlupd',
            'items'       => [
                [
                    'text'     => 'Настройки XML',
                    'url'      => 'settings.php?mid=oofix.xmlupd&lang=' . LANGUAGE_ID,
                    'title'    => 'Настройки: ' . ModuleInfo::MODULE_TITLE,
                    'more_url' => [],
                ],
                [
                    'text'     => 'История документов',
                    'url'      => 'oofix_xmlupd_documents.php?lang=' . LANGUAGE_ID,
                    'title'    => 'Реестр версий УПД',
                    'more_url' => [],
                ],
                [
                    'text'     => 'Журнал генерации',
                    'url'      => 'oofix_xmlupd_log.php?lang=' . LANGUAGE_ID,
                    'title'    => 'Лог b_xmldoc_log',
                    'more_url' => [],
                ],
            ],
        ];
    }
}
