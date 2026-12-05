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

class Validators {
    // helpers
    protected static function getSafeString(string $key, array $params): ?string {
        return isset($params[$key]) && is_string($params[$key]) && $params[$key] ? $params[$key] : null;
    }

    protected static function getSafeInt(string $key, array $params): ?int {
        return isset($params[$key]) ? tirreno('utils')->conversion->intVal($params[$key]) : null;
    }

    protected static function getSafeArray(string $key, array $params): ?array {
        return isset($params[$key]) && is_array($params[$key]) ? $params[$key] : null;
    }

    protected static function getSafeCheckbox(string $key, array $params): ?bool {
        return isset($params[$key]) ? (is_string($params[$key]) && in_array($params[$key], ['on', '1']) ? true : null) : false;
    }

    protected static function checkInterval(string $key, array $params, int $start, int $end): bool {
        $value = self::getSafeInt($key, $params);

        return $value !== null && $value >= $start && $value <= $end;
    }

    protected static function isAddress(string $key, array $params): bool {
        $value = self::getSafeString($key, $params);
        $audit = \Audit::instance();

        return $audit->url($value) || $audit->ipv4($value) || $audit->ipv6($value);
    }

    // basic validators
    protected static function validateCsrf(array $params): int|false {
        return tirreno('utils')->access->CSRFTokenValid($params) ?: false;
    }

    protected static function validateEmailPresence(array $params): int|false {
        return !self::getSafeString('email', $params)
            ? tirreno('utils')->errorCodes->EMAIL_DOES_NOT_EXIST
            : false;
    }

    protected static function validatePasswordPresence(array $params): int|false {
        return !self::getSafeString('password', $params)
            ? tirreno('utils')->errorCodes->PASSWORD_DOES_NOT_EXIST
            : false;
    }

    protected static function validateTimezone(array $params): int|false {
        return !self::getSafeString('timezone', $params)
            || !array_key_exists($params['timezone'], tirreno('utils')->variables->getAvailableTimezones())
            ? tirreno('utils')->errorCodes->TIME_ZONE_DOES_NOT_EXIST
            : false;
    }

    protected static function validateEmailCorrect(array $params): int|false {
        return !self::getSafeString('email', $params)
            || !tirreno('utils')->conversion->filterEmail($params['email'])
            ? tirreno('utils')->errorCodes->EMAIL_IS_NOT_CORRECT
            : false;
    }

    protected static function validateApiKeyPresence(array $params): int|false {
        return !self::getSafeInt('keyId', $params)
            ? tirreno('utils')->errorCodes->API_KEY_ID_DOESNT_EXIST
            : false;
    }

    protected static function validateApiKeyOwning(array $params): int|false {
        $keyId = self::getSafeInt('keyId', $params);

        return !$keyId
            || !tirreno('models')->apiKeys->existsByKeyAndOperatorId($keyId, tirreno('utils')->access->getCurrentOperatorId())
            ? tirreno('utils')->errorCodes->API_KEY_ID_INVALID
            : false;
    }

    protected static function validateCurrentApiKeyOwning(): int|false {
        $keyId = tirreno('utils')->access->getCurrentOperatorApiKeyId();

        return self::validateApiKeyOwning(['keyId' => $keyId]);
    }

    protected static function validateEmailNew(array $params): int|false {
        return !self::getSafeString('email', $params)
            || tirreno('models')->operator->getByEmail($params['email'])
            ? tirreno('utils')->errorCodes->EMAIL_ALREADY_EXIST
            : false;
        /*if ($operatorsModel->loaded()) {*/
    }

    protected static function validateNewPasswordPresence(array $params): int|false {
        return !self::getSafeString('new-password', $params)
            ? tirreno('utils')->errorCodes->NEW_PASSWORD_DOES_NOT_EXIST
            : false;
    }

    protected static function validatePasswordLength(array $params): int|false {
        return !self::getSafeString('password', $params)
            || strlen($params['password']) < tirreno('storage')->get('MIN_PASSWORD_LENGTH')
            ? tirreno('utils')->errorCodes->PASSWORD_IS_TOO_SHORT
            : false;
    }

