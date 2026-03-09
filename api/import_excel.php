<?php
require_once '../config.php';
requireAdmin(); // Require admin authentication
require_once '../lib/SimpleXLSX.php';

// Set content type to JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

// Check if file was uploaded
if (!isset($_FILES['file'])) {
    jsonResponse(['error' => 'No file uploaded'], 400);
}

$file = $_FILES['file'];

// Check file type
$allowedTypes = [
    'text/csv',
    'application/vnd.ms-excel',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'text/plain'
];

if (!in_array($file['type'], $allowedTypes)) {
    jsonResponse(['error' => 'Invalid file type. Please upload CSV or Excel file'], 400);
}

// Check file size (max 5MB)
if ($file['size'] > 5 * 1024 * 1024) {
    jsonResponse(['error' => 'File too large. Maximum size is 5MB'], 400);
}

try {
    $db = Database::getInstance();
    
    // Get file extension
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Process based on file type
    if ($fileExtension === 'csv') {
        $data = processCsvFile($file['tmp_name']);
    } elseif (in_array($fileExtension, ['xls', 'xlsx'])) {
        $data = processExcelFile($file['tmp_name'], $fileExtension);
    } else {
        jsonResponse(['error' => 'Unsupported file format. Please use CSV, XLS, or XLSX'], 400);
    }
    
    // Validate data structure
    if (empty($data) || !is_array($data)) {
        jsonResponse(['error' => 'Failed to parse file data'], 400);
    }
    
    // Expected columns
    $expectedColumns = [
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
        'notes'
    ];
    
    // Validate header
    $header = array_keys($data[0]);
    $missingColumns = array_diff($expectedColumns, $header);
    if (!empty($missingColumns)) {
        jsonResponse(['error' => 'Missing required columns: ' . implode(', ', $missingColumns)], 400);
    }
    
    $imported = 0;
    $errors = [];
    $rowNumber = 2; // Start from row 2 (after header)
    
    foreach ($data as $row) {
        // Validate required fields
        if (empty($row['title']) || empty($row['department'])) {
            $errors[] = "Row $rowNumber: Title and Department are required";
            $rowNumber++;
            continue;
        }
        
        // Prepare data for insertion
        $insertData = [
            'meeting_date' => !empty($row['meeting_date']) ? $row['meeting_date'] : null,
            'recommendation_no' => sanitize($row['recommendation_no'] ?? ''),
            'title' => sanitize($row['title']),
            'department' => sanitize($row['department']),
            'responsible_person' => sanitize($row['responsible_person'] ?? ''),
            'contact_email' => sanitize($row['contact_email'] ?? ''),
            'status' => !empty($row['status']) ? $row['status'] : 'Not Started',
            'priority' => !empty($row['priority']) ? $row['priority'] : 'Medium',
            'completion_percentage' => !empty($row['completion_percentage']) ? (int)$row['completion_percentage'] : 0,
            'start_date' => !empty($row['start_date']) ? $row['start_date'] : null,
            'duration_days' => !empty($row['duration_days']) ? (int)$row['duration_days'] : null,
            'target_goal' => sanitize($row['target_goal'] ?? ''),
            'notes' => sanitize($row['notes'] ?? ''),
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => (!empty($_SESSION['user_id']) && $_SESSION['user_id'] > 0) ? $_SESSION['user_id'] : null
        ];
        
        // Validate status
        $validStatuses = ['Not Started', 'In Progress', 'Completed'];
        if (!in_array($insertData['status'], $validStatuses)) {
            $errors[] = "Row $rowNumber: Invalid status '{$insertData['status']}'";
            $rowNumber++;
            continue;
        }
        
        // Validate priority
        $validPriorities = ['Low', 'Medium', 'High'];
        if (!in_array($insertData['priority'], $validPriorities)) {
            $errors[] = "Row $rowNumber: Invalid priority '{$insertData['priority']}'";
            $rowNumber++;
            continue;
        }
        
        // Validate completion percentage
        if ($insertData['completion_percentage'] < 0 || $insertData['completion_percentage'] > 100) {
            $errors[] = "Row $rowNumber: Completion percentage must be between 0 and 100";
            $rowNumber++;
            continue;
        }
        
        // Insert into database
        try {
            $id = $db->insert('recommendations', $insertData);
            if ($id) {
                $imported++;
            } else {
                $errors[] = "Row $rowNumber: Failed to insert into database";
            }
        } catch (Exception $e) {
            $errors[] = "Row $rowNumber: Database error - " . $e->getMessage();
        }
        
        $rowNumber++;
    }
    
    // Log the import
    logActivity('import', "تم استيراد $imported توصية من ملف Excel");
    
    // Return result
    $response = [
        'message' => "Import completed successfully",
        'imported' => $imported,
        'total_rows' => count($data)
    ];
    
    if (!empty($errors)) {
        $response['errors'] = array_slice($errors, 0, 10); // Limit to first 10 errors
        if (count($errors) > 10) {
            $response['errors'][] = "... and " . (count($errors) - 10) . " more errors";
        }
    }
    
    jsonResponse($response);
    
} catch (Exception $e) {
    jsonResponse(['error' => 'Import failed: ' . $e->getMessage()], 500);
}

/**
 * Process CSV file and return array of data
 */
function processCsvFile($filePath) {
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    if (empty($lines)) {
        return [];
    }
    
    // Parse header
    $header = str_getcsv(array_shift($lines));
    $header = array_map('trim', $header);
    
    $data = [];
    
    foreach ($lines as $line) {
        $rowData = str_getcsv($line);
        
        if (count($rowData) === count($header)) {
            $data[] = array_combine($header, $rowData);
        }
    }
    
    return $data;
}

/**
 * Process Excel file using SimpleXLSX library
 */
function processExcelFile($filePath, $extension) {
    try {
        $xlsx = SimpleXLSX::parse($filePath);
        $rows = $xlsx->rows();
        
        if (empty($rows)) {
            return [];
        }
        
        // Get header from first row
        $header = array_shift($rows);
        $header = array_map('trim', $header);
        
        $data = [];
        
        foreach ($rows as $row) {
            // Ensure row has the same number of columns as header
            if (count($row) >= count($header)) {
                $rowData = array_slice($row, 0, count($header));
                $data[] = array_combine($header, $rowData);
            }
        }
        
        return $data;
        
    } catch (Exception $e) {
        throw new Exception('Failed to process Excel file: ' . $e->getMessage());
    }
}
?>
