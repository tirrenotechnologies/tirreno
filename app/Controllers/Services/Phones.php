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

class Phones extends \Tirreno\Controllers\Services\Base {
    public function getList(array $filteredParams): array {
        $map = [
            'userId' => 'getPhonesByUserId',
        ];

        [$result, $apiKey] = $this->idMapIterate($filteredParams, $map, tirreno('grids')->phones, null);

        $ids = array_column($result['data'], 'id');
        if ($ids && tirreno('utils')->variables->getRecalculateTotalsOnVisit()) {
            tirreno('models')->phone->updateTotalsByEntityIds($ids, $apiKey);
            $result['data'] = tirreno('models')->phone->refreshTotals($result['data'], $apiKey);
        }

        return $result;
    }

    public function getChart(int $apiKey): array {
        return tirreno('charts')->phones->getData($apiKey);
    }

    public function getPhoneDetails(int $id, int $apiKey): array {
        $details = tirreno('models')->phone->getPhoneDetails($id, $apiKey);
        $details['enrichable'] = $this->isEnrichable($apiKey);

        $tsColumns = ['created', 'lastseen'];
        $details = tirreno('utils')->timezones->localizeTimestampsForActiveOperator($tsColumns, $details);

        return $details;
    }

    private function isEnrichable(int $apiKey): bool {
        return tirreno('models')->apiKeys->attributeIsEnrichable('phone', $apiKey);
    }

    public function enrichEntity(int $entityId, ?string $enrichmentKey, int $apiKey): array {
        if ($enrichmentKey === null) {
            return ['ERROR_CODE' => tirreno('utils')->errorCodes->ENRICHMENT_API_KEY_NOT_EXISTS];
        }
        $result = tirreno('controllers')->enrichment->enrichEntity('phone', null, $entityId, $apiKey, $enrichmentKey);

        return $result;
    }
}
