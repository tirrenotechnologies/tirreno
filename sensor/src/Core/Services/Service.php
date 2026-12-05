<?php

/**
 * tirreno ~ security framework
 * Copyright (c) Tirreno Technologies Sàrl (https://www.tirreno.com)
 *
 * Licensed under GNU Affero General Public License version 3 of the or any later version.
 * For full copyright and license information, please see the LICENSE
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Tirreno Technologies Sàrl (https://www.tirreno.com)
 * @license       https://opensource.org/licenses/AGPL-3.0 AGPL License
 * @link          https://www.tirreno.com Tirreno(tm)
 */

declare(strict_types=1);

namespace Sensor\Core\Services;

class Service extends BaseAggregator {
    protected string $namespace = '\\Sensor\\Service\\%s';

    protected bool $singletons = true;

    // TODO: add debug, enrichment and constants
    protected array $objectsMap = [
        'addonManager'      => 'AddonManager',
        'connectionService' => 'ConnectionService',
        'di'                => 'DI',
        'deviceDetector'    => 'DeviceDetectorService',
        'fraudDetection'    => 'FraudDetectionService',
        'logbookManager'    => 'LogbookManager',
        'logger'            => 'Logger',
        'profiler'          => 'Profiler',
        'queryParser'       => 'QueryParser',
    ];
}
