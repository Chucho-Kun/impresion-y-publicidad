<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Mirrors the REST settings previously stored in application/config/rest.php.
 */
class RestApi extends BaseConfig
{
    public bool $enableKeys = true;
    public string $keysTable = 'keys';
    public string $keyColumn = 'key';
    public string $keyName = 'X-API-KEY';

    public bool $enableLogging = true;
    public string $logsTable = 'logs';
    public bool $logsJsonParams = false;

    public bool $enableAccess = false;
    public string $accessTable = 'access';

    public bool $enableLimits = false;
    public string $limitsTable = 'limits';

    public string $statusFieldName = 'status';
    public string $messageFieldName = 'error';
}
