<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SubDistrictSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $regions = [
            'Kaliwates' => ['Jember Kidul', 'Kaliwates', 'Kebon Agung', 'Kepatihan', 'Mangli', 'Sempusari', 'Tegal Besar'],
            'Patrang' => ['Banjarsengon', 'Baratan', 'Bintoro', 'Jemberlor', 'Jumerto', 'Patrang', 'Slawu', 'Gebang'],
            'Sumbersari' => ['Antirogo', 'Karangrejo', 'Kebonsari', 'Kranjingan', 'Sumbersari', 'Tegalgede', 'Wirolegi'],
            'Ajung' => ['Ajung', 'Klancing', 'Pancakarya', 'Sukamakmur', 'Mangaran', 'Wirowongso', 'Rowoindah'],
            'Ambulu' => ['Ambulu', 'Andongsari', 'Karang Anyar', 'Sabrang', 'Sumberejo', 'Tegalsari', 'Wonoasri'],
            'Arjasa' => ['Arjasa', 'Bitoro', 'Candijati', 'Darsono', 'Kamal', 'Kemuninglor'],
            'Balung' => ['Balung Kidul', 'Balung Kulon', 'Balung Lor', 'Curahlele', 'Gumelar', 'Karang Semanding', 'Karangduren', 'Tutul'],
            'Bangsalsari' => ['Bangsalsari', 'Badean', 'Banjarsari', 'Curahkalong', 'Gambirono', 'Karangrejo', 'Langkap', 'Petung', 'Sukorejo', 'Tugusari', 'Tisnogambar'],
            'Gumukmas' => ['Bagorejo', 'Gumukmas', 'Karangrejo', 'Kepanjen', 'Mayangan', 'Menampuan', 'Purwoasri', 'Tembokrejo'],
            'Jelbuk' => ['Jelbuk', 'Panduman', 'Sucopangepok', 'Sugerkidul', 'Sukojember', 'Sukowiryo'],
            'Jenggawah' => ['Cangkring', 'Jatisari', 'Jenggawah', 'Kemuningsari Kidul', 'Kertonegoro', 'Sruni', 'Wonojati', 'Jatimulyo'],
            'Jombang' => ['Jombang', 'Keting', 'Ngampelrejo', 'Padomasan', 'Sarimulyo', 'Wringinagung'],
            'Kalisat' => ['Ajung', 'Gambiran', 'Glagahwero', 'Gumuksari', 'Kalisat', 'Patempuran', 'Plalangan', 'Sebanen', 'Sukoreno', 'Sumberjeruk', 'Sumberkalong', 'Sumberketempa'],
            'Kencong' => ['Cakru', 'Kencong', 'Kraton', 'Paseban', 'Wonorejo'],
            'Ledokombo' => ['Karangpaiton', 'Ledokombo', 'Lembengan', 'Slateng', 'Sukogidri', 'Sumberanget', 'Sumberbulus', 'Sumberlesung', 'Sumbersalak', 'Suren'],
            'Mayang' => ['Mayang', 'Mrawan', 'Seputih', 'Sidomukti', 'Sumberkejayan', 'Tegalwaru', 'Tegalrejo'],
            'Mumbulsari' => ['Karang Kedawung', 'Kawangrejo', 'Lampeji', 'Lengkong', 'Mumbulsari', 'Suco', 'Tamansari'],
            'Pakusari' => ['Bedadung', 'Jatian', 'Kertosari', 'Pakusari', 'Patemon', 'Subo', 'Sumberpinang'],
            'Panti' => ['Glagahwero', 'Kemiri', 'Kemuningsari Lor', 'Pakis', 'Panti', 'Serut', 'Suci'],
            'Puger' => ['Baban', 'Grenden', 'Mailsan', 'Mojomulyo', 'Mojosari', 'Nogosari', 'Puger Kulon', 'Puger Wetan', 'Subo', 'Wringintelu', 'Kasiyan', 'Kasiyan Timur'],
            'Rambipuji' => ['Curahmalang', 'Kaliwining', 'Nogosari', 'Rambipuji', 'Rambigundam', 'Rowotamtu', 'Pecoro', 'Tembokrejo'],
            'Semboro' => ['Pondokdalem', 'Pondokjoyo', 'Rejoagung', 'Semboro', 'Sidomekar', 'Sidomulyo'],
            'Silo' => ['Garahan', 'Harjomulyo', 'Karangharjo', 'Mulyorejo', 'Pace', 'Sempolan', 'Sidomulyo', 'Silo', 'Sumberjati'],
            'Sukorambi' => ['Dukuhmencek', 'Jubung', 'Karangpring', 'Klungkung', 'Sukorambi'],
            'Sukowono' => ['Arjasa', 'Balet Baru', 'Dawuhanmangli', 'Mojogemi', 'Pocangan', 'Sukokerto', 'Sukorejo', 'Sukosari', 'Sukowono', 'Sumberwringin', 'Sumberdanti', 'Sumberwaru'],
            'Sumberbaru' => ['Gelang', 'Jambesari', 'Jamintoro', 'Jatiroto', 'Kaliglagah', 'Karangbayat', 'Pringgowirawan', 'Rowotengah', 'Sumberagung', 'Yosorati'],
            'Sumberjambe' => ['Cumedak', 'Gunungmalang', 'Jambearum', 'Plerean', 'Pringgondani', 'Randuagung', 'Rowosari', 'Sumberjambe', 'Sumberpakem'],
            'Tanggul' => ['Darungan', 'Klatakan', 'Kramat', 'Sukoharjo', 'Manggisan', 'Patemon', 'Selodakon', 'Tanggul Kulon', 'Tanggul Wetan'],
            'Tempurejo' => ['Andongrejo', 'Curahnongko', 'Curahtakir', 'Pondokrejo', 'Sidodadi', 'Sanenrejo', 'Tempurejo', 'Wonoasri'],
            'Umbulsari' => ['Gadingrejo', 'Gunungsari', 'Mundurejo', 'Paleran', 'Sidorejo', 'Sukoreno', 'Tanjungsari', 'Tegalwangi', 'Umbulrejo', 'Umbulsari'],
            'Wuluhan' => ['Ampel', 'Dukuhdempok', 'Glundengan', 'Kesilir', 'Lojejer', 'Tamansari', 'Tanjungrejo'],
        ];

        DB::transaction(function () use ($regions, $now): void {
            foreach ($regions as $kecamatan => $desas) {
                DB::table('sub_districts')->insertOrIgnore([
                    'name' => $kecamatan,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $subdistrictId = DB::table('sub_districts')
                    ->where('name', $kecamatan)
                    ->value('id');
                $desaData = [];

                foreach ($desas as $desa) {
                    $desaData[] = [
                        'subdistrict_id' => $subdistrictId,
                        'name' => $desa,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                DB::table('villages')->insertOrIgnore($desaData);
            }
        });
    }
}
