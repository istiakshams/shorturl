<?php

use IstiakShams\ShortURL\Interfaces\UserAgentDriver;

test('user agent drivers implement the driver interface')
    ->expect('IstiakShams\ShortURL\Classes\UserAgent')
    ->classes()
    ->toImplement(UserAgentDriver::class);
