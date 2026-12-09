{{-- Navigasi cepat antar 3 tabel Pengaturan Super Admin --}}
<div class="bg-white rounded-xl shadow-sm p-2 mb-5 flex flex-wrap gap-2">
    <a href="{{ route('sipeka.admin.users.index') }}"
       class="px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition {{ request()->routeIs('sipeka.admin.users.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
        <i class="fas fa-users-cog"></i>
        <span>Manajemen Pengguna</span>
    </a>
    <a href="{{ route('sipeka.admin.departments.index') }}"
       class="px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition {{ request()->routeIs('sipeka.admin.departments.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
        <i class="fas fa-building"></i>
        <span>Data Bidang / Unit</span>
    </a>
    <a href="{{ route('sipeka.admin.roles.index') }}"
       class="px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition {{ request()->routeIs('sipeka.admin.roles.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
        <i class="fas fa-user-shield"></i>
        <span>Role &amp; Hak Akses</span>
    </a>
</div>
