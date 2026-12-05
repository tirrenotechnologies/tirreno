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

return [
    'blacklist_page_title' => 'Blacklist',
    'blacklist_breadcrumb_title' => 'Blacklist',
    'blacklist_search_placeholder' => 'Entity Name, Identity and Added',
    'blacklist_entity_type_search_placeholder' => '+ Add another identity type',
    'blacklist_table_title' => 'Blacklisted entities',
    'blacklist_table_title_tooltip' => 'This page lists identities that were added to a blacklist during a selected period of time. The chart visualizes the daily number of blacklisted entities. To open a page with extended entity analytics, click on a table row.',
    'Base_table_column_blacklist_added' => 'Added',
    'Base_table_column_blacklist_added_tooltip' => 'The date and time an identity was blacklisted.',
    'Base_table_column_blacklist_type' => 'Type',
    'Base_table_column_blacklist_type_tooltip' => 'A type of identity.',
    'Base_table_column_blacklist_value' => 'Identity',
    'Base_table_column_blacklist_value_tooltip' => 'A blacklisted identity.',
    'Base_table_column_blacklist_actions' => 'Action',
    'Base_table_column_blacklist_actions_tooltip' => 'Remove identity from a blacklist.',
    'Base_table_column_blacklist_status_source' => 'Source',
    'Base_table_column_blacklist_status_source_tooltip' => 'Blacklist status source, either manually blacklisted, or auto-blacklisted.',
];
