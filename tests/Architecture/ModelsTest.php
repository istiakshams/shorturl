<?php

use Illuminate\Database\Eloquent\Model;

test('models extends base model')
    ->expect('IstiakShams\ShortURL\Models')
    ->classes()
    ->toExtend(Model::class)
    ->ignoring('IstiakShams\ShortURL\Models\Factories');

test('model factories extend the base factory class')
    ->expect('IstiakShams\ShortURL\Models\Factories')
    ->classes()
    ->toExtend('Illuminate\Database\Eloquent\Factories\Factory');
