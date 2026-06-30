<?php

namespace Database\Seeders;

use App\Models\ChargeSetting;
use Illuminate\Database\Seeder;

class ChargeSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key'         => ChargeSetting::KEY_LATE_CHECKOUT,
                'label'       => 'Denda telat check-out',
                'category'    => 'fine',
                'amount'      => 50000,
                'unit'        => 'fixed_per_hour',
                'description' => 'Dikenakan per jam keterlambatan setelah batas waktu check-out (dibulatkan ke atas).',
            ],
            [
                'key'         => ChargeSetting::KEY_SMOKING_FINE,
                'label'       => 'Denda merokok di kamar',
                'category'    => 'fine',
                'amount'      => 250000,
                'unit'        => 'fixed',
                'description' => 'Dikenakan satu kali bila Housekeeping menemukan bekas/bau rokok di kamar non-smoking.',
            ],
            [
                'key'         => ChargeSetting::KEY_CHECKOUT_HOUR,
                'label'       => 'Jam batas check-out',
                'category'    => 'policy',
                'amount'      => 12, // 12:00 siang
                'unit'        => 'hour',
                'description' => 'Jam standar tamu harus check-out (format 24 jam, mis. 12 = 12:00 siang).',
            ],
            [
                'key'         => ChargeSetting::KEY_GRACE_MINUTES,
                'label'       => 'Toleransi keterlambatan',
                'category'    => 'policy',
                'amount'      => 30,
                'unit'        => 'minutes',
                'description' => 'Masa toleransi (menit) setelah jam batas sebelum denda telat mulai dihitung.',
            ],
        ];

        foreach ($settings as $setting) {
            ChargeSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
