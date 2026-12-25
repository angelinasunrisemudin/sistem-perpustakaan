<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = fake('id_ID');

        $profilesByEmail = [
            'budi.santoso@perpustakaan.id' => [
                'identity_number' => '3273011205980001',
                'phone' => '081234567801',
                'address' => 'Jl. Merdeka No. 12, Bandung, Jawa Barat',
                'join_date' => now()->subMonths(10)->toDateString(),
                'expired_date' => now()->addMonths(14)->toDateString(),
                'status' => 'active',
                'max_borrow_quota' => 3,
            ],
            'dewi.lestari@perpustakaan.id' => [
                'identity_number' => '3273024508990002',
                'phone' => '081234567802',
                'address' => 'Jl. Diponegoro No. 45, Surabaya, Jawa Timur',
                'join_date' => now()->subMonths(8)->toDateString(),
                'expired_date' => now()->addMonths(16)->toDateString(),
                'status' => 'active',
                'max_borrow_quota' => 5,
            ],
            'rizky.pratama@perpustakaan.id' => [
                'identity_number' => '3273031803000003',
                'phone' => '081234567803',
                'address' => 'Jl. Sudirman No. 88, Jakarta Selatan, DKI Jakarta',
                'join_date' => now()->subMonths(6)->toDateString(),
                'expired_date' => now()->addMonths(18)->toDateString(),
                'status' => 'active',
                'max_borrow_quota' => 3,
            ],
            'putri.ayu@perpustakaan.id' => [
                'identity_number' => '3273046211010004',
                'phone' => '081234567804',
                'address' => 'Jl. Malioboro No. 27, Yogyakarta, DIY',
                'join_date' => now()->subMonths(4)->toDateString(),
                'expired_date' => now()->addMonths(20)->toDateString(),
                'status' => 'active',
                'max_borrow_quota' => 3,
            ],
            'ahmad.fauzi@perpustakaan.id' => [
                'identity_number' => '3273050907970005',
                'phone' => '081234567805',
                'address' => 'Jl. Ahmad Yani No. 101, Semarang, Jawa Tengah',
                'join_date' => now()->subMonths(12)->toDateString(),
                'expired_date' => now()->addMonths(6)->toDateString(),
                'status' => 'suspended',
                'max_borrow_quota' => 3,
            ],
            'nadia.permata@perpustakaan.id' => [
                'identity_number' => '3273065402960006',
                'phone' => '081234567806',
                'address' => 'Jl. Gatot Subroto No. 19, Medan, Sumatera Utara',
                'join_date' => now()->subMonths(18)->toDateString(),
                'expired_date' => now()->subMonths(1)->toDateString(),
                'status' => 'inactive',
                'max_borrow_quota' => 3,
            ],
        ];

        $anggotaUsers = User::query()
            ->where('role', 'Anggota')
            ->orderBy('id')
            ->get();

        foreach ($anggotaUsers as $user) {
            $existingMember = Member::query()->where('user_id', $user->id)->first();
            $profile = $profilesByEmail[$user->email] ?? [
                'identity_number' => $faker->unique()->numerify('3273############'),
                'phone' => $faker->numerify('0812########'),
                'address' => $faker->address(),
                'join_date' => now()->subMonths(3)->toDateString(),
                'expired_date' => now()->addYear()->toDateString(),
                'status' => 'active',
                'max_borrow_quota' => 3,
            ];

            Member::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'member_code' => $existingMember?->member_code ?? Member::generateMemberCode(),
                    'identity_number' => $profile['identity_number'],
                    'phone' => $profile['phone'],
                    'address' => $profile['address'],
                    'join_date' => $profile['join_date'],
                    'expired_date' => $profile['expired_date'],
                    'status' => $profile['status'],
                    'max_borrow_quota' => $profile['max_borrow_quota'],
                ]
            );
        }
    }
}
