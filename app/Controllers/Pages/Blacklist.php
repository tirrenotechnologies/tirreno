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

namespace Tirreno\Controllers\Pages;

class Blacklist extends \Tirreno\Controllers\Pages\Base {
    public string $page = 'blacklist';

    protected function getPageParams(): array {
        $this->assertCanView();

        return [
            'LOAD_UPLOT'            => true,
            'LOAD_DATATABLE'        => true,
            'LOAD_CHOICES'          => true,
            'HTML_FILE'             => 'blacklist.html',
            'JS'                    => 'blacklist.js',
            'RULES'                 => tirreno('controllers')->rules->getAllRulesByApiKey($this->apiKey),
            'INTERNAL_PAGE'         => true,
        ];
    }

    public function getList(): array {
        $this->assertCanView();

        return $this->apiKey ? $this->controller->getList($this->apiKey) : [];
    }

    public function getChart(): array {
        $this->assertCanView();

        return $this->apiKey ? $this->controller->getChart($this->apiKey) : [];
    }

    public function setBlacklistUsersCount(bool $cache = false): array {
        $this->assertCanEdit();

        return $this->apiKey ? $this->controller->setBlacklistUsersCount($cache, $this->apiKey) : [];
    }

    public function removeFromBlacklist(): array {
        $this->assertCanDelete();

        if (!$this->id) {
            return [];
        }

        $this->apiKey = $this->requiredKeyIfAvailable($this->id, 'user');

        if (!$this->apiKey) {
            return [];
        }

        $this->controller->removeUserFromBlacklist($this->id, $this->apiKey);
        $successCode = tirreno('utils')->errorCodes->ITEM_REMOVED_FROM_BLACKLIST;

        return [
            'success'   => $successCode,
            'id'        => $this->id,
        ];
    }
}
