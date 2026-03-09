<?php
require_once '../config.php';

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="recommendations_' . date('Y-m-d') . '.csv"');

// Get recommendations from database
$db = Database::getInstance();
$recommendations = $db->fetchAll("SELECT * FROM recommendations ORDER BY meeting_date DESC, id DESC");

// Create CSV header
$header = [
    'meeting_date',
    'recommendation_no',
    'title',
    'department',
    'responsible_person',
    'contact_email',
    'status',
    'priority',
    'completion_percentage',
    'start_date',
    'duration_days',
    'target_goal',
    'notes',
    'created_at',
    'updated_at'
];

// Open output stream
$output = fopen('php://output', 'w');

// Add BOM for UTF-8
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Write header
fputcsv($output, $header);

// Write data
foreach ($recommendations as $rec) {
    $row = [
        $rec['meeting_date'] ?? '',
        $rec['recommendation_no'] ?? '',
        $rec['title'] ?? '',
        $rec['department'] ?? '',
        $rec['responsible_person'] ?? '',
        $rec['contact_email'] ?? '',
        $rec['status'] ?? '',
        $rec['priority'] ?? '',
        $rec['completion_percentage'] ?? 0,
        $rec['start_date'] ?? '',
        $rec['duration_days'] ?? '',
        $rec['target_goal'] ?? '',
        $rec['notes'] ?? '',
        $rec['created_at'] ?? '',
        $rec['updated_at'] ?? ''
    ];
    
    fputcsv($output, $row);
}

// Close output
fclose($output);

// Log the export
logActivity('export', "تم تصدير " . count($recommendations) . " توصية إلى ملف Excel");

exit;
?>
