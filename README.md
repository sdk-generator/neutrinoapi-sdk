# NeutrinoAPI SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/neutrinoapi-sdk.svg)](https://packagist.org/packages/sdk-generator/neutrinoapi-sdk)

**Validate emails, phones, IPs and URLs, look up BINs and more with NeutrinoAPI from PHP.**

27 NeutrinoAPI web services (email, phone and IP validation, BIN lookup, geolocation, URL analysis and conversion) as typed calls, with the user id and API key sent for you.

> Unofficial. Not affiliated with, endorsed by or supported by Neutrino API. See [NOTICE.md](NOTICE.md).

## Install

Version `0.5.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/neutrinoapi-sdk:^0.5.0"
```

## Quick start

Check a sample email address. This operation requires both account headers. Set `NEUTRINO_USER_ID` and `NEUTRINO_API_KEY` in your environment.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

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
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 27 calls and their signatures.

## Upgrading from 0.4.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/neutrinoapi-sdk/blob/v0.4.0/README.md) covers the earlier release.

- Import resources from `NeutrinoAPISDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\NeutrinoAPISDK\NeutrinoAPISDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

27 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `bad-word-filter` | 1 |
| `bin-list-download` | 1 |
| `bin-lookup` | 1 |
| `browser-bot` | 1 |
| `convert` | 1 |
| `email-validate` | 1 |
| `email-verify` | 1 |
| `geocode-address` | 1 |
| `geocode-reverse` | 1 |
| `hlr-lookup` | 1 |
| `host-reputation` | 1 |
| `html-clean` | 1 |

…and 15 more areas; the full list is in [docs/OPERATIONS.md](docs/OPERATIONS.md).

## Good to know

- The contract is the OpenAPI document of version 3.6.3 held by APIs.guru; check it against Neutrino's current documentation (see NOTICE.md).
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://www.neutrinoapi.com/api/)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
