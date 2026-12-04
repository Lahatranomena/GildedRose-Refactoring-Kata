package com.gildedrose;

import org.junit.jupiter.api.Test;

import static org.junit.jupiter.api.Assertions.assertEquals;

/**
 * Tests de caractérisation : ils figent le comportement ACTUEL du code.
 * Ils ne disent pas que le comportement est "bon", seulement qu'il ne doit pas changer pendant le refactoring.
 */
class GildedRoseTest {

    private static final String BRIE = "Aged Brie";
    private static final String SULFURAS = "Sulfuras, Hand of Ragnaros";
    private static final String BACKSTAGE = "Backstage passes to a TAFKAL80ETC concert";

    /** Applique une journée sur un seul article et le retourne. */
    private Item update(String name, int sellIn, int quality) {
        Item[] items = { new Item(name, sellIn, quality) };
        new GildedRose(items).updateQuality();
        return items[0];
    }

    private void check(Item item, int expectedSellIn, int expectedQuality) {
        assertEquals(expectedSellIn, item.sellIn, "sellIn");
        assertEquals(expectedQuality, item.quality, "quality");
    }

    // ---------- Article normal ----------

    @Test
    void normalItem_qualityDecreasesByOneBeforeSellDate() {
        check(update("Basic item", 10, 20), 9, 19);
    }

    @Test
    void normalItem_qualityDecreasesByTwoOnceSellDatePassed() {
        check(update("Basic item", 0, 20), -1, 18);
        check(update("Basic item", -5, 20), -6, 18);
    }

    @Test
    void normalItem_qualityNeverNegative() {
        check(update("Basic item", 10, 0), 9, 0);
        check(update("Basic item", 0, 1), -1, 0);
        check(update("Basic item", 0, 0), -1, 0);
    }

    // ---------- Aged Brie ----------

    @Test
    void agedBrie_qualityIncreasesByOneBeforeSellDate() {
        check(update(BRIE, 10, 20), 9, 21);
    }

    @Test
    void agedBrie_qualityIncreasesByTwoOnceSellDatePassed() {
        check(update(BRIE, 0, 20), -1, 22);
        check(update(BRIE, -3, 20), -4, 22);
    }

    @Test
    void agedBrie_qualityNeverAbove50() {
        check(update(BRIE, 10, 50), 9, 50);
        check(update(BRIE, 10, 49), 9, 50);
        check(update(BRIE, 0, 49), -1, 50);
        check(update(BRIE, 0, 50), -1, 50);
    }

    // ---------- Sulfuras ----------

    @Test
    void sulfuras_neverChanges() {
        check(update(SULFURAS, 10, 80), 10, 80);
        check(update(SULFURAS, 0, 80), 0, 80);
        check(update(SULFURAS, -1, 80), -1, 80);
    }

    // ---------- Backstage passes ----------

    @Test
    void backstage_increasesByOneWhenMoreThan10DaysLeft() {
        check(update(BACKSTAGE, 11, 20), 10, 21);
        check(update(BACKSTAGE, 30, 20), 29, 21);
    }

    @Test
    void backstage_increasesByTwoWhen10To6DaysLeft() {
        check(update(BACKSTAGE, 10, 20), 9, 22);
        check(update(BACKSTAGE, 6, 20), 5, 22);
    }

    @Test
    void backstage_increasesByThreeWhen5To1DaysLeft() {
        check(update(BACKSTAGE, 5, 20), 4, 23);
        check(update(BACKSTAGE, 1, 20), 0, 23);
    }

    @Test
    void backstage_dropsToZeroAfterConcert() {
        check(update(BACKSTAGE, 0, 20), -1, 0);
        check(update(BACKSTAGE, -2, 20), -3, 0);
    }

    @Test
    void backstage_qualityNeverAbove50() {
        check(update(BACKSTAGE, 11, 50), 10, 50);
        check(update(BACKSTAGE, 10, 49), 9, 50);
        check(update(BACKSTAGE, 5, 48), 4, 50);
        check(update(BACKSTAGE, 5, 50), 4, 50);
    }

    // ---------- Conjured (non géré dans le code d'origine) ----------

    @Test
    void conjured_currentlyBehavesLikeNormalItem() {
        // Comportement actuel : dégradation normale. La règle "x2" n'est PAS implémentée.
        check(update("Conjured Mana Cake", 10, 20), 9, 19);
        check(update("Conjured Mana Cake", 0, 20), -1, 18);
    }

    // ---------- Plusieurs articles / plusieurs jours ----------

    @Test
    void severalItemsAreUpdatedIndependently() {
        Item[] items = {
            new Item("Basic item", 5, 10),
            new Item(BRIE, 5, 10),
            new Item(SULFURAS, 5, 80)
        };
        new GildedRose(items).updateQuality();
        check(items[0], 4, 9);
        check(items[1], 4, 11);
        check(items[2], 5, 80);
    }

    @Test
    void backstage_overSeveralDays() {
        Item[] items = { new Item(BACKSTAGE, 11, 20) };
        GildedRose app = new GildedRose(items);
        int[] expectedQuality = { 21, 23, 25, 27, 29, 31, 34, 37, 40, 43, 46, 0 };
        for (int day = 0; day < expectedQuality.length; day++) {
            app.updateQuality();
            assertEquals(expectedQuality[day], items[0].quality, "jour " + (day + 1));
        }
    }
}
