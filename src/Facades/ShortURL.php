<?php

declare(strict_types=1);

namespace IstiakShams\ShortURL\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string|null prefix()
 * @method static array<class-string> middleware()
 * @method static void routes()
 * @method static \IstiakShams\ShortURL\Classes\Builder destinationUrl(string $url)
 * @method static \IstiakShams\ShortURL\Classes\Builder singleUse(bool $isSingleUse = true)
 * @method static \IstiakShams\ShortURL\Classes\Builder secure(bool $isSecure = true)
 * @method static \IstiakShams\ShortURL\Classes\Builder forwardQueryParams(bool $shouldForwardQueryParams = true)
 * @method static \IstiakShams\ShortURL\Classes\Builder trackVisits(bool $trackUrlVisits = true)
 * @method static \IstiakShams\ShortURL\Classes\Builder trackIPAddress(bool $track = true)
 * @method static \IstiakShams\ShortURL\Classes\Builder trackOperatingSystem(bool $track = true)
 * @method static \IstiakShams\ShortURL\Classes\Builder trackOperatingSystemVersion(bool $track = true)
 * @method static \IstiakShams\ShortURL\Classes\Builder trackBrowser(bool $track = true)
 * @method static \IstiakShams\ShortURL\Classes\Builder trackBrowserVersion(bool $track = true)
 * @method static \IstiakShams\ShortURL\Classes\Builder trackRefererURL(bool $track = true)
 * @method static \IstiakShams\ShortURL\Classes\Builder trackDeviceType(bool $track = true)
 * @method static \IstiakShams\ShortURL\Classes\Builder urlKey(string $key)
 * @method static \IstiakShams\ShortURL\Classes\Builder keyGenerator(\IstiakShams\ShortURL\Classes\KeyGenerator $keyGenerator)
 * @method static \IstiakShams\ShortURL\Classes\Builder redirectStatusCode(int $statusCode)
 * @method static \IstiakShams\ShortURL\Classes\Builder activateAt(\Carbon\Carbon $activationTime)
 * @method static \IstiakShams\ShortURL\Classes\Builder deactivateAt(\Carbon\Carbon $deactivationTime)
 * @method static \IstiakShams\ShortURL\Classes\Builder generateKeyUsing(int $generateUsing)
 * @method static \IstiakShams\ShortURL\Classes\Builder beforeCreate(\Closure $callback)
 * @method static \IstiakShams\ShortURL\Models\ShortURL make()
 * @method static array<string,mixed> toArray()
 * @method static \IstiakShams\ShortURL\Classes\Builder resetOptions()
 * @method static \IstiakShams\ShortURL\Classes\Builder|mixed when(\Closure|mixed|null $value = null, callable|null $callback = null, callable|null $default = null)
 * @method static \IstiakShams\ShortURL\Classes\Builder|mixed unless(\Closure|mixed|null $value = null, callable|null $callback = null, callable|null $default = null)
 *
 * @see \IstiakShams\ShortURL\Classes\Builder
 */
class ShortURL extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'short-url.builder';
    }
}
