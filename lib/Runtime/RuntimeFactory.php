<?php

namespace Oofix\Xmlupd\Runtime;

use Oofix\Xmlupd\Cloud\CloudGenerateRuntime;
use Oofix\Xmlupd\Contract\GenerateRuntimeInterface;
use Oofix\Xmlupd\Environment\PortalEnvironment;
use Oofix\Xmlupd\ModuleInfo;

/** Выбор runtime по типу портала внутри одного модуля oofix.xmlupd. */
final class RuntimeFactory
{
    public static function create(): GenerateRuntimeInterface
    {
        if (PortalEnvironment::isCloud()) {
            if (!class_exists(CloudGenerateRuntime::class)) {
                throw new \RuntimeException(
                    'Облачный runtime не найден. Обновите модуль ' . ModuleInfo::MODULE_ID . ' до актуальной версии.'
                );
            }

            return new CloudGenerateRuntime();
        }

        return new BoxGenerateRuntime();
    }

    public static function runtimeModuleId(): string
    {
        return ModuleInfo::MODULE_ID;
    }
}
