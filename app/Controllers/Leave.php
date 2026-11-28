<?php

namespace App\Controllers;

use App\Models\LeaveModel;
use CodeIgniter\HTTP\RedirectResponse;

class Leave extends BaseController
{
    public function index(): string
    {
        return $this->render('time-management/leave/index', [
            'title' => 'Leave Request',
            'all_data' => model(LeaveModel::class)->forUser($this->userId()),
        ]);
    }

    public function submit(): string|RedirectResponse
    {
        $rules = [
            'txt_date' => ['rules' => 'required|valid_date', 'errors' => ['required' => 'Please enter a date in the date field']],
            'txt_name' => ['rules' => 'required|max_length[255]', 'errors' => ['required' => 'Please enter a name in the name field']],
            'txt_start_date' => ['rules' => 'required|valid_date[Y-m-d]', 'errors' => ['required' => 'Please enter a start date in the start date field']],
            'txt_end_date' => ['rules' => 'required|valid_date[Y-m-d]', 'errors' => ['required' => 'Please enter a end date in the end date field']],
            'txt_leave_type' => ['rules' => 'required|is_natural_no_zero', 'errors' => ['required' => 'Please select a leave type in the leave type field']],
            'txt_approval_name' => ['rules' => 'required|is_natural_no_zero|is_not_unique[hrd_profile.id]', 'errors' => ['required' => 'Please select a approver in the approver field']],
            'txt_notes' => ['rules' => 'required|max_length[2000]', 'errors' => ['required' => 'Please enter a notes in the notes field']],
        ];

        if (! $this->validate($rules)) {
            return $this->index();
        }

        $data = $this->validator->getValidated();

        if (strtotime($data['txt_end_date']) < strtotime($data['txt_start_date'])) {
            $this->validator->setError('txt_end_date', 'The end date must be greater than start date');

            return $this->index();
        }

        $saved = model(LeaveModel::class)->insert([
            'profile_id' => $this->userId(),
            'tanggal' => date('Y-m-d'),
            'tanggal_mulai' => $data['txt_start_date'],
            'tanggal_selesai' => $data['txt_end_date'],
            'tipe' => (int) $data['txt_leave_type'],
            'approver' => (int) $data['txt_approval_name'],
            'catatan' => $data['txt_notes'],
            'status' => 0,
        ]);

        $message = $saved
            ? '<div class="alert alert-success text-center" role="alert"><div class="alert-body">Leave Request Add Successfully!</div></div>'
            : '<div class="alert alert-danger text-center" role="alert"><div class="alert-body">Leave Request Add Not Successfully!</div></div>';

        return redirect()->to(site_url('time-management/leave'))->with('message', $message);
    }
}
