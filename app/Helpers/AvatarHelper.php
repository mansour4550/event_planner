<?php

namespace App\Helpers;

class AvatarHelper
{
    /**
     * Get user initials from name
     */
    public static function getInitials($name)
    {
        $words = explode(' ', trim($name));
        
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        
        return strtoupper(substr($name, 0, 2));
    }

    /**
     * Generate a color based on user name
     */
    public static function getColor($name)
    {
        $colors = [
            '#6366f1', // Indigo
            '#8b5cf6', // Purple
            '#ec4899', // Pink
            '#ef4444', // Red
            '#f59e0b', // Amber
            '#10b981', // Emerald
            '#3b82f6', // Blue
            '#06b6d4', // Cyan
            '#14b8a6', // Teal
            '#f97316', // Orange
        ];
        
        $hash = 0;
        for ($i = 0; $i < strlen($name); $i++) {
            $hash = ord($name[$i]) + (($hash << 5) - $hash);
        }
        
        $index = abs($hash) % count($colors);
        return $colors[$index];
    }
}
