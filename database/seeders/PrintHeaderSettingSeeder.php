<?php

namespace Database\Seeders;

use App\Models\PrintHeaderSetting;
use Illuminate\Database\Seeder;

class PrintHeaderSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'document_type' => 'consultation_prescription',
                'left_title_bn' => 'ডাঃ হরিশংকর দাশ',
                'left_subtitle_bn' => '(চক্ষু বিশেষজ্ঞ ও সার্জন)',
                'left_details_bn' => [
                    'এম.বি.বি.এস (ঢাকা), ডি.ও.এম.এস (ভিয়েনা)',
                    'এম.এ.এম.এস (ভিয়েনা), জি.ডি.এম (বিএমজে, ইউকে)',
                    'ফ্যাকো সার্জারীতে বিশেষ প্রশিক্ষণপ্রাপ্ত',
                    'আহমেদাবাদ, ভারত',
                ],
                'center_title_bn' => 'পারামিতা চক্ষু হাসপাতাল (প্রাঃ)',
                'center_subtitle_bn' => '(সরকার অনুমোদিত)',
                'registration_no' => 'রেজিঃ নং- ৮০৬',
                'address_bn' => '৩২৫, চরপাড়া, ময়মনসিংহ।',
                'opening_hours_bn' => [
                    'রোগী দেখার সময়',
                    'বিকাল ৩.৩০ মিঃ হতে রাত ৮টা পর্যন্ত',
                    'শুক্রবার বেলা ১০টা হতে বিকাল ৩টা পর্যন্ত',
                ],
                'right_title_en' => 'DR. HARI SANKAR DAS',
                'right_subtitle_en' => '(Eye Specialist)',
                'right_details_en' => [
                    'M.B.B.S (Dhaka), D.O.M.S (Vienna)',
                    'M.A.M.S (Vienna), G.D.M (BMJ, UK)',
                    'SPECIALLY TRAINED IN PHACO SURGERY',
                    'Ahmedabad, India',
                ],
                'contact_phone' => '01301-206481',
                'email' => 'sankarh20@gmail.com',
                'accent_color' => '#26724f',
                'is_active' => true,
            ],
            [
                'document_type' => 'investigation',
                'center_title_en' => 'PARAMITA EYE HOSPITAL (PVT.)',
                'center_subtitle_bn' => 'GOVT. RECOGNISED',
                'registration_no' => 'Reg. No. 406',
                'address_bn' => 'CHARPARA, MYMENSINGH.',
                'contact_phone' => '01301-206481',
                'accent_color' => '#287048',
                'is_active' => true,
            ],
        ];

        foreach ($settings as $setting) {
            PrintHeaderSetting::query()->firstOrCreate(
                ['document_type' => $setting['document_type']],
                $setting
            );
        }
    }
}
