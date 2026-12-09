<?php

namespace App\Domain\Health;

final class ChildWellnessEvaluator
{
    public function evaluate(?float $weightKg, ?float $heightCm, bool $vaccinationsComplete): array
    {
        $bmi = null;
        if ($weightKg !== null && $heightCm !== null && $weightKg > 0 && $heightCm > 0) {
            $heightMeters = $heightCm / 100;
            $bmi = round($weightKg / ($heightMeters * $heightMeters), 1);
        }

        $priority = ! $vaccinationsComplete || ($bmi !== null && ($bmi < 14 || $bmi > 25));

        return [
            'bmi' => $bmi,
            'nutrition_status' => $bmi === null ? 'not_recorded' : ($bmi < 14 ? 'underweight' : ($bmi > 25 ? 'overweight' : 'normal')),
            'vaccination_status' => $vaccinationsComplete ? 'complete' : 'follow_up',
            'medical_priority' => $priority ? 'high' : 'routine',
        ];
    }
}