    protected static function validateNewPasswordLength(array $params): int|false {
        return !self::getSafeString('new-password', $params)
            || strlen($params['new-password']) < tirreno('storage')->get('MIN_PASSWORD_LENGTH')
            ? tirreno('utils')->errorCodes->PASSWORD_IS_TOO_SHORT
            : false;
    }

    protected static function validateCurrentPasswordPresence(array $params): int|false {
        return !self::getSafeString('current-password', $params)
            ? tirreno('utils')->errorCodes->CURRENT_PASSWORD_DOES_NOT_EXIST
            : false;
    }

    protected static function validateEmailChanged(array $params): int|false {
        return !self::getSafeString('email', $params)
            || strtolower($params['email']) === strtolower(tirreno('utils')->routes->getCurrentRequestOperator()->email ?? '')
            ? tirreno('utils')->errorCodes->EMAIL_IS_NOT_NEW
            : false;
    }

    protected static function validateEnrichedAttributes(array $params, array $attributes): int|false {
        return !isset($params['enrichedAttributes'])
            || !is_array($params['enrichedAttributes'])
            || array_diff(array_keys($params['enrichedAttributes']), $attributes)
            ? tirreno('utils')->errorCodes->UNKNOWN_ENRICHMENT_ATTRIBUTES
            : false;
    }

    protected static function validateReminderFreq(array $params): int|false {
        return !isset($params['review-reminder-frequency'])
            || !$params['review-reminder-frequency']
            || (!is_int($params['review-reminder-frequency']) && !is_string($params['review-reminder-frequency']))
            || !in_array($params['review-reminder-frequency'], tirreno('constants')->NOTIFICATION_REMINDER_TYPES)
            ? tirreno('utils')->errorCodes->INVALID_REMINDER_FREQUENCY
            : false;
    }

    private static function validatePasswordConfirmationPresence(array $params): int|false {
        return !self::getSafeString('password-confirmation', $params)
            ? tirreno('utils')->errorCodes->PASSWORD_CONFIRMATION_MISSING
            : false;
    }

    private static function validatePasswordCompare(array $params): int|false {
        return !self::getSafeString('password-confirmation', $params)
            || !self::getSafeString('new-password', $params)
            || $params['new-password'] !== $params['password-confirmation']
            ? tirreno('utils')->errorCodes->PASSWORDS_ARE_NOT_EQUAL
            : false;
    }

    private static function validateResetSession(array $params): int|false {
        return self::getSafeCheckbox('reset-session', $params) === null
            ? tirreno('utils')->errorCodes->RESET_SESSION_INVALID_VALUE
            : false;
    }


    private static function validatePasswordRenewKeyPresence(?array $params): int|false {
        return $params === null
            || !self::getSafeString('renewKey', $params)
            ? tirreno('utils')->errorCodes->RENEW_KEY_DOES_NOT_EXIST
            : false;
    }

    private static function validateOperatorIdPresence(array $params): int|false {
        return !self::getSafeInt('operatorId', $params)
            ? tirreno('utils')->errorCodes->API_KEY_ID_DOESNT_EXIST
            : false;
    }

    private static function validateRetention(array $params): int|false {
        $policy = self::getSafeInt('retention-policy', $params);

        return $policy === null
            || !in_array($policy, array_keys(tirreno('constants')->RETENTION_POLICIES))
            ? tirreno('utils')->errorCodes->RETENTION_POLICY_DOES_NOT_EXIST
            : false;
    }

    private static function validateBlacklistThreshold(array $params): int|false {
        return (isset($params['blacklist-threshold'])
            && $params['blacklist-threshold'] !== ''
            && !self::checkInterval('blacklist-threshold', $params, 0, 98))
            ? tirreno('utils')->errorCodes->INVALID_BLACKLIST_THRESHOLD
            : false;
    }

    private static function validateReviewQueueThreshold(array $params): int|false {
        return !self::checkInterval('review-queue-threshold', $params, 0, 99)
            ? tirreno('utils')->errorCodes->INVALID_REVIEW_QUEUE_THRESHOLD
            : false;
    }

