<?php

namespace Oofix\Xmlupd\Contract;

use Oofix\Xmlupd\Dto\GenerateRequestDto;
use Oofix\Xmlupd\GenerateResult;

/** Контракт runtime генерации УПД (коробка / облако). */
interface GenerateRuntimeInterface
{
    public function runFromDto(GenerateRequestDto $request): GenerateResult;
}
