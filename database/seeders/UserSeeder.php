<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus semua user lama (disable FK check dulu)
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $superAdminRole    = Role::where('slug', 'super-admin')->first();
        $humasRole         = Role::where('slug', 'humas')->first();
        $wadirRole         = Role::where('slug', 'wakil-direktur')->first();
        $kepalaBagianRole  = Role::where('slug', 'kepala-bagian')->first();
        $kepalaBidangRole  = Role::where('slug', 'kepala-bidang')->first();

        $pw = Hash::make('password123');

        // ── Super Admin ──────────────────────────────────────────────
        User::create([
            'name'       => 'Administrator',
            'username'   => 'admin',
            'email'      => 'admin@rsudotista.com',
            'password'   => $pw,
            'role_id'    => $superAdminRole->id,
            'is_active'  => true,
        ]);

        // ── Humas (Bu Hani) ──────────────────────────────────────────
        $deptHumas = Department::where('code', 'BAG-HUMAS')->first();
        User::create([
            'name'          => 'Hani',
            'username'      => 'humas',
            'email'         => 'humas@rsudotista.com',
            'password'      => $pw,
            'role_id'       => $humasRole->id,
            'department_id' => $deptHumas->id,
            'position'      => 'Kepala Bagian Humas dan Protokol',
            'is_active'     => true,
        ]);

        // ── Wadir Umum & Sumber Daya ─────────────────────────────────
        $dept = Department::where('code', 'WADIR-USD')->first();
        User::create([
            'name'          => 'dr. Engkun Supian Indryana, MH.Kes',
            'username'      => 'wadirumum',
            'email'         => 'wadirumumdansumberdaya@rsudotista.com',
            'password'      => $pw,
            'role_id'       => $wadirRole->id,
            'department_id' => $dept->id,
            'position'      => 'Wakil Direktur Umum dan Sumber Daya',
            'is_active'     => true,
        ]);

        // ── Bagian Umum dan Kepegawaian ──────────────────────────────
        $dept = Department::where('code', 'BAG-UK')->first();
        User::create([
            'name'          => 'Hj. Sri Darliani, S.Sos.M.Si',
            'username'      => 'bagianumum',
            'email'         => 'bagianumumdankepegawaian@rsudotista.com',
            'password'      => $pw,
            'role_id'       => $kepalaBagianRole->id,
            'department_id' => $dept->id,
            'position'      => 'Kepala Bagian Umum dan Kepegawaian',
            'is_active'     => true,
        ]);

        // ── Bagian Keuangan ──────────────────────────────────────────
        $dept = Department::where('code', 'BAG-KEU')->first();
        User::create([
            'name'          => 'Bambang Wedasmara, S.AB',
            'username'      => 'bagiankeuangan',
            'email'         => 'bagiankeuangan@rsudotista.com',
            'password'      => $pw,
            'role_id'       => $kepalaBagianRole->id,
            'department_id' => $dept->id,
            'position'      => 'Kepala Bagian Keuangan',
            'is_active'     => true,
        ]);

        // ── Wadir Pelayanan ──────────────────────────────────────────
        $dept = Department::where('code', 'WADIR-PEL')->first();
        User::create([
            'name'          => 'dr. Irwan Agusda',
            'username'      => 'wadirpelayanan',
            'email'         => 'wadirpelayanan@rsudotista.com',
            'password'      => $pw,
            'role_id'       => $wadirRole->id,
            'department_id' => $dept->id,
            'position'      => 'Wakil Direktur Pelayanan',
            'is_active'     => true,
        ]);

        // ── Bagian Perencanaan dan Pelaporan ─────────────────────────
        $dept = Department::where('code', 'BAG-PP')->first();
        User::create([
            'name'          => 'Sumiarso, S.Sos., M.AP',
            'username'      => 'bagianperencanaan',
            'email'         => 'bagianperencanaandanpelaporan@rsudotista.com',
            'password'      => $pw,
            'role_id'       => $kepalaBagianRole->id,
            'department_id' => $dept->id,
            'position'      => 'Kepala Bagian Perencanaan dan Pelaporan',
            'is_active'     => true,
        ]);

        // ── Bidang Pelayanan Medik ───────────────────────────────────
        $dept = Department::where('code', 'BID-PM')->first();
        User::create([
            'name'          => 'Dian Verdiani, S.Kep.Ners',
            'username'      => 'bidangpelayananmedik',
            'email'         => 'bidangpelayananmedik@rsudotista.com',
            'password'      => $pw,
            'role_id'       => $kepalaBidangRole->id,
            'department_id' => $dept->id,
            'position'      => 'Kepala Bidang Pelayanan Medik',
            'is_active'     => true,
        ]);

        // ── Bidang Pelayanan Keperawatan ─────────────────────────────
        $dept = Department::where('code', 'BID-PK')->first();
        User::create([
            'name'          => 'Hj. Lindasari, S.Kep',
            'username'      => 'bidangkeperawatan',
            'email'         => 'bidangpelayanankeperawatan@rsudotista.com',
            'password'      => $pw,
            'role_id'       => $kepalaBidangRole->id,
            'department_id' => $dept->id,
            'position'      => 'Kepala Bidang Pelayanan Keperawatan',
            'is_active'     => true,
        ]);

        // ── Wadir Penunjang ──────────────────────────────────────────
        $dept = Department::where('code', 'WADIR-PNJ')->first();
        User::create([
            'name'          => 'dr. Fenny Muljani Priyatna, M.SM',
            'username'      => 'wadirpenunjang',
            'email'         => 'wadirpenunjang@rsudotista.com',
            'password'      => $pw,
            'role_id'       => $wadirRole->id,
            'department_id' => $dept->id,
            'position'      => 'Wakil Direktur Penunjang',
            'is_active'     => true,
        ]);

        // ── Bidang Penunjang Medik ───────────────────────────────────
        $dept = Department::where('code', 'BID-PNJ-M')->first();
        User::create([
            'name'          => 'dr. Sambawa Kosoemadinata',
            'username'      => 'bidangpenunjangmedik',
            'email'         => 'bidangpenunjangmedik@rsudotista.com',
            'password'      => $pw,
            'role_id'       => $kepalaBidangRole->id,
            'department_id' => $dept->id,
            'position'      => 'Kepala Bidang Penunjang Medik',
            'is_active'     => true,
        ]);

        // ── Bidang Penunjang Non Medik ───────────────────────────────
        $dept = Department::where('code', 'BID-PNJ-NM')->first();
        User::create([
            'name'          => 'Yulia Nurhayati, SKM',
            'username'      => 'bidangpenunjangnonmedik',
            'email'         => 'bidangpenunjangnonmedik@rsudotista.com',
            'password'      => $pw,
            'role_id'       => $kepalaBidangRole->id,
            'department_id' => $dept->id,
            'position'      => 'Kepala Bidang Penunjang Non Medik',
            'is_active'     => true,
        ]);
    }
}
