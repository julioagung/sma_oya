<?php

namespace App\Http\Controllers\TU;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KelengkapanController extends Controller
{
    public function index()
    {
        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('siswa.*', 'users.name', 'siswa.nis', 'kelas.nama_kelas', 'jurusan.nama_jurusan')
            ->orderBy('siswa.status_berkas')
            ->orderBy('users.name')
            ->get();

        return view('tu.kelengkapan.index', compact('siswa'));
    }

    public function show($id)
    {
        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('siswa.*', 'users.name', 'users.email', 'kelas.nama_kelas', 'jurusan.nama_jurusan')
            ->where('siswa.id', $id)
            ->first();

        if (!$siswa) {
            return redirect()->route('tu.kelengkapan.index')->with('error', 'Data siswa tidak ditemukan');
        }

        // Get berkas checklist
        $berkas_checklist = [
            'ijazah_smp' => 'Ijazah SMP/MTs',
            'skhun_smp' => 'SKHUN SMP/MTs',
            'akta_kelahiran' => 'Akta Kelahiran',
            'kartu_keluarga' => 'Kartu Keluarga',
            'foto_3x4' => 'Foto 3x4 (6 lembar)',
            'surat_sehat' => 'Surat Keterangan Sehat',
            'surat_kelakuan_baik' => 'Surat Kelakuan Baik',
            'raport_smp' => 'Raport SMP Kelas 7-9'
        ];

        return view('tu.kelengkapan.show', compact('siswa', 'berkas_checklist'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status_berkas' => 'required|in:pending,verified,incomplete',
            'catatan_berkas' => 'nullable|string',
            'berkas.*' => 'boolean'
        ]);

        // Update siswa status
        \DB::table('siswa')->where('id', $id)->update([
            'status_berkas' => $request->status_berkas,
            'catatan_berkas' => $request->catatan_berkas,
            'verified_at' => $request->status_berkas === 'verified' ? now() : null,
            'verified_by' => $request->status_berkas === 'verified' ? auth()->id() : null,
            'updated_at' => now()
        ]);

        // Save berkas checklist
        if ($request->has('berkas')) {
            $berkas_data = json_encode($request->berkas);
            \DB::table('siswa')->where('id', $id)->update([
                'berkas_checklist' => $berkas_data,
                'updated_at' => now()
            ]);
        }

        $message = match($request->status_berkas) {
            'verified' => 'Berkas siswa berhasil diverifikasi',
            'incomplete' => 'Berkas siswa ditandai tidak lengkap',
            default => 'Status berkas berhasil diperbarui'
        };

        return redirect()->route('tu.kelengkapan.index')->with('success', $message);
    }

    public function bulk_verify(Request $request)
    {
        $request->validate([
            'siswa_ids' => 'required|array',
            'siswa_ids.*' => 'exists:siswa,id',
            'action' => 'required|in:verify,mark_incomplete'
        ]);

        $status = $request->action === 'verify' ? 'verified' : 'incomplete';
        $verified_at = $request->action === 'verify' ? now() : null;
        $verified_by = $request->action === 'verify' ? auth()->id() : null;

        \DB::table('siswa')
            ->whereIn('id', $request->siswa_ids)
            ->update([
                'status_berkas' => $status,
                'verified_at' => $verified_at,
                'verified_by' => $verified_by,
                'updated_at' => now()
            ]);

        $count = count($request->siswa_ids);
        $message = $request->action === 'verify' 
            ? "Berkas {$count} siswa berhasil diverifikasi"
            : "Berkas {$count} siswa ditandai tidak lengkap";

        return redirect()->route('tu.kelengkapan.index')->with('success', $message);
    }
}