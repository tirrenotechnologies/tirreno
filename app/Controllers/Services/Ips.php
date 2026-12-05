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

namespace Tirreno\Controllers\Services;

class Ips extends \Tirreno\Controllers\Services\Base {
    public function getList(array $filteredParams): array {
        $map = [
            'userId'        => 'getIpsByUserId',
            'ispId'         => 'getIpsByIspId',
            'userAgentId'   => 'getIpsByDeviceId',
            'domainId'      => 'getIpsByDomainId',
            'countryId'     => 'getIpsByCountryId',
            'resourceId'    => 'getIpsByResourceId',
            'fieldId'       => 'getIpsByFieldId',
        ];

        [$result, $apiKey] = $this->idMapIterate($filteredParams, $map, tirreno('grids')->ips);

        $ids = array_column($result['data'], 'id');
        if ($ids && tirreno('utils')->variables->getRecalculateTotalsOnVisit()) {
            tirreno('models')->ip->updateTotalsByEntityIds($ids, $apiKey);
            $result['data'] = tirreno('models')->ip->refreshTotals($result['data'], $apiKey);
        }

        return $result;
    }

    public function getChart(int $apiKey): array {
        return tirreno('charts')->ips->getData($apiKey);
    }

    public function getTimeFrameTotal(array $ids, string $startDate, string $endDate, int $apiKey): array {
        return [
            'SUCCESS_MESSAGE'   => tirreno('storage')->get('totals_success_message'),
            'totals'            => tirreno('models')->ip->getTimeFrameTotal($ids, $startDate, $endDate, $apiKey),
        ];
    }
}
