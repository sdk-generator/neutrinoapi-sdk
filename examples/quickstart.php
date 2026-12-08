<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use NeutrinoAPISDK\Configuration;
use NeutrinoAPISDK\NeutrinoAPISDK;
use NeutrinoAPISDK\Params\Query\EmailValidate\Get as EmailParams;
use NeutrinoAPISDK\EmailValidate;
use SDKGenerator\Runtime\Security\SecurityCredentials;

$configuration = new Configuration();
$configuration->securityCredentials = new SecurityCredentials([
    'user-id' => getenv('NEUTRINO_USER_ID') ?: '',
    'api-key' => getenv('NEUTRINO_API_KEY') ?: '',
]);
NeutrinoAPISDK::configure($configuration);

$result = EmailValidate::get(new EmailParams(email: 'someone@example.com', fixTypos: true));

echo json_encode($result), "\n";
