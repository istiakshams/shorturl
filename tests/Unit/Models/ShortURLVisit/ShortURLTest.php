<?php

namespace IstiakShams\ShortURL\Tests\Unit\Models\ShortURLVisit;

use IstiakShams\ShortURL\Models\ShortURL;
use IstiakShams\ShortURL\Models\ShortURLVisit;
use IstiakShams\ShortURL\Tests\Unit\TestCase;
use PHPUnit\Framework\Attributes\Test;

final class ShortURLTest extends TestCase
{
    #[Test]
    public function short_url_can_be_fetched_from_visit(): void
    {
        $shortURL = ShortURL::create([
            'destination_url' => 'https://example.com',
            'default_short_url' => 'https://domain.com/12345',
            'url_key' => '12345',
            'single_use' => true,
            'track_visits' => true,
        ]);

        /** @var ShortURLVisit $visit */
        $visit = ShortURLVisit::create(['short_url_id' => $shortURL->id, 'visited_at' => now()]);

        $this->assertTrue($visit->shortURL->is($shortURL));
    }
}
