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

class Events extends \Tirreno\Controllers\Pages\Base {
    public string $page = 'events';

    protected function getPageParams(): array {
        $this->assertCanView();

        return [
            'LOAD_ACCEPT_LANGUAGE_PARSER'   => true,
            'LOAD_UPLOT'                    => true,
            'LOAD_DATATABLE'                => true,
            'LOAD_CHOICES'                  => true,
            'HTML_FILE'                     => 'events.html',
            'JS'                            => 'events.js',
            'EVENT_TYPES'                   => tirreno('controllers')->events->getAllEventTypes(),
            'DEVICE_TYPES'                  => tirreno('controllers')->events->getAllDeviceTypes(),
            'RULES'                         => tirreno('controllers')->rules->getAllRulesByApiKey($this->apiKey),
            'USE_RANGE'                     => true,
            'INTERNAL_PAGE'                 => true,
        ];
    }

    public function getList(): array {
        $this->assertCanView();

        return $this->controller->getList($this->filterBaseParams());
    }

    public function getChart(): array {
        $this->assertCanView();

        $mode = tirreno('utils')->conversion->getStringRequestParam('mode');
        $identityId = tirreno('utils')->conversion->getIntRequestParam('id');

        if (in_array($mode, tirreno('constants')->EVENTS_CHARTS) && !in_array($mode, ['events', 'country'])) {
            $this->apiKey = $this->requiredKeyIfAvailable($identityId, $mode !== 'field' ? $mode : 'fieldAudit');
        }

        return $this->apiKey ? $this->controller->getChart($mode, $this->apiKey) : [];
    }

    public function getEventDetails(): array {
        $this->assertCanView();

        if (!$this->id) {
            return [];
        }

        $result = [];

        $this->apiKey = $this->requiredKeyIfAvailable($this->id, 'event');

        if ($this->apiKey) {
            $result = $this->controller->getEventDetails($this->id, $this->apiKey);
            if ($result) {
                $result = $this->controller->extendPayload($result, $this->apiKey);
            }
        }

        return $result;
    }
}
