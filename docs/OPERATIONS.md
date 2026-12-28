# NeutrinoAPI SDK for PHP: operations

[All 27 operations](#operation-index) are available under `NeutrinoAPISDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Post`](../src/DTOs/QrCode/Post.php) in this SDK.

```php
use \NeutrinoAPISDK\DTOs\QrCode\Post;
```

## Operation index

| Operation | HTTP | Path | Method under `NeutrinoAPISDK\Api` |
| --- | --- | --- | --- |
| Bad Word Filter | POST | `/bad-word-filter` | [`BadWordFilterApi::post()`](../src/Api/BadWordFilterApi.php#L14) |
| BIN List Download | GET | `/bin-list-download` | [`BinListDownloadApi::get()`](../src/Api/BinListDownloadApi.php#L15) |
| BIN Lookup | GET | `/bin-lookup` | [`BinLookupApi::get()`](../src/Api/BinLookupApi.php#L14) |
| Browser Bot | POST | `/browser-bot` | [`BrowserBotApi::post()`](../src/Api/BrowserBotApi.php#L14) |
| Convert | GET | `/convert` | [`ConvertApi::get()`](../src/Api/ConvertApi.php#L14) |
| Email Validate | GET | `/email-validate` | [`EmailValidateApi::get()`](../src/Api/EmailValidateApi.php#L14) |
| Email Verify | GET | `/email-verify` | [`EmailVerifyApi::get()`](../src/Api/EmailVerifyApi.php#L14) |
| Geocode Address | GET | `/geocode-address` | [`GeocodeAddressApi::get()`](../src/Api/GeocodeAddressApi.php#L14) |
| Geocode Reverse | GET | `/geocode-reverse` | [`GeocodeReverseApi::get()`](../src/Api/GeocodeReverseApi.php#L14) |
| HLR Lookup | GET | `/hlr-lookup` | [`HlrLookupApi::get()`](../src/Api/HlrLookupApi.php#L14) |
| Host Reputation | GET | `/host-reputation` | [`HostReputationApi::get()`](../src/Api/HostReputationApi.php#L14) |
| HTML Clean | POST | `/html-clean` | [`HtmlCleanApi::post()`](../src/Api/HtmlCleanApi.php#L15) |
| HTML Render | POST | `/html-render` | [`HtmlRenderApi::post()`](../src/Api/HtmlRenderApi.php#L15) |
| Image Resize | POST | `/image-resize` | [`ImageResizeApi::post()`](../src/Api/ImageResizeApi.php#L15) |
| Image Watermark | POST | `/image-watermark` | [`ImageWatermarkApi::post()`](../src/Api/ImageWatermarkApi.php#L15) |
| IP Blocklist | GET | `/ip-blocklist` | [`IpBlocklistApi::get()`](../src/Api/IpBlocklistApi.php#L14) |
| IP Blocklist Download | GET | `/ip-blocklist-download` | [`IpBlocklistDownloadApi::get()`](../src/Api/IpBlocklistDownloadApi.php#L15) |
| IP Info | GET | `/ip-info` | [`IpInfoApi::get()`](../src/Api/IpInfoApi.php#L14) |
| IP Probe | GET | `/ip-probe` | [`IpProbeApi::get()`](../src/Api/IpProbeApi.php#L14) |
| Phone Playback | POST | `/phone-playback` | [`PhonePlaybackApi::post()`](../src/Api/PhonePlaybackApi.php#L14) |
| Phone Validate | GET | `/phone-validate` | [`PhoneValidateApi::get()`](../src/Api/PhoneValidateApi.php#L14) |
| Phone Verify | POST | `/phone-verify` | [`PhoneVerifyApi::post()`](../src/Api/PhoneVerifyApi.php#L14) |
| QR Code | POST | `/qr-code` | [`QrCodeApi::post()`](../src/Api/QrCodeApi.php#L15) |
| SMS Verify | POST | `/sms-verify` | [`SmsVerifyApi::post()`](../src/Api/SmsVerifyApi.php#L14) |
| UA Lookup | GET | `/ua-lookup` | [`UaLookupApi::get()`](../src/Api/UaLookupApi.php#L14) |
| URL Info | GET | `/url-info` | [`UrlInfoApi::get()`](../src/Api/UrlInfoApi.php#L14) |
| Verify Security Code | GET | `/verify-security-code` | [`VerifySecurityCodeApi::get()`](../src/Api/VerifySecurityCodeApi.php#L14) |
