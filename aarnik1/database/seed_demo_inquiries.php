<?php
declare(strict_types=1);

/**
 * Safe, Idempotent Demo Inquiry Seeder (CLI Only)
 *
 * Brings each of the 6 inquiry modules up to EXACTLY 10 records (60 total)
 * WITHOUT deleting, modifying, or duplicating existing genuine customer records.
 * Every inserted record is clearly tagged with [DEMO], @example.com, and
 * internal_notes = 'DEMO SAMPLE RECORD — not a genuine customer submission.'
 *
 * Run via:
 *   C:\xampp\php\php.exe C:\xampp\htdocs\aarnik\database\seed_demo_inquiries.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI execution only.');
}

require_once dirname(__DIR__) . '/config/bootstrap.php';

use App\Core\Database;

if (!Database::isAvailable()) {
    fwrite(STDERR, "ERROR: Cannot connect to MySQL database. Make sure XAMPP MySQL is running.\n");
    exit(1);
}

const TARGET_PER_MODULE = 10;
const DEMO_NOTE = 'DEMO SAMPLE RECORD — not a genuine customer submission.';

function insertDemo(string $table, array $rows, int $needed): int
{
    $added = 0;
    for ($i = 0; $i < $needed && $i < count($rows); $i++) {
        Database::insert($table, $rows[$i]);
        $added++;
    }
    return $added;
}

$summary = [];

// 1. General Inquiry (contact_enquiries WHERE enquiry_type != 'quote')
$existing = (int) Database::fetchValue("SELECT COUNT(*) FROM contact_enquiries WHERE enquiry_type != 'quote'", [], 0);
$need = max(0, TARGET_PER_MODULE - $existing);
$genRows = [];
$genTopics = [
    'Website Redesign Question', 'Business Hours Enquiry', 'API Integration Support',
    'Corporate Email Setup', 'Hosting Migration Help', 'Maintenance Plan Details',
    'SEO Audit Request', 'UI/UX Consultation', 'Technical Partnership', 'General Company Info',
];
$genStatuses = ['new', 'in_progress', 'replied', 'closed'];
for ($i = 1; $i <= 10; $i++) {
    $genRows[] = [
        'enquiry_type' => 'contact',
        'full_name' => "[DEMO] General User {$i}",
        'email' => "demo.general{$i}@example.com",
        'phone' => sprintf('90000100%02d', $i),
        'company' => "Demo Org {$i}",
        'subject' => $genTopics[$i - 1],
        'budget_range' => null,
        'message' => "[DEMO] Sample general inquiry regarding {$genTopics[$i - 1]}.",
        'source_page' => '/contact',
        'status' => $genStatuses[($i - 1) % count($genStatuses)],
        'internal_notes' => DEMO_NOTE,
        'email_sent' => 0,
        'ip_address' => '127.0.0.1',
    ];
}
$added = insertDemo('contact_enquiries', $genRows, $need);
$summary[] = ['General Inquiry', $existing, $added, $existing + $added];

// 2. Free Quote Inquiry (contact_enquiries WHERE enquiry_type = 'quote')
$existing = (int) Database::fetchValue("SELECT COUNT(*) FROM contact_enquiries WHERE enquiry_type = 'quote'", [], 0);
$need = max(0, TARGET_PER_MODULE - $existing);
$quoteRows = [];
$quoteServices = [
    'Custom Web Portal', 'Laravel CRM System', 'Flutter Mobile App', 'E-Commerce Website',
    'React Admin Dashboard', 'Node.js API Backend', 'AI/ML Automation', 'SEO & Digital Marketing',
    'Android App Development', 'Website Maintenance',
];
$budgets = ['₹50,000 - ₹1,00,000', '₹1,00,000 - ₹2,50,000', '₹2,50,000 - ₹5,00,000', '₹25,000 - ₹50,000'];
for ($i = 1; $i <= 10; $i++) {
    $quoteRows[] = [
        'enquiry_type' => 'quote',
        'full_name' => "[DEMO] Quote Client {$i}",
        'email' => "demo.quote{$i}@example.com",
        'phone' => sprintf('90000200%02d', $i),
        'company' => "Demo Ventures {$i}",
        'subject' => $quoteServices[$i - 1],
        'budget_range' => $budgets[($i - 1) % count($budgets)],
        'message' => "[DEMO] Sample free quote request for {$quoteServices[$i - 1]}.",
        'source_page' => '/contact?type=quote',
        'status' => $genStatuses[($i - 1) % count($genStatuses)],
        'internal_notes' => DEMO_NOTE,
        'email_sent' => 0,
        'ip_address' => '127.0.0.1',
    ];
}
$added = insertDemo('contact_enquiries', $quoteRows, $need);
$summary[] = ['Free Quote Inquiry', $existing, $added, $existing + $added];

// 3. Service Inquiry (service_enquiries)
$existing = (int) Database::fetchValue('SELECT COUNT(*) FROM service_enquiries', [], 0);
$need = max(0, TARGET_PER_MODULE - $existing);
$srvRows = [];
$srvNames = [
    'Node JS Development', 'Angular JS Development', 'React JS Development', 'Laravel Development',
    'Python Development', 'AI ML Development', 'Ecommerce Development', 'Flutter App Development',
    'Android App Development', 'SEO Services',
];
for ($i = 1; $i <= 10; $i++) {
    $srvRows[] = [
        'service_id' => null,
        'service_name' => $srvNames[$i - 1],
        'full_name' => "[DEMO] Service Lead {$i}",
        'email' => "demo.service{$i}@example.com",
        'phone' => sprintf('90000300%02d', $i),
        'company' => "Demo Company {$i}",
        'message' => "[DEMO] Sample project inquiry for {$srvNames[$i - 1]}.",
        'status' => $genStatuses[($i - 1) % count($genStatuses)],
        'internal_notes' => DEMO_NOTE,
        'email_sent' => 0,
        'ip_address' => '127.0.0.1',
    ];
}
$added = insertDemo('service_enquiries', $srvRows, $need);
$summary[] = ['Service Inquiry', $existing, $added, $existing + $added];

// 4. Product Inquiry (product_enquiries)
$existing = (int) Database::fetchValue('SELECT COUNT(*) FROM product_enquiries', [], 0);
$need = max(0, TARGET_PER_MODULE - $existing);
$prodRows = [];
$prodNames = [
    'Aarnik CRM Suite [Demo]', 'Campus Internship Portal [Demo]',
];
for ($i = 1; $i <= 10; $i++) {
    $pname = $prodNames[($i - 1) % count($prodNames)];
    $prodRows[] = [
        'product_id' => null,
        'product_name' => $pname,
        'full_name' => "[DEMO] Product Buyer {$i}",
        'email' => "demo.product{$i}@example.com",
        'phone' => sprintf('90000400%02d', $i),
        'company' => "Demo Enterprise {$i}",
        'message' => "[DEMO] Sample demo/licensing inquiry for {$pname}.",
        'status' => $genStatuses[($i - 1) % count($genStatuses)],
        'internal_notes' => DEMO_NOTE,
        'email_sent' => 0,
        'ip_address' => '127.0.0.1',
    ];
}
$added = insertDemo('product_enquiries', $prodRows, $need);
$summary[] = ['Product Inquiry', $existing, $added, $existing + $added];

// 5. Internship Inquiry (internship_applications)
$existing = (int) Database::fetchValue('SELECT COUNT(*) FROM internship_applications', [], 0);
$need = max(0, TARGET_PER_MODULE - $existing);
$intRows = [];
$domains = ['Python', 'Django', 'PHP', 'Laravel', 'React.js', 'Node.js', 'MERN Stack', 'Flutter', 'AI & ML', 'Cybersecurity'];
$quals = ['BCA', 'MCA', 'BTech', 'Diploma', 'MSc IT'];
$intStatuses = ['new', 'under_review', 'shortlisted', 'interview_scheduled', 'selected', 'rejected'];
for ($i = 1; $i <= 10; $i++) {
    $intRows[] = [
        'internship_id' => null,
        'program_name' => 'NEP 120 Hour Internship',
        'full_name' => "[DEMO] Student {$i}",
        'email' => "demo.intern{$i}@example.com",
        'phone' => sprintf('90000500%02d', $i),
        'college' => "Demo Institute of Technology {$i}",
        'qualification' => $quals[($i - 1) % count($quals)],
        'semester' => 'Sem ' . ((($i - 1) % 4) + 5),
        'domain' => $domains[$i - 1],
        'duration' => ($i % 2 === 0) ? '3 Months' : '120 Hours',
        'mode' => ($i % 3 === 0) ? 'Online' : 'Offline',
        'message' => "[DEMO] Sample internship application for {$domains[$i - 1]}.",
        'resume_path' => null,
        'status' => $intStatuses[($i - 1) % count($intStatuses)],
        'internal_notes' => DEMO_NOTE,
        'email_sent' => 0,
        'ip_address' => '127.0.0.1',
    ];
}
$added = insertDemo('internship_applications', $intRows, $need);
$summary[] = ['Internship Inquiry', $existing, $added, $existing + $added];

// 6. Training Inquiry (training_applications)
$existing = (int) Database::fetchValue('SELECT COUNT(*) FROM training_applications', [], 0);
$need = max(0, TARGET_PER_MODULE - $existing);
$trRows = [];
$courses = ['Python', 'Django', 'PHP', 'Laravel', 'React JS', 'Node JS', 'MERN Stack', 'AI & ML', 'Flutter', 'Data Science'];
$trStatuses = ['new', 'under_review', 'shortlisted', 'enrolled', 'closed'];
for ($i = 1; $i <= 10; $i++) {
    $trRows[] = [
        'training_id' => null,
        'course_name' => $courses[$i - 1],
        'full_name' => "[DEMO] Trainee {$i}",
        'email' => "demo.training{$i}@example.com",
        'phone' => sprintf('90000600%02d', $i),
        'qualification' => $quals[($i - 1) % count($quals)],
        'preferred_mode' => ($i % 2 === 0) ? 'Online' : 'Offline',
        'message' => "[DEMO] Sample training course inquiry for {$courses[$i - 1]}.",
        'status' => $trStatuses[($i - 1) % count($trStatuses)],
        'internal_notes' => DEMO_NOTE,
        'ip_address' => '127.0.0.1',
    ];
}
$added = insertDemo('training_applications', $trRows, $need);
$summary[] = ['Training Inquiry', $existing, $added, $existing + $added];

// Output Summary
echo "\nModule                  | Existing | Demo Added | Final Total\n";
echo "------------------------+----------+------------+------------\n";
$grandTotal = 0;
$grandDemoAdded = 0;
foreach ($summary as [$name, $ex, $ad, $tot]) {
    printf("%-23s | %8d | %10d | %11d\n", $name, $ex, $ad, $tot);
    $grandTotal += $tot;
    $grandDemoAdded += $ad;
}
echo "------------------------+----------+------------+------------\n";
printf("%-23s | %8d | %10d | %11d\n", 'GRAND TOTAL', $grandTotal - $grandDemoAdded, $grandDemoAdded, $grandTotal);
echo "\nDone! All demo records are clearly tagged with [DEMO] and @example.com.\n";
