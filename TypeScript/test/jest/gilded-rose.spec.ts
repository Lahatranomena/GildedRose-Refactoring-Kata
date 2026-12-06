import { Item, GildedRose } from '@/gilded-rose';

const BRIE = 'Aged Brie';
const SULFURAS = 'Sulfuras, Hand of Ragnaros';
const PASSES = 'Backstage passes to a TAFKAL80ETC concert';
const CONJURED = 'Conjured Mana Cake';

describe('Gilded Rose rules', () => {
  it.each([
    // name, sellIn, quality, expectedSellIn, expectedQuality
    ['foo', 10, 20, 9, 19],
    ['foo', 0, 20, -1, 18],
    ['foo', 5, 0, 4, 0],
    ['foo', 0, 1, -1, 0],

    [BRIE, 10, 20, 9, 21],
    [BRIE, 0, 20, -1, 22],
    [BRIE, 5, 50, 4, 50],
    [BRIE, 0, 49, -1, 50],

    [SULFURAS, 5, 80, 5, 80],
    [SULFURAS, 0, 80, 0, 80],
    [SULFURAS, -1, 80, -1, 80],

    [PASSES, 15, 20, 14, 21],
    [PASSES, 10, 20, 9, 22],
    [PASSES, 6, 20, 5, 22],
    [PASSES, 5, 20, 4, 23],
    [PASSES, 1, 20, 0, 23],
    [PASSES, 0, 20, -1, 0],
    [PASSES, 10, 49, 9, 50],
    [PASSES, 5, 49, 4, 50],

    // Conjured : rouge tant que la fonctionnalité n'est pas faite
    [CONJURED, 10, 20, 9, 18],
    [CONJURED, 0, 20, -1, 16],
    [CONJURED, 5, 1, 4, 0],
    [CONJURED, 0, 3, -1, 0],
  ])(
    '%s (sellIn %i, quality %i) -> sellIn %i, quality %i',
    (name, sellIn, quality, expectedSellIn, expectedQuality) => {
      const gildedRose = new GildedRose([new Item(name, sellIn, quality)]);
      const [item] = gildedRose.updateQuality();

      expect(item.sellIn).toBe(expectedSellIn);
      expect(item.quality).toBe(expectedQuality);
    },
  );
});
