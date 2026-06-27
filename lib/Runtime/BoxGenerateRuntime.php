<?php

namespace Oofix\Xmlupd\Runtime;

use Oofix\Xmlupd\Crm\CrmEntityWriter;
use Oofix\Xmlupd\DataCollector;
use Oofix\Xmlupd\FileSaver;

/** Runtime генерации УПД для коробочной установки Bitrix24. */
final class BoxGenerateRuntime extends AbstractGenerateRuntime
{
    public function __construct(
        private readonly DataCollector $collector = new DataCollector(),
        private readonly FileSaver $fileSaver = new FileSaver(CrmEntityWriter::class),
    ) {
        parent::__construct();
    }

    protected function getCollector(): DataCollector
    {
        return $this->collector;
    }

    protected function getFileSaver(): FileSaver
    {
        return $this->fileSaver;
    }
}
