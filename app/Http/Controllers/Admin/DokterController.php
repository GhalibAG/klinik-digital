<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DokterController extends Controller
{
    public function index()
    {
        $dokters = User::where('role', 'dokter')->latest()->get();
        return view('admin.dokter.index', compact('dokters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8',
        ]);

        // Optional: Ensure "dr." prefix is added
        $nama = $request->name;
        if (!str_starts_with(strtolower($nama), 'dr. ')) {
            $nama = 'dr. ' . $nama;
        }

        User::create([
            'name' => $nama,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'dokter',
        ]);

        return redirect()->route('admin.dokter.index')->with('success', 'Dokter berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $dokter = User::findOrFail($id);
        
        if ($dokter->role === 'dokter') {
            $dokter->delete();
            return redirect()->route('admin.dokter.index')->with('success', 'Data dokter berhasil dihapus.');
        }
        
        return back()->withErrors(['Data tidak valid atau bukan dokter.']);
    }
    public function update(Request $request, $id)
    {
        $dokter = User::findOrFail($id);

        if ($dokter->role !== 'dokter') {
            return back()->withErrors(['Data tidak valid atau bukan dokter.']);
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $dokter->id,
            'phone' => 'nullable|string|max:20',
        ];

        // Jika password diisi, maka update password
        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8';
        }

        $request->validate($rules);

        $nama = $request->name;
        if (!str_starts_with(strtolower($nama), 'dr. ')) {
            $nama = 'dr. ' . $nama;
        }

        $data = [
            'name' => $nama,
            'email' => $request->email,
            'phone' => $request->phone,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $dokter->update($data);

        return redirect()->route('admin.dokter.index')->with('success', 'Data dokter berhasil diperbarui.');
    }
}
