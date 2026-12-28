<?php

namespace Obuchalka\Comments;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

ini_set('memory_limit', '5024M');
Loc::loadMessages(__FILE__);

class Main
{
    public const RECAPTCHA_PUBLIC_KEY = 'recaptcha_public_key';
    public const RECAPTCHA_SECRET_KEY = 'recaptcha_secret_key';
    public const MODULE_ID = 'obuchalka.comments';

    public static function get_recaptcha_public_key()
    {
        return Option::get(self::MODULE_ID, self::RECAPTCHA_PUBLIC_KEY, '');
    }

    public static function get_recaptcha_secret_key()
    {
        return Option::get(self::MODULE_ID, self::RECAPTCHA_SECRET_KEY, '');
    }

    /**
     * Проверка ответа reCAPTCHA v2 через Google siteverify
     * @param string $captchaResponse значение $_POST['g-recaptcha-response']
     * @param string|null $remoteIp IP пользователя
     * @return bool
     */
    public static function checkRecaptcha(string $captchaResponse, ?string $remoteIp = null): bool
    {
        if (empty($captchaResponse)) {
            return false;
        }

        $secretKey = self::get_recaptcha_secret_key();
        if (empty($secretKey)) {
            return false;
        }

        $postData = http_build_query([
            'secret'   => $secretKey,
            'response' => $captchaResponse,
            'remoteip' => $remoteIp,
        ]);

        $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $postData,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 5,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $result = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($result === false) {
            // логируем ошибку соединения с Google, если нужно
            return false;
        }

        $response = json_decode($result, true);

        return !empty($response['success']);
    }
}