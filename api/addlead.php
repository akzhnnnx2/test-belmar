<?php

// принимаем форму, добавляем ip и статичные поля, шлём в crm
$cfg = require __DIR__ . '/config.php';
header('Content-Type: application/json');

$in = json_decode(file_get_contents('php://input'), true) ?: [];
$ip = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '')[0]);

$body = [
    'firstName' => $in['firstName'] ?? '',
    'lastName' => $in['lastName'] ?? '',
    'phone' => $in['phone'] ?? '',
    'email' => $in['email'] ?? '',
    'landingUrl' => $in['landingUrl'] ?? '',
    'ip' => $ip,
    'box_id' => $cfg['BOX_ID'],
    'offer_id' => $cfg['OFFER_ID'],
    'countryCode' => $cfg['COUNTRY_CODE'],
    'language' => $cfg['LANGUAGE'],
    'password' => $cfg['PASSWORD'],
];

echo crmRequest($cfg['API_URL'] . '/addlead', $cfg['TOKEN'], $body);
