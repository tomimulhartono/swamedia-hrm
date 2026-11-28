<?php

namespace App\Controllers;

use App\Models\AttendanceModel;
use App\Models\BreakLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use TCPDF;

class Performance extends BaseController
{
    public function index(): string
    {
        $month = (int) ($this->request->getPost('txt_month') ?: date('n'));
        $year = (int) ($this->request->getPost('txt_year') ?: date('Y'));

        if ($month < 1 || $month > 12) {
            $month = (int) date('n');
        }
        if ($year < 2000 || $year > 2100) {
            $year = (int) date('Y');
        }

        session()->set(['month' => $month, 'year' => $year]);

        return $this->render('time-management/performance/index', [
            'title' => 'Performance',
            'all_data' => model(AttendanceModel::class)->forMonth($this->userId(), $month, $year),
        ]);
    }

    public function print(): ResponseInterface
    {
        $rows = model(AttendanceModel::class)->withNames($this->userId());

        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage();

        $html = '<h3>Daftar Absensi</h3><table border="1" cellpadding="5">'
            . '<tr><th>No</th><th>Date</th><th>Full Name</th><th>Get-In</th><th>Leave</th><th>Late (Hours)</th></tr>';

        foreach ($rows as $i => $row) {
            $html .= '<tr>'
                . '<td>' . ($i + 1) . '</td>'
                . '<td>' . esc($row['tanggal']) . '</td>'
                . '<td>' . esc($row['nama']) . '</td>'
                . '<td>' . ($row['masuk_input'] ? date('H:i', (int) $row['masuk_input']) : '-') . '</td>'
                . '<td>' . ($row['pulang_input'] ? date('H:i', (int) $row['pulang_input']) : '-') . '</td>'
                . '<td>' . ($row['telat'] ? date('H:i', (int) $row['telat']) : '-') . '</td>'
                . '</tr>';
        }

        $pdf->writeHTML($html . '</table>', true, false, true, false, '');

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="daftar-absensi.pdf"')
            ->setBody($pdf->Output('daftar-absensi.pdf', 'S'));
    }

    public function breakLog(): ResponseInterface
    {
        $attendanceId = (int) $this->request->getPost('id');

        // Hanya boleh melihat log break milik sendiri.
        if (! model(AttendanceModel::class)->belongsToUser($attendanceId, $this->userId())) {
            return $this->response->setStatusCode(404)->setJSON([]);
        }

        return $this->response->setJSON(model(BreakLogModel::class)->forAttendance($attendanceId));
    }
}
