<?php

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

$moduleRel = 'modules/oofix.xmlupd/install/public/xml_documents';
$moduleBase = getLocalPath($moduleRel);
if (!is_string($moduleBase) || $moduleBase === '') {
    $moduleBase = '/local/' . $moduleRel;
}

$bootstrapPath = $_SERVER['DOCUMENT_ROOT'] . $moduleBase . '/bootstrap.php';
if (!is_file($bootstrapPath)) {
    require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';
    ShowError('Модуль oofix.xmlupd не найден. Установите модуль в админке.');
    require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
    return;
}

require $bootstrapPath;

$target = $_SERVER['DOCUMENT_ROOT'] . $moduleBase . '/documents/index.php';
if (!is_file($target)) {
    require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';
    ShowError('Обновите модуль oofix.xmlupd до последней версии.');
    require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
    return;
}

require $target;
