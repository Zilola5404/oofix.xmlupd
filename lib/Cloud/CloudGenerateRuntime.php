<?php

namespace Oofix\Xmlupd\Cloud;

use Oofix\Xmlupd\DataCollector;
use Oofix\Xmlupd\FileSaver;
use Oofix\Xmlupd\Runtime\AbstractGenerateRuntime;
use Oofix\Xmlupd\Cloud\Crm\CloudCrmEntityWriter;

/** Runtime генерации УПД для облачного Bitrix24. */
final class CloudGenerateRuntime extends AbstractGenerateRuntime
{
    public function __construct(
        private readonly CloudDataCollector $collector = new CloudDataCollector(),
        private readonly FileSaver $fileSaver = new FileSaver(CloudCrmEntityWriter::class),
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
