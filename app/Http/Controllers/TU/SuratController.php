<?php

namespace App\Http\Controllers\TU;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SuratController extends Controller
{
    public function index()
    {
        $surat = \DB::table('surat_keterangan')
            ->leftJoin('siswa', 'surat_keterangan.siswa_id', '=', 'siswa.id')
            ->leftJoin('users', 'siswa.user_id', '=', 'users.id')
            ->select('surat_keterangan.*', 'users.name as nama_siswa', 'siswa.nis')
            ->orderBy('surat_keterangan.created_at', 'desc')
            ->get();

        return view('tu.surat.index', compact('surat'));
    }

    public function create()
    {
        try {
            $siswa = \DB::table('siswa')
                ->join('users', 'siswa.user_id', '=', 'users.id')
                ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
                ->select('siswa.id', 'users.name', 'siswa.nis', 'kelas.nama_kelas')
                ->orderBy('users.name')
                ->get();
        } catch (\Exception $e) {
            $siswa = collect();
        }

        return view('tu.surat.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_surat' => 'required|in:keterangan_siswa,keterangan_lulus,keterangan_pindah,keterangan_berkelakuan_baik,surat_rekomendasi',
            'siswa_id' => 'nullable|exists:siswa,id',
            'nama_pemohon' => 'required_if:siswa_id,null|string|max:255',
            'keperluan' => 'required|string',
            'keterangan' => 'nullable|string',
            'tanggal_berlaku' => 'nullable|date'
        ]);

        $nomor_surat = $this->generateNomorSurat($request->jenis_surat);

        \DB::table('surat_keterangan')->insert([
            'nomor_surat' => $nomor_surat,
            'jenis_surat' => $request->jenis_surat,
            'siswa_id' => $request->siswa_id,
            'nama_pemohon' => $request->nama_pemohon,
            'keperluan' => $request->keperluan,
            'keterangan' => $request->keterangan,
            'tanggal_berlaku' => $request->tanggal_berlaku,
            'status' => 'draft',
            'created_by' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('tu.surat.index')->with('success', 'Surat keterangan berhasil dibuat');
    }

    public function show($id)
    {
        $surat = \DB::table('surat_keterangan')
            ->leftJoin('siswa', 'surat_keterangan.siswa_id', '=', 'siswa.id')
            ->leftJoin('users as siswa_user', 'siswa.user_id', '=', 'siswa_user.id')
            ->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->leftJoin('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->leftJoin('users as created_user', 'surat_keterangan.created_by', '=', 'created_user.id')
            ->select('surat_keterangan.*', 'siswa_user.name as nama_siswa', 'siswa.nis', 
                    'kelas.nama_kelas', 'jurusan.nama_jurusan', 'created_user.name as created_by_name')
            ->where('surat_keterangan.id', $id)
            ->first();

        if (!$surat) {
            return redirect()->route('tu.surat.index')->with('error', 'Surat tidak ditemukan');
        }

        return view('tu.surat.show', compact('surat'));
    }

    public function edit($id)
    {
        $surat = \DB::table('surat_keterangan')->where('id', $id)->first();
        
        if (!$surat) {
            return redirect()->route('tu.surat.index')->with('error', 'Surat tidak ditemukan');
        }

        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->select('siswa.id', 'users.name', 'siswa.nis', 'kelas.nama_kelas')
            ->orderBy('users.name')
            ->get();

        return view('tu.surat.edit', compact('surat', 'siswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_surat' => 'required|in:keterangan_siswa,keterangan_lulus,keterangan_pindah,keterangan_berkelakuan_baik,surat_rekomendasi',
            'siswa_id' => 'nullable|exists:siswa,id',
            'nama_pemohon' => 'required_if:siswa_id,null|string|max:255',
            'keperluan' => 'required|string',
            'keterangan' => 'nullable|string',
            'tanggal_berlaku' => 'nullable|date',
            'status' => 'required|in:draft,approved,printed'
        ]);

        \DB::table('surat_keterangan')->where('id', $id)->update([
            'jenis_surat' => $request->jenis_surat,
            'siswa_id' => $request->siswa_id,
            'nama_pemohon' => $request->nama_pemohon,
            'keperluan' => $request->keperluan,
            'keterangan' => $request->keterangan,
            'tanggal_berlaku' => $request->tanggal_berlaku,
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return redirect()->route('tu.surat.index')->with('success', 'Surat keterangan berhasil diperbarui');
    }

    public function destroy($id)
    {
        \DB::table('surat_keterangan')->where('id', $id)->delete();
        return redirect()->route('tu.surat.index')->with('success', 'Surat keterangan berhasil dihapus');
    }

    public function print($id)
    {
        $surat = \DB::table('surat_keterangan')
            ->leftJoin('siswa', 'surat_keterangan.siswa_id', '=', 'siswa.id')
            ->leftJoin('users as siswa_user', 'siswa.user_id', '=', 'siswa_user.id')
            ->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->leftJoin('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('surat_keterangan.*', 'siswa_user.name as nama_siswa', 'siswa.nis', 
                    'kelas.nama_kelas', 'jurusan.nama_jurusan')
            ->where('surat_keterangan.id', $id)
            ->first();

        if (!$surat) {
            return redirect()->route('tu.surat.index')->with('error', 'Surat tidak ditemukan');
        }

        // Update status to printed
        \DB::table('surat_keterangan')->where('id', $id)->update([
            'status' => 'printed',
            'updated_at' => now()
        ]);

        return view('tu.surat.print', compact('surat'));
    }

    private function generateNomorSurat($jenis)
    {
        $prefix = match($jenis) {
            'keterangan_siswa' => 'KS',
            'keterangan_lulus' => 'KL',
            'keterangan_pindah' => 'KP',
            'keterangan_berkelakuan_baik' => 'KB',
            'surat_rekomendasi' => 'SR',
            default => 'SK'
        };

        $count = \DB::table('surat_keterangan')
            ->where('jenis_surat', $jenis)
            ->whereYear('created_at', date('Y'))
            ->count() + 1;

        return sprintf('%s/%03d/SMA-OYA/%s', $prefix, $count, date('Y'));
    }
}