<?php

declare(strict_types=1);

namespace IstiakShams\ShortURL\Interfaces;

interface UrlKeyGenerator
{
    public function generateRandom(): string;

    public function generateKeyUsing(?int $seed = null): string;
}
