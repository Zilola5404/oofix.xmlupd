<?php

namespace Oofix\Xmlupd\Controller;

use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Loader;
use Oofix\Xmlupd\CrmPermissions;
use Oofix\Xmlupd\DataCollector;
use Oofix\Xmlupd\GenerateResult;
use Oofix\Xmlupd\Dto\EntityContextDto;
use Oofix\Xmlupd\Dto\GenerateRequestDto;
use Oofix\Xmlupd\GenerateService;

/** AJAX: oofix.xmlupd:upd.generate */
class Upd extends Controller
{
    public function configureActions(): array
    {
        return [
            'generate' => [
                'prefilters' => [
                    new ActionFilter\Authentication(),
                    new ActionFilter\Csrf(),
                ],
            ],
        ];
    }

    public function generateAction(string $entityType, int $entityId): array
    {
        if (!Loader::includeModule('oofix.xmlupd') || !Loader::includeModule('crm')) {
            return GenerateResult::fail(['Модуль oofix.xmlupd или CRM не установлен'])->toArray();
        }

        if (!CrmPermissions::canGenerate($entityType, $entityId)) {
            return GenerateResult::fail([CrmPermissions::getDenyMessage()])->toArray();
        }

        $allowed = [DataCollector::TYPE_DEAL, DataCollector::TYPE_SMART_INVOICE];
        if (!in_array($entityType, $allowed, true) || $entityId <= 0) {
            return GenerateResult::fail(['Некорректные параметры запроса'])->toArray();
        }

        $request = new GenerateRequestDto(
            EntityContextDto::from($entityType, $entityId, 0),
            false
        );

        return (new GenerateService())->runFromDto($request)->toArray();
    }
}
