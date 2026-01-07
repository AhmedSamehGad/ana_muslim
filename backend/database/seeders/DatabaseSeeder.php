<?php

namespace Database\Seeders;

use Database\Seeders\Suras\AlFatihaSeeder; // Surah 1
use Database\Seeders\Suras\AlBakaraSeeder; // Surah 2
use Database\Seeders\Suras\AliImranSeeder; // Surah 3
use Database\Seeders\Suras\AnisaaSeeder; // Surah 4
use Database\Seeders\Suras\AlMaaidaSeeder; // Surah 5
use Database\Seeders\Suras\AlAnaamSeeder; // Surah 6
use Database\Seeders\Suras\AlAaarafSeeder; // Surah 7
use Database\Seeders\Suras\AlAnfalSeeder; // Surah 8
use Database\Seeders\Suras\AtTawbahSeeder; // Surah 9
use Database\Seeders\Suras\YunusSeeder; // Surah 10
use Database\Seeders\Suras\HudSeeder; // Surah 11
use Database\Seeders\Suras\YussufSeeder; // Surah 12
use Database\Seeders\Suras\AlRaadSeeder; // Surah 13
use Database\Seeders\Suras\IbrahimSeeder; // Surah 14
use Database\Seeders\Suras\AlHijrSeeder; // Surah 15
use Database\Seeders\Suras\AnNamlSeeder; // Surah 16
use Database\Seeders\Suras\AlMumtahanahSeeder; // Surah 60
use Database\Seeders\Suras\AsSafSeeder; // Surah 61
use Database\Seeders\Suras\AlJumuahSeeder; // Surah 62
use Database\Seeders\Suras\AlMunafiqunSeeder; // Surah 63
use Database\Seeders\Suras\AtTaghabunSeeder; // Surah 64
use Database\Seeders\Suras\AtTalaqSeeder; // Surah 65
use Database\Seeders\Suras\AtTahrimSeeder; // Surah 66
use Database\Seeders\Suras\AlMulkSeeder; // Surah 67
use Database\Seeders\Suras\AlQalamSeeder; // Surah 68
use Database\Seeders\Suras\AlHaqqahSeeder; // Surah 69
use Database\Seeders\Suras\AlMaarijSeeder; // Surah 70
use Database\Seeders\Suras\NuhSeeder; // Surah 71
use Database\Seeders\Suras\AlJinnSeeder; // Surah 72
use Database\Seeders\Suras\AlMuzzammilSeeder; // Surah 73
use Database\Seeders\Suras\AlMuddaththirSeeder; // Surah 74
use Database\Seeders\Suras\AlQiyamahSeeder; // Surah 75
use Database\Seeders\Suras\AlInsanSeeder; // Surah 76
use Database\Seeders\Suras\AlMursalatSeeder; // Surah 77
use Database\Seeders\Suras\AnNabaSeeder; // Surah 78
use Database\Seeders\Suras\AnNaziatSeeder; // Surah 79
use Database\Seeders\Suras\AbasaSeeder; // Surah 80
use Database\Seeders\Suras\AtTakwirSeeder; // Surah 81
use Database\Seeders\Suras\AlInfitarSeeder; // Surah 82
use Database\Seeders\Suras\AlMutaffifinSeeder; // Surah 83
use Database\Seeders\Suras\AlInshiqaqSeeder; // Surah 84
use Database\Seeders\Suras\AlBurujSeeder; // Surah 85
use Database\Seeders\Suras\AtTariqSeeder; // Surah 86
use Database\Seeders\Suras\AlAlaSeeder; // Surah 87
use Database\Seeders\Suras\AlGhashiyahSeeder; // Surah 88
use Database\Seeders\Suras\AlFajrSeeder; // Surah 89
use Database\Seeders\Suras\AlBaladSeeder; // Surah 90
use Database\Seeders\Suras\AshShamsSeeder; // Surah 91
use Database\Seeders\Suras\AlLaylSeeder; // Surah 92
use Database\Seeders\Suras\AdDuhaaSeeder; // Surah 93
use Database\Seeders\Suras\AdDukhanSeeder;
use Database\Seeders\Suras\AdhDhariyatSeeder;
use Database\Seeders\Suras\AlAankabutSeeder;
use Database\Seeders\Suras\AshSharhSeeder; // Surah 94
use Database\Seeders\Suras\AtTinSeeder; // Surah 95
use Database\Seeders\Suras\AlAlaqSeeder; // Surah 96
use Database\Seeders\Suras\AlQadrSeeder; // Surah 97
use Database\Seeders\Suras\AlBayyinahSeeder; // Surah 98
use Database\Seeders\Suras\AzZalzalahSeeder; // Surah 99
use Database\Seeders\Suras\AlAdiyatSeeder; // Surah 100
use Database\Seeders\Suras\AlAhqafSeeder;
use Database\Seeders\Suras\AlAhzabSeeder;
use Database\Seeders\Suras\AlAnbyaSeeder;
use Database\Seeders\Suras\AlQariahSeeder; // Surah 101
use Database\Seeders\Suras\AtTakathurSeeder; // Surah 102
use Database\Seeders\Suras\AlAsrSeeder; // Surah 103
use Database\Seeders\Suras\AlHumazahSeeder; // Surah 104
use Database\Seeders\Suras\AlFilSeeder; // Surah 105
use Database\Seeders\Suras\QurayshSeeder; // Surah 106
use Database\Seeders\Suras\AlMaunSeeder; // Surah 107
use Database\Seeders\Suras\AlKawtharSeeder; // Surah 108
use Database\Seeders\Suras\AlKafirunSeeder; // Surah 109
use Database\Seeders\Suras\AnNasrSeeder; // Surah 110
use Database\Seeders\Suras\AlMasadSeeder; // Surah 111
use Database\Seeders\Suras\AlikhlasSeeder; // Surah 112
use Database\Seeders\Suras\AlFalaqSeeder; // Surah 113
use Database\Seeders\Suras\AlFathSeeder;
use Database\Seeders\Suras\AlFurqanSeeder;
use Database\Seeders\Suras\AlHadidSeeder;
use Database\Seeders\Suras\AlHajjSeeder;
use Database\Seeders\Suras\AlHashrSeeder;
use Database\Seeders\Suras\AlHujuratSeeder;
use Database\Seeders\Suras\AlIsraSeeder;
use Database\Seeders\Suras\AlJathiyahSeeder;
use Database\Seeders\Suras\AlKahfSeeder;
use Database\Seeders\Suras\AlMuaminunSeeder;
use Database\Seeders\Suras\AlMujadilaSeeder;
use Database\Seeders\Suras\AlQamarSeeder;
use Database\Seeders\Suras\AlQasasSeeder;
use Database\Seeders\Suras\AlWaqiahSeeder;
use Database\Seeders\Suras\AnNahlSeeder;
use Database\Seeders\Suras\AnNajmSeeder;
use Database\Seeders\Suras\AnNasSeeder; // Surah 114
use Database\Seeders\Suras\AnNurSeeder;
use Database\Seeders\Suras\ArRahmanSeeder;
use Database\Seeders\Suras\ArRumSeeder;
use Database\Seeders\Suras\AshShuaaraSeeder;
use Database\Seeders\Suras\AshShuraaSeeder;
use Database\Seeders\Suras\AsSaffatSeeder;
use Database\Seeders\Suras\AsSajdahSeeder;
use Database\Seeders\Suras\AtTurSeeder;
use Database\Seeders\Suras\AzZukhrufSeeder;
use Database\Seeders\Suras\AzZumarSeeder;
use Database\Seeders\Suras\FatirSeeder;
use Database\Seeders\Suras\FussilatSeeder;
use Database\Seeders\Suras\GhafirSeeder;
use Database\Seeders\Suras\LuqmanSeeder;
use Database\Seeders\Suras\MaryamSeeder;
use Database\Seeders\Suras\MuhammadSeeder;
use Database\Seeders\Suras\QafSeeder;
use Database\Seeders\Suras\SabaSeeder;
use Database\Seeders\Suras\SadSadSeeder;
use Database\Seeders\Suras\TahaSeeder;
use Database\Seeders\Suras\YaSinSeeder;
use Illuminate\Database\Seeder;
use Symfony\Component\Routing\Loader\Configurator\CollectionConfigurator;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            SuraSeeder::class, // Ensure this runs first if it sets up the Surah table
            AlFatihaSeeder::class, // Surah 1
            AlBakaraSeeder::class, // Surah 2
            AliImranSeeder::class, // Surah 3
            AnisaaSeeder::class, // Surah 4
            AlMaaidaSeeder::class, // Surah 5
            AlAnaamSeeder::class, // Surah 6
            AlAaarafSeeder::class, // Surah 7
            AlAnfalSeeder::class, // Surah 8
            AtTawbahSeeder::class, // Surah 9
            YunusSeeder::class, // Surah 10
            HudSeeder::class, // Surah 11
            YussufSeeder::class, // Surah 12
            AlRaadSeeder::class, // Surah 13
            IbrahimSeeder::class, // Surah 14
            AlHijrSeeder::class, // Surah 15
            AnNahlSeeder::class, // Surah 16
            AlIsraSeeder::class, // Surah 17
            AlKahfSeeder::class, // Surah 18
            MaryamSeeder::class, // Surah 19
            TahaSeeder::class, // Surah 20
            AlAnbyaSeeder::class, // Surah 21
            AlHajjSeeder::class, // Surah 22
            AlMuaminunSeeder::class, // Surah 23
            AnNurSeeder::class, // Surah 24
            AlFurqanSeeder::class, // Surah 25
            AshShuaaraSeeder::class, // Surah 26
            AnNamlSeeder::class, // Surah 27
            AlQasasSeeder::class, // Surah 28
            AlAankabutSeeder::class, // Surah 29
            ArRumSeeder::class, // Surah 30
            LuqmanSeeder::class, // Surah 31
            AsSajdahSeeder::class, // Surah 32
            AlAhzabSeeder::class, // Surah 33
            SabaSeeder::class, // Surah 34
            FatirSeeder::class, // Surah 35
            YaSinSeeder::class, // Surah 36
            AsSaffatSeeder::class, // Surah 37
            SadSadSeeder::class, // Surah 38
            AzZumarSeeder::class, // Surah 39
            GhafirSeeder::class, // Surah 40
            FussilatSeeder::class, // Surah 41
            AshShuraaSeeder::class, // Surah 42
            AzZukhrufSeeder::class, // Surah 43
            AdDukhanSeeder::class, // Surah 44
            AlJathiyahSeeder::class, // Surah 45
            AlAhqafSeeder::class, // Surah 46
            MuhammadSeeder::class, // Surah 47
            AlFathSeeder::class, // Surah 48
            AlHujuratSeeder::class, // Surah 49
            QafSeeder::class, // Surah 50 //
            AdhDhariyatSeeder::class, // Surah 51
            AtTurSeeder::class, // Surah 52
            AnNajmSeeder::class, // Surah 53
            AlQamarSeeder::class, // Surah 54
            ArRahmanSeeder::class, // Surah 55
            AlWaqiahSeeder::class, // Surah 56
            AlHadidSeeder::class, // Surah 57
            AlMujadilaSeeder::class, // Surah 58
            AlHashrSeeder::class, // Surah 59
            AlMumtahanahSeeder::class, // Surah 60
            AsSafSeeder::class, // Surah 61
            AlJumuahSeeder::class, // Surah 62
            AlMunafiqunSeeder::class, // Surah 63
            AtTaghabunSeeder::class, // Surah 64
            AtTalaqSeeder::class, // Surah 65
            AtTahrimSeeder::class, // Surah 66
            AlMulkSeeder::class, // Surah 67
            AlQalamSeeder::class, // Surah 68
            AlHaqqahSeeder::class, // Surah 69
            AlMaarijSeeder::class, // Surah 70
            NuhSeeder::class, // Surah 71
            AlJinnSeeder::class, // Surah 72
            AlMuzzammilSeeder::class, // Surah 73
            AlMuddaththirSeeder::class, // Surah 74
            AlQiyamahSeeder::class, // Surah 75
            AlInsanSeeder::class, // Surah 76
            AlMursalatSeeder::class, // Surah 77
            AnNabaSeeder::class, // Surah 78
            AnNaziatSeeder::class, // Surah 79
            AbasaSeeder::class,          // Surah 80
            AtTakwirSeeder::class,       // Surah 81
            AlInfitarSeeder::class,      // Surah 82
            AlMutaffifinSeeder::class,   // Surah 83
            AlInshiqaqSeeder::class,     // Surah 84
            AlBurujSeeder::class,        // Surah 85
            AtTariqSeeder::class,        // Surah 86
            AlAlaSeeder::class,          // Surah 87
            AlGhashiyahSeeder::class,    // Surah 88
            AlFajrSeeder::class,         // Surah 89
            AlBaladSeeder::class, // Surah 90
            AshShamsSeeder::class, // Surah 91
            AlLaylSeeder::class, // Surah 92
            AdDuhaaSeeder::class, // Surah 93
            AshSharhSeeder::class, // Surah 94
            AtTinSeeder::class, // Surah 95
            AlAlaqSeeder::class, // Surah 96
            AlQadrSeeder::class, // Surah 97
            AlBayyinahSeeder::class, // Surah 98
            AzZalzalahSeeder::class, // Surah 99
            AlAdiyatSeeder::class, // Surah 100
            AlQariahSeeder::class, // Surah 101
            AtTakathurSeeder::class, // Surah 102
            AlAsrSeeder::class, // Surah 103
            AlHumazahSeeder::class, // Surah 104
            AlFilSeeder::class, // Surah 105
            QurayshSeeder::class, // Surah 106
            AlMaunSeeder::class, // Surah 107
            AlKawtharSeeder::class, // Surah 108
            AlKafirunSeeder::class, // Surah 109
            AnNasrSeeder::class, // Surah 110
            AlMasadSeeder::class, // Surah 111
            AlikhlasSeeder::class, // Surah 112
            AlFalaqSeeder::class, // Surah 113
            AnNasSeeder::class, // Surah 114
            UpdateGlobalAyahNumberSeeder::class,
            JuzTableSeeder::class,
            SurahJuzSeeder::class,
            CollectionsTableSeeder::class,
            HadithsTableSeeder::class
        ]);
    }
}
