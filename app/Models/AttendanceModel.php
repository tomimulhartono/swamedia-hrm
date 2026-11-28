<?php

namespace App\Models;

use CodeIgniter\Model;

class AttendanceModel extends Model
{
    protected $table = 'hrd_absen';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'tanggal', 'profile_id', 'masuk_input', 'masuk_ip', 'jatah_pulang_log', 'telat', 'status',
        'lokasi_remote', 'perasaan_hari_ini', 'kerjaan_kemarin', 'kerjaan_hari_ini', 'hambatan_kerjaan',
        'pulang_input', 'pulang_ip',
    ];

    /**
     * @return array<string, mixed>|null
     */
    public function today(int $userId): ?array
    {
        return $this->where('tanggal', date('Y-m-d'))
            ->where('profile_id', $userId)
            ->first();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function forMonth(int $userId, int $month, int $year): array
    {
        return $this->where('profile_id', $userId)
            ->where('MONTH(tanggal)', $month)
            ->where('YEAR(tanggal)', $year)
            ->orderBy('tanggal', 'ASC')
            ->findAll();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function withNames(int $userId): array
    {
        return $this->select('hrd_absen.*, hrd_profile.nama')
            ->join('hrd_profile', 'hrd_profile.id = hrd_absen.profile_id', 'left')
            ->where('hrd_absen.profile_id', $userId)
            ->orderBy('tanggal', 'ASC')
            ->findAll();
    }

    public function belongsToUser(int $attendanceId, int $userId): bool
    {
        return $this->where('id', $attendanceId)->where('profile_id', $userId)->countAllResults() > 0;
    }
}
