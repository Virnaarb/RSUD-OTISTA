<?php

namespace App\Http\Controllers\Sipeka;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /**
     * Daftar hak akses yang tersedia untuk Role.
     */
    public static function availablePermissions(): array
    {
        return [
            '*'                            => 'Super Admin (Semua Akses)',
            'view_all_complaints'          => 'Lihat Semua Keluhan',
            'receive_complaints'           => 'Terima & Input Keluhan',
            'assign_complaints'            => 'Assign Keluhan ke Bagian',
            'forward_complaints'           => 'Teruskan Keluhan',
            'view_department_complaints'   => 'Lihat Keluhan Departemen',
            'manage_department_complaints' => 'Kelola Keluhan Departemen',
            'respond_complaints'           => 'Beri Tanggapan',
            'respond_to_humas'             => 'Kirim Balasan ke Humas',
            'view_reports'                 => 'Lihat Laporan',
            'view_statistics'              => 'Lihat Statistik',
            'view_all_departments'         => 'Lihat Semua Departemen',
            'assign_to_staff'              => 'Assign ke Staff',
            'update_complaint_status'      => 'Update Status Keluhan',
            'view_assigned_complaints'     => 'Lihat Keluhan yang Ditugaskan',
        ];
    }

    /**
     * Pastikan hanya Super Admin (*) yang dapat mengakses menu pengaturan admin.
     */
    private function ensureSuperAdmin(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasPermission('*')) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }
    }

    // ==================== USERS (/admin/users) ====================

    public function usersIndex(Request $request)
    {
        $this->ensureSuperAdmin();

        $query = User::with(['role', 'department']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active === '1');
        }

        $users = $query->orderBy('name')->paginate(15)->withQueryString();
        $roles = Role::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        $summary = [
            'total'       => User::count(),
            'active'      => User::where('is_active', true)->count(),
            'inactive'    => User::where('is_active', false)->count(),
            'departments' => Department::count(),
            'roles'       => Role::count(),
        ];

        return view('sipeka.admin.users.index', compact('users', 'roles', 'departments', 'summary'));
    }

    public function usersCreate()
    {
        $this->ensureSuperAdmin();

        $roles = Role::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        return view('sipeka.admin.users.form', [
            'userRecord'  => new User(['is_active' => true]),
            'roles'       => $roles,
            'departments' => $departments,
            'isEdit'      => false,
        ]);
    }

    public function usersStore(Request $request)
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|max:255|unique:users,email',
            'username'      => 'nullable|string|max:255|unique:users,username',
            'nik'           => 'nullable|string|max:20|unique:users,nik',
            'phone'         => 'nullable|string|max:20',
            'password'      => 'required|string|min:6|confirmed',
            'role_id'       => 'required|exists:roles,id',
            'department_id' => 'nullable|exists:departments,id',
            'position'      => 'nullable|string|max:255',
            'is_active'     => 'nullable|boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active');

        User::create($validated);

        return redirect()->route('sipeka.admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function usersEdit(User $user)
    {
        $this->ensureSuperAdmin();

        $roles = Role::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        return view('sipeka.admin.users.form', [
            'userRecord'  => $user,
            'roles'       => $roles,
            'departments' => $departments,
            'isEdit'      => true,
        ]);
    }

    public function usersUpdate(Request $request, User $user)
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'username'      => ['nullable', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'nik'           => ['nullable', 'string', 'max:20', Rule::unique('users', 'nik')->ignore($user->id)],
            'phone'         => 'nullable|string|max:20',
            'password'      => 'nullable|string|min:6|confirmed',
            'role_id'       => 'required|exists:roles,id',
            'department_id' => 'nullable|exists:departments,id',
            'position'      => 'nullable|string|max:255',
            'is_active'     => 'nullable|boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->boolean('is_active');

        $user->update($validated);

        return redirect()->route('sipeka.admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function usersDestroy(User $user)
    {
        $this->ensureSuperAdmin();

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return redirect()->route('sipeka.admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    // ==================== DEPARTMENTS (/admin/departments) ====================

    public function departmentsIndex(Request $request)
    {
        $this->ensureSuperAdmin();

        $query = Department::with('parent')->withCount(['users', 'complaints']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('head_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active === '1');
        }

        $departments = $query->orderBy('code')->paginate(15)->withQueryString();

        $summary = [
            'total'          => Department::count(),
            'active'         => Department::where('is_active', true)->count(),
            'wakil_direktur' => Department::where('level', 'wakil_direktur')->count(),
            'bagian_bidang'  => Department::whereIn('level', ['bagian', 'bidang'])->count(),
        ];

        return view('sipeka.admin.departments.index', compact('departments', 'summary'));
    }

    public function departmentsCreate()
    {
        $this->ensureSuperAdmin();

        $parents = Department::where('level', 'wakil_direktur')->orderBy('name')->get();

        return view('sipeka.admin.departments.form', [
            'department' => new Department(['is_active' => true]),
            'parents'    => $parents,
            'isEdit'     => false,
        ]);
    }

    public function departmentsStore(Request $request)
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'required|string|max:255|unique:departments,code',
            'level'       => 'required|in:wakil_direktur,bagian,bidang',
            'parent_id'   => 'nullable|exists:departments,id',
            'head_name'   => 'nullable|string|max:255',
            'head_title'  => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active'   => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Department::create($validated);

        return redirect()->route('sipeka.admin.departments.index')
            ->with('success', 'Bagian / Bidang berhasil ditambahkan.');
    }

    public function departmentsEdit(Department $department)
    {
        $this->ensureSuperAdmin();

        $parents = Department::where('level', 'wakil_direktur')
            ->where('id', '!=', $department->id)
            ->orderBy('name')
            ->get();

        return view('sipeka.admin.departments.form', [
            'department' => $department,
            'parents'    => $parents,
            'isEdit'     => true,
        ]);
    }

    public function departmentsUpdate(Request $request, Department $department)
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => ['required', 'string', 'max:255', Rule::unique('departments', 'code')->ignore($department->id)],
            'level'       => 'required|in:wakil_direktur,bagian,bidang',
            'parent_id'   => ['nullable', 'exists:departments,id', Rule::notIn([$department->id])],
            'head_name'   => 'nullable|string|max:255',
            'head_title'  => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active'   => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $department->update($validated);

        return redirect()->route('sipeka.admin.departments.index')
            ->with('success', 'Data Bagian / Bidang berhasil diperbarui.');
    }

    public function departmentsDestroy(Department $department)
    {
        $this->ensureSuperAdmin();

        if ($department->users()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus Bagian/Bidang yang masih memiliki pengguna terdaftar.');
        }

        if ($department->children()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus Bagian/Bidang yang masih memiliki unit turunan.');
        }

        $department->delete();

        return redirect()->route('sipeka.admin.departments.index')
            ->with('success', 'Bagian / Bidang berhasil dihapus.');
    }

    // ==================== ROLES (/admin/roles) ====================

    public function rolesIndex(Request $request)
    {
        $this->ensureSuperAdmin();

        $query = Role::withCount('users');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $roles = $query->orderBy('id')->paginate(15)->withQueryString();
        $permissionLabels = self::availablePermissions();

        $summary = [
            'total'       => Role::count(),
            'with_users'  => Role::has('users')->count(),
            'total_users' => User::count(),
            'permissions' => count($permissionLabels),
        ];

        return view('sipeka.admin.roles.index', compact('roles', 'permissionLabels', 'summary'));
    }

    public function rolesCreate()
    {
        $this->ensureSuperAdmin();

        return view('sipeka.admin.roles.form', [
            'role'                 => new Role(['permissions' => []]),
            'availablePermissions' => self::availablePermissions(),
            'isEdit'               => false,
        ]);
    }

    public function rolesStore(Request $request)
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name'          => 'required|string|max:255|unique:roles,name',
            'slug'          => 'required|string|max:255|unique:roles,slug',
            'description'   => 'nullable|string',
            'permissions'   => 'nullable|array',
            'permissions.*' => 'string',
        ]);

        $validated['permissions'] = array_values($validated['permissions'] ?? []);

        Role::create($validated);

        return redirect()->route('sipeka.admin.roles.index')
            ->with('success', 'Role berhasil ditambahkan.');
    }

    public function rolesEdit(Role $role)
    {
        $this->ensureSuperAdmin();

        return view('sipeka.admin.roles.form', [
            'role'                 => $role,
            'availablePermissions' => self::availablePermissions(),
            'isEdit'               => true,
        ]);
    }

    public function rolesUpdate(Request $request, Role $role)
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($role->id)],
            'slug'          => ['required', 'string', 'max:255', Rule::unique('roles', 'slug')->ignore($role->id)],
            'description'   => 'nullable|string',
            'permissions'   => 'nullable|array',
            'permissions.*' => 'string',
        ]);

        $validated['permissions'] = array_values($validated['permissions'] ?? []);

        $role->update($validated);

        return redirect()->route('sipeka.admin.roles.index')
            ->with('success', 'Role berhasil diperbarui.');
    }

    public function rolesDestroy(Role $role)
    {
        $this->ensureSuperAdmin();

        if ($role->slug === 'super-admin') {
            return back()->with('error', 'Role Super Admin tidak dapat dihapus.');
        }

        if ($role->users()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus role yang masih digunakan oleh pengguna.');
        }

        $role->delete();

        return redirect()->route('sipeka.admin.roles.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}
