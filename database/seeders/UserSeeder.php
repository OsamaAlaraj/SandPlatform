<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 20 users with Arabic names
        $arabicNames = [
            'أحمد محمد علي', 'فاطمة حسن إبراهيم', 'محمد عبدالله السعد', 'عائشة أحمد محمود',
            'علي محمود حسن', 'مريم سعد الدين', 'يوسف إبراهيم أحمد', 'زينب عمر محمد',
            'خالد عبدالله علي', 'نور الدين أحمد', 'سارة محمد حسن', 'عبدالرحمن أحمد علي',
            'هند علي محمود', 'محمود حسن إبراهيم', 'ريم أحمد محمد', 'سعد الدين علي',
            'نورا محمد حسن', 'عبدالله أحمد محمود', 'فاطمة علي إبراهيم', 'محمد حسن السعد'
        ];

        $arabicEmails = [
            'ahmed.mohamed@example.com', 'fatima.hassan@example.com', 'mohamed.abdullah@example.com',
            'aisha.ahmed@example.com', 'ali.mahmoud@example.com', 'mariam.saad@example.com',
            'youssef.ibrahim@example.com', 'zeinab.omar@example.com', 'khaled.abdullah@example.com',
            'nour.ahmed@example.com', 'sara.mohamed@example.com', 'abdelrahman.ahmed@example.com',
            'hind.ali@example.com', 'mahmoud.hassan@example.com', 'reem.ahmed@example.com',
            'saad.ali@example.com', 'nora.mohamed@example.com', 'abdullah.ahmed@example.com',
            'fatima.ali@example.com', 'mohamed.hassan@example.com'
        ];

        for ($i = 0; $i < 20; $i++) {
            User::create([
                'name' => $arabicNames[$i],
                'email' => $arabicEmails[$i],
                'password' => Hash::make('password'),
                'phone' => '05' . rand(10000000, 99999999),
                'birth_date' => fake()->dateTimeBetween('-60 years', '-18 years'),
                'email_verified_at' => now(),
                'is_admin' => false,
            ]);
        }

        $this->command->info('تم إنشاء 20 مستخدم بنجاح');
    }
}
