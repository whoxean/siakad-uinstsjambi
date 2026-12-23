<?php

namespace App\Http\Controllers;

use App\Models\Khs;
use App\Models\Krs;
use App\Models\MataKuliah;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AkademikController extends Controller
{
    private function getLogoDataUri(): ?string
    {
        foreach (['logo-uin.PNG', 'logo-uin.png'] as $filename) {
            $logoPath = public_path('images/'.$filename);

            if (is_file($logoPath)) {
                return 'data:image/png;base64,'.base64_encode(File::get($logoPath));
            }
        }

        return null;
    }

    /**
     * @param  EloquentCollection<int, Khs>  $dataKhs
     * @return array{totalSks: int, gpa: string}
     */
    private function getGradeSummary(EloquentCollection $dataKhs): array
    {
        $totalBobot = 0.0;
        $totalSks = 0;

        foreach ($dataKhs as $khs) {
            $sks = (int) $khs->mataKuliah->sks;
            $totalBobot += $khs->bobot * $sks;
            $totalSks += $sks;
        }

        return [
            'totalSks' => $totalSks,
            'gpa' => $totalSks > 0 ? number_format($totalBobot / $totalSks, 2) : '0.00',
        ];
    }

    public function profil(): View
    {
        $user = Auth::user();

        return view('profil', compact('user'));
    }

    public function pengaturanAkun(): View
    {
        $user = Auth::user();

        return view('pengaturan_akun', compact('user'));
    }

    public function updateFotoProfil(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'foto_profil' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ]);

        $user = Auth::user();
        $fotoLama = $user->foto_profil;
        $fotoBaru = $validated['foto_profil']->storePublicly('foto-profil', 'public');

        if ($fotoBaru === false) {
            throw new \RuntimeException('Foto profil gagal disimpan.');
        }

        $user->foto_profil = $fotoBaru;
        $user->save();

        if ($fotoLama !== null && ! Storage::disk('public')->delete($fotoLama)) {
            throw new \RuntimeException('Foto profil lama gagal dihapus.');
        }

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:6|confirmed',
        ], [
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password_baru.min' => 'Password baru minimal 6 karakter.',
        ]);

        $user = Auth::user();

        if (! Hash::check($validated['password_lama'], $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama tidak sesuai.']);
        }

        $user->password = Hash::make($validated['password_baru']);
        $user->save();

        return back()->with('success', 'Password berhasil diperbarui.');
    }

    public function cetakKrs(): Response
    {
        $user = Auth::user();
        $krsSaya = Krs::where('user_id', $user->id)->with('mataKuliah.ruangan')->get();
        $totalSks = $krsSaya->sum(fn ($item) => $item->mataKuliah->sks);
        $logo = $this->getLogoDataUri();

        $pdf = Pdf::loadView('pdf.krs', compact('user', 'krsSaya', 'totalSks', 'logo'));

        return $pdf->stream('KRS-'.$user->nim.'.pdf');
    }

    public function cetakKhs(): Response
    {
        $user = Auth::user();
        $dataKhs = Khs::where('user_id', $user->id)->with('mataKuliah')->get();
        $summary = $this->getGradeSummary($dataKhs);
        $totalSks = $summary['totalSks'];
        $ips = $summary['gpa'];
        $logo = $this->getLogoDataUri();

        $pdf = Pdf::loadView('pdf.khs', compact('user', 'dataKhs', 'totalSks', 'ips', 'logo'));

        return $pdf->stream('KHS-'.$user->nim.'.pdf');
    }

    public function dashboard(): View
    {
        $user = Auth::user();
        $totalSksKrs = Krs::where('user_id', $user->id)
            ->with('mataKuliah')
            ->get()
            ->sum(fn ($item) => $item->mataKuliah->sks);

        $dataKhs = Khs::where('user_id', $user->id)->with('mataKuliah')->get();
        $summary = $this->getGradeSummary($dataKhs);
        $totalSksKhs = $summary['totalSks'];
        $ipk = $summary['gpa'];

        return view('dashboard', compact('user', 'totalSksKrs', 'ipk', 'totalSksKhs'));
    }

    public function krs(): View
    {
        $user = Auth::user();
        $mataKuliahs = MataKuliah::all();
        $krsSaya = Krs::where('user_id', $user->id)->with('mataKuliah.ruangan')->get();
        $sudahDiambil = $krsSaya->pluck('mata_kuliah_id')->toArray();

        return view('krs', compact('user', 'mataKuliahs', 'krsSaya', 'sudahDiambil'));
    }

    public function tambahKrs(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
        ]);

        $user = Auth::user();
        $mataKuliah = MataKuliah::findOrFail($validated['mata_kuliah_id']);
        $krsSaya = Krs::where('user_id', $user->id)
            ->with('mataKuliah')
            ->get();

        if ($krsSaya->contains('mata_kuliah_id', $mataKuliah->id)) {
            return back()->with('error', 'Mata kuliah tersebut sudah ada di KRS Anda.');
        }

        $totalSksSaatIni = $krsSaya->sum(fn (Krs $krs): int => (int) $krs->mataKuliah->sks);

        if ($totalSksSaatIni + $mataKuliah->sks > 24) {
            return back()->with('error', 'Gagal mengambil mata kuliah. Total SKS melebihi batas maksimal 24 SKS.');
        }

        Krs::create([
            'user_id' => $user->id,
            'mata_kuliah_id' => $mataKuliah->id,
            'tahun_akademik' => '2026/2027 Ganjil',
            'status' => 'disetujui',
        ]);

        return back()->with('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
    }

    public function hapusKrs(int $id): RedirectResponse
    {
        Krs::where('id', $id)->where('user_id', Auth::id())->delete();

        return back()->with('success', 'Mata kuliah berhasil dihapus dari KRS.');
    }

    public function jadwal(): View
    {
        $user = Auth::user();
        $jadwalKrs = Krs::where('user_id', $user->id)
            ->with('mataKuliah.ruangan')
            ->get()
            ->sortBy(function ($item) {
                $urutanHari = [
                    'Senin' => 1,
                    'Selasa' => 2,
                    'Rabu' => 3,
                    'Kamis' => 4,
                    'Jumat' => 5,
                    'Sabtu' => 6,
                ];

                return ($urutanHari[$item->mataKuliah->hari] ?? 7).$item->mataKuliah->jam;
            });

        return view('jadwal', compact('user', 'jadwalKrs'));
    }

    public function transkrip(): View
    {
        $user = Auth::user();
        $dataTranskrip = Khs::where('user_id', $user->id)
            ->with('mataKuliah')
            ->get()
            ->sortBy(fn ($item) => $item->mataKuliah->semester.$item->mataKuliah->kode_mk);

        $summary = $this->getGradeSummary($dataTranskrip);
        $totalSks = $summary['totalSks'];
        $ipk = $summary['gpa'];

        return view('transkrip', compact('user', 'dataTranskrip', 'totalSks', 'ipk'));
    }

    public function cetakTranskrip(): Response
    {
        $user = Auth::user();
        $dataTranskrip = Khs::where('user_id', $user->id)
            ->with('mataKuliah')
            ->get()
            ->sortBy(fn ($item) => $item->mataKuliah->semester.$item->mataKuliah->kode_mk);

        $summary = $this->getGradeSummary($dataTranskrip);
        $totalSks = $summary['totalSks'];
        $ipk = $summary['gpa'];

        $pdf = Pdf::loadView('pdf.transkrip', compact('user', 'dataTranskrip', 'totalSks', 'ipk'));

        return $pdf->stream('TRANSKRIP-'.$user->nim.'.pdf');
    }

    public function khs(): View
    {
        $user = Auth::user();
        $dataKhs = Khs::where('user_id', $user->id)->with('mataKuliah')->get();

        return view('khs', compact('user', 'dataKhs'));
    }
}
