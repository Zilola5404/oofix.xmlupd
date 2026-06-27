<?php

namespace Oofix\Xmlupd\Bp;

use Oofix\Xmlupd\DataCollector;
use Oofix\Xmlupd\GenerateService;
use Oofix\Xmlupd\Dto\EntityContextDto;
use Oofix\Xmlupd\Dto\GenerateRequestDto;

/**
 * Запуск генерации УПД из PHP-кода бизнес-процесса.
 * Рекомендуется activity «Сформировать УПД (XML)» в дизайнере роботов (v1.3.0+).
 *
 * Пример:
 * \Oofix\Xmlupd\Bp\Runner::fromDeal({=Document:ID});
 */
class Runner
{
    public static function fromDeal(int $dealId): array
    {
        return self::run(DataCollector::TYPE_DEAL, $dealId);
    }

    public static function fromSmartInvoice(int $itemId): array
    {
        return self::run(DataCollector::TYPE_SMART_INVOICE, $itemId);
    }

    public static function run(string $entityType, int $entityId): array
    {
        if (!\Bitrix\Main\Loader::includeModule('oofix.xmlupd')) {
            return ['success' => false, 'message' => 'Модуль oofix.xmlupd не установлен'];
        }

        $service = new GenerateService();
        $request = new GenerateRequestDto(
            EntityContextDto::from($entityType, $entityId, 0),
            true
        );

        return $service->runFromDto($request)->toArray();
    }
}
