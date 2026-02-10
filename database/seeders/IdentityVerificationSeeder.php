<?php

namespace Database\Seeders;

use App\Models\IdentityVerification;
use App\Models\User;
use Illuminate\Database\Seeder;

class IdentityVerificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all users except admin
        $users = User::where('is_admin', false)->get();

        if ($users->count() < 20) {
            $this->command->error('يجب أن يكون هناك 20 مستخدم على الأقل لإنشاء 20 تحقق هوية');
            return;
        }

        // Create 20 identity verifications with different statuses
        $statuses = ['pending', 'approved', 'rejected'];
        $statusCounts = [
            'pending' => 8,   // 8 pending
            'approved' => 8,  // 8 approved
            'rejected' => 4   // 4 rejected
        ];

        $rejectionReasons = [
            'الصورة غير واضحة أو ضبابية',
            'معلومات الهوية غير مكتملة أو مقطوعة',
            'نوع الهوية غير مقبول أو غير صالح',
            'الصورة قديمة أو منتهية الصلاحية',
            'عدم وضوح البيانات الشخصية في الصورة',
            'الصورة مقلوبة أو غير صحيحة الاتجاه',
            'نوع الملف غير مدعوم أو تالف',
            'الصورة لا تحتوي على جميع البيانات المطلوبة',
            'جودة الصورة منخفضة جداً',
            'الصورة مكررة أو مستخدمة من قبل'
        ];

        $verificationIndex = 0;

        foreach ($statuses as $status) {
            $count = $statusCounts[$status];

            for ($i = 0; $i < $count; $i++) {
                $user = $users[$verificationIndex % $users->count()];

                $verification = IdentityVerification::create([
                    'user_id' => $user->id,
                    'status' => $status,
                    'rejection_reason' => null,
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                ]);

                // Add sample ID images (if they exist)
                $this->addSampleImages($verification);

                // Set reviewer info for approved/rejected verifications
                if (in_array($status, ['approved', 'rejected'])) {
                    $adminUser = User::where('is_admin', true)->first();

                    $verification->update([
                        'reviewed_by' => $adminUser ? $adminUser->id : 1,
                        'reviewed_at' => fake()->dateTimeBetween('-30 days', 'now'),
                    ]);

                    if ($status === 'rejected') {
                        $verification->update([
                            'rejection_reason' => $rejectionReasons[array_rand($rejectionReasons)],
                        ]);
                    }
                }

                $verificationIndex++;
            }
        }

        $this->command->info('تم إنشاء 20 تحقق هوية بنجاح:');
        $this->command->info('- 8 في انتظار المراجعة (pending)');
        $this->command->info('- 8 معتمدة (approved)');
        $this->command->info('- 4 مرفوضة (rejected)');
    }

    private function addSampleImages(IdentityVerification $verification): void
    {
        // Try to add sample ID images if they exist
        $sampleImagePaths = [
            'public/images/sample-ids/id_front_1.jpg',
            'public/images/sample-ids/id_back_1.jpg',
            'public/images/sample-ids/id_front_2.jpg',
            'public/images/sample-ids/id_back_2.jpg',
        ];

        foreach ($sampleImagePaths as $imagePath) {
            if (file_exists($imagePath)) {
                try {
                    $verification->addMedia($imagePath)->toMediaCollection('id_images');
                } catch (\Exception $e) {
                    // Continue if image can't be added
                    continue;
                }
            }
        }
    }
}