    private static function validateThresholdsCompare(array $params): int|false {
        $reviewQueueThreshold = self::getSafeInt('review-queue-threshold', $params);
        $blacklistThreshold = self::getSafeInt('blacklist-threshold', $params);

        return $reviewQueueThreshold === null
            || ($blacklistThreshold !== null
            && $reviewQueueThreshold <= $blacklistThreshold)
            ? tirreno('utils')->errorCodes->INVALID_THRESHOLDS_COMBINATION
            : false;
    }

    private static function validateRulesPresetId(array $params): int|false {
        return !array_key_exists($params['rules-preset'], tirreno('assets')->rulesPresets->getPresets())
            ? tirreno('utils')->errorCodes->INVALID_RULES_PRESET_ID
            : false;
    }

    private static function validateSearchEnrichment(?string $enrichmentKey): int|false {
        return !$enrichmentKey
            || !tirreno('utils')->variables->getEnrichmentApi()
            ? tirreno('utils')->errorCodes->ENRICHMENT_API_KEY_NOT_EXISTS
            : false;
    }

    private static function validateSearchType(array $params): int|false {
        $type = self::getSafeString('type', $params);
        $types = tirreno('storage')->get('manualCheck_form_types');

        return !$type
            || !is_array($types)
            || !array_key_exists($type, $types)
            ? tirreno('utils')->errorCodes->TYPE_DOES_NOT_EXIST
            : false;
    }

    private static function validateSearchValue(array $params): int|false {
        return !self::getSafeString('search', $params)
            ? tirreno('utils')->errorCodes->SEARCH_QUERY_DOES_NOT_EXIST
            : false;
    }

    private static function validateCurrentPassword(array $params): int|false {
        $operatorId = tirreno('utils')->access->getCurrentOperatorId();
        if ($operatorId === tirreno('constants')->GUEST_OPERATOR_ID) {
            return tirreno('utils')->errorCodes->CURRENT_PASSWORD_IS_NOT_CORRECT;
        }

        if (!tirreno('models')->operator->verifyPassword($params['current-password'], $operatorId)) {
            return tirreno('utils')->errorCodes->CURRENT_PASSWORD_IS_NOT_CORRECT;
        }

        return false;
    }

    private static function validateBelongingCoOwner(array $params): int|false {
        $operatorId = self::getSafeInt('operatorId', $params);

        if (!$operatorId) {
            return tirreno('utils')->errorCodes->OPERATOR_IS_NOT_A_CO_OWNER;
        }

        $ownerOperatorId = tirreno('utils')->access->getCurrentOperatorId();
        $keys = tirreno('models')->apiKeyCoOwner->getCoOwnedKeyIds($operatorId, $ownerOperatorId);

        if (!count($keys)) {
            return tirreno('utils')->errorCodes->OPERATOR_IS_NOT_A_CO_OWNER;
        }

        return false;
    }

    // settings
    public static function validateCheckUpdates(array $params): int|false {
        return self::validateCsrf($params);
    }

    public static function validateChangeTimezone(array $params): int|false {
        return self::validateCsrf($params)
            ?: self::validateTimezone($params);
    }

    public static function validateCloseAccount(array $params): int|false {
        return self::validateCsrf($params);
    }

    public static function validateUpdateNotificationPreferences(array $params): int|false {
        return self::validateCsrf($params)
            ?: self::validateReminderFreq($params);
    }

    public static function validateChangeEmail(array $params): int|false {
        return self::validateCsrf($params)
            ?: self::validateEmailPresence($params)
            ?: self::validateEmailCorrect($params)
            ?: self::validateEmailChanged($params)
            ?: self::validateEmailNew($params);
    }

    public static function validateChangePassword(array $params): int|false {
        return self::validateCsrf($params)
            ?: self::validateCurrentPasswordPresence($params)
            ?: self::validateCurrentPassword($params)
            ?: self::validateNewPasswordPresence($params)
            ?: self::validateNewPasswordLength($params)
            ?: self::validatePasswordConfirmationPresence($params)
            ?: self::validatePasswordCompare($params)
            ?: self::validateResetSession($params);
    }

    public static function validateInvitingCoOwner(array $params): int|false {
        return self::validateCsrf($params)
            ?: self::validateCurrentApiKeyOwning()
            ?: self::validateEmailPresence($params)
            ?: self::validateEmailCorrect($params)
            ?: self::validateEmailNew($params);
    }

