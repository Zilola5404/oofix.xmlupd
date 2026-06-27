<?php

namespace Oofix\Xmlupd\Crm;

use Oofix\Xmlupd\Cloud\Crm\CloudCrmAdapter;
use Oofix\Xmlupd\Contract\CrmAdapterInterface;
use Oofix\Xmlupd\Environment\PortalEnvironment;

final class CrmAdapterFactory
{
    public static function create(): CrmAdapterInterface
    {
        if (PortalEnvironment::isCloud() && class_exists(CloudCrmAdapter::class)) {
            return new CloudCrmAdapter();
        }

        return new OnPremCrmAdapter();
    }
}
