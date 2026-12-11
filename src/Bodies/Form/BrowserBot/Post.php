<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Bodies\Form\BrowserBot;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'exec' => 'multi',
    ];

    public const array REQUIRED_FIELDS = [
        'url',
    ];

    protected const array VALIDATION = [
        'delay' => [
            'format' => 'int32',
        ],
        'timeout' => [
            'format' => 'int32',
        ],
    ];

    /**
     * Delay in seconds to wait before capturing any page data, executing selectors or JavaScript
     * Format: int32
     */
    public int $delay {
        set {
            $this->assigning('delay', $value);
            $this->delay = $value;
        }
    }
    /**
     * Execute JavaScript on the website. This parameter accepts JavaScript as either a string containing JavaScript or for sending multiple separate statements a JSON array or POST array can also be used. If a statement returns any value it will be returned in the 'exec-results' response. You can also use the following specially defined user interaction functions: <br> <br> <div> sleep(seconds); Just wait/sleep for the specified number of seconds. <br>click('selector'); Click on the first element matching the given selector. <br>focus('selector'); Focus on the first element matching the given selector. <br>keys('characters'); Send the specified keyboard characters. Use click() or focus() first to send keys to a specific element. <br>enter(); Send the Enter key. <br>tab(); Send the Tab key. <br> </div>
     */
    public \TypedArray\StringArray $exec;
    /**
     * Ignore any TLS/SSL certificate errors and load the page anyway
     */
    #[\SDKGenerator\Runtime\Wire('ignore-certificate-errors')]
    public bool $ignoreCertificateErrors;
    /**
     * Extract content from the page DOM using this selector. Commonly known as a CSS selector, you can find a good reference <a href="https://www.w3schools.com/cssref/css_selectors.asp">here</a>
     */
    public string $selector;
    /**
     * Timeout in seconds. Give up if still trying to load the page after this number of seconds
     * Format: int32
     */
    public int $timeout {
        set {
            $this->assigning('timeout', $value);
            $this->timeout = $value;
        }
    }
    /**
     * The URL to load
     */
    public string $url;
    /**
     * Override the browsers default user-agent string with this one
     */
    #[\SDKGenerator\Runtime\Wire('user-agent')]
    public string $userAgent;
}
