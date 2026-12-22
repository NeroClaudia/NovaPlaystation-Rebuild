<?php

namespace Database\Seeders;

use App\Enums\IdentityDocumentType;
use App\Enums\IdentityStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'NovaPS Demo Admin',
            'email' => 'admin@novaps.example',
            'username' => 'novaps_demo_admin',
            'password' => Hash::make(Str::random(40)),
        ]);

        for ($i = 1; $i <= 10; $i++) {
            $customer = User::factory()->customer()->create([
                'name' => sprintf('Demo Customer %02d', $i),
                'email' => sprintf('customer%02d@novaps.example', $i),
                'password' => Hash::make(Str::random(40)),
            ]);

            $customer->identity()->create([
                'identity_doc_type' => IdentityDocumentType::KTP,
                'identity_doc_url' => sprintf('demo/identities/customer-%02d.jpg', $i),
                'identity_status' => $i <= 8
                    ? IdentityStatus::Verified
                    : IdentityStatus::Pending,
                'identity_verified_at' => $i <= 8
                    ? now()
                    : null,
                'identity_verified_by' => $i <= 8
                    ? $admin->id
                    : null,
            ]);
        }
    }
}
