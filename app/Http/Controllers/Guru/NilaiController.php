<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $guru = \DB::table('guru')->where('user_id', $user->id)->first();
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        $nilai = \DB::table('nilai')
            ->join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('mata_pelajaran', 'nilai.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->select('nilai.*', 'users.name as nama_siswa', 'siswa.nis', 
                    'mata_pelajaran.nama_mapel', 'kelas.nama_kelas')
            ->where('nilai.guru_id', $guru->id)
            ->orderBy('kelas.nama_kelas')
            ->orderBy('users.name')
            ->get();
        
        return view('guru.nilai.index', compact('nilai'));
    }

    public function kelola()
    {
        $user = auth()->user();
        $guru = \DB::table('guru')->where('user_id', $user->id)->first();
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        // Get kelas yang diampu guru
        $kelas = \DB::table('jadwal_pelajaran')
            ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
            ->join('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('kelas.*', 'mata_pelajaran.nama_mapel', 'mata_pelajaran.id as mapel_id', 'jurusan.nama_jurusan')
            ->where('jadwal_pelajaran.guru_id', $guru->id)
            ->distinct()
            ->get();
        
        return view('guru.nilai.kelola', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_mapel' => 'required',
            'siswa_id' => 'required|exists:siswa,id',
            'jenis_nilai' => 'required|in:tugas,quiz,uts,uas,praktik',
            'nilai' => 'required|numeric|min:0|max:100',
            'bobot' => 'required|numeric|min:0|max:100',
            'tanggal_nilai' => 'required|date',
            'semester' => 'required|in:ganjil,genap',
            'keterangan' => 'nullable|string'
        ]);

        $user = auth()->user();
        $guru = \DB::table('guru')->where('user_id', $user->id)->first();

        // Extract kelas_id and mata_pelajaran_id from kelas_mapel
        list($kelas_id, $mata_pelajaran_id) = explode('_', $request->kelas_mapel);

        // Verify guru mengajar mata pelajaran ini di kelas ini
        $jadwalExists = \DB::table('jadwal_pelajaran')
            ->where('guru_id', $guru->id)
            ->where('kelas_id', $kelas_id)
            ->where('mata_pelajaran_id', $mata_pelajaran_id)
            ->exists();

        if (!$jadwalExists) {
            return redirect()->back()->withErrors(['kelas_mapel' => 'Anda tidak memiliki akses untuk mengajar mata pelajaran ini di kelas tersebut']);
        }

        \DB::table('nilai')->insert([
            'siswa_id' => $request->siswa_id,
            'mata_pelajaran_id' => $mata_pelajaran_id,
            'guru_id' => $guru->id,
            'tahun_ajaran_id' => 1, // Default to first tahun ajaran, should be dynamic in production
            'jenis_nilai' => $request->jenis_nilai,
            'nilai' => $request->nilai,
            'bobot' => $request->bobot,
            'tanggal_nilai' => $request->tanggal_nilai,
            'semester' => $request->semester,
            'keterangan' => $request->keterangan,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('guru.nilai.kelola')->with('success', 'Nilai berhasil ditambahkan');
    }

    public function konfirmasi()
    {
        $user = auth()->user();
        $guru = \DB::table('guru')->where('user_id', $user->id)->first();
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        $nilaiPending = \DB::table('nilai')
            ->join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('mata_pelajaran', 'nilai.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->select('nilai.*', 'users.name as nama_siswa', 'siswa.nis', 
                    'mata_pelajaran.nama_mapel', 'kelas.nama_kelas')
            ->where('nilai.guru_id', $guru->id)
            ->whereNull('nilai.confirmed_at')
            ->orderBy('nilai.created_at', 'desc')
            ->get();
        
        return view('guru.nilai.konfirmasi', compact('nilaiPending'));
    }

    public function konfirmasiStore($id)
    {
        \DB::table('nilai')->where('id', $id)->update([
            'confirmed_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('guru.nilai.konfirmasi')->with('success', 'Nilai berhasil dikonfirmasi');
    }
}