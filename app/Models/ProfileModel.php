<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfileModel extends Model
{
    protected $table = 'hrd_profile';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = ['pwd'];

    /**
     * Verify credentials. New hashes use password_hash(); legacy MD5 hashes are
     * accepted once and upgraded on the spot.
     *
     * @return array<string, mixed>|null
     */
    public function attempt(string $username, string $password): ?array
    {
        $user = $this->where('username', $username)->first();

        if ($user === null) {
            password_verify($password, '$2y$12$usesomesillystringforsaltusesomesillystringfor');

            return null;
        }

        $hash = (string) $user['pwd'];
        $isModern = password_get_info($hash)['algo'] !== null;

        $valid = $isModern
            ? password_verify($password, $hash)
            : strlen($hash) === 32 && hash_equals($hash, md5($password));

        if (! $valid) {
            return null;
        }

        if (! $isModern || password_needs_rehash($hash, PASSWORD_DEFAULT)) {
            $this->update($user['id'], ['pwd' => password_hash($password, PASSWORD_DEFAULT)]);
        }

        unset($user['pwd']);

        return $user;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function card(int $userId): ?array
    {
        return $this->db->table('hrd_profile')
            ->select('nama, jabatan, org_name AS unit, avatar')
            ->join('hrd_organization', 'hrd_organization.id = hrd_profile.dept_id', 'left')
            ->join('hrd_jabatan', 'hrd_jabatan.id = hrd_profile.jabatan_id', 'left')
            ->where('hrd_profile.id', $userId)
            ->get()
            ->getRowArray();
    }
}
