<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING DATABASE DATA ===\n\n";

$tables = ['roles', 'users', 'jurusan', 'tahun_ajaran', 'mata_pelajaran', 'kelas', 'guru', 'siswa'];

foreach ($tables as $table) {
    try {
        $count = DB::table($table)->count();
        echo "{$table}: {$count} records\n";
        
        if ($count > 0 && in_array($table, ['roles', 'users', 'jurusan'])) {
            $data = DB::table($table)->get();
            foreach ($data as $row) {
                if ($table == 'roles') {
                    echo "  - {$row->name}\n";
                } elseif ($table == 'users') {
                    echo "  - {$row->name} ({$row->email})\n";
                } elseif ($table == 'jurusan') {
                    echo "  - {$row->kode_jurusan}: {$row->nama_jurusan}\n";
                }
            }
        }
    } catch (Exception $e) {
        echo "{$table}: Error - " . $e->getMessage() . "\n";
    }
}