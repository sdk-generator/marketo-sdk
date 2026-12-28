# Marketo SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/marketo-sdk.svg)](https://packagist.org/packages/sdk-generator/marketo-sdk)

**Marketo Engage leads, assets, identity and users from typed PHP.**

381 operations of the Marketo Engage REST API: Lead Database, Asset, Identity and User Management, merged from the Swagger definitions Adobe publishes.

> Unofficial. Not affiliated with, endorsed by or supported by Adobe (Marketo Engage). See [NOTICE.md](NOTICE.md).

## Install

Version `0.5.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/marketo-sdk:^0.5.0"
```

## Quick start

This offline example reads an export response using a simulated transport. The saved Swagger documents omit authentication for this operation. The generated method suppresses default credentials. This example sends no traffic and supplies no access token.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \GuzzleHttp\Psr7\Response;
use \MarketoSDK\Api\Bulk\V1\Activities\ExportJsonApi;
use \Psr\Http\Message\{RequestInterface, ResponseInterface};
use \SDKClient\Transport\Transport;
use \SDKRuntime\Connector;

$transport = new class implements Transport {
    public function send(RequestInterface $request, bool $stream = false): ResponseInterface
    {
        return new Response(
            200,
            ['Content-Type' => 'application/json'],
            '{"success":true,"requestId":"example","result":[],"errors":[],"warnings":[]}',
        );
    }
};
$connector = new Connector(
    'https://example.test',
    http_errors: true,
    transport: $transport,
);

$jobs = ExportJsonApi::get(connector: $connector);
echo $jobs->success ? "Sample accepted\n" : "Check the sample errors\n";
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 381 calls and their signatures.

## Upgrading from 0.4.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/marketo-sdk/blob/v0.4.0/README.md) covers the earlier release.

- Import resources from `MarketoSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\MarketoSDK\MarketoSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.
- Use the enum declared on the property. See the [example](docs/OPERATIONS.md#enum-example).

The [authentication note](docs/OPERATIONS.md#authentication) explains why the example uses a simulated response.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

381 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `rest` | 331 |
| `bulk` | 36 |
| `userservice` | 12 |
| `identity` | 2 |

## Good to know

- The Marketo Data Ingestion API is a separate OpenAPI 3 document and is not included.
- Test authentication against your own approved environment before relying on live calls.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://developer.adobe.com/marketo-apis/)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
