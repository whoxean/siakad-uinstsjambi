<?php

namespace App\Http\Controllers;

use App\Models\Khs;
use App\Models\MataKuliah;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index(): View
    {
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();
        $totalMk = MataKuliah::count();
        $totalNilai = Khs::count();

        return view('admin.dashboard', compact('totalMahasiswa', 'totalMk', 'totalNilai'));
    }

    public function storeMataKuliah(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_mk' => 'required|unique:mata_kuliahs,kode_mk',
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8',
            'dosen_pengampu' => 'required|string|max:255',
            'hari' => 'required|string',
            'jam' => 'required|string',
            'ruangan_id' => ['required', 'integer', 'exists:ruangan,id'],
        ]);

        MataKuliah::create($validated);

        return redirect()->route('admin.matakuliah')->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

    public function storeMahasiswa(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'unique:users,nim'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'prodi' => ['required', 'string', 'max:255'],
            'fakultas' => ['required', 'string', 'max:255'],
            'semester_aktif' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'nim' => $validated['nim'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'prodi' => $validated['prodi'],
            'fakultas' => $validated['fakultas'],
            'semester_aktif' => $validated['semester_aktif'],
            'role' => 'mahasiswa',
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function destroyMahasiswa(int $id): RedirectResponse
    {
        $mahasiswa = User::where('role', 'mahasiswa')->findOrFail($id);
        $mahasiswa->delete();

        return back()->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    public function editMahasiswa(int $id): View
    {
        $mahasiswa = User::where('role', 'mahasiswa')->findOrFail($id);

        return view('admin.mahasiswa_edit', compact('mahasiswa'));
    }

    public function updateMahasiswa(Request $request, int $id): RedirectResponse
    {
        $mahasiswa = User::where('role', 'mahasiswa')->findOrFail($id);

        $validated = $request->validate([
            'nim' => 'required|unique:users,nim,'.$mahasiswa->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$mahasiswa->id,
            'prodi' => 'required|string',
            'fakultas' => 'required|string',
            'semester_aktif' => 'required|string',
            'password' => 'nullable|min:6',
        ]);

        $mahasiswa->nim = $validated['nim'];
        $mahasiswa->name = $validated['name'];
        $mahasiswa->email = $validated['email'];
        $mahasiswa->prodi = $validated['prodi'];
        $mahasiswa->fakultas = $validated['fakultas'];
        $mahasiswa->semester_aktif = $validated['semester_aktif'];

        if (! empty($validated['password'])) {
            $mahasiswa->password = Hash::make($validated['password']);
        }

        $mahasiswa->save();

        return redirect()->route('admin.mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroyMataKuliah(int $id): RedirectResponse
    {
        $mataKuliah = MataKuliah::findOrFail($id);
        $mataKuliah->delete();

        return back()->with('success', 'Data mata kuliah berhasil dihapus.');
    }

    public function mahasiswa(Request $request): View
    {
        $search = $request->input('search');

        $mahasiswas = User::where('role', 'mahasiswa')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nim', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('prodi', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.mahasiswa', compact('mahasiswas', 'search'));
    }

    public function mataKuliah(Request $request): View
    {
        $search = $request->input('search');

        $mataKuliahs = MataKuliah::with('ruangan')->when($search, function ($query, $search) {
            $query->where('kode_mk', 'like', "%{$search}%")
                ->orWhere('nama_mk', 'like', "%{$search}%")
                ->orWhere('dosen_pengampu', 'like', "%{$search}%");
        })
            ->get();
        $ruangans = Ruangan::orderBy('nama_ruangan')->get();
        $ruanganDefaultId = $ruangans->firstWhere('nama_ruangan', 'C602')?->id;

        return view('admin.matakuliah', compact('mataKuliahs', 'ruangans', 'ruanganDefaultId', 'search'));
    }

    public function editMataKuliah(int $id): View
    {
        $mataKuliah = MataKuliah::findOrFail($id);
        $ruangans = Ruangan::orderBy('nama_ruangan')->get();

        return view('admin.matakuliah_edit', ['mk' => $mataKuliah, 'ruangans' => $ruangans]);
    }

    public function updateMataKuliah(Request $request, int $id): RedirectResponse
    {
        $mataKuliah = MataKuliah::findOrFail($id);

        $validated = $request->validate([
            'kode_mk' => 'required|unique:mata_kuliahs,kode_mk,'.$mataKuliah->id,
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8',
            'dosen_pengampu' => 'required|string|max:255',
            'hari' => 'required|string',
            'jam' => 'required|string',
            'ruangan_id' => ['required', 'integer', 'exists:ruangan,id'],
        ]);

        $mataKuliah->update($validated);

        return redirect()->route('admin.matakuliah')->with('success', 'Data mata kuliah berhasil diperbarui.');
    }

    public function nilai(Request $request): View
    {
        $search = $request->input('search');

        $mahasiswas = User::where('role', 'mahasiswa')->get();
        $mataKuliahs = MataKuliah::all();
        $usersById = $mahasiswas->keyBy('id');

        $dataKhs = Khs::with('mataKuliah')
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('mataKuliah', function ($query) use ($search) {
                        $query->where('nama_mk', 'like', "%{$search}%")
                            ->orWhere('kode_mk', 'like', "%{$search}%");
                    })->orWhereIn('user_id', User::where('name', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%")
                        ->pluck('id'));
                });
            })
            ->latest()
            ->get();

        return view('admin.nilai', compact('mahasiswas', 'mataKuliahs', 'dataKhs', 'usersById', 'search'));
    }

    public function storeNilai(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'mata_kuliah_id' => ['required', 'exists:mata_kuliahs,id'],
            'nilai_angka' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $mahasiswa = User::where('role', 'mahasiswa')->findOrFail($validated['user_id']);
        [$nilaiHuruf, $bobot] = $this->calculateGrade((int) $validated['nilai_angka']);

        Khs::updateOrCreate(
            [
                'user_id' => $mahasiswa->id,
                'mata_kuliah_id' => $validated['mata_kuliah_id'],
            ],
            [
                'tahun_akademik' => '2026/2027 Ganjil',
                'nilai_angka' => $validated['nilai_angka'],
                'nilai_huruf' => $nilaiHuruf,
                'bobot' => $bobot,
            ]
        );

        return redirect()->route('admin.nilai')->with('success', 'Nilai mahasiswa berhasil disimpan.');
    }

    /**
     * @return array{0: string, 1: float}
     */
    private function calculateGrade(int $nilai): array
    {
        if ($nilai >= 85) {
            return ['A', 4.00];
        }
        if ($nilai >= 80) {
            return ['A-', 3.75];
        }
        if ($nilai >= 75) {
            return ['B+', 3.50];
        }
        if ($nilai >= 70) {
            return ['B', 3.00];
        }
        if ($nilai >= 65) {
            return ['B-', 2.75];
        }
        if ($nilai >= 60) {
            return ['C+', 2.50];
        }
        if ($nilai >= 55) {
            return ['C', 2.00];
        }
        if ($nilai >= 50) {
            return ['D', 1.00];
        }

        return ['E', 0.00];
    }
}
