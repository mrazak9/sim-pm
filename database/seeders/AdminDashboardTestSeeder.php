<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * This seeder creates dummy login session data for testing the admin dashboard.
     * Only use this in development/testing environment!
     */
    public function run(): void
    {
        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:121.0) Gecko/20100101 Firefox/121.0',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36 Edg/119.0.0.0',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.1 Safari/605.1.15',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36 OPR/106.0.0.0',
            'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        ];

        $users = ['admin', 'user1', 'user2', 'user3', 'dosen1', 'tendik1'];
        $usernames = ['Administrator', 'User Satu', 'User Dua', 'User Tiga', 'Dosen Satu', 'Tendik Satu'];

        echo "Creating dummy login sessions for the last 14 days...\n";

        for ($day = 13; $day >= 0; $day--) {
            $date = Carbon::now()->subDays($day);

            // Random number of logins per day (10-50)
            $loginsPerDay = rand(10, 50);

            for ($i = 0; $i < $loginsPerDay; $i++) {
                $userIndex = array_rand($users);

                // Random hour between 6 AM and 10 PM
                $hour = rand(6, 22);
                $minute = rand(0, 59);
                $second = rand(0, 59);

                $loginTime = $date->copy()->setTime($hour, $minute, $second);
                $logoutTime = $loginTime->copy()->addMinutes(rand(30, 240));

                DB::connection('gate')->table('sc_usersession')->insert([
                    'sessionid' => uniqid('sess_', true),
                    't_userid' => $users[$userIndex],
                    't_username' => $usernames[$userIndex],
                    't_logintime' => $loginTime,
                    't_logouttime' => $logoutTime,
                    't_loginattempt' => 1,
                    't_ipaddress' => '192.168.1.' . rand(1, 254),
                    't_hostname' => 'PC-' . strtoupper(substr(md5(rand()), 0, 8)),
                    't_osname' => $userAgents[array_rand($userAgents)],
                ]);
            }

            echo "  Day -$day: Created $loginsPerDay login sessions\n";
        }

        echo "\nDummy data created successfully!\n";
        echo "You can now test the admin dashboard at: http://127.0.0.1:8000/admin\n";
    }
}
