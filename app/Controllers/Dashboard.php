<?php

namespace App\Controllers;

use App\Models\AttendanceModel;
use App\Models\BreakLogModel;
use App\Models\ProfileModel;
use CodeIgniter\HTTP\RedirectResponse;

class Dashboard extends BaseController
{
    private const OFFICE_START = '09:00';

    private const WORK_HOURS = 9;

    public function index(): string
    {
        $attendance = model(AttendanceModel::class)->today($this->userId());
        $lastBreak = $attendance ? model(BreakLogModel::class)->latestFor((int) $attendance['id']) : null;

        return $this->render('dashboard/index', [
            'title' => 'PT Swamedia Informatika | Dashboard',
            'user' => model(ProfileModel::class)->card($this->userId()),
            'check_attendance' => $attendance,
            'check_break' => $lastBreak ?? [],
            'on_break' => ($lastBreak['status_absen'] ?? null) == 1,
        ]);
    }

    public function attendance(): string|RedirectResponse
    {
        $rules = [
            'txt_status' => ['rules' => 'required|in_list[1,2,5,6,9]', 'errors' => ['required' => 'Please enter a status in the status field']],
            'txt_location' => ['rules' => 'required|max_length[255]', 'errors' => ['required' => 'Please enter a location in the location field']],
            'txt_feel' => ['rules' => 'required|max_length[1000]', 'errors' => ['required' => 'Please enter a feel today in the feel today field']],
            'txt_yesterday' => ['rules' => 'required|max_length[5000]', 'errors' => ['required' => 'Please enter a do since yesterday in the do since yesterday field']],
            'txt_today' => ['rules' => 'required|max_length[5000]', 'errors' => ['required' => 'Please enter a do today in the do today field']],
            'txt_blocking' => ['rules' => 'required|max_length[5000]', 'errors' => ['required' => 'Please enter a blocking your progress in the blocking your progress field']],
        ];

        if (! $this->validate($rules)) {
            return $this->index();
        }

        $attendances = model(AttendanceModel::class);

        if ($attendances->today($this->userId()) !== null) {
            return redirect()->to(site_url('dashboard'));
        }

        $now = strtotime(date('H:i'));
        $start = strtotime(self::OFFICE_START);
        $data = $this->validator->getValidated();

        $attendances->insert([
            'tanggal' => date('Y-m-d'),
            'profile_id' => $this->userId(),
            'masuk_input' => $now,
            'masuk_ip' => $this->request->getIPAddress(),
            'jatah_pulang_log' => strtotime('+' . self::WORK_HOURS . ' hours', $now),
            'telat' => $now > $start ? strtotime(gmdate('H:i', $now - $start)) : 0,
            'status' => $data['txt_status'],
            'lokasi_remote' => $data['txt_location'],
            'perasaan_hari_ini' => $data['txt_feel'],
            'kerjaan_kemarin' => $data['txt_yesterday'],
            'kerjaan_hari_ini' => $data['txt_today'],
            'hambatan_kerjaan' => $data['txt_blocking'],
        ]);

        return redirect()->to(site_url('dashboard'));
    }

    public function leave(): RedirectResponse
    {
        $attendances = model(AttendanceModel::class);
        $attendance = $attendances->today($this->userId());

        if ($attendance !== null && empty($attendance['pulang_input'])) {
            $attendances->update($attendance['id'], [
                'pulang_input' => strtotime(date('H:i')),
                'pulang_ip' => $this->request->getIPAddress(),
            ]);
        }

        return redirect()->to(site_url('dashboard'));
    }

    public function startBreak(): string|RedirectResponse
    {
        $rules = [
            'txt_break' => ['rules' => 'required|max_length[1000]', 'errors' => ['required' => 'Please enter a description in the description field']],
        ];

        if (! $this->validate($rules)) {
            return $this->index();
        }

        $attendance = model(AttendanceModel::class)->today($this->userId());

        if ($attendance === null) {
            return redirect()->to(site_url('dashboard'));
        }

        model(BreakLogModel::class)->insert([
            'absen_id' => $attendance['id'],
            'status_absen' => 1,
            'jam_mulai' => strtotime(date('H:i')),
            'catatan' => $this->validator->getValidated()['txt_break'],
        ]);

        return redirect()->to(site_url('dashboard'));
    }

    public function endBreak(): RedirectResponse
    {
        $attendance = model(AttendanceModel::class)->today($this->userId());
        $breaks = model(BreakLogModel::class);
        $lastBreak = $attendance ? $breaks->latestFor((int) $attendance['id']) : null;

        if ($lastBreak !== null && (int) $lastBreak['status_absen'] === 1) {
            $breaks->insert([
                'absen_id' => $attendance['id'],
                'status_absen' => 2,
                'jam_mulai' => $lastBreak['jam_mulai'],
                'jam_akhir' => strtotime(date('H:i')),
                'catatan' => $lastBreak['catatan'],
            ]);
        }

        return redirect()->to(site_url('dashboard'));
    }
}
