<?php

use Bitrix\Main\Loader;

Loader::registerNamespace('Oofix\\Xmlupd', __DIR__ . '/lib');
Loader::registerNamespace('Oofix\\Xmlupd\\Cloud', __DIR__ . '/lib/Cloud');

Loader::registerAutoLoadClasses('oofix.xmlupd', [
    'Oofix\\Xmlupd\\Controller\\Upd' => 'lib/Controller/upd.php',
    'Oofix\\Xmlupd\\Controller\\Settings' => 'lib/Controller/Settings.php',
]);
