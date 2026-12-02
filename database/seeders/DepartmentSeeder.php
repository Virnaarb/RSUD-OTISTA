<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        // Bagian Humas (Independent - menerima semua keluhan)
        Department::updateOrCreate(
            ['code' => 'BAG-HUMAS'],
            [
                'name' => 'Bagian Humas dan Protokol',
                'code' => 'BAG-HUMAS',
                'level' => 'bagian',
                'head_name' => 'Hani',
                'head_title' => '',
                'is_active' => true,
            ]
        );

        // Wakil Direktur Umum dan Sumber Daya
        $wadir1 = Department::updateOrCreate(
            ['code' => 'WADIR-USD'],
            [
                'name' => 'Wakil Direktur Umum dan Sumber Daya',
                'code' => 'WADIR-USD',
                'level' => 'wakil_direktur',
                'head_name' => 'dr. Engkun Supian Indryana',
                'head_title' => 'MH.Kes',
                'is_active' => true,
            ]
        );

        // Bagian di bawah Wadir USD
        Department::updateOrCreate(
            ['code' => 'BAG-UK'],
            [
                'name' => 'Bagian Umum dan Kepegawaian',
                'code' => 'BAG-UK',
                'parent_id' => $wadir1->id,
                'level' => 'bagian',
                'head_name' => 'Hj. Sri Darliani',
                'head_title' => 'S.Sos.M.Si',
                'is_active' => true,
            ]
        );

        Department::updateOrCreate(
            ['code' => 'BAG-KEU'],
            [
                'name' => 'Bagian Keuangan',
                'code' => 'BAG-KEU',
                'parent_id' => $wadir1->id,
                'level' => 'bagian',
                'head_name' => 'Bambang Wedasmara',
                'head_title' => 'S.AB',
                'is_active' => true,
            ]
        );

        // Wakil Direktur Pelayanan
        $wadir2 = Department::updateOrCreate(
            ['code' => 'WADIR-PEL'],
            [
                'name' => 'Wakil Direktur Pelayanan',
                'code' => 'WADIR-PEL',
                'level' => 'wakil_direktur',
                'head_name' => 'dr. Irwan Agusda',
                'head_title' => '',
                'is_active' => true,
            ]
        );

        // Bagian/Bidang di bawah Wadir Pelayanan
        Department::updateOrCreate(
            ['code' => 'BAG-PP'],
            [
                'name' => 'Bagian Perencanaan dan Pelaporan',
                'code' => 'BAG-PP',
                'parent_id' => $wadir2->id,
                'level' => 'bagian',
                'head_name' => 'Sumiarso',
                'head_title' => 'S.Sos., M.AP',
                'is_active' => true,
            ]
        );

        Department::updateOrCreate(
            ['code' => 'BID-PM'],
            [
                'name' => 'Bidang Pelayanan Medik',
                'code' => 'BID-PM',
                'parent_id' => $wadir2->id,
                'level' => 'bidang',
                'head_name' => 'Dian Verdiani',
                'head_title' => 'S.Kep.Ners',
                'is_active' => true,
            ]
        );

        Department::updateOrCreate(
            ['code' => 'BID-PK'],
            [
                'name' => 'Bidang Pelayanan Keperawatan',
                'code' => 'BID-PK',
                'parent_id' => $wadir2->id,
                'level' => 'bidang',
                'head_name' => 'Hj. Lindasari',
                'head_title' => 'S.Kep',
                'is_active' => true,
            ]
        );

        // Wakil Direktur Penunjang
        $wadir3 = Department::updateOrCreate(
            ['code' => 'WADIR-PNJ'],
            [
                'name' => 'Wakil Direktur Penunjang',
                'code' => 'WADIR-PNJ',
                'level' => 'wakil_direktur',
                'head_name' => 'dr. Fenny Muljani Priyatna',
                'head_title' => 'M.SM',
                'is_active' => true,
            ]
        );

        // Bidang di bawah Wadir Penunjang
        Department::updateOrCreate(
            ['code' => 'BID-PNJ-M'],
            [
                'name' => 'Bidang Penunjang Medik',
                'code' => 'BID-PNJ-M',
                'parent_id' => $wadir3->id,
                'level' => 'bidang',
                'head_name' => 'dr. Sambawa Kosoemadinata',
                'head_title' => '',
                'is_active' => true,
            ]
        );

        Department::updateOrCreate(
            ['code' => 'BID-PNJ-NM'],
            [
                'name' => 'Bidang Penunjang Non Medik',
                'code' => 'BID-PNJ-NM',
                'parent_id' => $wadir3->id,
                'level' => 'bidang',
                'head_name' => 'Yulia Nurhayati',
                'head_title' => 'SKM',
                'is_active' => true,
            ]
        );
    }
}
