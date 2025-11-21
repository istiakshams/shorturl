<?php

test('interfaces directory contains only interfaces')
    ->expect('IstiakShams\ShortURL\Interfaces')
    ->toBeInterfaces();
