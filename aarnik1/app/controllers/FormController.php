<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Env;
use App\Services\Mailer;
use App\Services\Uploader;

final class FormController
{
    private function guardRequest(): void
    {
        if (!Csrf::verify()) {
            json_response(['ok' => false, 'message' => 'Security token expired. Please refresh the page and try again.'], 419);
        }
        // Simple honeypot spam check
        if (!empty($_POST['website_url_hp'])) {
            json_response(['ok' => false, 'message' => 'Submission rejected.'], 400);
        }
        if (!Database::isAvailable()) {
            $phone = \App\Services\PublicData::settings()['contact_phone'] ?? '+91 9586248516';
            $email = \App\Services\PublicData::settings()['contact_email'] ?? 'info@aarniktechnology.com';
            json_response([
                'ok' => false,
                'message' => "Database is temporarily unavailable so your submission was NOT saved. Please contact us directly at {$email} or {$phone}.",
            ], 503);
        }
    }

    private function validateBase(string $name, string $email, string $phone): ?string
    {
        if (mb_strlen($name) < 2) {
            return 'Please enter your full name.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Please enter a valid email address.';
        }
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (strlen($digits) < 7 || strlen($digits) > 15) {
            return 'Please enter a valid mobile/phone number.';
        }
        return null;
    }

    private function notifyAdmin(string $subject, string $html): bool
    {
        $to = (string) Env::get('MAIL_ADMIN_TO', '');
        if ($to === '' || !Mailer::isConfigured()) {
            return false;
        }
        return Mailer::send($to, $subject, $html);
    }

