<?php

namespace App\Http\Controllers;

use App\Models\Teknisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeknisiController extends Controller
{
    /**
     * Daftar teknisi dengan pencarian dan filter.
     */
    public function index(Request $request)
    {
        // Ambil kata kunci dan filter dari URL (?q=...&keahlian=...)
        $cari     = trim((string) $request->query('q'));
        $keahlian = trim((string) $request->query('keahlian'));

        $daftarTeknisi = Teknisi::query()
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where('nama', 'like', '%' . $cari . '%');
            })
            ->when($keahlian !== '', function ($query) use ($keahlian) {
                $query->where('keahlian', $keahlian);
            })
            ->orderByDesc('id')
            ->get();

        return view('teknisi.index', compact('daftarTeknisi', 'cari', 'keahlian'));
    }

    /**
     * Tampilkan form tambah data.
     */
    public function create()
    {
        return view('teknisi.create');
    }

    /**
     * Validasi lalu simpan data teknisi baru.
     */
    public function store(Request $request)
    {
        $dataValid = $request->validate([
            'nama'     => 'required|string|max:100',
            'nik'      => 'required|digits:16|unique:teknisi,nik',
            'email'    => 'required|email|max:100|unique:teknisi,email',
            'noHp'     => 'nullable|digits_between:8,15',
            'alamat'   => 'nullable|string',
            'keahlian' => 'required|in:Network,Database,Hardware',
            'foto'     => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required'       => ':attribute wajib diisi.',
            'digits'         => ':attribute harus berupa :digits digit angka.',
            'digits_between' => ':attribute harus berupa angka :min sampai :max digit.',
            'unique'         => ':attribute sudah terdaftar.',
            'email'          => 'Format email tidak valid.',
            'in'             => ':attribute tidak valid.',
            'image'          => 'File harus berupa gambar.',
            'mimes'          => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max'       => 'Ukuran foto maksimal 2 MB.',
        ], [
            'nama'     => 'Nama',
            'nik'      => 'NIK',
            'email'    => 'Email',
            'noHp'     => 'Nomor HP',
            'alamat'   => 'Alamat',
            'keahlian' => 'Keahlian',
            'foto'     => 'Foto',
        ]);

        $pathFoto = $request->file('foto')->store('foto', 'public');

        Teknisi::create([
            'nama'     => $dataValid['nama'],
            'nik'      => $dataValid['nik'],
            'email'    => $dataValid['email'],
            'no_hp'    => $dataValid['noHp'] ?? null,
            'alamat'   => $dataValid['alamat'] ?? null,
            'keahlian' => $dataValid['keahlian'],
            'foto'     => $pathFoto,
        ]);

        return redirect()->route('teknisi.index')
            ->with('sukses', 'Data teknisi berhasil ditambahkan.');
    }

    /**
     * Detail satu teknisi (belum dipakai).
     */
    public function show(Teknisi $teknisi)
    {
        //
    }

    /**
     * Tampilkan form edit.
     */
    public function edit(Teknisi $teknisi)
    {
        return view('teknisi.edit', compact('teknisi'));
    }

    /**
     * Simpan perubahan.
     */
    public function update(Request $request, Teknisi $teknisi)
    {
        $dataValid = $request->validate([
            'nama'     => 'required|string|max:100',
            'nik'      => 'required|digits:16|unique:teknisi,nik,' . $teknisi->id,
            'email'    => 'required|email|max:100|unique:teknisi,email,' . $teknisi->id,
            'noHp'     => 'nullable|digits_between:8,15',
            'alamat'   => 'nullable|string',
            'keahlian' => 'required|in:Network,Database,Hardware',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required'       => ':attribute wajib diisi.',
            'digits'         => ':attribute harus berupa :digits digit angka.',
            'digits_between' => ':attribute harus berupa angka :min sampai :max digit.',
            'unique'         => ':attribute sudah terdaftar.',
            'email'          => 'Format email tidak valid.',
            'in'             => ':attribute tidak valid.',
            'image'          => 'File harus berupa gambar.',
            'mimes'          => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max'       => 'Ukuran foto maksimal 2 MB.',
        ], [
            'nama'     => 'Nama',
            'nik'      => 'NIK',
            'email'    => 'Email',
            'noHp'     => 'Nomor HP',
            'alamat'   => 'Alamat',
            'keahlian' => 'Keahlian',
            'foto'     => 'Foto',
        ]);

        $pathFoto = $teknisi->foto;
        if ($request->hasFile('foto')) {
            if ($teknisi->foto && Storage::disk('public')->exists($teknisi->foto)) {
                Storage::disk('public')->delete($teknisi->foto);
            }
            $pathFoto = $request->file('foto')->store('foto', 'public');
        }

        $teknisi->update([
            'nama'     => $dataValid['nama'],
            'nik'      => $dataValid['nik'],
            'email'    => $dataValid['email'],
            'no_hp'    => $dataValid['noHp'] ?? null,
            'alamat'   => $dataValid['alamat'] ?? null,
            'keahlian' => $dataValid['keahlian'],
            'foto'     => $pathFoto,
        ]);

        return redirect()->route('teknisi.index')
            ->with('sukses', 'Data teknisi berhasil diperbarui.');
    }

    /**
     * Hapus data teknisi beserta file fotonya.
     */
    public function destroy(Teknisi $teknisi)
    {
        // Simpan path foto sebelum record dihapus dari database
        $pathFoto = $teknisi->foto;

        // 1. Hapus data dari database
        $teknisi->delete();

        // 2. Data sudah terhapus, sekarang hapus file fotonya dari storage
        if ($pathFoto && Storage::disk('public')->exists($pathFoto)) {
            Storage::disk('public')->delete($pathFoto);
        }

        // 3. Kembali ke daftar dengan pesan sukses
        return redirect()->route('teknisi.index')
            ->with('sukses', 'Data teknisi berhasil dihapus.');
    }
}