<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::query();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('role', fn($row) => $row->role_label)
                ->editColumn('is_active', function ($row) {
                    return $row->is_active
                        ? '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-200">Aktif</span>'
                        : '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-200">Nonaktif</span>';
                })
                ->addColumn('action', function ($row) {
                    return '
                        <div class="flex items-center gap-1.5">
                            <a href="' . route('admin.users.edit', $row->id) . '" class="inline-flex items-center px-2.5 py-1.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-lg text-xs font-medium hover:bg-amber-100">Edit</a>
                            <button onclick="toggleStatus(' . $row->id . ', ' . ($row->is_active ? 0 : 1) . ')" class="inline-flex items-center px-2.5 py-1.5 ' . ($row->is_active ? 'bg-orange-50 text-orange-700 border-orange-200 hover:bg-orange-100' : 'bg-green-50 text-green-700 border-green-200 hover:bg-green-100') . ' border rounded-lg text-xs font-medium">' . ($row->is_active ? 'Nonaktifkan' : 'Aktifkan') . '</button>
                            <button onclick="deleteUser(' . $row->id . ')" class="inline-flex items-center px-2.5 py-1.5 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs font-medium hover:bg-red-100">Hapus</button>
                        </div>';
                })
                ->rawColumns(['action', 'is_active'])
                ->make(true);
        }
        return view('admin.users.index');
    }

    public function create()
    {
        return view('admin.users.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users|max:50',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:super_admin,admin_desa,kepala_desa,staff,masyarakat',
        ]);
        User::create([
            'username' => $request->username,
            'name' => $request->name ?? $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => $request->boolean('is_active', true),
        ]);
        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambah.');
    }

    public function show($id)
    {
        $user = User::with('profile')->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|unique:users,username,' . $id . '|max:50',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:super_admin,admin_desa,kepala_desa,staff,masyarakat',
        ]);
        $user = User::findOrFail($id);
        $data = $request->only(['username', 'name', 'email', 'role', 'is_active']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'User berhasil diupdate.');
    }

    public function destroy($id)
    {
        try {
            if ($id == auth()->id()) {
                return response()->json(['success' => false, 'message' => 'Tidak dapat menghapus akun sendiri.'], 422);
            }
            User::findOrFail($id)->delete();
            return response()->json(['success' => true, 'message' => 'User berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => $request->is_active]);
        return response()->json(['success' => true, 'message' => 'Status user berhasil diupdate.']);
    }
}
