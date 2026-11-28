<?php

namespace App\Models;

use CodeIgniter\Model;

class LeaveModel extends Model
{
    protected $table = 'hrd_leave';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = ['profile_id', 'tanggal', 'tanggal_mulai', 'tanggal_selesai', 'tipe', 'approver', 'catatan', 'status'];

    /**
     * @return list<array<string, mixed>>
     */
    public function forUser(int $userId): array
    {
        return $this->select('hrd_leave.*, hrd_profile.nama')
            ->join('hrd_profile', 'hrd_profile.id = hrd_leave.approver', 'left')
            ->where('hrd_leave.profile_id', $userId)
            ->findAll();
    }
}
