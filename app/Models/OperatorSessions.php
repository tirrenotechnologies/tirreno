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

namespace Tirreno\Models;

class OperatorSessions extends \Tirreno\Models\Base {
    protected string $tableName = 'dshb_sessions';

    public function deleteBySessionId(string $sessionId): void {
        $params = [
            ':session' => $sessionId,
        ];

        $query = (
            'DELETE FROM dshb_sessions
            WHERE
                dshb_sessions.session_id = :session'
        );

        $this->execQuery($query, $params);
    }

    public function deleteByOperatorId(int $operatorId): void {
        $params = [
            ':operator' => $operatorId,
        ];

        $query = (
            'DELETE FROM dshb_sessions
            WHERE
                strpos(dshb_sessions.data, \'active_user_id|i:\' || :operator::text || \';\') > 0'
        );

        $this->execQuery($query, $params);
    }
}
