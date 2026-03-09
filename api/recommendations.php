<?php
require_once '../config.php';

// Set content type to JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Get HTTP method
$method = $_SERVER['REQUEST_METHOD'];
$request_uri = $_SERVER['REQUEST_URI'];
$path_parts = parse_url($request_uri);
$path = explode('/', trim($path_parts['path'], '/'));

// Get resource ID if present
$id = isset($path[2]) && is_numeric($path[2]) ? (int)$path[2] : null;

try {
    $db = Database::getInstance();
    
    switch ($method) {
        case 'GET':
            handleGet($db, $id);
            break;
            
        case 'POST':
            handlePost($db);
            break;
            
        case 'PUT':
            handlePut($db, $id);
            break;
            
        case 'DELETE':
            handleDelete($db, $id);
            break;
            
        default:
            jsonResponse(['error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['error' => 'Internal server error: ' . $e->getMessage()], 500);
}

function handleGet($db, $id) {
    if ($id) {
        // Get single recommendation
        $recommendation = $db->fetchOne("SELECT * FROM recommendations WHERE id = ?", [$id]);
        if (!$recommendation) {
            jsonResponse(['error' => 'Recommendation not found'], 404);
        }
        jsonResponse($recommendation);
    } else {
        // Get all recommendations with optional filters
        $sql = "SELECT * FROM recommendations WHERE 1=1";
        $params = [];
        
        // Apply filters
        if (isset($_GET['department']) && !empty($_GET['department'])) {
            $sql .= " AND department = ?";
            $params[] = sanitize($_GET['department']);
        }
        
        if (isset($_GET['status']) && !empty($_GET['status'])) {
            $sql .= " AND status = ?";
            $params[] = sanitize($_GET['status']);
        }
        
        if (isset($_GET['priority']) && !empty($_GET['priority'])) {
            $sql .= " AND priority = ?";
            $params[] = sanitize($_GET['priority']);
        }
        
        if (isset($_GET['search']) && !empty($_GET['search'])) {
            $sql .= " AND (title LIKE ? OR recommendation_no LIKE ? OR responsible_person LIKE ?)";
            $searchTerm = '%' . sanitize($_GET['search']) . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        // Add ordering
        $sql .= " ORDER BY meeting_date DESC, id DESC";
        
        // Add pagination
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
        $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
        
        if ($limit > 0) {
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
        }
        
        $recommendations = $db->fetchAll($sql, $params);
        
        // Get total count for pagination
        $countSql = str_replace("SELECT *", "SELECT COUNT(*) as total", $sql);
        $countSql = preg_replace('/ORDER BY.*$/', '', $countSql);
        $countSql = preg_replace('/LIMIT.*$/', '', $countSql);
        $countResult = $db->fetchOne($countSql, array_slice($params, 0, -2));
        
        jsonResponse([
            'data' => $recommendations,
            'total' => $countResult['total'] ?? 0,
            'limit' => $limit,
            'offset' => $offset
        ]);
    }
}

function handlePost($db) {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        jsonResponse(['error' => 'Invalid JSON input'], 400);
    }
    
    // Validate required fields
    $required = ['title', 'department'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            jsonResponse(['error' => "Field '$field' is required"], 400);
        }
    }
    
    // Prepare data
    $data = [
        'meeting_date' => $input['meeting_date'] ?? null,
        'recommendation_no' => sanitize($input['recommendation_no'] ?? ''),
        'title' => sanitize($input['title']),
        'department' => sanitize($input['department']),
        'responsible_person' => sanitize($input['responsible_person'] ?? ''),
        'contact_email' => sanitize($input['contact_email'] ?? ''),
        'status' => $input['status'] ?? 'Not Started',
        'priority' => $input['priority'] ?? 'Medium',
        'completion_percentage' => (int)($input['completion_percentage'] ?? 0),
        'start_date' => $input['start_date'] ?? null,
        'duration_days' => isset($input['duration_days']) ? (int)$input['duration_days'] : null,
        'target_goal' => sanitize($input['target_goal'] ?? ''),
        'notes' => sanitize($input['notes'] ?? ''),
        'created_at' => date('Y-m-d H:i:s'),
        'created_by' => $_SESSION['user_id'] ?? null
    ];
    
    // Validate status
    $validStatuses = ['Not Started', 'In Progress', 'Completed'];
    if (!in_array($data['status'], $validStatuses)) {
        jsonResponse(['error' => 'Invalid status'], 400);
    }
    
    // Validate priority
    $validPriorities = ['Low', 'Medium', 'High'];
    if (!in_array($data['priority'], $validPriorities)) {
        jsonResponse(['error' => 'Invalid priority'], 400);
    }
    
    // Validate completion percentage
    if ($data['completion_percentage'] < 0 || $data['completion_percentage'] > 100) {
        jsonResponse(['error' => 'Completion percentage must be between 0 and 100'], 400);
    }
    
    // Insert recommendation
    $id = $db->insert('recommendations', $data);
    
    if ($id) {
        // Return the created recommendation
        $recommendation = $db->fetchOne("SELECT * FROM recommendations WHERE id = ?", [$id]);
        jsonResponse($recommendation, 201);
    } else {
        jsonResponse(['error' => 'Failed to create recommendation'], 500);
    }
}

function handlePut($db, $id) {
    if (!$id) {
        jsonResponse(['error' => 'Recommendation ID is required'], 400);
    }
    
    // Check if recommendation exists
    $existing = $db->fetchOne("SELECT * FROM recommendations WHERE id = ?", [$id]);
    if (!$existing) {
        jsonResponse(['error' => 'Recommendation not found'], 404);
    }
    
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        jsonResponse(['error' => 'Invalid JSON input'], 400);
    }
    
    // Prepare data
    $data = [];
    
    // Update only provided fields
    if (isset($input['meeting_date'])) $data['meeting_date'] = $input['meeting_date'];
    if (isset($input['recommendation_no'])) $data['recommendation_no'] = sanitize($input['recommendation_no']);
    if (isset($input['title'])) $data['title'] = sanitize($input['title']);
    if (isset($input['department'])) $data['department'] = sanitize($input['department']);
    if (isset($input['responsible_person'])) $data['responsible_person'] = sanitize($input['responsible_person']);
    if (isset($input['contact_email'])) $data['contact_email'] = sanitize($input['contact_email']);
    if (isset($input['status'])) $data['status'] = $input['status'];
    if (isset($input['priority'])) $data['priority'] = $input['priority'];
    if (isset($input['completion_percentage'])) $data['completion_percentage'] = (int)$input['completion_percentage'];
    if (isset($input['start_date'])) $data['start_date'] = $input['start_date'];
    if (isset($input['duration_days'])) $data['duration_days'] = isset($input['duration_days']) ? (int)$input['duration_days'] : null;
    if (isset($input['target_goal'])) $data['target_goal'] = sanitize($input['target_goal']);
    if (isset($input['notes'])) $data['notes'] = sanitize($input['notes']);
    
    // Add updated timestamp
    $data['updated_at'] = date('Y-m-d H:i:s');
    
    // Validate status if provided
    if (isset($data['status'])) {
        $validStatuses = ['Not Started', 'In Progress', 'Completed'];
        if (!in_array($data['status'], $validStatuses)) {
            jsonResponse(['error' => 'Invalid status'], 400);
        }
    }
    
    // Validate priority if provided
    if (isset($data['priority'])) {
        $validPriorities = ['Low', 'Medium', 'High'];
        if (!in_array($data['priority'], $validPriorities)) {
            jsonResponse(['error' => 'Invalid priority'], 400);
        }
    }
    
    // Validate completion percentage if provided
    if (isset($data['completion_percentage'])) {
        if ($data['completion_percentage'] < 0 || $data['completion_percentage'] > 100) {
            jsonResponse(['error' => 'Completion percentage must be between 0 and 100'], 400);
        }
    }
    
    // Update recommendation
    $rowCount = $db->update('recommendations', $data, 'id = ?', [$id]);
    
    if ($rowCount > 0) {
        // Return the updated recommendation
        $recommendation = $db->fetchOne("SELECT * FROM recommendations WHERE id = ?", [$id]);
        jsonResponse($recommendation);
    } else {
        jsonResponse(['error' => 'Failed to update recommendation'], 500);
    }
}

function handleDelete($db, $id) {
    if (!$id) {
        // Delete all recommendations (admin only)
        requireAdmin();
        
        $count = $db->fetchOne("SELECT COUNT(*) as count FROM recommendations")['count'];
        $rowCount = $db->delete('recommendations', '1=1');
        
        if ($rowCount > 0) {
            jsonResponse(['message' => "Deleted $rowCount recommendations"]);
        } else {
            jsonResponse(['error' => 'No recommendations to delete'], 404);
        }
    } else {
        // Delete single recommendation
        $existing = $db->fetchOne("SELECT * FROM recommendations WHERE id = ?", [$id]);
        if (!$existing) {
            jsonResponse(['error' => 'Recommendation not found'], 404);
        }
        
        $rowCount = $db->delete('recommendations', 'id = ?', [$id]);
        
        if ($rowCount > 0) {
            jsonResponse(['message' => 'Recommendation deleted successfully']);
        } else {
            jsonResponse(['error' => 'Failed to delete recommendation'], 500);
        }
    }
}
?>
