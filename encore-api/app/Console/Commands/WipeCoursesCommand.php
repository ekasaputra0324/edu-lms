<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class WipeCoursesCommand extends Command
{
    protected $signature = 'courses:wipe {--force : Skip confirmation}';
    protected $description = 'Hapus semua data course beserta relasi (materials, videos, transactions, reviews, certificates, dll)';

    public function handle(): int
    {
        if (!$this->option('force')) {
            $this->warn('PERINGATAN: Ini akan menghapus SEMUA data berikut:');
            $this->table(['Tabel', 'Data'], [
                ['courses', DB::table('courses')->count()],
                ['materials', DB::table('materials')->count()],
                ['videos', DB::table('videos')->count()],
                ['transactions', DB::table('transactions')->count()],
                ['reviews', DB::table('reviews')->count()],
                ['certificates', DB::table('certificates')->count()],
                ['video_watches', DB::table('video_watches')->count()],
                ['teaching_materials', DB::table('teaching_materials')->count()],
                ['tool_video', DB::table('tool_video')->count()],
            ]);

            if (!$this->confirm('Yakin ingin menghapus SEMUA data di atas? Data tidak bisa dikembalikan.')) {
                $this->info('Dibatalkan.');
                return 0;
            }
        }

        // Delete in correct order (child first)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $tables = [
            'video_watches',
            'teaching_materials',
            'tool_video',
            'certificates',
            'reviews',
            'transactions',
            'materials',
            'videos',
            'courses',
        ];

        foreach ($tables as $table) {
            $count = DB::table($table)->count();
            DB::table($table)->truncate();
            $this->info("Terhapus: {$table} ({$count} records)");
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->newLine();
        $this->info('Semua data course berhasil dihapus!');

        return 0;
    }
}
