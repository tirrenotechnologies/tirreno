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
    'settings_retentionPolicy_form_title' => 'Data retention',
    'settings_retentionPolicy_form_title_tooltip' => 'Configure the maximum duration of the recorded information storage.',
    'settings_retentionPolicy_form_button_save' => 'Update',

    'settings_retentionPolicy_form_field_policy_label' => 'Retention period',
    'settings_retentionPolicy_form_field_policy_warning' => 'Reducing the retention period will result in the removal of all data belonging to entities who haven\'t logged in beyond selected period.',
    'settings_retentionPolicy_success_message' => 'Data retention period has been changed successfully.',

    'settings_retentionPolicy_no_retention'     => 'No retention policy',
    'settings_retentionPolicy_12'               => '12 hours',
    'settings_retentionPolicy_24'               => '1 day',
    'settings_retentionPolicy_48'               => '2 days',
    'settings_retentionPolicy_168'              => '1 week',
    'settings_retentionPolicy_504'              => '3 weeks',
    'settings_retentionPolicy_1344'             => '8 weeks',
    'settings_retentionPolicy_2016'             => '12 weeks',
];
