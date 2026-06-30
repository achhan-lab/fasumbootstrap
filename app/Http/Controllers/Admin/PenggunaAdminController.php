<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;

class PenggunaAdminController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $roleFilter = $request->get('role', '');
        $query = Pengguna::orderBy('id', 'desc');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")->orWhere('username', 'like', "%{$search}%");
            });
        }
        if ($roleFilter) {
            $query->where('role', $roleFilter);
        }
        $users = $query->paginate(15)->withQueryString();
        return view('admin.users.index', compact('users', 'search', 'roleFilter'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:pengguna,username',
            'password' => 'required|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/',
            'role' => 'required|in:admin,pelapor',
        ], [
            'password.regex' => 'Password harus mengandung minimal 1 huruf besar, 1 huruf kecil, dan 1 angka',
        ]);

        Pengguna::create([
            'nama' => $data['nama'],
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'kontak' => '',
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dibuat');
    }

    public function destroy($id)
    {
        // Prevent deleting yourself
        if ($id == auth('admin')->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri');
        }

        $user = Pengguna::findOrFail($id);
        
        // Prevent deleting other admins unless you are a super admin
        if ($user->role === 'admin' && auth('admin')->user()->role !== 'super_admin') {
            return back()->with('error', 'Anda tidak memiliki izin menghapus admin lain');
        }

        $user->delete();
        return back()->with('success', 'Pengguna dihapus');
    }
}
