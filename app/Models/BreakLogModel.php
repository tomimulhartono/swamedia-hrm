<?php

namespace App\Models;

use CodeIgniter\Model;

class BreakLogModel extends Model
{
    protected $table = 'hrd_absen_logbreak';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = ['absen_id', 'status_absen', 'jam_mulai', 'jam_akhir', 'catatan'];

    /**
     * @return array<string, mixed>|null
     */
    public function latestFor(int $attendanceId): ?array
    {
        return $this->where('absen_id', $attendanceId)->orderBy('id', 'DESC')->first();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function forAttendance(int $attendanceId): array
    {
        return $this->select('status_absen, jam_mulai, jam_akhir, catatan')
            ->where('absen_id', $attendanceId)
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
