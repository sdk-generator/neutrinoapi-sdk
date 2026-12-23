<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\APIError;
use \NeutrinoAPISDK\Query\IPBlocklistDownloadQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IpBlocklistDownloadApi extends NeutrinoAPISDK
{
    public static function get(
        ?IPBlocklistDownloadQuery $query = null,
        ?Connector $connector = null,
    ): ResponseInterface|APIError|null {
        /** @var ResponseInterface|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ip-blocklist-download',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            stream: true,
            responses: [200 => ResponseInterface::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
