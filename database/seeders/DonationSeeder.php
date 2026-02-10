<?php

namespace Database\Seeders;

use App\Models\Donation;
use App\Models\DonationRequest;
use App\Models\IdentityVerification;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DonationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 15 users with Arabic names
        $users = collect();
        for ($i = 1; $i <= 15; $i++) {
            $uniqueEmail = "user{$i}_" . uniqid() . "@example.com";
            $users->push(User::factory()->create([
                'name' => $this->getArabicName($i),
                'email' => $uniqueEmail,
            ]));
        }

        // Create 25 donation requests with Arabic content
        $donationRequests = collect();
        for ($i = 1; $i <= 25; $i++) {
            $donationRequests->push(DonationRequest::factory()->create([
                'user_id' => $users->random()->id,
                'title' => $this->getArabicTitle($i),
                'description' => $this->getArabicDescription($i),
                'category' => $this->getRandomCategory(),
                'target_amount' => rand(1000, 10000),
                'current_amount' => 0,
                'status' => rand(0, 1) ? 'active' : 'pending', // Mix of active and pending
            ]));
        }

        // Add images to donation requests (1-5 images each, mandatory)
        foreach ($donationRequests as $request) {
            // Add 1-5 images to each request (at least 1 is mandatory)
            $imageCount = rand(1, 5);
            for ($j = 1; $j <= $imageCount; $j++) {
                $imageIndex = rand(1, 30); // Use random image from our 30 images
                $imagePath = "public/images/sample-donations/donation_$imageIndex.jpg";
                if (file_exists($imagePath)) {
                    $request->addMedia($imagePath)
                        ->toMediaCollection('images');
                }
            }
        }

        // Create identity verifications for some users
        $verificationUsers = $users->random(10); // 10 users with identity verification
        foreach ($verificationUsers as $user) {
            $verification = IdentityVerification::create([
                'user_id' => $user->id,
                'status' => $this->getRandomVerificationStatus(),
                'rejection_reason' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
            ]);

            // Add ID images (front and back)
            $frontImagePath = "public/images/sample-ids/id_front_" . rand(1, 10) . ".jpg";
            $backImagePath = "public/images/sample-ids/id_back_" . rand(1, 10) . ".jpg";
            
            if (file_exists($frontImagePath)) {
                $verification->addMedia($frontImagePath)->toMediaCollection('id_images');
            }
            if (file_exists($backImagePath)) {
                $verification->addMedia($backImagePath)->toMediaCollection('id_images');
            }

            // If approved or rejected, set reviewer info
            if (in_array($verification->status, ['approved', 'rejected'])) {
                $verification->update([
                    'reviewed_by' => 1, // Admin user
                    'reviewed_at' => now()->subDays(rand(1, 30)),
                ]);
                
                if ($verification->status === 'rejected') {
                    $verification->update([
                        'rejection_reason' => $this->getRandomRejectionReason(),
                    ]);
                }
            }
        }

        // Create some donations for each request
        foreach ($donationRequests as $request) {

                // Create 1-5 donations per request
                $donationCount = rand(1, 5);

                for ($i = 0; $i < $donationCount; $i++) {
                    Donation::factory()->create([
                        'donation_request_id' => $request->id,
                        'donor_id' => $users->random()->id,
                    ]);
                }

                // Update current_amount based on donations
                $totalDonations = $request->donations()->sum('amount');
                $request->update(['current_amount' => $totalDonations]);

                // Mark as completed if target reached
                if ($totalDonations >= $request->target_amount) {
                    $request->update(['status' => 'completed']);
                }
        }
    }

    private function getArabicName($index): string
    {
        $names = [
            'أحمد محمد', 'فاطمة علي', 'محمد حسن', 'عائشة أحمد', 'علي محمود',
            'مريم سعد', 'يوسف إبراهيم', 'زينب عمر', 'خالد عبدالله', 'نور الدين',
            'سارة محمد', 'عبدالرحمن أحمد', 'هند علي', 'محمود حسن', 'ريم أحمد'
        ];
        return $names[($index - 1) % count($names)];
    }

    private function getArabicTitle($index): string
    {
        $titles = [
            'مساعدة في شراء مواد غذائية', 'تأمين إيجار المنزل', 'رسوم مدرسية للأطفال',
            'تكاليف علاج طارئ', 'شراء ملابس شتوية', 'مساعدة في فواتير الكهرباء',
            'شراء أدوية ضرورية', 'رسوم جامعة', 'إصلاح سيارة للعمل', 'مساعدة في الولادة',
            'شراء جهاز كمبيوتر للدراسة', 'تكاليف عملية جراحية', 'مساعدة في الزواج',
            'شراء كتب مدرسية', 'تكاليف نقل للمستشفى', 'مساعدة في فتح مشروع صغير',
            'شراء أثاث منزلي', 'تكاليف علاج الأسنان', 'مساعدة في السفر للعلاج',
            'شراء جهاز تنفس', 'رسوم دورة تدريبية', 'مساعدة في إصلاح المنزل',
            'شراء حليب للأطفال', 'تكاليف فحص طبي', 'مساعدة في شراء هاتف للعمل'
        ];
        return $titles[($index - 1) % count($titles)];
    }

    private function getArabicDescription($index): string
    {
        $descriptions = [
            'أنا في حاجة ماسة للمساعدة في شراء المواد الغذائية الأساسية لعائلتي. الوضع المالي صعب جداً ولا أستطيع توفير الطعام لأطفالي.',
            'أحتاج مساعدة في دفع إيجار المنزل. المالك يطالبني بالدفع وأنا عاطل عن العمل ولا أملك المال الكافي.',
            'ابني يحتاج للذهاب للمدرسة ولكن لا أستطيع دفع الرسوم المدرسية. أرجو المساعدة في تعليمه.',
            'أحتاج مساعدة عاجلة في تكاليف العلاج. الطبيب قال أنني أحتاج عملية جراحية فورية.',
            'الشتاء قادم وأطفالي لا يملكون ملابس دافئة. أرجو المساعدة في شراء ملابس شتوية لهم.',
            'فواتير الكهرباء متراكمة ولا أستطيع دفعها. الخدمة ستقطع قريباً وأحتاج المساعدة.',
            'أحتاج أدوية ضرورية لمرضي المزمن ولكن لا أستطيع شراءها. أرجو المساعدة في توفيرها.',
            'ابنتي تريد إكمال دراستها الجامعية ولكن الرسوم مرتفعة جداً. أرجو المساعدة في تعليمها.',
            'سيارتي معطلة وأحتاجها للذهاب للعمل. إصلاحها مكلف جداً وأرجو المساعدة.',
            'زوجتي حامل وتحتاج رعاية طبية خاصة. التكاليف مرتفعة وأرجو المساعدة في الولادة.',
            'أحتاج جهاز كمبيوتر لابني للدراسة عن بُعد. لا أستطيع شراءه وأرجو المساعدة.',
            'أحتاج عملية جراحية عاجلة ولكن التكاليف مرتفعة جداً. أرجو المساعدة في العلاج.',
            'أريد الزواج ولكن لا أستطيع توفير تكاليف الزواج. أرجو المساعدة في تحقيق حلمي.',
            'أطفالي يحتاجون كتب مدرسية جديدة ولكن لا أستطيع شراءها. أرجو المساعدة في تعليمهم.',
            'أحتاج للذهاب للمستشفى ولكن لا أستطيع دفع تكاليف النقل. أرجو المساعدة.',
            'أريد فتح مشروع صغير لتحسين وضعي المالي ولكن لا أملك رأس المال. أرجو المساعدة.',
            'منزلي يحتاج أثاث جديد ولكن لا أستطيع شراءه. أرجو المساعدة في تحسين منزلي.',
            'أحتاج علاج أسنان عاجل ولكن التكاليف مرتفعة. أرجو المساعدة في العلاج.',
            'أحتاج السفر للخارج للعلاج ولكن لا أستطيع دفع تكاليف السفر. أرجو المساعدة.',
            'أحتاج جهاز تنفس لوالدي المريض ولكن لا أستطيع شراءه. أرجو المساعدة في إنقاذ حياته.',
            'أريد الالتحاق بدورة تدريبية لتحسين مهاراتي ولكن الرسوم مرتفعة. أرجو المساعدة.',
            'منزلي يحتاج إصلاحات عاجلة ولكن لا أستطيع دفع التكاليف. أرجو المساعدة في إصلاحه.',
            'أطفالي يحتاجون حليب الأطفال ولكن لا أستطيع شراءه. أرجو المساعدة في تغذيتهم.',
            'أحتاج فحص طبي شامل ولكن لا أستطيع دفع التكاليف. أرجو المساعدة في الفحص.',
            'أحتاج هاتف للعمل ولكن لا أستطيع شراءه. أرجو المساعدة في الحصول على عمل.'
        ];
        return $descriptions[($index - 1) % count($descriptions)];
    }

    private function getRandomCategory(): string
    {
        $categories = ['food', 'emergency', 'housing', 'education', 'treatment'];
        return $categories[array_rand($categories)];
    }

    private function getRandomVerificationStatus(): string
    {
        $statuses = ['pending', 'approved', 'rejected'];
        $weights = [40, 45, 15]; // 40% pending, 45% approved, 15% rejected
        
        $random = rand(1, 100);
        $cumulative = 0;
        
        foreach ($statuses as $index => $status) {
            $cumulative += $weights[$index];
            if ($random <= $cumulative) {
                return $status;
            }
        }
        
        return 'pending';
    }

    private function getRandomRejectionReason(): string
    {
        $reasons = [
            'الصورة غير واضحة',
            'معلومات الهوية غير مكتملة',
            'الصورة مقطوعة أو غير مقروءة',
            'نوع الهوية غير مقبول',
            'الصورة قديمة أو منتهية الصلاحية',
            'عدم وضوح البيانات الشخصية',
            'الصورة مقلوبة أو غير صحيحة',
            'نوع الملف غير مدعوم'
        ];
        
        return $reasons[array_rand($reasons)];
    }
}
