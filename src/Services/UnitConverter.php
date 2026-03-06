<?php

namespace App\Services;

class UnitConverter
{
    /**
     * Convert quantity from one unit to base unit (grams for weight, ml for volume)
     * 
     * @param float $quantity The quantity to convert
     * @param int|string $unit The unit ID or symbol
     * @return float The quantity in base units
     */
    public static function toBaseUnit(float $quantity, $unit): float
    {
        // Unit conversion map: key (ID or symbol) => multiplier to base unit
        // Base units: Weight=g, Volume=ml, Count=pc
        $conversions = [
            // Standard IDs from DB
            1 => 1000,    // kg to g
            'kg' => 1000,
            2 => 1,       // g to g
            'g' => 1,
            3 => 1000,    // l to ml
            'l' => 1000,
            4 => 1,       // ml to ml
            'ml' => 1,
            5 => 1,       // pc to pc
            'pc' => 1,

            // Additional logical units (if added to DB later)
            't' => 1000000,   // ton to g
            'ton' => 1000000,
            'lb' => 453.59,   // pound to g
            'oz' => 28.35,    // ounce to g
            'dz' => 12,       // dozen to pc
            'dozen' => 12,
            'cup' => 240,     // cup to ml
            'pt' => 473.18,   // pint to ml
            'gal' => 3785.41, // gallon to ml
        ];

        $multiplier = $conversions[$unit] ?? 1;
        return $quantity * $multiplier;
    }

    /**
     * Convert quantity from one unit to another
     * 
     * @param float $quantity The quantity to convert
     * @param int|string $fromUnit The source unit ID or symbol
     * @param int|string $toUnit The target unit ID or symbol
     * @return float The converted quantity
     */
    public static function convert(float $quantity, $fromUnit, $toUnit): float
    {
        if ($fromUnit === $toUnit) {
            return $quantity;
        }

        $baseValue = self::toBaseUnit($quantity, $fromUnit);

        // Target multiplier lookup
        $conversions = [
            1 => 1000,
            'kg' => 1000,
            2 => 1,
            'g' => 1,
            3 => 1000,
            'l' => 1000,
            4 => 1,
            'ml' => 1,
            5 => 1,
            'pc' => 1,
            't' => 1000000,
            'ton' => 1000000,
            'lb' => 453.59,
            'oz' => 28.35,
            'dz' => 12,
            'dozen' => 12,
            'cup' => 240,
            'pt' => 473.18,
            'gal' => 3785.41
        ];

        $targetMultiplier = $conversions[$toUnit] ?? 1;
        return $baseValue / $targetMultiplier;
    }

    /**
     * Check if two units are compatible for conversion
     * 
     * @param int $unitId1 First unit ID
     * @param int $unitId2 Second unit ID
     * @return bool True if units can be converted between each other
     */
    public static function areCompatible(int $unitId1, int $unitId2): bool
    {
        // Weight units: kg (1), g (2)
        $weightUnits = [1, 2];
        // Volume units: l (3), ml (4)
        $volumeUnits = [3, 4];
        // Piece units: pc (5)
        $pieceUnits = [5];

        if (in_array($unitId1, $weightUnits) && in_array($unitId2, $weightUnits)) {
            return true;
        }
        if (in_array($unitId1, $volumeUnits) && in_array($unitId2, $volumeUnits)) {
            return true;
        }
        if (in_array($unitId1, $pieceUnits) && in_array($unitId2, $pieceUnits)) {
            return true;
        }
        return false;
    }
}
