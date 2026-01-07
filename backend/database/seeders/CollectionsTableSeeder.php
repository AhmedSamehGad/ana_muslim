<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CollectionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $collections = [
            [
                'name' => '40-hadith-nawawi',
                'english_name' => '40 Hadith Nawawi',
                'arabic_name' => 'الأربعون النووية',
                'description' => 'A compilation of forty hadiths by Imam Yahya ibn Sharaf al-Nawawi, one of the most famous and widely studied collections of hadith in Sunni Islam. The collection contains forty-two hadiths (though it is called "forty") that cover the fundamental aspects of Islamic religion, including beliefs, worship, ethics, and spirituality.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'riyad-us-saliheen',
                'english_name' => 'Riyad as-Saliheen',
                'arabic_name' => 'رياض الصالحين',
                'description' => 'A famous collection of hadith by Imam Yahya ibn Sharaf al-Nawawi, focusing on ethics, manners, worship, and the purification of the soul. It is organized by topics and widely studied by Muslims worldwide.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'sahih-bukhari',
                'english_name' => 'Sahih al-Bukhari',
                'arabic_name' => 'صحيح البخاري',
                'description' => 'The most authentic collection of hadith in Sunni Islam, compiled by Imam Muhammad al-Bukhari. It contains approximately 7,563 hadiths with full isnad (chain of narrators).',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'sahih-muslim',
                'english_name' => 'Sahih Muslim',
                'arabic_name' => 'صحيح مسلم',
                'description' => 'The second most authentic hadith collection in Sunni Islam, compiled by Imam Muslim ibn al-Hajjaj. It contains about 7,500 hadiths.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'sunan-abi-dawud',
                'english_name' => 'Sunan Abi Dawud',
                'arabic_name' => 'سنن أبي داود',
                'description' => 'One of the six major hadith collections (Kutub al-Sittah) compiled by Abu Dawud al-Sijistani. It focuses on legal hadiths (ahadith al-ahkam).',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'jami-at-tirmidhi',
                'english_name' => 'Jami at-Tirmidhi',
                'arabic_name' => 'جامع الترمذي',
                'description' => 'A hadith collection compiled by Imam al-Tirmidhi, known for its commentary on the authenticity of hadiths and classification into sahih, hasan, daif, etc.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'sunan-nasai',
                'english_name' => 'Sunan an-Nasai',
                'arabic_name' => 'سنن النسائي',
                'description' => 'A hadith collection by Imam an-Nasai, considered one of the most reliable after Sahihain (Bukhari and Muslim).',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'sunan-ibn-majah',
                'english_name' => 'Sunan Ibn Majah',
                'arabic_name' => 'سنن ابن ماجه',
                'description' => 'One of the six major hadith collections compiled by Ibn Majah. It contains over 4,000 hadiths.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'mishkat-al-masabih',
                'english_name' => 'Mishkat al-Masabih',
                'arabic_name' => 'مشكاة المصابيح',
                'description' => 'A popular hadith collection compiled by Al-Khatib al-Tabrizi, based on Masabih al-Sunnah by Al-Baghawi.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'bulugh-al-maram',
                'english_name' => 'Bulugh al-Maram',
                'arabic_name' => 'بلوغ المرام',
                'description' => 'A hadith collection by Ibn Hajar al-Asqalani focusing on legal hadiths, widely used for Islamic jurisprudence.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('collections')->insert($collections);
    }
}