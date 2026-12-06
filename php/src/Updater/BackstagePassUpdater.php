<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class BackstagePassUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
        if ($item->sellIn <= 0) {
            $item->quality = 0;
        } else {
            $increase = match (true) {
                $item->sellIn <= 5 => 3,
                $item->sellIn <= 10 => 2,
                default => 1,
            };
            $item->quality = min(50, $item->quality + $increase);
        }

        $item->sellIn--;
    }
}
