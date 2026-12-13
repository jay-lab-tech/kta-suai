<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportMemberPhotos extends Command
{
    protected $signature = 'members:import-photos
                        {folder : Folder sumber foto}
                        {--dry-run : Simulasi pencocokan}
                        {--apply : Jalankan impor foto}
                        {--limit=5 : Batas jumlah foto yang diimpor}';
    protected $description = 'Simulasi pencocokan foto anggota PUK';

    public function handle()
    {
        $folder = $this->argument('folder');

        $apply = (bool) $this->option('apply');
$dryRun = (bool) $this->option('dry-run');
$limit = filter_var(
    $this->option('limit'),
    FILTER_VALIDATE_INT
);
$imported = 0;

if ($apply === $dryRun) {
    $this->error('Pilih --dry-run atau --apply.');
    return 1;
}

if ($limit === false || $limit < 1) {
    $this->error('Limit harus berupa angka positif.');
    return 1;
}

        if (!is_dir($folder)) {
            $this->error('Folder foto tidak ditemukan.');
            return 1;
        }

        if (DB::connection()->getDatabaseName() !== 'db_kta_suai') {
            $this->error('Database tidak sesuai.');
            return 1;
        }

        $this->info('SIMULASI PENC0COKAN FOTO MY.PUK');
        $this->info('Membaca database anggota...');

        $members = DB::table('members')
            ->select('id', 'nik', 'nama', 'foto')
            ->get();

        $groups = $members
            ->filter(fn ($m) => trim((string) $m->nik) !== '')
            ->groupBy(fn ($m) => trim((string) $m->nik));

        $this->info('Membaca folder foto...');

        $files = File::allFiles($folder);
        $photos = [];
        $invalidFiles = 0;
        $unmatchedFiles = 0;
        $totalPhotos = 0;

        foreach ($files as $file) {
            $extension = strtolower($file->getExtension());

            if (!in_array($extension, ['jpg', 'jpeg', 'png'])) {
                continue;
            }

            $totalPhotos++;
            $filename = $file->getBasename('.' . $file->getExtension());

            if (!preg_match(
                '/^(.+?)\s+([0-9]{9})(?:\s*-\s*Copy(?:\s*\(\d+\))?)?$/iu',
                $filename,
                $matches
            )) {
                $invalidFiles++;
                continue;
            }

            $nik = $matches[2];

            if (!$groups->has($nik)) {
                $unmatchedFiles++;
                continue;
            }

            $photos[$nik][] = [
                'path' => $file->getPathname(),
                'name' => trim($matches[1]),
            ];
        }

        $stats = [
            'SIAP_IMPORT' => 0,
            'SUDAH_ADA_FOTO' => 0,
            'NIK_GANDA' => 0,
            'NIK_TIDAK_VALID' => 0,
            'FOTO_TIDAK_DITEMUKAN' => 0,
            'NAMA_BERBEDA' => 0,
            'FOTO_GANDA_BERBEDA' => 0,
            'FOTO_TIDAK_VALID' => 0,
            'BERHASIL_IMPORT' => 0,
'GAGAL_IMPORT' => 0,
        ];

        $report = storage_path(
            'app/laporan_foto_anggota_' . date('Ymd_His') . '.csv'
        );

        $csv = fopen($report, 'w');

        if (!$csv) {
            $this->error('Gagal membuat laporan CSV.');
            return 1;
        }

        fwrite($csv, "\xEF\xBB\xBF");

        fputcsv($csv, [
            'ID',
            'NIK',
            'Nama Anggota',
            'Status',
            'File Foto'
        ], ';', '"', '');

        $normalize = function ($name) {
            return mb_strtoupper(
                preg_replace('/\s+/u', ' ', trim((string) $name))
            );
        };

        $bar = $this->output->createProgressBar($members->count());
        $bar->start();

        foreach ($members as $member) {
            $nik = trim((string) $member->nik);
            $selected = '';
            $status = '';

            if (!preg_match('/^[0-9]{9}$/', $nik)) {
                $status = 'NIK_TIDAK_VALID';

            } elseif ($groups->get($nik)->count() > 1) {
                $status = 'NIK_GANDA';

            } elseif (trim((string) $member->foto) !== '') {
                $status = 'SUDAH_ADA_FOTO';

            } elseif (empty($photos[$nik])) {
                $status = 'FOTO_TIDAK_DITEMUKAN';

            } else {
                $candidates = $photos[$nik];
                $hashes = [];
                $valid = true;
                $namesMatch = true;

                foreach ($candidates as $candidate) {
                    if ($normalize($candidate['name']) !==
                        $normalize($member->nama)) {
                        $namesMatch = false;
                    }

                    $imageInfo = @getimagesize($candidate['path']);
                    $hash = @hash_file('sha256', $candidate['path']);

                    if (!$imageInfo || !$hash ||
                        !in_array($imageInfo['mime'], [
                            'image/jpeg',
                            'image/png'
                        ])) {
                        $valid = false;
                        break;
                    }

                    $hashes[$hash] = $candidate['path'];
                }

                if (!$valid) {
                    $status = 'FOTO_TIDAK_VALID';

                } elseif (!$namesMatch) {
                    $status = 'NAMA_BERBEDA';

                } elseif (count($hashes) > 1) {
                    $status = 'FOTO_GANDA_BERBEDA';

                } else {
                    $status = 'SIAP_IMPORT';
                    $selected = reset($hashes);
                }
            }

if ($apply &&
    $status === 'SIAP_IMPORT' &&
    $imported < $limit) {

    $destination = null;

    try {
        $imageInfo = getimagesize($selected);

        $extension = match ($imageInfo['mime']) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            default => throw new \RuntimeException(
                'Format gambar tidak didukung.'
            ),
        };

        $destination = 'members/' .
            Str::random(40) . '.' . $extension;

        $contents = file_get_contents($selected);

        if ($contents === false ||
            !Storage::disk('public')->put(
                $destination,
                $contents
            )) {
            throw new \RuntimeException(
                'Gagal menyimpan foto.'
            );
        }

        $updated = DB::table('members')
            ->where('id', $member->id)
            ->where('nik', $member->nik)
            ->where('nama', $member->nama)
            ->where(function ($query) {
                $query->whereNull('foto')
                    ->orWhereRaw("TRIM(foto) = ''");
            })
            ->update([
                'foto' => $destination,
            ]);

        if ($updated !== 1) {
            throw new \RuntimeException(
                'Data anggota berubah atau sudah memiliki foto.'
            );
        }

        $imported++;
        $status = 'BERHASIL_IMPORT';

    } catch (\Throwable $e) {
        if ($destination !== null) {
            // Jangan hapus file jika sudah dirujuk database.
            if (!DB::table('members')
                ->where('foto', $destination)
                ->exists()) {
                Storage::disk('public')
                    ->delete($destination);
            }
        }

        $status = 'GAGAL_IMPORT';

        $this->newLine();
        $this->error(
            'Gagal pada ID ' . $member->id .
            ': ' . $e->getMessage()
        );
    }
}


            $stats[$status]++;

            // Mencegah teks CSV dianggap sebagai formula Excel.
            $safe = function ($value) {
                $value = (string) $value;
                return preg_match('/^[=+\-@\t\r\n]/', $value)
                    ? "'" . $value : $value;
            };

            fputcsv($csv, [
                $member->id,
                $safe($nik),
                $safe($member->nama),
                $status,
                $safe($selected)
            ], ';', '"', '');

            $bar->advance();
        }

        $bar->finish();
        fclose($csv);

        $this->newLine(2);
        $this->info('HASIL SIMULASI FOTO ANGGOTA');

        $this->table(
            ['Keterangan', 'Jumlah'],
            [
                ['Total anggota', $members->count()],
                ['Total file foto', $totalPhotos],
                ['Format nama file tidak sesuai', $invalidFiles],
                ['File dengan NIK di luar database', $unmatchedFiles],
                ['Siap diimpor', $stats['SIAP_IMPORT']],
                ['Sudah memiliki path foto', $stats['SUDAH_ADA_FOTO']],
                ['Data dengan NIK ganda', $stats['NIK_GANDA']],
                ['NIK tidak valid / kosong', $stats['NIK_TIDAK_VALID']],
                ['Foto tidak ditemukan', $stats['FOTO_TIDAK_DITEMUKAN']],
                ['Nama berbeda', $stats['NAMA_BERBEDA']],
                ['Foto ganda berbeda', $stats['FOTO_GANDA_BERBEDA']],
                ['Foto tidak valid', $stats['FOTO_TIDAK_VALID']],
                ['Berhasil diimpor', $stats['BERHASIL_IMPORT']],
['Gagal diimpor', $stats['GAGAL_IMPORT']],
            ]
        );

        $this->info('Laporan tersimpan di:');
        $this->line($report);

        if ($apply) {
    $this->info("IMPORT SELESAI: {$imported} foto berhasil.");
} else {
    $this->warn('SIMULASI SELESAI. Database dan foto asli tidak diubah.');
}

        return 0;
    }
}
