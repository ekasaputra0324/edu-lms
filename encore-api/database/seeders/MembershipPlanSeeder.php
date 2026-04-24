<?php

namespace Database\Seeders;

use App\Models\MembershipPlan;
use Illuminate\Database\Seeder;

class MembershipPlanSeeder extends Seeder
{
    public function run(): void
    {
        MembershipPlan::updateOrCreate(
            ['slug' => 'platinum'],
            [
                'name' => 'Platinum',
                'badge' => 'Populer',
                'slug' => 'platinum',
                'description' => 'Akses premium bulanan ke seluruh kursus dan materi pembelajaran EduGaeni.',
                'benefits' => [
                    'Akses seluruh kursus premium',
                    'Sertifikat digital untuk setiap kursus',
                    'Materi pembelajaran lengkap (video & kuis)',
                    'Prioritas support',
                    'Update materi terbaru',
                ],
                'price' => 100000,
                'duration_type' => 'monthly',
                'show_price' => true,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        MembershipPlan::updateOrCreate(
            ['slug' => 'paket-sekolah-instansi'],
            [
                'name' => 'Paket Sekolah / Instansi',
                'badge' => 'Enterprise',
                'slug' => 'paket-sekolah-instansi',
                'description' => 'Paket khusus untuk sekolah dan instansi. Hubungi tim sales kami untuk penawaran terbaik.',
                'benefits' => [
                    'Akses seluruh kursus premium untuk semua anggota',
                    'Sertifikat digital untuk setiap peserta',
                    'Dashboard monitoring progress peserta',
                    'Dedicated account manager',
                    'Custom branding & laporan',
                    'Harga khusus volume',
                ],
                'price' => 0,
                'duration_type' => 'custom',
                'duration_days' => 365,
                'show_price' => false,
                'whatsapp_number' => '6281234567890',
                'whatsapp_message' => 'Halo, saya tertarik dengan Paket Sekolah/Instansi EduGaeni. Mohon info lebih lanjut.',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 2,
            ]
        );
    }
}
