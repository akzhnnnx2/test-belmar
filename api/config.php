<?php

// запрос в crm с токеном
function crmRequest($url, $token, $body) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['token: ' . $token, 'Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($body),
        CURLOPT_TIMEOUT => 20,
    ]);
    $res = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);

    // если не ушло, отдаём ошибку а не пустоту
    return $res !== false ? $res : json_encode(['status' => false, 'error' => $err]);
}

// доступы и статичные поля из тз
return [
    'API_URL' => 'https://crm.belmar.pro/api/v1',
    'TOKEN' => 'ba67df6a-a17c-476f-8e95-bcdb75ed3958',
    'PASSWORD' => 'qwerty12',
    'BOX_ID' => 28,
    'OFFER_ID' => 5,
    'COUNTRY_CODE' => 'GB',
    'LANGUAGE' => 'en',
];
