<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class SesiController extends Controller
{
    public function index()
    {
        return view('admin.auth.login');
    }
    public function login(Request $request)
    {
        // Validasi input, nanti validasi ini akan dipindahkan ke request
        $request->validate([
            'name' => 'required|string',
            'password' => 'required|string',
        ], [
            'name.required' => 'Nama atau Email wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        // Siapkan credentials dengan mengambil key name dan password dari request pada form input
        $credentials = $request->only('name', 'password');

        // Verifikasi password dulu
        if (Auth::attempt($credentials, $request->has('remember'))) {
            // AMbil detail user dari session_id
            $user = Auth::user();

            // Check apakah user sudah diverifikasi atau belum
            if ($user->is_verified === false) {
                // Logout dan buat ulang session_id
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors(['login' => 'Anda harus diverifikasi oleh admin terlebih dahulu.'])->withInput();
            }

            // Buat ulang session_idnya agar lebih aman
            $request->session()->regenerate();

            // Redirect sesuai role
            if ($user->role === 'admin') {
                return redirect()->intended('/admin');
            } elseif ($user->role === 'user') {
                return redirect()->route('user.index'); // Halaman user
            } else {
                // Tangani jika ada user dengan role nyasar atau tidak dikenal
                Auth::logout();

                // Hancurkan sesi secara total agar tidak ada jejak login yang tertinggal
                $request->session()->invalidate();

                // Ganti CSRF token untuk mencegah serangan form injection
                $request->session()->regenerateToken();

                return back()->withErrors(['name' => 'Role akun tidak valid.'])->withInput();
            }
        }

        // Jika Password atau Nama salah (Gunakan pesan generic agar aman dari Hacker)
        return back()->withErrors([
            'name' => 'Akun atau Password yang Anda masukkan salah.',
        ])->withInput($request->only('name'));
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('login');
    }

    public function register()
    {
        return view('admin.auth.register');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed',
            'nowa' => 'required|string',
        ], [
            'name.required' => 'Nama wajib diisi',
            'name.unique' => 'Username sudah terdaftar',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.confirmed' => 'Password tidak cocok dengan konfirmasi',
            'nowa.required' => 'Nomor WhatsApp wajib diisi',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'nowa' => $request->nowa,
            'role' => 'user', // Default role
            'is_verified' => false, // Tunggu verifikasi admin
        ]);

        return redirect()->route('login')->with('info', 'Akun berhasil dibuat. Tunggu verifikasi dari admin untuk dapat mengakses halaman utama.');
    }
    public function list()
    {
        $data = User::where('role', 'admin')->get();
        return view('admin.user.list', compact('data'));
    }


    public function editAdmin($id)
    {
        $user = User::where('id', $id)->where('role', 'admin')->firstOrFail();
        return view('admin.user.edit', compact('user'));
    }

    public function updateAdmin(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:users,name,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'nowa' => 'required|unique:users,nowa,' . $id,
            'password' => 'nullable|confirmed',
        ], [
            'name.required' => 'Nama wajib diisi',
            'name.unique' => 'Nama sudah terdaftar',
            'nowa.required' => 'Nomor wajib diisi',
            'nowa.unique' => 'Nomor sudah terdaftar',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.confirmed' => 'Password tidak cocok dengan konfirmasi',
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->nowa = $request->nowa;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('user')->with('success', 'Data admin berhasil diperbarui.');
    }

    public function deleteUser($id)
    {
        $user = User::where('id', $id)->where('role', 'user')->firstOrFail();
        $user->delete();

        return redirect()->route('admin.verify.users')->with('success', 'Akun pengguna berhasil dihapus.');
    }

    public function createAdmin()
    {
        return view('admin.user.add'); // View khusus untuk register admin
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed',
            'nowa' => 'required|string',
        ], [
            'name.required' => 'Nama wajib diisi',
            'name.unique' => 'Username sudah terdaftar',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.confirmed' => 'Password tidak cocok dengan konfirmasi',
            'nowa.required' => 'Nomor WhatsApp wajib diisi',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin', // Role admin
            'nowa' => $request->nowa,
            'is_verified' => true, // Langsung diverifikasi karena admin dibuat oleh admin
        ]);

        return redirect()->route('user')->with('success', 'Akun admin berhasil dibuat.');
    }
    public function deleteAdmin($id)
    {
        $user = User::where('id', $id)->where('role', 'admin')->firstOrFail();
        $user->delete();

        return redirect()->route('user')->with('success', 'Akun admin berhasil dihapus.');
    }
}
