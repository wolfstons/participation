<?php declare(strict_types=1);

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\DB;

final readonly class Statistics
{
    // Minden esemény a rá érkezett aktív jelentkezések számával.
    // A LEFT JOIN miatt a 0 jelentkezős események is megjelennek.
    public function eventStats(null $_, array $args): array
    {
        return DB::select('
            SELECT e.id, e.title, COUNT(r.id) AS registration_count
            FROM events e
            LEFT JOIN registrations r
                ON r.event_id = e.id AND r.deleted_at IS NULL
            GROUP BY e.id, e.title
            ORDER BY registration_count DESC, e.id
        ');
    }

    // Azok a felhasználók, akik jelenleg egy eseményre sem jelentkeztek.
    public function usersWithoutRegistration(null $_, array $args): array
    {
        return DB::select('
            SELECT u.id, u.name, u.email
            FROM users u
            WHERE NOT EXISTS (
                SELECT 1 FROM registrations r
                WHERE r.user_id = u.id AND r.deleted_at IS NULL
            )
            ORDER BY u.name
        ');
    }
}
