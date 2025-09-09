<?php
declare(strict_types=1);

require_once 'UserAuthenticator.php';

$authenticator = new UserAuthenticator();

$testData = [
    ['user', '12345'],
    ['mobile_user', 'qwerty'],
    ['wrong', 'password']
];

foreach ($testData as $data) {
    echo "Проверка: {$data[0]}/{$data[1]}\n";
    $authenticator->checkAuthentication($data[0], $data[1]);
    echo "---\n";
}