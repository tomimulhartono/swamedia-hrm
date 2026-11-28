<?php

use App\Models\AttendanceModel;
use App\Models\ProfileModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * Regression tests for the login and ownership checks the controllers rely on.
 *
 * @internal
 */
final class SecurityModelsTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;

    protected function setUp(): void
    {
        parent::setUp();

        $forge = \Config\Database::forge('tests');
        $forge->dropTable('hrd_profile', true);
        $forge->addField([
            'id'          => ['type' => 'INTEGER', 'auto_increment' => true],
            'username'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'pwd'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'nik'         => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'nama'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'jabatan_id'  => ['type' => 'INTEGER', 'null' => true],
            'dept_id'     => ['type' => 'INTEGER', 'null' => true],
            'id_role'     => ['type' => 'INTEGER', 'null' => true],
            'group_akses' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
        ])->addPrimaryKey('id')->createTable('hrd_profile');

        $forge->dropTable('hrd_absen', true);
        $forge->addField([
            'id'         => ['type' => 'INTEGER', 'auto_increment' => true],
            'profile_id' => ['type' => 'INTEGER'],
            'tanggal'    => ['type' => 'DATE'],
        ])->addPrimaryKey('id')->createTable('hrd_absen');

        $this->db->table('hrd_profile')->insertBatch([
            ['username' => 'alice', 'pwd' => password_hash('alice-pass', PASSWORD_DEFAULT), 'nama' => 'Alice'],
            ['username' => 'legacy', 'pwd' => md5('old-pass'), 'nama' => 'Legacy'],
        ]);
        $this->db->table('hrd_absen')->insert(['profile_id' => 1, 'tanggal' => date('Y-m-d')]);
    }

    public function testValidLoginReturnsUserWithoutPasswordHash(): void
    {
        $user = model(ProfileModel::class)->attempt('alice', 'alice-pass');

        $this->assertNotNull($user);
        $this->assertArrayNotHasKey('pwd', $user);
    }

    public function testWrongPasswordAndUnknownUserAreRejected(): void
    {
        $this->assertNull(model(ProfileModel::class)->attempt('alice', 'nope'));
        $this->assertNull(model(ProfileModel::class)->attempt('nobody', 'alice-pass'));
    }

    public function testLegacyMd5HashIsUpgradedOnLogin(): void
    {
        $this->assertNotNull(model(ProfileModel::class)->attempt('legacy', 'old-pass'));

        $hash = $this->db->table('hrd_profile')->where('username', 'legacy')->get()->getRow()->pwd;
        $this->assertNotNull(password_get_info($hash)['algo']);
    }

    public function testAttendanceOwnershipCheckBlocksOtherUsers(): void
    {
        $attendances = model(AttendanceModel::class);

        $this->assertTrue($attendances->belongsToUser(1, 1));
        $this->assertFalse($attendances->belongsToUser(1, 2));
    }
}
