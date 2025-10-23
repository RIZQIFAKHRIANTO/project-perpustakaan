<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Point;
use App\Models\User;
use Illuminate\Http\Request;

class GamificationController extends Controller
{
    public function awardPoints(User $user, int $points, string $activityType, string $description = null)
    {
        Point::create([
            'user_id' => $user->id,
            'points' => $points,
            'activity_type' => $activityType,
            'description' => $description,
        ]);

        $this->checkForBadges($user);
    }

    public function checkForBadges(User $user)
    {
        $totalPoints = $user->totalPoints();
        $badges = Badge::where('points_required', '<=', $totalPoints)->get();

        foreach ($badges as $badge) {
            if (!$user->badges()->where('badge_id', $badge->id)->exists()) {
                $user->badges()->attach($badge->id, ['earned_at' => now()]);
            }
        }
    }

    public function getLeaderboard()
    {
        return User::with('badges')
            ->whereIn('role', ['guru', 'siswa'])
            ->get()
            ->map(function ($user) {
                return [
                    'name' => $user->nama_lengkap,
                    'points' => $user->totalPoints(),
                    'badges_count' => $user->badges->count(),
                    'role' => $user->role,
                ];
            })
            ->sortByDesc('points')
            ->take(10);
    }

    public function getUserAchievements(User $user)
    {
        return [
            'total_points' => $user->totalPoints(),
            'badges' => $user->badges,
            'recent_points' => $user->points()->latest()->take(5)->get(),
        ];
    }
}
