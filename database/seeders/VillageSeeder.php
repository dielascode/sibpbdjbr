<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Village;
use App\Models\SubDistrict;

class VillageSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Ajung' => [
                'Ajung',
                'Klompangan',
                'Mangaran',
                'Pancakarya',
                'Rowo Indah',
                'Sukamakmur',
                'Wirowongso',
            ],

            'Ambulu' => [
                'Ambulu',
                'Andongsari',
                'Karanganyar',
                'Pontang',
                'Sabrang',
                'Sumberejo',
                'Tegalsari',
            ],

            'Arjasa' => [
                'Arjasa',
                'Biting',
                'Candijati',
                'Darsono',
                'Kamal',
                'Kemuning lor',
            ],


            'Bangsalsari' => [
                'Badean',
                'Bangsalsari',
                'Banjarsari',
                'Curahkalong',
                'Gambirono',
                'Karangsono',
                'Langkap',
                'Petung',
                'Sukorejo',
                'Tisnogambar',
                'Tugusari',
            ],

            'Balung' => [
                'Balung Kidul',
                'Balung Kulon',
                'Balung Lor',
                'Curahlele',
                'Gumelar',
                'Karang Semanding',
                'Karangduren',
                'Tutul',
            ],

            'Gumukmas' => [
                'Bagorejo',
                'Gumukmas',
                'Karangrejo',
                'Kepanjen',
                'Mayangan',
                'Menampu',
                'Purwoasri',
                'Tembokrejo',
            ],

            'Jelbuk' => [
                'Jelbuk',
                'Panduman',
                'Sucopangepok',
                'Sugerkidul',
                'Sukojember',
                'Sukowiryo',
            ],

            'Jenggawah' => [
                'Wonojati',
                'Sruni',
                'Kertonegoro',
                'Jenggawah',
                'Jatisari',
                'Jatimulyo',
                'Cangkring',
                'Kemuningsari Kidul',
            ],

            'Jombang' => [
                'Wringinagung',
                'Jombang',
                'Keting',
                'Ngampelrejo',
                'Padomasan',
                'Sarimulyo',
            ],

            'Kalisat' => [
                'Sebanen',
                'Sumberketempa',
                'Gambiran',
                'Plalangan',
                'Ajung',
                'Kalisat',
                'Glagahwero',
                'Sumberjeruk',
                'Sumberkalong',
                'Patempuran',
                'Sukoreno',
                'Gumuksari',
            ],

            'Kaliwates' => [
                'Jember Kidul',
                'Kaliwates',
                'Kebon Agung',
                'Kepatihan',
                'Mangli',
                'Sempusari',
                'Tegal Besar',
            ],

            'Kencong' => [
                'Cakru',
                'Kraton',
                'Paseban',
                'Wonorejo',
                'Kencong',
            ],

            'Ledokombo' => [
                'Sumberbulus',
                'Slateng',
                'Sumberlesung',
                'Ledokombo',
                'Sukogidri',
                'Sumberanget',
                'Karangpaiton',
                'Suren',
                'Lembengan',
                'Sumbersalak',
            ],

            'Mayang' => [
                'Sidomukti',
                'Sumberkejayan',
                'Mrawan',
                'Seputih',
                'Tegalrejo',
                'Tegalwaru',
                'Mayang',
            ],

            'Mumbulsari' => [
                'Kawangrejo',
                'Lengkong',
                'Suco',
                'Karang Kedawung',
                'Lampeji',
                'Mumbulsari',
                'Tamansari',
            ],


            'Panti' => [
                'Panti',
                'Glagahwero',
                'Kemuningsarilor',
                'Pakis',
                'Serut',
                'Suci',
                'Kemiri',
            ],

            'Pakusari' => [
                'Pakusari',
                'Jatian',
                'Kertosari',
                'Subo',
                'Sumberpinang',
                'Bedadung',
                'Patemon',
            ],

            'Patrang' => [
                'BanjarSengon',
                'Baratan',
                'Bintoro',
                'Gebang',
                'JemberLor',
                'Jumerto',
                'Patrang',
                'Slawu',
            ],

            'Puger' => [
                'Pugerwetan',
                'Grenden',
                'Jambearum',
                'Wonosari',
                'Kasiyan Timur',
                'Bagon',
                'Kasiyan',
                'Wringintelu',
                'Pugerkulon',
                'Mojosari',
                'Mojomulyo',
                'Mlokorejo',
            ],

            'Rambipuji' => [
                'Curahmalang',
                'Nogosari',
                'Pecoro',
                'Rambigundam',
                'Gugut',
                'Kaliwining',
                'Rambipuji',
                'Rowotamtu',
            ],

            'Semboro' => [
                'Pondokjoyo',
                'Rejoagung',
                'Sidomekar',
                'Sidomulyo',
                'Pondokdalem',
                'Semboro',
            ],

            'Silo' => [
                'Harjomulyo',
                'Karangharjo',
                'Pace',
                'Sempolan',
                'Garahan',
                'Mulyorejo',
                'Sidomulyo',
                'Silo',
                'Sumberjati',
            ],

            'Sukorambi' => [
                'Dukuhmencek',
                'Jubung',
                'Karangpring',
                'Klungkung',
                'Sukorambi',
            ],

            'Sukowono' => [
                'Arjasa',
                'Baletbaru',
                'Dawuhanmangli',
                'Mojogemi',
                'Pocangan',
                'Sukokerto',
                'Sukorejo',
                'Sukosari',
                'Sukowono',
                'Sumberdanti',
                'Sumberwaru',
                'Sumberwringin',
            ],

            'Sumberbaru' => [
                'Sumberagung',
                'Gelang',
                'Jamintoro',
                'Karangbayat',
                'Pringgowirawan',
                'Rowotengah',
                'Yosorati',
                'Jambesari',
                'Jatiroto',
                'Kaliglagah',
            ],

            'Sumberjambe' => [
                'Rowosari',
                'Jambearum',
                'Gunungmalang',
                'Sumberjambe',
                'Cumedak',
                'Randuagung',
                'Pringgondani',
                'Sumberpakem',
                'Plerean',
            ],

            'Sumbersari' => [
                'Antirogo',
                'Karangrejo',
                'Kebonsari',
                'Kranjingan',
                'Sumbersari',
                'TegalGede',
                'Wirolegi',
            ],

            'Tanggul' => [
                'Manggisan',
                'Darungan',
                'Klatakan',
                'Kramat Sukoharjo',
                'Selodakon',
                'Tanggul kulon',
                'Tanggul wetan',
                'Patemon',
            ],

            'Tempurejo' => [
                'Sanenrejo',
                'Curahtakir',
                'Curahnongko',
                'Wonosari',
                'Pondokrejo',
                'Andongrejo',
                'Tempurejo',
                'Sidodadi',
            ],

            'Umbulsari' => [
                'Gadingrejo',
                'Mundurejo',
                'Paleran',
                'Tegalwangi',
                'Umbulsari',
                'Gunungsari',
                'Sidorejo',
                'Sukoreno',
                'Tanjungsari',
                'Umbulrejo',
            ],

            'Wuluhan' => [
                'Ampel',
                'Dukumdempok',
                'Glundengan',
                'Kesilir',
                'Lojejer',
                'Tamansari',
                'Tanjungrejo',
            ],
        ];

        foreach ($data as $subdistrictName => $villageNames) {
            $subdistrict = SubDistrict::where('name', $subdistrictName)
                ->first();

            if (!$subdistrict) {
                throw new \RuntimeException(
                    "Kecamatan {$subdistrictName} belum tersedia. Jalankan SubDistrictSeeder terlebih dahulu."
                );
            }

            foreach ($villageNames as $villageName) {
                $normalizedName = strtolower(
                    str_replace(' ', '', $villageName)
                );

                $existing = Village::where(
                    'subdistrict_id',
                    $subdistrict->id
                )->get()->first(
                    fn ($item) =>
                        strtolower(str_replace(' ', '', $item->name))
                        === $normalizedName
                );

                if (!$existing) {
                    Village::create([
                        'subdistrict_id' => $subdistrict->id,
                        'name' => $villageName,
                    ]);
                } elseif ($existing->name !== $villageName) {
                    $existing->update([
                        'name' => $villageName,
                    ]);
                }
            }
        }
    }
}
