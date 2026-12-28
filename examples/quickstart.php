<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \NeutrinoAPISDK\Api\EmailValidateApi;
use \NeutrinoAPISDK\DTOs\EmailValidateResponse;
use \NeutrinoAPISDK\Query\EmailValidate\Get as EmailQuery;
use \SDKClient\Authentication\{ApiKey, Security};
use \SDKRuntime\Connector;

$user = getenv('NEUTRINO_USER_ID') ?: throw new RuntimeException('Set NEUTRINO_USER_ID.');
$key = getenv('NEUTRINO_API_KEY') ?: throw new RuntimeException('Set NEUTRINO_API_KEY.');
$connector = new Connector(
    EmailValidateApi::SERVERS[0]['url'],
    http_errors: true,
    security: new Security([
        'user-id' => ApiKey::header('user-id', $user),
        'api-key' => ApiKey::header('api-key', $key),
    ]),
);

$query = new EmailQuery(['email' => 'someone@example.com', 'fixTypos' => true]);
$answer = EmailValidateApi::get($query, connector: $connector);
if ($answer instanceof EmailValidateResponse) {
    echo $answer->valid ? "Valid\n" : "Invalid\n";
}
