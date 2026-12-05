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

namespace Tirreno\Models\Grid\ReviewQueue;

class Query extends \Tirreno\Models\Grid\Base\Query {
    protected ?string $defaultOrder = 'event_review_queue.id ASC';
    protected string $dateRangeField = 'event_account.added_to_review';

    protected array $allowedColumns = ['score', 'lastseen', 'created', 'added_to_review'];

    public function getData(): array {
        $queryParams = $this->getQueryParams();

        $query = (
            'SELECT
                event_review_queue.id   AS review_queue_id,
                event_account.id        AS accountid,
                event_account.userid    AS accounttitle,
                event_account.created   AS created,
                event_account.is_important,
                event_account.score_updated_at,
                event_account.score,
                event_account.firstname,
                event_account.lastname,
                event_account.lastseen,
                event_account.added_to_review,

                event_email.email

            FROM
                event_review_queue

            LEFT JOIN event_account
            ON (event_account.id = event_review_queue.account)

            LEFT JOIN event_email
            ON (event_account.lastemail = event_email.id)

            WHERE
                event_review_queue.key = :api_key
                %s'
        );

        $this->applySearch($query, $queryParams);
        $this->applyRules($query, $queryParams);
        $this->applyOrder($query);
        $this->applyLimit($query, $queryParams);

        return [$query, $queryParams];
    }

    public function getTotal(): array {
        $queryParams = $this->getQueryParams();

        $query = (
            'SELECT
                COUNT (event_review_queue.id)

            FROM
                event_review_queue

            LEFT JOIN event_account
            ON (event_account.id = event_review_queue.account)

            LEFT JOIN event_email
            ON (event_account.lastemail = event_email.id)

            WHERE
                event_review_queue.key = :api_key
                %s'
        );

        $this->applySearch($query, $queryParams);
        $this->applyRules($query, $queryParams);

        return [$query, $queryParams];
    }

    protected function applyDateRange(string &$query, array &$queryParams): void {
        // ignore daterange
    }

    private function applySearch(string &$query, array &$queryParams): void {
        $this->applyDateRange($query, $queryParams);

        $searchConditions = '';
        $search = tirreno('utils')->conversion->getDictionaryRequestParam('search');

        if (isset($search['value']) && is_string($search['value']) && $search['value'] !== '') {
            $searchConditions .= (
                " AND
                (
                    LOWER(REPLACE(
                            COALESCE(event_account.firstname, '') ||
                            COALESCE(event_account.lastname, '') ||
                            COALESCE(event_account.firstname, ''),
                            ' ', ''))               LIKE LOWER(REPLACE(:search_value, ' ', '')) OR
                    LOWER(event_email.email)        LIKE LOWER(:search_value) OR
                    LOWER(event_account.userid)     LIKE LOWER(:search_value) OR

                    TO_CHAR((event_account.added_to_review AT TIME ZONE 'UTC') AT TIME ZONE :tz, 'dd/mm/yyyy hh24:mi:ss') LIKE :search_value
                )"
            );

            $queryParams[':search_value'] = '%' . $search['value'] . '%';
            $queryParams[':tz'] = tirreno('utils')->timezones->getCurrentOperatorTimezoneName();
        }

        //Add search and ids into request
        $query = sprintf($query, $searchConditions);
    }

    private function applyRules(string &$query, array &$queryParams): void {
        $ruleUids = tirreno('utils')->conversion->getArrayRequestParam('ruleUids');
        if (!$ruleUids) {
            return;
        }

        $uids = [];
        foreach ($ruleUids as $ruleUid) {
            $uids[] = ['uid' => $ruleUid];
        }

        $query .= ' AND score_details @> :rules_uids::jsonb';
        $queryParams[':rules_uids'] = json_encode($uids);
    }
}
