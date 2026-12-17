<?php

namespace Database\Seeders;

use App\Models\Report;
use App\Models\ReportAssignment;
use App\Models\ReportUpdate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoReportSeeder extends Seeder
{
    public function run(): void
    {
        $governance = User::where('role', 'governance')->firstOrFail();
        $officers = User::where('role', 'officer')->orderBy('id')->get();

        if ($officers->count() < 2) {
            throw new \RuntimeException('Minimal harus tersedia 2 akun officer.');
        }

        // Hari dibuat relatif terhadap waktu seeder dijalankan.
        // Koordinat dan deskripsi hanya untuk simulasi, bukan laporan nyata.
        $reports = [
            // PENDING (5)
            ['category'=>'begal_curas','description'=>'Simulasi laporan dugaan aksi begal di sekitar jalan permukiman.','lat'=>3.5900,'lng'=>98.6750,'kecamatan'=>'Medan Petisah','days'=>0,'status'=>'pending'],
            ['category'=>'area_gelap','description'=>'Simulasi laporan kondisi penerangan jalan yang minim.','lat'=>3.6000,'lng'=>98.6800,'kecamatan'=>'Medan Timur','days'=>0,'status'=>'pending'],
            ['category'=>'pju_rusak','description'=>'Simulasi laporan lampu penerangan jalan umum tidak berfungsi.','lat'=>3.5850,'lng'=>98.6650,'kecamatan'=>'Medan Kota','days'=>1,'status'=>'pending'],
            ['category'=>'lain_lain','description'=>'Simulasi laporan kondisi fasilitas umum yang perlu diperiksa.','lat'=>3.6050,'lng'=>98.6700,'kecamatan'=>'Medan Barat','days'=>1,'status'=>'pending'],
            ['category'=>'begal_curas','description'=>'Simulasi laporan dugaan tindak kejahatan di jalan penghubung.','lat'=>3.5800,'lng'=>98.6850,'kecamatan'=>'Medan Polonia','days'=>2,'status'=>'pending'],

            // VERIFYING (3)
            ['category'=>'pju_rusak','description'=>'Simulasi laporan PJU mati yang menunggu pemeriksaan petugas.','lat'=>3.6100,'lng'=>98.6800,'kecamatan'=>'Medan Perjuangan','days'=>1,'status'=>'verifying'],
            ['category'=>'area_gelap','description'=>'Simulasi laporan area minim pencahayaan yang sedang diperiksa.','lat'=>3.5750,'lng'=>98.6700,'kecamatan'=>'Medan Maimun','days'=>2,'status'=>'verifying'],
            ['category'=>'pju_rusak','description'=>'Simulasi laporan kerusakan lampu jalan untuk inspeksi lapangan.','lat'=>3.5950,'lng'=>98.6950,'kecamatan'=>'Medan Tembung','days'=>3,'status'=>'verifying'],

            // AWAITING APPROVAL (3)
            ['category'=>'pju_rusak','description'=>'Simulasi hasil pemeriksaan PJU menunggu persetujuan governance.','lat'=>3.6150,'lng'=>98.6600,'kecamatan'=>'Medan Helvetia','days'=>2,'status'=>'awaiting_approval'],
            ['category'=>'area_gelap','description'=>'Simulasi bukti pemeriksaan area gelap menunggu peninjauan.','lat'=>3.5850,'lng'=>98.6500,'kecamatan'=>'Medan Sunggal','days'=>3,'status'=>'awaiting_approval'],
            ['category'=>'pju_rusak','description'=>'Simulasi laporan PJU setelah pemeriksaan awal petugas.','lat'=>3.6200,'lng'=>98.6900,'kecamatan'=>'Medan Johor','days'=>4,'status'=>'awaiting_approval'],

            // VERIFIED (5)
            ['category'=>'begal_curas','description'=>'Simulasi laporan dugaan tindak kejahatan yang telah diverifikasi.','lat'=>3.5950,'lng'=>98.6750,'kecamatan'=>'Medan Petisah','days'=>3,'status'=>'verified'],
            ['category'=>'pju_rusak','description'=>'Simulasi kerusakan PJU yang telah dikonfirmasi.','lat'=>3.6050,'lng'=>98.6650,'kecamatan'=>'Medan Baru','days'=>4,'status'=>'verified'],
            ['category'=>'area_gelap','description'=>'Simulasi area dengan pencahayaan minim yang telah diverifikasi.','lat'=>3.5700,'lng'=>98.6800,'kecamatan'=>'Medan Selayang','days'=>5,'status'=>'verified'],
            ['category'=>'lain_lain','description'=>'Simulasi laporan fasilitas lingkungan yang telah diverifikasi.','lat'=>3.6250,'lng'=>98.6750,'kecamatan'=>'Medan Deli','days'=>5,'status'=>'verified'],
            ['category'=>'begal_curas','description'=>'Simulasi laporan keamanan lingkungan yang telah diverifikasi.','lat'=>3.5650,'lng'=>98.6650,'kecamatan'=>'Medan Amplas','days'=>6,'status'=>'verified'],

            // INVESTIGATING (6)
            ['category'=>'begal_curas','description'=>'Simulasi laporan dugaan kejahatan yang sedang ditindaklanjuti.','lat'=>3.5800,'lng'=>98.6950,'kecamatan'=>'Medan Kota','days'=>4,'status'=>'investigating'],
            ['category'=>'pju_rusak','description'=>'Simulasi perbaikan PJU yang sedang ditangani petugas.','lat'=>3.6300,'lng'=>98.6850,'kecamatan'=>'Medan Marelan','days'=>5,'status'=>'investigating'],
            ['category'=>'area_gelap','description'=>'Simulasi penanganan area gelap yang sedang berlangsung.','lat'=>3.5550,'lng'=>98.6750,'kecamatan'=>'Medan Tuntungan','days'=>6,'status'=>'investigating'],
            ['category'=>'begal_curas','description'=>'Simulasi patroli lanjutan pada lokasi laporan warga.','lat'=>3.6000,'lng'=>98.7000,'kecamatan'=>'Medan Timur','days'=>7,'status'=>'investigating'],
            ['category'=>'pju_rusak','description'=>'Simulasi tindak lanjut kerusakan lampu jalan oleh petugas.','lat'=>3.6400,'lng'=>98.6600,'kecamatan'=>'Medan Belawan','days'=>8,'status'=>'investigating'],
            ['category'=>'area_gelap','description'=>'Simulasi pemasangan atau pemeriksaan penerangan di lokasi.','lat'=>3.6100,'lng'=>98.6500,'kecamatan'=>'Medan Denai','days'=>9,'status'=>'investigating'],

            // RESOLVED (5)
            ['category'=>'pju_rusak','description'=>'Simulasi laporan PJU yang penanganannya telah diselesaikan.','lat'=>3.5900,'lng'=>98.6900,'kecamatan'=>'Medan Perjuangan','days'=>7,'status'=>'resolved'],
            ['category'=>'area_gelap','description'=>'Simulasi laporan area gelap yang telah ditangani.','lat'=>3.5500,'lng'=>98.6600,'kecamatan'=>'Medan Tuntungan','days'=>8,'status'=>'resolved'],
            ['category'=>'begal_curas','description'=>'Simulasi laporan keamanan yang proses tindak lanjutnya selesai.','lat'=>3.6200,'lng'=>98.7000,'kecamatan'=>'Medan Johor','days'=>10,'status'=>'resolved'],
            ['category'=>'pju_rusak','description'=>'Simulasi perbaikan lampu jalan yang telah selesai dilakukan.','lat'=>3.6450,'lng'=>98.6750,'kecamatan'=>'Medan Labuhan','days'=>11,'status'=>'resolved'],
            ['category'=>'lain_lain','description'=>'Simulasi laporan fasilitas umum yang telah selesai ditangani.','lat'=>3.5750,'lng'=>98.6550,'kecamatan'=>'Medan Maimun','days'=>12,'status'=>'resolved'],

            // REJECTED (3)
            ['category'=>'lain_lain','description'=>'Simulasi laporan yang ditolak karena informasi tidak memenuhi kriteria.','lat'=>3.5850,'lng'=>98.6500,'kecamatan'=>'Medan Petisah','days'=>3,'status'=>'rejected'],
            ['category'=>'begal_curas','description'=>'Simulasi laporan yang ditolak setelah proses pemeriksaan.','lat'=>3.6350,'lng'=>98.6950,'kecamatan'=>'Medan Belawan','days'=>6,'status'=>'rejected'],
            ['category'=>'area_gelap','description'=>'Simulasi laporan yang ditolak karena bukti tidak mencukupi.','lat'=>3.6050,'lng'=>98.6550,'kecamatan'=>'Medan Baru','days'=>9,'status'=>'rejected'],
        ];

        DB::transaction(function () use ($reports, $governance, $officers) {
            foreach ($reports as $index => $data) {
                $code = sprintf('DEMO%08d', $index + 1);
                // Acak beberapa jam agar waktu laporan tidak semuanya sama.
                $createdAt = now()->subDays($data['days'])->subHours(($index * 3) % 12 + 1);
                $incidentAt = $createdAt->copy()->subHours(1);
                $officer = $officers[$index % $officers->count()];

                $events = $this->eventsForStatus($data['status']);
                $verifiedAt = null;
                $resolvedAt = null;
                $lastUpdatedAt = $createdAt->copy();

                $report = Report::updateOrCreate(
                    ['tracking_code' => $code],
                    [
                        'user_id' => null,
                        'category' => $data['category'],
                        'description' => 'DATA DUMMY — ' . $data['description'],
                        'latitude' => $data['lat'],
                        'longitude' => $data['lng'],
                        'location_name' => 'Lokasi Simulasi ' . str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) . ', Medan',
                        'kecamatan' => $data['kecamatan'],
                        'incident_at' => $incidentAt,
                        'status' => $data['status'],
                        'area_id' => null,
                    ]
                );

                $report->updates()->delete();
                $report->assignments()->delete();

                // Sebar waktu update di antara waktu pembuatan dan sekarang.
                // Dengan demikian tidak ada riwayat yang berada di masa depan.
                $ageHours = max(2, (int) $createdAt->diffInHours(now()));
                $eventCount = count($events);

                foreach ($events as $eventIndex => $event) {
                    [$oldStatus, $newStatus, $note] = $event;
                    $offsetHours = max(1, (int) floor($ageHours * (($eventIndex + 1) / ($eventCount + 1))));
                    $updatedAt = $createdAt->copy()->addHours($offsetHours);
                    if ($updatedAt->greaterThan(now())) {
                        $updatedAt = now()->subMinute();
                    }

                    $updatedBy = in_array($newStatus, ['verifying', 'awaiting_approval', 'investigating', 'resolved'], true)
                        ? $officer->id
                        : $governance->id;

                    $history = ReportUpdate::create([
                        'report_id' => $report->id,
                        'updated_by' => $updatedBy,
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus,
                        'note' => 'DATA DUMMY — ' . $note,
                    ]);

                    $history->timestamps = false;
                    $history->forceFill(['created_at' => $updatedAt, 'updated_at' => $updatedAt])->save();
                    $history->timestamps = true;

                    $lastUpdatedAt = $updatedAt;
                    if ($newStatus === 'verified') $verifiedAt = $updatedAt;
                    if ($newStatus === 'resolved') $resolvedAt = $updatedAt;
                }

                if ($verifiedAt) {
                    $assignment = ReportAssignment::create([
                        'report_id' => $report->id,
                        'officer_id' => $officer->id,
                        'assigned_by' => $governance->id,
                        'assigned_at' => $verifiedAt,
                        'ended_at' => $resolvedAt,
                        'note' => 'DATA DUMMY — Penugasan simulasi untuk tindak lanjut laporan.',
                    ]);

                    $assignment->timestamps = false;
                    $assignment->forceFill([
                        'created_at' => $verifiedAt,
                        'updated_at' => $resolvedAt ?? $verifiedAt,
                    ])->save();
                    $assignment->timestamps = true;
                }

                $report->timestamps = false;
                $report->forceFill([
                    'created_at' => $createdAt,
                    'updated_at' => $lastUpdatedAt,
                ])->save();
                $report->timestamps = true;
            }
        });
    }

    /**
     * Riwayat status simulasi mengikuti alur status laporan aplikasi.
     */
    private function eventsForStatus(string $status): array
    {
        return match ($status) {
            'pending' => [],
            'verifying' => [
                ['pending', 'verifying', 'Petugas ditugaskan untuk pemeriksaan awal di lokasi.'],
            ],
            'awaiting_approval' => [
                ['pending', 'verifying', 'Petugas mulai melakukan pemeriksaan awal.'],
                ['verifying', 'awaiting_approval', 'Pemeriksaan selesai dan bukti menunggu persetujuan governance.'],
            ],
            'verified' => [
                ['pending', 'verified', 'Laporan telah diperiksa dan diverifikasi governance.'],
            ],
            'investigating' => [
                ['pending', 'verified', 'Laporan telah diperiksa dan diverifikasi governance.'],
                ['verified', 'investigating', 'Petugas mulai melakukan tindak lanjut laporan.'],
            ],
            'resolved' => [
                ['pending', 'verified', 'Laporan telah diperiksa dan diverifikasi governance.'],
                ['verified', 'investigating', 'Petugas mulai melakukan tindak lanjut laporan.'],
                ['investigating', 'resolved', 'Penanganan simulasi laporan telah diselesaikan.'],
            ],
            'rejected' => [
                ['pending', 'rejected', 'Laporan ditolak setelah proses pemeriksaan.'],
            ],
            default => [],
        };
    }
}
