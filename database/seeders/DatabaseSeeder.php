<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\ActivityUpdate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->firstOrCreate(
            ['email' => 'support@example.com'],
            [
                'name' => 'Support Lead',
                'password' => Hash::make('password'),
                'phone' => '+233000000000',
                'role' => 'Applications Support Lead',
                'team' => 'Applications Support',
            ]
        );

        $activities = [
            [
                'title' => 'Daily SMS count versus log count',
                'description' => 'Compare SMS count from the platform dashboard against application logs and record any variance.',
                'category' => 'Reconciliation',
            ],
            [
                'title' => 'Application health check',
                'description' => 'Confirm queues, scheduled jobs, error logs, integrations, and core dashboards are healthy.',
                'category' => 'Monitoring',
            ],
            [
                'title' => 'Pending incident handover',
                'description' => 'Review unresolved issues, add current blocker, and identify next owner for handover.',
                'category' => 'Handover',
            ],
        ];

        foreach ($activities as $activity) {
            Activity::query()->firstOrCreate(['title' => $activity['title']], $activity);
        }

        Activity::query()->each(function (Activity $activity) use ($user): void {
            ActivityUpdate::query()->firstOrCreate(
                [
                    'activity_id' => $activity->id,
                    'performed_at' => Carbon::today()->setTime(9, 0),
                ],
                [
                    'user_id' => $user->id,
                    'status' => $activity->category === 'Handover' ? ActivityUpdate::STATUS_PENDING : ActivityUpdate::STATUS_DONE,
                    'remark' => $activity->category === 'Handover' ? 'Awaiting night shift confirmation.' : 'Completed and reviewed.',
                    'updater_name' => $user->name,
                    'updater_email' => $user->email,
                    'updater_phone' => $user->phone,
                    'updater_role' => $user->role,
                    'updater_team' => $user->team,
                ]
            );
        });
    }
}
