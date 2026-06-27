<?php

require __DIR__ . '/bootstrap.php';

use Oofix\Xmlupd\Portal\PortalRoutes;

LocalRedirect(PortalRoutes::documents());
