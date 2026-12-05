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

namespace Tirreno\Utils;

class Mailer {
    public static function send(?string $toName, string $toAddress, string $subj, string $msg, bool $html = false): array {
        $canSendEmail = tirreno('storage')->get('SEND_EMAIL');
        if (!$canSendEmail) {
            return [
                'success' => true,
                'message' => 'Email will not be sent in development mode',
            ];
        }

        $toName = $toName ?? '';

        return self::sendByNativeMail($toAddress, $toName, $subj, $msg);
    }

    protected static function sendByNativeMail(string $toAddress, string $toName, string $subj, string $msg): array {
        $fromAddress = tirreno('utils')->variables->getMailLogin();

        $success = false;

        if ($fromAddress) {
            $headers = [
                'MIME-Version: 1.0',
                'Content-type: text/html; charset=utf-8',
                sprintf('From: %s <%s>', tirreno('constants')->MAIL_FROM_NAME, $fromAddress),
                sprintf('Reply-To: %s', $fromAddress),
                sprintf('X-Mailer: PHP/%s', phpversion()),
            ];

            $headers = implode("\r\n", $headers);

            tirreno('log')->debug('Send email debug sendmail_path = %s.', ini_get('sendmail_path'));

            $success = mail($toAddress, $subj, $msg, $headers);
        }

        $status = $success ? 'Sent' : ($fromAddress ? 'Failed' : 'Admin email is not set.');

        tirreno('log')->file('mail', '%s to: %s; subject: %s; %s', $status, $toAddress, $subj, $msg);

        if (!$success) {
            tirreno('log')->debug('Mail %s to: %s; subject: %s; %s', $status, $toAddress, $subj, $msg);
        }

        return [
            'success'   => $success,
            'message'   => $status,
        ];
    }
}
