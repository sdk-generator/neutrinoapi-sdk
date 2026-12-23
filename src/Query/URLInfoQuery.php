<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query;

use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class URLInfoQuery extends QueryParams
{
    #[Wire('fetch-content')]
    public bool $fetchContent;

    #[Wire('ignore-certificate-errors')]
    public bool $ignoreCertificateErrors;

    #[Format('int32')]
    public int $retry;

    #[Format('int32')]
    public int $timeout;

    #[Required]
    public string $url;
}