    public function contact(): void
    {
        $this->guardRequest();
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $company = trim((string) ($_POST['company'] ?? ''));
        $subject = trim((string) ($_POST['subject'] ?? 'General Enquiry'));
        $budget = trim((string) ($_POST['budget_range'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));
        $type = in_array($_POST['enquiry_type'] ?? 'contact', ['contact', 'quote', 'project'], true) ? (string) $_POST['enquiry_type'] : 'contact';

        if ($err = $this->validateBase($name, $email, $phone)) {
            json_response(['ok' => false, 'message' => $err], 422);
        }
        if (mb_strlen($message) < 5) {
            json_response(['ok' => false, 'message' => 'Please enter your message or requirement details.'], 422);
        }

        // Prevent exact duplicate within 2 minutes
        $dup = Database::fetchValue(
            'SELECT id FROM contact_enquiries WHERE email = ? AND message = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 2 MINUTE) LIMIT 1',
            [$email, $message]
        );
        if ($dup) {
            json_response(['ok' => false, 'message' => 'We already received this enquiry moments ago.'], 429);
        }

        $sent = $this->notifyAdmin(
            "New {$type} enquiry from {$name}",
            '<p><strong>Name:</strong> ' . e($name) . '</p><p><strong>Email:</strong> ' . e($email) . '</p><p><strong>Phone:</strong> ' . e($phone) . '</p><p><strong>Message:</strong><br>' . nl2br(e($message)) . '</p>'
        );

        try {
            Database::insert('contact_enquiries', [
                'enquiry_type' => $type,
                'full_name' => $name,
                'email' => $email,
                'phone' => $phone,
                'company' => $company !== '' ? $company : null,
                'subject' => $subject,
                'budget_range' => $budget !== '' ? $budget : null,
                'message' => $message,
                'source_page' => substr((string) ($_SERVER['HTTP_REFERER'] ?? ''), 0, 200),
                'status' => 'new',
                'email_sent' => $sent ? 1 : 0,
                'ip_address' => client_ip(),
            ]);
        } catch (\Throwable $e) {
            error_log('[Contact Form Error] ' . $e->getMessage());
            json_response(['ok' => false, 'message' => 'Failed to save your enquiry. Please try again.'], 500);
        }

        $mailNote = $sent ? ' Notification email sent.' : ' (Saved to database; email notification not configured.)';
        json_response(['ok' => true, 'message' => 'Thank you! Your enquiry has been saved successfully.' . $mailNote]);
    }

    public function serviceEnquiry(): void
    {
        $this->guardRequest();
        $serviceId = (int) ($_POST['service_id'] ?? 0);
        $serviceName = trim((string) ($_POST['service_name'] ?? ''));
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $company = trim((string) ($_POST['company'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($err = $this->validateBase($name, $email, $phone)) {
            json_response(['ok' => false, 'message' => $err], 422);
        }
        if ($serviceName === '' || mb_strlen($message) < 5) {
            json_response(['ok' => false, 'message' => 'Please provide your project requirement message.'], 422);
        }

        $sent = $this->notifyAdmin(
            "Service Enquiry: {$serviceName} ({$name})",
            '<p><strong>Service:</strong> ' . e($serviceName) . '</p><p><strong>Name:</strong> ' . e($name) . '</p><p><strong>Email:</strong> ' . e($email) . '</p><p><strong>Message:</strong><br>' . nl2br(e($message)) . '</p>'
        );

        try {
            Database::insert('service_enquiries', [
                'service_id' => $serviceId > 0 ? $serviceId : null,
                'service_name' => $serviceName,
                'full_name' => $name,
                'email' => $email,
                'phone' => $phone,
                'company' => $company !== '' ? $company : null,
                'message' => $message,
                'status' => 'new',
                'email_sent' => $sent ? 1 : 0,
                'ip_address' => client_ip(),
            ]);
        } catch (\Throwable $e) {
            error_log('[Service Enquiry Error] ' . $e->getMessage());
            json_response(['ok' => false, 'message' => 'Failed to save your service enquiry.'], 500);
        }
        json_response(['ok' => true, 'message' => 'Your enquiry for ' . $serviceName . ' has been saved successfully.']);
    }

    public function productEnquiry(): void
    {
        $this->guardRequest();
        $productId = (int) ($_POST['product_id'] ?? 0);
        $productName = trim((string) ($_POST['product_name'] ?? ''));
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $company = trim((string) ($_POST['company'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($err = $this->validateBase($name, $email, $phone)) {
            json_response(['ok' => false, 'message' => $err], 422);
        }
        if ($productName === '' || mb_strlen($message) < 5) {
            json_response(['ok' => false, 'message' => 'Please enter your product enquiry message.'], 422);
        }

        try {
            Database::insert('product_enquiries', [
                'product_id' => $productId > 0 ? $productId : null,
                'product_name' => $productName,
                'full_name' => $name,
                'email' => $email,
                'phone' => $phone,
                'company' => $company !== '' ? $company : null,
                'message' => $message,
                'status' => 'new',
                'email_sent' => 0,
                'ip_address' => client_ip(),
            ]);
        } catch (\Throwable $e) {
            error_log('[Product Enquiry Error] ' . $e->getMessage());
            json_response(['ok' => false, 'message' => 'Failed to save product enquiry.'], 500);
        }
        json_response(['ok' => true, 'message' => 'Your product enquiry has been submitted successfully.']);
    }

    public function internshipApply(): void
    {
        $this->guardRequest();
        $internshipId = (int) ($_POST['internship_id'] ?? 0);
        $program = trim((string) ($_POST['program_name'] ?? ''));
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $college = trim((string) ($_POST['college'] ?? ''));
        $gender = trim((string) ($_POST['gender'] ?? ''));
        $city = trim((string) ($_POST['city'] ?? ''));
        $githubUrl = trim((string) ($_POST['github_url'] ?? ''));
        $qualification = trim((string) ($_POST['qualification'] ?? ''));
        $semester = trim((string) ($_POST['semester'] ?? ''));
        $domain = trim((string) ($_POST['domain'] ?? ''));
        $duration = trim((string) ($_POST['duration'] ?? ''));
        $mode = trim((string) ($_POST['mode'] ?? 'Offline'));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($err = $this->validateBase($name, $email, $phone)) {
            json_response(['ok' => false, 'message' => $err], 422);
        }
        if ($githubUrl !== '' && !filter_var($githubUrl, FILTER_VALIDATE_URL)) {
            json_response(['ok' => false, 'message' => 'Please enter a valid GitHub profile URL (https://github.com/...).'], 422);
        }
        if ($program === '' || $qualification === '' || $domain === '' || $duration === '') {
            json_response(['ok' => false, 'message' => 'Please complete all required internship fields.'], 422);
        }

        $resumePath = null;
        if (!empty($_FILES['resume']['tmp_name'])) {
            $up = Uploader::uploadResume($_FILES['resume']);
            if (!$up['ok']) {
                json_response(['ok' => false, 'message' => $up['message']], 422);
            }
            $resumePath = $up['path'];
        }

        try {
            $payload = [
                'internship_id' => $internshipId > 0 ? $internshipId : null,
                'program_name' => $program,
                'full_name' => $name,
                'email' => $email,
                'phone' => $phone,
                'college' => $college !== '' ? $college : null,
                'qualification' => $qualification,
                'semester' => $semester !== '' ? $semester : null,
                'domain' => $domain,
                'duration' => $duration,
                'mode' => $mode,
                'message' => $message !== '' ? $message : null,
                'resume_path' => $resumePath,
                'status' => 'new',
                'email_sent' => 0,
                'ip_address' => client_ip(),
            ];
            if ($gender !== '') $payload['gender'] = $gender;
            if ($city !== '') $payload['city'] = $city;
            if ($githubUrl !== '') $payload['github_url'] = $githubUrl;
            Database::insert('internship_applications', $payload);
        } catch (\Throwable $e) {
            error_log('[Internship Application Error] ' . $e->getMessage());
            json_response(['ok' => false, 'message' => 'Failed to save your internship application.'], 500);
        }

        json_response(['ok' => true, 'message' => 'Your internship application has been submitted and saved successfully!']);
    }

    public function jobApply(): void
    {
        $this->guardRequest();
        $jobId = (int) ($_POST['job_id'] ?? 0);
        $position = trim((string) ($_POST['position_title'] ?? ''));
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $qualification = trim((string) ($_POST['qualification'] ?? ''));
        $experience = trim((string) ($_POST['experience'] ?? ''));
        $skills = trim((string) ($_POST['skills'] ?? ''));
        $coverLetter = trim((string) ($_POST['cover_letter'] ?? ''));
        $prevEmployer = trim((string) ($_POST['previous_employer'] ?? ''));
        $noticePeriod = trim((string) ($_POST['notice_period'] ?? ''));
        $currentCtc = trim((string) ($_POST['current_ctc'] ?? ''));
        $expectedCtc = trim((string) ($_POST['expected_ctc'] ?? ''));
        $reasonChange = trim((string) ($_POST['reason_for_change'] ?? ''));

        if ($err = $this->validateBase($name, $email, $phone)) {
            json_response(['ok' => false, 'message' => $err], 422);
        }
        if ($position === '' || $qualification === '' || $experience === '' || $skills === '') {
            json_response(['ok' => false, 'message' => 'Please complete all required application fields.'], 422);
        }

        $resumePath = null;
        if (!empty($_FILES['resume']['tmp_name'])) {
            $up = Uploader::uploadResume($_FILES['resume']);
            if (!$up['ok']) {
                json_response(['ok' => false, 'message' => $up['message']], 422);
            }
            $resumePath = $up['path'];
        } else {
            json_response(['ok' => false, 'message' => 'Please upload your resume (PDF, DOC, DOCX, JPG, or PNG).'], 422);
        }

        try {
            $jobPayload = [
                'job_id' => $jobId > 0 ? $jobId : null,
                'position_title' => $position,
                'full_name' => $name,
                'email' => $email,
                'phone' => $phone,
                'qualification' => $qualification,
                'experience' => $experience,
                'skills' => $skills,
                'cover_letter' => $coverLetter !== '' ? $coverLetter : null,
                'resume_path' => $resumePath,
                'status' => 'new',
                'email_sent' => 0,
                'ip_address' => client_ip(),
            ];
            if ($experience !== 'Fresher') {
                if ($prevEmployer !== '') $jobPayload['previous_employer'] = $prevEmployer;
                if ($noticePeriod !== '') $jobPayload['notice_period'] = $noticePeriod;
                if ($currentCtc !== '') $jobPayload['current_ctc'] = $currentCtc;
                if ($expectedCtc !== '') $jobPayload['expected_ctc'] = $expectedCtc;
                if ($reasonChange !== '') $jobPayload['reason_for_change'] = $reasonChange;
            }
            Database::insert('job_applications', $jobPayload);
        } catch (\Throwable $e) {
            error_log('[Job Application Error] ' . $e->getMessage());
            json_response(['ok' => false, 'message' => 'Failed to save your job application.'], 500);
        }

        json_response(['ok' => true, 'message' => 'Your job application has been submitted successfully!']);
    }

    public function trainingApply(): void
    {
        $this->guardRequest();
        $trainingId = (int) ($_POST['training_id'] ?? 0);
        $courseName = trim((string) ($_POST['course_name'] ?? ''));
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $qualification = trim((string) ($_POST['qualification'] ?? ''));
        $mode = trim((string) ($_POST['preferred_mode'] ?? 'Offline'));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($err = $this->validateBase($name, $email, $phone)) {
            json_response(['ok' => false, 'message' => $err], 422);
        }
        if ($courseName === '') {
            json_response(['ok' => false, 'message' => 'Please select a training course.'], 422);
        }

        try {
            Database::insert('training_applications', [
                'training_id' => $trainingId > 0 ? $trainingId : null,
                'course_name' => $courseName,
                'full_name' => $name,
                'email' => $email,
                'phone' => $phone,
                'qualification' => $qualification !== '' ? $qualification : null,
                'preferred_mode' => $mode,
                'message' => $message !== '' ? $message : null,
                'status' => 'new',
                'ip_address' => client_ip(),
            ]);
        } catch (\Throwable $e) {
            error_log('[Training Application Error] ' . $e->getMessage());
            json_response(['ok' => false, 'message' => 'Failed to save your training application.'], 500);
        }
        json_response(['ok' => true, 'message' => 'Your training enquiry for ' . $courseName . ' has been saved successfully!']);
    }
}
