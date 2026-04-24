<?php

namespace App\Services;

class LevelService
{
    private static array $tiers = [
        ['name' => 'Grandmaster', 'min' => 25, 'color' => '#EF4444', 'gradient' => 'linear-gradient(135deg, #EF4444, #F97316)'],
        ['name' => 'Master',      'min' => 18, 'color' => '#A855F7', 'gradient' => 'linear-gradient(135deg, #A855F7, #8B5CF6)'],
        ['name' => 'Diamond',     'min' => 12, 'color' => '#60A5FA', 'gradient' => 'linear-gradient(135deg, #60A5FA, #38BDF8)'],
        ['name' => 'Platinum',    'min' => 8,  'color' => '#00BECF', 'gradient' => 'linear-gradient(135deg, #00BECF, #14B8A6)'],
        ['name' => 'Gold',        'min' => 5,  'color' => '#FFD700', 'gradient' => 'linear-gradient(135deg, #FFD700, #FBBF24)'],
        ['name' => 'Silver',      'min' => 3,  'color' => '#A8A9AD', 'gradient' => 'linear-gradient(135deg, #A8A9AD, #D1D5DB)'],
        ['name' => 'Bronze',      'min' => 1,  'color' => '#CD7F32', 'gradient' => 'linear-gradient(135deg, #CD7F32, #F59E0B)'],
        ['name' => 'Pemula',      'min' => 0,  'color' => '#9ca3af', 'gradient' => 'linear-gradient(135deg, #9ca3af, #d1d5db)'],
    ];

    /**
     * Calculate level data based on number of completed courses.
     *
     * @return array{
     *   courses_completed: int,
     *   level: array{name: string, color: string, gradient: string, min: int},
     *   next_level: array{name: string, color: string, min: int}|null,
     *   level_progress: int,
     *   is_max_level: bool
     * }
     */
    public static function calculateLevel(int $coursesCompleted): array
    {
        $tiers = self::$tiers;
        $currentLevel = end($tiers); // Default: Pemula
        $nextLevel = null;

        foreach ($tiers as $i => $tier) {
            if ($coursesCompleted >= $tier['min']) {
                $currentLevel = $tier;
                $nextLevel = $i > 0 ? $tiers[$i - 1] : null;
                break;
            }
        }

        $isMaxLevel = $nextLevel === null;
        $progress = $isMaxLevel
            ? 100
            : ($nextLevel['min'] > 0 ? (int) round(($coursesCompleted / $nextLevel['min']) * 100) : 0);

        return [
            'courses_completed' => $coursesCompleted,
            'level' => [
                'name' => $currentLevel['name'],
                'color' => $currentLevel['color'],
                'gradient' => $currentLevel['gradient'],
                'min' => $currentLevel['min'],
            ],
            'next_level' => $nextLevel ? [
                'name' => $nextLevel['name'],
                'color' => $nextLevel['color'],
                'min' => $nextLevel['min'],
            ] : null,
            'level_progress' => $progress,
            'is_max_level' => $isMaxLevel,
        ];
    }

    /**
     * Get the raw tiers array (useful for views).
     */
    public static function getTiers(): array
    {
        return self::$tiers;
    }
}
