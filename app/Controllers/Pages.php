<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Static module pages (e-Office, HRM). Only whitelisted pages can be rendered.
 */
class Pages extends BaseController
{
    /**
     * URI => [view, title, with sidebar].
     *
     * @var array<string, array{0: string, 1: string, 2: bool}>
     */
    public const PAGES = [
        'calendar' => ['calendar/index', 'Calendar', false],

        'eoffice/announcement' => ['eoffice/announcement', 'e-Office | Announcement', true],
        'eoffice/messages' => ['eoffice/new_message', 'e-Office | New Message', true],
        'eoffice/inbox' => ['eoffice/inbox', 'e-Office | Inbox', true],
        'eoffice/outbox' => ['eoffice/outbox', 'e-Office | Outbox', true],
        'eoffice/rules' => ['eoffice/rules', 'e-Office | Rules', true],
        'eoffice/employees' => ['eoffice/employees', 'e-Office | Employees Info', true],
        'eoffice/calendar' => ['eoffice/calendar', 'e-Office | Calendar', true],

        'hrm/info' => ['hrm/personal-information/profile', 'Personal Information | Profile', true],
        'hrm/skills' => ['hrm/personal-information/skills', 'Personal Information | Skills', true],
        'hrm/education' => ['hrm/personal-information/education', 'Personal Information | Education', true],
        'hrm/training' => ['hrm/personal-information/training', 'Personal Information | Training', true],
        'hrm/experience' => ['hrm/personal-information/experience', 'Personal Information | Work Experience', true],
        'hrm/family' => ['hrm/personal-information/family', 'Personal Information | Family', true],

        'hrm/permit/request' => ['hrm/permit/permit_request', 'Permit Request | Request', true],
        'hrm/permit/inbox' => ['hrm/permit/permit_inbox', 'Permit Request | Inbox', true],
        'hrm/permit/review' => ['hrm/permit/permit_review', 'Permit Request | In Review', true],
        'hrm/permit/completed' => ['hrm/permit/permit_completed', 'Permit Request | Completed', true],
        'hrm/permit/quota' => ['hrm/permit/permit_quota', 'Permit Request | Quota', true],

        'hrm/leave/request' => ['hrm/leave/leave_request', 'Leave Request | Request', true],
        'hrm/leave/inbox' => ['hrm/leave/leave_inbox', 'Leave Request | Inbox', true],
        'hrm/leave/review' => ['hrm/leave/leave_review', 'Leave Request | In Review', true],
        'hrm/leave/completed' => ['hrm/leave/leave_completed', 'Leave Request | Completed', true],
        'hrm/leave/quota' => ['hrm/leave/leave_quota', 'Leave Request | Quota', true],

        'hrm/travel/request' => ['hrm/travel/travel_request', 'Travel Request | Request', true],
        'hrm/travel/inbox' => ['hrm/travel/travel_inbox', 'Travel Request | Inbox', true],
        'hrm/travel/review' => ['hrm/travel/travel_review', 'Travel Request | In Review', true],
        'hrm/travel/completed' => ['hrm/travel/travel_completed', 'Travel Request | Completed', true],
        'hrm/travel/expense' => ['hrm/travel/travel_expense', 'Travel Expense', true],

        'hrm/medical-claim' => ['hrm/medical-claim/medical_claim', 'Medical Claim', true],
        'hrm/medical-claim/item' => ['hrm/medical-claim/medical_claim_item', 'Medical Claim Item', true],

        'bpjs/form' => ['hrm/bpjs/bpjs_form', 'BPJS | Form', true],
        'bpjs/employees' => ['hrm/bpjs/bpjs_employees', 'BPJS | Employees', true],
        'bpjs/employees/detail' => ['hrm/bpjs/bpjs_detail', 'BPJS | Detail', true],
    ];

    public function show(): string
    {
        $page = self::PAGES[uri_string()] ?? null;

        if ($page === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        [$view, $title, $sidebar] = $page;

        return $this->render($view, ['title' => $title], $sidebar);
    }

    public function notFound(): string
    {
        $this->response->setStatusCode(404);

        return $this->render('errors/error_404', ['title' => 'Error | 404 Page Not Found']);
    }
}
