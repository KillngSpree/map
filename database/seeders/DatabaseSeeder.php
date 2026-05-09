<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Driver;
use App\Models\Geofence;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Admin Account ─────────────────────────────────────
        User::create([
            'name'     => 'System Administrator',
            'email'    => 'admin@driver-tracking.test',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'is_active'=> true,
        ]);

        // ─── Sample Drivers ────────────────────────────────────
        $drivers = [
            [
                'name'    => 'Juan dela Cruz',
                'email'   => 'juan@driver-tracking.test',
                'plate'   => 'ABC-1234',
                'vehicle' => 'sedan',
                'color'   => 'Silver',
                'model'   => 'Toyota Vios',
                'phone'   => '09171234567',
                'license' => 'N03-12-345678',
                'lat'     => 14.5995,
                'lng'     => 120.9842,
            ],
            [
                'name'    => 'Maria Santos',
                'email'   => 'maria@driver-tracking.test',
                'plate'   => 'XYZ-5678',
                'vehicle' => 'van',
                'color'   => 'White',
                'model'   => 'Toyota Hi-Ace',
                'phone'   => '09181234567',
                'license' => 'N03-12-567890',
                'lat'     => 14.6100,
                'lng'     => 121.0000,
            ],
            [
                'name'    => 'Pedro Reyes',
                'email'   => 'pedro@driver-tracking.test',
                'plate'   => 'LMN-9012',
                'vehicle' => 'motorcycle',
                'color'   => 'Black',
                'model'   => 'Honda Click 125i',
                'phone'   => '09191234567',
                'license' => 'N03-12-901234',
                'lat'     => 14.5800,
                'lng'     => 120.9700,
            ],
            [
                'name'    => 'Ana Garcia',
                'email'   => 'ana@driver-tracking.test',
                'plate'   => 'QRS-3456',
                'vehicle' => 'truck',
                'color'   => 'Blue',
                'model'   => 'Isuzu Elf',
                'phone'   => '09201234567',
                'license' => 'N03-12-345610',
                'lat'     => 14.6200,
                'lng'     => 121.0200,
            ],
            [
                'name'    => 'Carlos Mendoza',
                'email'   => 'carlos@driver-tracking.test',
                'plate'   => 'DEF-7890',
                'vehicle' => 'sedan',
                'color'   => 'Red',
                'model'   => 'Mitsubishi Mirage',
                'phone'   => '09211234567',
                'license' => 'N03-12-789012',
                'lat'     => 14.5700,
                'lng'     => 121.0100,
            ],
        ];

        foreach ($drivers as $index => $data) {
            $user = User::create([
                'name'      => $data['name'],
                'email'     => $data['email'],
                'password'  => Hash::make('driver123'),
                'role'      => 'driver',
                'is_active' => true,
            ]);

            Driver::create([
                'user_id'          => $user->id,
                'employee_id'      => 'EMP-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'phone'            => $data['phone'],
                'license_number'   => $data['license'],
                'license_expiry'   => now()->addYears(2),
                'vehicle_plate'    => $data['plate'],
                'vehicle_type'     => $data['vehicle'],
                'vehicle_color'    => $data['color'],
                'vehicle_model'    => $data['model'],
                'status'           => 'offline',
                'current_latitude' => $data['lat'],
                'current_longitude'=> $data['lng'],
            ]);
        }

        // ─── Sample Geofences ──────────────────────────────────
        $geofences = [
            [
                'name'            => 'Main Office',
                'center_latitude' => 14.5995,
                'center_longitude'=> 120.9842,
                'radius_meters'   => 300,
                'color'           => '#6366f1',
                'alert_on_exit'   => true,
            ],
            [
                'name'            => 'Warehouse District',
                'center_latitude' => 14.6100,
                'center_longitude'=> 121.0000,
                'radius_meters'   => 500,
                'color'           => '#f59e0b',
                'alert_on_enter'  => true,
                'alert_on_exit'   => true,
            ],
        ];

        foreach ($geofences as $gf) {
            Geofence::create(array_merge(['is_active' => true], $gf));
        }

        $this->command->info('✅ Seeding complete!');
        $this->command->info('   Admin login: admin@driver-tracking.test / admin123');
        $this->command->info('   Driver login: juan@driver-tracking.test / driver123');
    }
}
