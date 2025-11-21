<?php

test('exceptions extend the base exception class')
    ->expect('IstiakShams\ShortURL\Exceptions')
    ->classes()
    ->toExtend(Exception::class);