    public static function validateRemovingCoOwner(array $params): int|false {
        return self::validateCsrf($params)
            ?: self::validateOperatorIdPresence($params)
            ?: self::validateBelongingCoOwner($params);
    }

    public static function validateRetentionPolicy(array $params): int|false {
        return self::validateCsrf($params)
            ?: self::validateApiKeyPresence($params)
            ?: self::validateApiKeyOwning($params)
            ?: self::validateRetention($params);
    }

    // api
    public static function validateEnrichAll(array $params, ?string $enrichmentKey): int|false {
        return self::validateCsrf($params)
            ?: self::validateCurrentApiKeyOwning()
            ?: self::validateSearchEnrichment($enrichmentKey);
    }

    public static function validateResetApiKey(array $params): int|false {
        return self::validateCsrf($params)
            ?: self::validateApiKeyPresence($params)
            ?: self::validateApiKeyOwning($params);
    }

    public static function validateUpdateApiUsage(array $params, array $attributes): int|false {
        return self::validateCsrf($params)
            ?: self::validateApiKeyPresence($params)
            ?: self::validateApiKeyOwning($params)
            ?: self::validateEnrichedAttributes($params, $attributes);
    }

    // rules
    public static function validateThresholdValues(array $params): int|false {
        return self::validateCsrf($params)
            ?: self::validateApiKeyPresence($params)
            ?: self::validateApiKeyOwning($params)
            ?: self::validateBlacklistThreshold($params)
            ?: self::validateReviewQueueThreshold($params)
            ?: self::validateThresholdsCompare($params);
    }

    public static function validateRefreshRules(array $params): int|false {
        return self::validateCsrf($params);
    }

    public static function validateRulesPreset(array $params): int|false {
        return self::validateCsrf($params)
            ?: self::validateApiKeyPresence($params)
            ?: self::validateApiKeyOwning($params)
            ?: self::validateRulesPresetId($params);
    }

    // manual-check
    public static function validateSearch(array $params, ?string $enrichmentKey): int|false {
        return self::validateCsrf($params)
            ?: self::validateSearchEnrichment($enrichmentKey)
            ?: self::validateSearchType($params)
            ?: self::validateSearchValue($params);
    }

    // non-admin pages
    public static function validateForgotPassword(array $params): int|false {
        return self::validateCsrf($params)
            ?: self::validateEmailPresence($params);
    }

    public static function validateSignup(array $params): int|false {
        return self::validateCsrf($params)
            ?: self::validateEmailPresence($params)
            ?: self::validatePasswordPresence($params)
            ?: self::validateEmailCorrect($params)
            ?: self::validateEmailNew($params)
            ?: self::validatePasswordLength($params)
            ?: self::validateTimezone($params)
            ?: self::validateRulesPresetId($params);
    }

    public static function validatePasswordRecoveringPost(array $params): int|false {
        return self::validateCsrf($params)
            ?: self::validateNewPasswordPresence($params)
            ?: self::validateNewPasswordLength($params)
            ?: self::validatePasswordConfirmationPresence($params)
            ?: self::validatePasswordCompare($params)
            ?: self::validateResetSession($params);
    }

    public static function validateLogin(array $params): int|false {
        return self::validateCsrf($params)
            ?: self::validateEmailPresence($params)
            ?: self::validatePasswordPresence($params);
    }

    public static function validatePasswordRecovering(?array $params): int|false {
        $errorCode = self::validatePasswordRenewKeyPresence($params);
        if ($errorCode) {
            return $errorCode;
        }

        $createdAt = tirreno('models')->forgotPassword->getUnusedByRenewKey($params['renewKey']);
        if (!$createdAt) {
            return tirreno('utils')->errorCodes->RENEW_KEY_IS_NOT_CORRECT;
        }

        $currentTime = time();
        $linkTime = strtotime($createdAt);
        $lifeTime = tirreno('storage')->get('RENEW_PASSWORD_LINK_TIME');

        if ($currentTime > $linkTime + $lifeTime) {
            return tirreno('utils')->errorCodes->RENEW_KEY_WAS_EXPIRED;
        }

        return false;
    }
}
