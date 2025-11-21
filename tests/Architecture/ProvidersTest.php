<?php

test('providers extend the base provider class')
    ->expect('IstiakShams\ShortURL\Providers')
    ->classes()
    ->toExtend(\Illuminate\Support\ServiceProvider::class);
