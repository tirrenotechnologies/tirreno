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

namespace Tirreno\Models\Chart;

class Logbook extends Base {
    public function getData(int $apiKey): array {
        $data = $this->getFirstLine($apiKey);

        $timestamps = array_column($data, 'ts');
        $line1      = array_column($data, 'event_normal_type_count');
        $line2      = array_column($data, 'event_issued_type_count');
        $line3      = array_column($data, 'event_failed_type_count');

        return $this->addEmptyDays([$timestamps, $line1, $line2, $line3]);
    }

    private function getFirstLine(int $apiKey): array {
        // apply server offset to utc requested date range because dateRangeField is in server time zone
        $serverOffset = tirreno('utils')->timezones->getServerOffset();
        $dateRange = tirreno('utils')->dateRange->getDatesRangeFromRequest($serverOffset);

        if (!$dateRange) {
            $dateRange = [
                'endDate'   => date('Y-m-d H:i:s', time() + $serverOffset),
                'startDate' => date('Y-m-d H:i:s', $serverOffset),
            ];
        }

        //$dateRange['endDate']   = tirreno('utils')->timezones->localizeForActiveOperator($dateRange['endDate']);
        //$dateRange['startDate'] = tirreno('utils')->timezones->localizeForActiveOperator($dateRange['startDate']);

        $params = [
            ':api_key'      => $apiKey,
            ':end_time'     => $dateRange['endDate'],
            ':start_time'   => $dateRange['startDate'],
            ':resolution'   => tirreno('utils')->dateRange->getResolutionFromRequest(),
            ':server_tz'    => tirreno('utils')->timezones->getServerTimezoneName(),
            ':tz'           => tirreno('utils')->timezones->getCurrentOperatorTimezoneName(),
        ];

        [$failedTypesParams, $failedFlatIds]    = $this->getArrayPlaceholders(tirreno('constants')->FAILED_LOGBOOK_EVENT_TYPES, 'failed');
        [$issuedTypesParams, $issuedFlatIds]    = $this->getArrayPlaceholders(tirreno('constants')->ISSUED_LOGBOOK_EVENT_TYPES, 'issued');
        [$normalTypesParams, $normalFlatIds]    = $this->getArrayPlaceholders(tirreno('constants')->NORMAL_LOGBOOK_EVENT_TYPES, 'normal');

        $params = array_merge($params, $failedTypesParams);
        $params = array_merge($params, $issuedTypesParams);
        $params = array_merge($params, $normalTypesParams);

        // use shift as subtraction of server offset and addition of operator offset
        $query = (
            "SELECT
                EXTRACT(EPOCH FROM date_trunc(:resolution, (event_logbook.started AT TIME ZONE :server_tz) AT TIME ZONE :tz))::bigint AS ts,
                COUNT(CASE WHEN event_error_type.value IN ({$normalFlatIds}) THEN TRUE END) AS event_normal_type_count,
                COUNT(CASE WHEN event_error_type.value IN ({$issuedFlatIds}) THEN TRUE END) AS event_issued_type_count,
                COUNT(CASE WHEN event_error_type.value IN ({$failedFlatIds}) THEN TRUE END) AS event_failed_type_count

            FROM
                event_logbook

            LEFT JOIN event_error_type
            ON event_logbook.error_type = event_error_type.id

            WHERE
                event_logbook.key = :api_key AND
                event_logbook.started >= :start_time AND
                event_logbook.started <= :end_time

            GROUP BY ts
            ORDER BY ts"
        );

        return $this->execQuery($query, $params);
    }
}
