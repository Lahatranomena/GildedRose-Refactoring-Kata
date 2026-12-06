<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class NormalItemUpdater implements ItemUpdater
{
    public function __construct(
        private int $degradationPerDay = 1
    ) {
    }

    public function update(Item $item): void
    {
        $item->sellIn--;

        $degradation = $item->sellIn < 0
            ? $this->degradationPerDay * 2
            : $this->degradationPerDay;

        $item->quality = max(0, $item->quality - $degradation);
    }
}
