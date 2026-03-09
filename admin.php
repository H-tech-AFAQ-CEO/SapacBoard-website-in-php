<?php
require_once 'config.php';
requireAdmin();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'add':
        case 'edit':
            handleRecommendationForm();
            break;
        case 'delete':
            handleDelete();
            break;
        case 'delete_all':
            handleDeleteAll();
            break;
        case 'import_excel':
            handleExcelImport();
            break;
    }
}

// Handle GET requests for API
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['api'])) {
    handleApiRequest();
}

function handleRecommendationForm() {
    $db = Database::getInstance();
    $isEdit = $_POST['action'] === 'edit';
    $id = $_POST['id'] ?? null;
    
    $data = [
        'meeting_date' => $_POST['meeting_date'] ?? null,
        'recommendation_no' => sanitize($_POST['recommendation_no'] ?? ''),
        'title' => sanitize($_POST['recommendation'] ?? ''),
        'department' => sanitize($_POST['department'] ?? ''),
        'responsible_person' => sanitize($_POST['responsible_person'] ?? ''),
        'contact_email' => sanitize($_POST['contact_email'] ?? ''),
        'status' => $_POST['status'] ?? 'Not Started',
        'priority' => $_POST['priority'] ?? 'Medium',
        'completion_percentage' => intval($_POST['completion_rate'] ?? 0),
        'start_date' => $_POST['start_date'] ?? null,
        'duration_days' => intval($_POST['duration_days'] ?? 0) ?: null,
        'target_goal' => sanitize($_POST['goal'] ?? ''),
        'notes' => sanitize($_POST['notes'] ?? ''),
        'updated_at' => date('Y-m-d H:i:s')
    ];
    
    // Validate required fields
    if (empty($data['title']) || empty($data['department'])) {
        $_SESSION['error'] = 'الحقول المطلوبة فارغة';
        header('Location: admin.php');
        exit;
    }
    
    try {
        if ($isEdit && $id) {
            $db->update('recommendations', $data, 'id = ?', [$id]);
            $_SESSION['success'] = 'تم تحديث التوصية بنجاح';
            logActivity('update', "تم تحديث التوصية: {$data['title']}");
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            // Only set created_by if user_id is valid (greater than 0)
            $data['created_by'] = (!empty($_SESSION['user_id']) && $_SESSION['user_id'] > 0) ? $_SESSION['user_id'] : null;
            $result = $db->insert('recommendations', $data);
            $_SESSION['success'] = 'تم إضافة التوصية بنجاح';
            logActivity('create', "تم إضافة توصية جديدة: {$data['title']}");
        }
    } catch (Exception $e) {
        $_SESSION['error'] = 'حدث خطأ: ' . $e->getMessage();
    }
    
    header('Location: admin.php');
    exit;
}

function handleDelete() {
    $id = $_POST['id'] ?? null;
    if (!$id) {
        $_SESSION['error'] = 'معرف التوصية مطلوب';
        header('Location: admin.php');
        exit;
    }
    
    $db = Database::getInstance();
    try {
        $recommendation = $db->fetchOne("SELECT title FROM recommendations WHERE id = ?", [$id]);
        if ($recommendation) {
            $db->delete('recommendations', 'id = ?', [$id]);
            $_SESSION['success'] = 'تم حذف التوصية بنجاح';
            logActivity('delete', "تم حذف التوصية: {$recommendation['title']}");
        }
    } catch (Exception $e) {
        $_SESSION['error'] = 'حدث خطأ: ' . $e->getMessage();
    }
    
    header('Location: admin.php');
    exit;
}

function handleDeleteAll() {
    if (!isset($_POST['confirm_delete_all'])) {
        $_SESSION['error'] = 'يجب تأكيد الحذف';
        header('Location: admin.php');
        exit;
    }
    
    $db = Database::getInstance();
    try {
        $count = $db->fetchOne("SELECT COUNT(*) as count FROM recommendations")['count'];
        $db->delete('recommendations', '1=1');
        $_SESSION['success'] = "تم حذف جميع التوصيات ($count توصية)";
        logActivity('delete_all', "تم حذف جميع التوصيات");
    } catch (Exception $e) {
        $_SESSION['error'] = 'حدث خطأ: ' . $e->getMessage();
    }
    
    header('Location: admin.php');
    exit;
}

function handleExcelImport() {
    if (!isset($_FILES['excel_file'])) {
        $_SESSION['error'] = 'لم يتم اختيار ملف';
        header('Location: admin.php');
        exit;
    }
    
    $file = $_FILES['excel_file'];
    $allowedTypes = ['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
    
    if (!in_array($file['type'], $allowedTypes)) {
        $_SESSION['error'] = 'نوع الملف غير مدعوم';
        header('Location: admin.php');
        exit;
    }
    
    // For now, we'll create a simple CSV import functionality
    // In a real implementation, you'd use a library like PhpSpreadsheet
    $_SESSION['error'] = 'وظيفة استيراد Excel قيد التطوير';
    header('Location: admin.php');
    exit;
}

function handleApiRequest() {
    $db = Database::getInstance();
    $endpoint = $_GET['api'] ?? '';
    
    switch ($endpoint) {
        case 'recommendations':
            $recommendations = $db->fetchAll("SELECT * FROM recommendations ORDER BY meeting_date DESC, id DESC");
            jsonResponse(['data' => $recommendations]);
            break;
        
        case 'departments':
            $departments = $db->fetchAll("SELECT DISTINCT department FROM recommendations ORDER BY department");
            jsonResponse(['data' => array_column($departments, 'department')]);
            break;
        
        default:
            jsonResponse(['error' => 'Endpoint not found'], 404);
    }
}

// Get recommendations for display
$db = Database::getInstance();
$recommendations = $db->fetchAll("SELECT * FROM recommendations ORDER BY meeting_date DESC, id DESC");

// Handle success/error messages
$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - توصيات مجلس الإدارة</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;900&family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
/* =============================================
   DESIGN TOKENS
   ============================================= */
:root {
    --gold:          #C9A84C;
    --gold-light:    #E8C97A;
    --gold-dim:      rgba(201,168,76,0.15);
    --navy:          #0B1628;
    --navy-mid:      #112240;
    --navy-card:     #162B4D;
    --navy-border:   rgba(201,168,76,0.18);
    --navy-hover:    #1E3A6A;
    --text-primary:  #F0EDE6;
    --text-secondary:#A8B8D0;
    --text-muted:    #6B829E;
    --success:       #2ECC82;
    --success-bg:    rgba(46,204,130,0.12);
    --warning:       #F5A623;
    --warning-bg:    rgba(245,166,35,0.12);
    --danger:        #FF5C5C;
    --danger-bg:     rgba(255,92,92,0.12);
    --radius-sm:     8px;
    --radius-md:     14px;
    --radius-lg:     20px;
    --radius-xl:     28px;
    --shadow-card:   0 4px 24px rgba(0,0,0,0.35), 0 1px 4px rgba(0,0,0,0.2);
    --shadow-hover:  0 12px 40px rgba(0,0,0,0.45), 0 2px 8px rgba(0,0,0,0.3);
    --transition:    all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    --font-display:  'Cairo', 'Tajawal', sans-serif;
    --font-body:     'Tajawal', 'Cairo', sans-serif;
}

*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html { scroll-behavior: smooth; }

body {
    font-family: var(--font-body);
    background-color: var(--navy);
    color: var(--text-primary);
    line-height: 1.75;
    direction: rtl;
    min-height: 100vh;
    overflow-x: hidden;
    background-image:
        radial-gradient(ellipse 80% 50% at 50% -20%, rgba(201,168,76,0.06) 0%, transparent 60%),
        radial-gradient(ellipse 60% 40% at 80% 100%, rgba(17,34,64,0.8) 0%, transparent 60%);
}

body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
    pointer-events: none;
    z-index: 0;
    opacity: 0.4;
}

::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: var(--navy); }
::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 3px; }

.container {
    max-width: 1440px;
    margin: 0 auto;
    padding: 28px 20px;
    width: 100%;
    position: relative;
    z-index: 1;
}

/* HEADER */
header {
    background: linear-gradient(145deg, var(--navy-card) 0%, var(--navy-mid) 100%);
    border: 1px solid var(--navy-border);
    border-radius: var(--radius-xl);
    padding: 44px 40px;
    text-align: center;
    margin-bottom: 36px;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-card), 0 0 30px rgba(201,168,76,0.15);
}

header::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--gold), var(--gold-light), var(--gold), transparent);
}

header .corner-accent {
    position: absolute; top: 20px; left: 20px;
    width: 60px; height: 60px;
    border-top: 1px solid rgba(201,168,76,0.4);
    border-left: 1px solid rgba(201,168,76,0.4);
    border-radius: 4px 0 0 0;
}
header .corner-accent-br {
    position: absolute; bottom: 20px; right: 20px;
    width: 60px; height: 60px;
    border-bottom: 1px solid rgba(201,168,76,0.4);
    border-right: 1px solid rgba(201,168,76,0.4);
    border-radius: 0 0 4px 0;
}

h1 {
    font-family: var(--font-display);
    font-size: clamp(20px, 3.5vw, 30px);
    font-weight: 900;
    background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 50%, #A67C35 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 8px;
    line-height: 1.3;
}

header p {
    font-size: clamp(13px, 1.8vw, 15px);
    color: var(--text-secondary);
    font-weight: 300;
}

/* NAV BUTTONS IN HEADER */
.logout-btn, .dashboard-link {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin: 5px;
    padding: 10px 20px;
    border-radius: var(--radius-md);
    text-decoration: none;
    font-weight: 600;
    font-size: 13px;
    font-family: var(--font-display);
    cursor: pointer;
    transition: var(--transition);
    border: 1px solid transparent;
    backdrop-filter: blur(8px);
}

.logout-btn {
    background: linear-gradient(135deg, rgba(255,92,92,0.18), rgba(255,92,92,0.08));
    color: var(--danger);
    border-color: rgba(255,92,92,0.3);
}
.logout-btn:hover {
    background: linear-gradient(135deg, rgba(255,92,92,0.3), rgba(255,92,92,0.15));
    border-color: rgba(255,92,92,0.55);
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(255,92,92,0.2);
}

.dashboard-link {
    background: linear-gradient(135deg, rgba(201,168,76,0.15), rgba(201,168,76,0.08));
    color: var(--gold-light);
    border-color: rgba(201,168,76,0.25);
}
.dashboard-link:hover {
    background: linear-gradient(135deg, rgba(201,168,76,0.28), rgba(201,168,76,0.15));
    border-color: rgba(201,168,76,0.5);
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(201,168,76,0.2);
    color: var(--gold);
}

@media (min-width: 992px) {
    .logout-btn  { position: absolute; left: 24px; top: 50%; transform: translateY(-50%); }
    .logout-btn:hover  { transform: translateY(-50%) translateX(-2px); }
    .dashboard-link { position: absolute; right: 24px; top: 50%; transform: translateY(-50%); }
    .dashboard-link:hover { transform: translateY(-50%) translateX(2px); }
}

/* ADMIN GRID */
.admin-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    margin-bottom: 30px;
}
@media (min-width: 992px) {
    .admin-grid { grid-template-columns: 1fr 2fr; }
}

/* CARDS */
.card {
    background: linear-gradient(145deg, var(--navy-card) 0%, rgba(22,43,77,0.9) 100%);
    border-radius: var(--radius-lg);
    border: 1px solid var(--navy-border);
    padding: 24px;
    transition: var(--transition);
    overflow: hidden;
    box-shadow: var(--shadow-card);
    position: relative;
}
.card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(201,168,76,0.4), transparent);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
    padding-bottom: 14px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}
.card-title {
    font-family: var(--font-display);
    font-size: clamp(15px, 2vw, 17px);
    font-weight: 700;
    color: var(--text-primary);
}
.card-icon {
    width: 40px; height: 40px;
    display: flex; align-items: center; justify-content: center;
    border-radius: var(--radius-sm);
    background: var(--gold-dim);
    border: 1px solid rgba(201,168,76,0.2);
    font-size: 16px;
    color: var(--gold);
}

/* FORM ELEMENTS */
.form-group { margin-bottom: 16px; }

label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    font-size: 12px;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-family: var(--font-display);
}

input, select, textarea {
    width: 100%;
    padding: 11px 14px;
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: var(--radius-sm);
    font-size: 14px;
    transition: var(--transition);
    background-color: rgba(11,22,40,0.7);
    color: var(--text-primary);
    font-family: var(--font-body);
}
textarea { min-height: 90px; resize: vertical; }
input::placeholder, textarea::placeholder { color: var(--text-muted); }

input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: rgba(201,168,76,0.5);
    box-shadow: 0 0 0 3px rgba(201,168,76,0.08);
    background-color: rgba(17,34,64,0.9);
}

select {
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236B829E' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: left 12px center;
    background-size: 15px;
}

/* BUTTONS */
.btn {
    padding: 11px 22px;
    border-radius: var(--radius-sm);
    cursor: pointer;
    font-size: 13px;
    font-weight: 700;
    font-family: var(--font-display);
    transition: var(--transition);
    border: 1px solid transparent;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-primary {
    background: linear-gradient(135deg, var(--gold) 0%, #A67C35 100%);
    color: var(--navy);
    box-shadow: 0 4px 14px rgba(201,168,76,0.25);
}
.btn-primary:hover {
    background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(201,168,76,0.4);
}
.btn-danger {
    background: rgba(255,92,92,0.12);
    color: var(--danger);
    border-color: rgba(255,92,92,0.3);
}
.btn-danger:hover {
    background: rgba(255,92,92,0.22);
    border-color: rgba(255,92,92,0.55);
    transform: translateY(-2px);
}
.btn-success {
    background: rgba(46,204,130,0.12);
    color: var(--success);
    border-color: rgba(46,204,130,0.3);
}
.btn-success:hover {
    background: rgba(46,204,130,0.22);
    border-color: rgba(46,204,130,0.5);
    transform: translateY(-2px);
}

.btn-group {
    display: flex;
    gap: 10px;
    margin-top: 20px;
    flex-wrap: wrap;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 8px;
    font-size: clamp(12px, 1.5vw, 13.5px);
    font-family: var(--font-body);
}
th, td {
    padding: 12px 10px;
    text-align: right;
    border-bottom: 1px solid rgba(255,255,255,0.04);
    vertical-align: middle;
}
thead { position: sticky; top: 0; z-index: 5; }
th {
    background: linear-gradient(135deg, #0D1E38, #0B1628);
    color: var(--gold);
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 11px;
    letter-spacing: 0.7px;
    text-transform: uppercase;
    white-space: nowrap;
    border-bottom: 1px solid rgba(201,168,76,0.2);
}
th:first-child { border-radius: 0 var(--radius-sm) 0 0; }
th:last-child  { border-radius: var(--radius-sm) 0 0 0; }
tbody tr:nth-child(even) { background-color: rgba(255,255,255,0.02); }
tbody tr:hover { background-color: rgba(201,168,76,0.05); }
td { color: var(--text-secondary); }

/* STATUS BADGES */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    font-family: var(--font-display);
    white-space: nowrap;
}
.status-badge::before {
    content: '';
    display: inline-block;
    width: 6px; height: 6px;
    border-radius: 50%;
    background: currentColor;
    flex-shrink: 0;
}
.completed  { background: var(--success-bg); color: var(--success); border: 1px solid rgba(46,204,130,0.25); }
.in-progress { background: var(--warning-bg); color: var(--warning); border: 1px solid rgba(245,166,35,0.25); }
.not-started { background: var(--danger-bg);  color: var(--danger);  border: 1px solid rgba(255,92,92,0.25); }

.priority-high   { color: var(--danger);  font-weight: 700; }
.priority-medium { color: var(--warning); font-weight: 700; }
.priority-low    { color: var(--success); font-weight: 700; }

/* ACTION BUTTONS */
.action-btn {
    padding: 5px 10px;
    border-radius: var(--radius-sm);
    cursor: pointer;
    font-size: 11px;
    font-weight: 700;
    transition: var(--transition);
    border: 1px solid transparent;
    margin-left: 3px;
    white-space: nowrap;
    font-family: var(--font-display);
}
.edit-btn {
    background: rgba(201,168,76,0.1);
    color: var(--gold-light);
    border-color: rgba(201,168,76,0.25);
}
.edit-btn:hover {
    background: rgba(201,168,76,0.22);
    border-color: rgba(201,168,76,0.5);
    transform: translateY(-1px);
}
.delete-btn {
    background: rgba(255,92,92,0.1);
    color: var(--danger);
    border-color: rgba(255,92,92,0.25);
}
.delete-btn:hover {
    background: rgba(255,92,92,0.2);
    border-color: rgba(255,92,92,0.5);
    transform: translateY(-1px);
}

/* MODAL */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    inset: 0;
    background-color: rgba(0,0,0,0.7);
    backdrop-filter: blur(4px);
    overflow: auto;
}
.modal-content {
    background: linear-gradient(145deg, var(--navy-card) 0%, var(--navy-mid) 100%);
    border: 1px solid var(--navy-border);
    margin: 10% auto;
    padding: 28px;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-hover), 0 0 30px rgba(201,168,76,0.12);
    width: 90%;
    max-width: 480px;
    animation: modalFadeIn 0.3s ease;
    position: relative;
}
.modal-content::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
    border-radius: var(--radius-lg) var(--radius-lg) 0 0;
}
@media (min-width: 768px) { .modal-content { margin: 6% auto; } }

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid rgba(255,255,255,0.06);
}
.modal-header h2 {
    font-family: var(--font-display);
    font-size: 17px;
    color: var(--gold-light);
    -webkit-text-fill-color: var(--gold-light);
    background: none;
}
.close-btn {
    font-size: 22px;
    cursor: pointer;
    color: var(--text-muted);
    transition: var(--transition);
    line-height: 1;
}
.close-btn:hover { color: var(--danger); }
#modal-message { color: var(--text-secondary); font-size: 14px; margin-bottom: 8px; }

@keyframes modalFadeIn {
    from { opacity: 0; transform: translateY(-18px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}

/* ALERTS */
.alert {
    padding: 14px 18px;
    border-radius: var(--radius-md);
    margin-bottom: 20px;
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
}
.alert-success {
    background: var(--success-bg);
    color: var(--success);
    border: 1px solid rgba(46,204,130,0.3);
}
.alert-danger {
    background: var(--danger-bg);
    color: var(--danger);
    border: 1px solid rgba(255,92,92,0.3);
}

/* SEARCH FILTERS */
.search-filters {
    background: rgba(11,22,40,0.55);
    padding: 18px;
    border-radius: var(--radius-md);
    margin-bottom: 20px;
    border: 1px solid rgba(255,255,255,0.05);
    backdrop-filter: blur(8px);
}
.search-row {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 14px;
    margin-bottom: 10px;
}
.search-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 14px;
    flex-wrap: wrap;
    gap: 8px;
}
.clear-filters {
    background: var(--warning-bg);
    color: var(--warning);
    border: 1px solid rgba(245,166,35,0.3);
}
.clear-filters:hover {
    background: rgba(245,166,35,0.22);
    border-color: rgba(245,166,35,0.55);
    transform: translateY(-2px);
}

/* FILE INPUT */
input[type="file"] {
    color: var(--text-secondary);
    padding: 8px 12px;
    border: 1px dashed rgba(201,168,76,0.3);
    border-radius: var(--radius-sm);
    background: rgba(11,22,40,0.5);
    cursor: pointer;
}
input[type="file"]:hover { border-color: rgba(201,168,76,0.55); }
small { color: var(--text-muted); font-size: 12px; }

/* RESPONSIVE */
@media (max-width: 768px) {
    header { padding: 28px 16px 70px; }
    .logout-btn, .dashboard-link { position: static; transform: none; margin: 6px auto 0; display: inline-flex; }
    table { display: block; overflow-x: auto; white-space: nowrap; }
    th, td { min-width: 110px; }
    .search-row { grid-template-columns: 1fr; }
    .card { padding: 18px; }
}
@media (max-width: 576px) {
    .container { padding: 14px 12px; }
    .btn-group { flex-direction: column; }
    .btn { width: 100%; justify-content: center; }
    .form-group { margin-bottom: 12px; }
    input, select, textarea { padding: 9px 12px; }
}
@media (max-width: 400px) {
    .action-btn { margin-bottom: 4px; display: block; width: 100%; }
}
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="corner-accent"></div>
            <div class="corner-accent-br"></div>
            <button class="logout-btn" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i> تسجيل الخروج</button>
            <a href="index.php" class="dashboard-link"><i class="fa-solid fa-gauge"></i> لوحة التوصيات</a>
            <h1>لوحة تحكم توصيات مجلس الإدارة</h1>
            <p>إدارة وتعديل بيانات التوصيات</p>
        </header>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <div class="admin-grid">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">إضافة/تعديل توصية</div>
                    <div class="card-icon">📝</div>
                </div>
                
                <form id="recommendation-form" method="POST">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id" id="recommendation-id">
                    
                    <div class="form-group">
                        <label for="meeting-date">تاريخ الاجتماع</label>
                        <input type="date" name="meeting_date" id="meeting-date">
                    </div>
                    
                    <div class="form-group">
                        <label for="recommendation-no">رقم التوصية</label>
                        <input type="text" name="recommendation_no" id="recommendation-no">
                    </div>
                    
                    <div class="form-group">
                        <label for="recommendation">نص التوصية *</label>
                        <textarea name="recommendation" id="recommendation" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="department">الإدارة *</label>
                        <input type="text" name="department" id="department" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="responsible-person">المسؤول</label>
                        <input type="text" name="responsible_person" id="responsible-person">
                    </div>
                    
                    <div class="form-group">
                        <label for="contact-email">البريد الإلكتروني</label>
                        <input type="email" name="contact_email" id="contact-email">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">الحالة</label>
                        <select name="status" id="status">
                            <option value="Not Started">لم تبدأ</option>
                            <option value="In Progress">قيد التنفيذ</option>
                            <option value="Completed">مكتملة</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="priority">الأولوية</label>
                        <select name="priority" id="priority">
                            <option value="Low">منخفض</option>
                            <option value="Medium">متوسط</option>
                            <option value="High">عالي</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="completion-rate">معدل الإنجاز (%)</label>
                        <input type="number" name="completion_rate" id="completion-rate" min="0" max="100" value="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="start-date">تاريخ البدء</label>
                        <input type="date" name="start_date" id="start-date">
                    </div>
                    
                    <div class="form-group">
                        <label for="duration-days">المدة (أيام)</label>
                        <input type="number" name="duration_days" id="duration-days" min="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="goal">الهدف</label>
                        <textarea name="goal" id="goal"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">ملاحظات</label>
                        <textarea name="notes" id="notes"></textarea>
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary" id="submit-btn">حفظ</button>
                        <button type="button" class="btn btn-danger" onclick="resetForm()">إلغاء</button>
                    </div>
                </form>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <div class="card-title">قائمة التوصيات</div>
                    <div class="card-icon">📋</div>
                </div>
                
                <div class="search-filters">
                    <div class="search-row">
                        <div class="form-group">
                            <label for="search-text">بحث نصي</label>
                            <input type="text" id="search-text" placeholder="ابحث في التوصيات...">
                        </div>
                        
                        <div class="form-group">
                            <label for="search-department">الإدارة</label>
                            <select id="search-department">
                                <option value="">جميع الإدارات</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="search-row">
                        <div class="form-group">
                            <label for="search-status">الحالة</label>
                            <select id="search-status">
                                <option value="">جميع الحالات</option>
                                <option value="Not Started">لم تبدأ</option>
                                <option value="In Progress">قيد التنفيذ</option>
                                <option value="Completed">مكتملة</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="search-priority">الأولوية</label>
                            <select id="search-priority">
                                <option value="">جميع الأولويات</option>
                                <option value="Low">منخفض</option>
                                <option value="Medium">متوسط</option>
                                <option value="High">عالي</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="search-actions">
                        <button class="btn btn-primary" onclick="applyFilters()">تطبيق البحث</button>
                        <button class="btn clear-filters" onclick="clearFilters()">مسح الفلاتر</button>
                    </div>
                </div>
                
                <table id="recommendations-table">
                    <thead>
                        <tr>
                            <th>رقم</th>
                            <th>تاريخ الاجتماع</th>
                            <th>رقم التوصية</th>
                            <th>التوصية</th>
                            <th>الإدارة</th>
                            <th>المسؤول</th>
                            <th>الحالة</th>
                            <th>الأولوية</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recommendations as $rec): ?>
                        <tr>
                            <td><?= $rec['id'] ?></td>
                            <td><?= $rec['meeting_date'] ?? '' ?></td>
                            <td><?= $rec['recommendation_no'] ?? '' ?></td>
                            <td><?= mb_substr($rec['title'], 0, 50) ?><?= mb_strlen($rec['title']) > 50 ? '...' : '' ?></td>
                            <td><?= $rec['department'] ?></td>
                            <td><?= $rec['responsible_person'] ?? '' ?></td>
                            <td>
                                <span class="status-badge <?= getStatusClass($rec['status']) ?>">
                                    <?= getStatusText($rec['status']) ?>
                                </span>
                            </td>
                            <td class="priority-<?= strtolower($rec['priority']) ?>"><?= getPriorityText($rec['priority']) ?></td>
                            <td>
                                <button class="action-btn edit-btn" onclick="editRecommendation(<?= $rec['id'] ?>)">تعديل</button>
                                <button class="action-btn delete-btn" onclick="confirmDelete(<?= $rec['id'] ?>)">حذف</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="btn-group" style="margin-top: 20px; justify-content: flex-end;">
                    <button class="btn btn-danger" onclick="confirmDeleteAll()">حذف الكل</button>
                </div>
                
                <div class="form-group" style="margin-top: 20px;">
                    <label for="excel-upload">استيراد من ملف (CSV, Excel):</label>
                    <input type="file" id="excel-upload" accept=".xlsx,.xls,.csv">
                    <button class="btn btn-success" onclick="uploadExcel()" style="margin-top: 10px;">استيراد البيانات</button>
                    <small style="display: block; margin-top: 5px; color: #666;">يدعم ملفات CSV, XLS, XLSX - يجب أن يحتوي الملف على الأعمدة المطلوبة</small>
                </div>
            </div>
        </div>
    </div>
    
    <div id="confirm-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modal-title">تأكيد الحذف</h2>
                <span class="close-btn" onclick="closeModal()">&times;</span>
            </div>
            <p id="modal-message">هل أنت متأكد من أنك تريد حذف هذه التوصية؟</p>
            <div class="btn-group">
                <button class="btn btn-danger" id="confirm-delete-btn" onclick="confirmDeleteAction()">حذف</button>
                <button class="btn btn-primary" onclick="closeModal()">إلغاء</button>
            </div>
        </div>
    </div>
    
    <script>
        let recommendations = <?= json_encode($recommendations) ?>;
        let currentRecommendationId = null;
        let deleteAllMode = false;
        let departments = [];
        
        document.addEventListener('DOMContentLoaded', function() {
            populateDepartmentFilter(recommendations);
            
            document.getElementById('recommendation-form').addEventListener('submit', handleFormSubmit);
            document.getElementById('search-text').addEventListener('input', applyFilters);
            document.getElementById('search-department').addEventListener('change', applyFilters);
            document.getElementById('search-status').addEventListener('change', applyFilters);
            document.getElementById('search-priority').addEventListener('change', applyFilters);
        });
        
        function populateDepartmentFilter(data) {
            const departmentSelect = document.getElementById('search-department');
            
            // Extract unique departments
            const uniqueDepartments = [...new Set(data.map(rec => rec.department))];
            departments = uniqueDepartments;
            
            // Clear existing options except the first one
            while (departmentSelect.options.length > 1) {
                departmentSelect.remove(1);
            }
            
            // Add new options
            uniqueDepartments.sort().forEach(dept => {
                const option = document.createElement('option');
                option.value = dept;
                option.textContent = dept;
                departmentSelect.appendChild(option);
            });
        }
        
        function applyFilters() {
            const searchText = document.getElementById('search-text').value.toLowerCase();
            const department = document.getElementById('search-department').value;
            const status = document.getElementById('search-status').value;
            const priority = document.getElementById('search-priority').value;
            
            const filteredData = recommendations.filter(rec => {
                // Text search
                const textMatch = 
                    rec.title.toLowerCase().includes(searchText) || 
                    (rec.recommendation_no && rec.recommendation_no.toLowerCase().includes(searchText)) ||
                    (rec.responsible_person && rec.responsible_person.toLowerCase().includes(searchText));
                
                // Department filter
                const departmentMatch = !department || rec.department === department;
                
                // Status filter
                const statusMatch = !status || rec.status === status;
                
                // Priority filter
                const priorityMatch = !priority || rec.priority === priority;
                
                return textMatch && departmentMatch && statusMatch && priorityMatch;
            });
            
            renderRecommendationsTable(filteredData);
        }
        
        function renderRecommendationsTable(data) {
            const tableBody = document.querySelector('#recommendations-table tbody');
            tableBody.innerHTML = '';
            
            data.forEach(rec => {
                const row = document.createElement('tr');
                
                row.innerHTML = `
                    <td>${rec.id}</td>
                    <td>${rec.meeting_date || ''}</td>
                    <td>${rec.recommendation_no || ''}</td>
                    <td>${rec.title.substring(0, 50)}${rec.title.length > 50 ? '...' : ''}</td>
                    <td>${rec.department}</td>
                    <td>${rec.responsible_person || ''}</td>
                    <td><span class="status-badge ${getStatusClass(rec.status)}">${getStatusText(rec.status)}</span></td>
                    <td class="priority-${rec.priority.toLowerCase()}">${getPriorityText(rec.priority)}</td>
                    <td>
                        <button class="action-btn edit-btn" onclick="editRecommendation(${rec.id})">تعديل</button>
                        <button class="action-btn delete-btn" onclick="confirmDelete(${rec.id})">حذف</button>
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
        }
        
        function clearFilters() {
            document.getElementById('search-text').value = '';
            document.getElementById('search-department').value = '';
            document.getElementById('search-status').value = '';
            document.getElementById('search-priority').value = '';
            
            renderRecommendationsTable(recommendations);
        }
        
        function handleFormSubmit(e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            
            fetch('admin.php', {
                method: 'POST',
                body: formData,
                credentials: 'include'
            })
            .then(response => response.text())
            .then(html => {
                // Reload page to show updated data
                window.location.reload();
            })
            .catch(error => {
                console.error('Error saving recommendation:', error);
                alert('حدث خطأ أثناء حفظ التوصية');
            });
        }
        
        function editRecommendation(id) {
            const rec = recommendations.find(r => r.id === id);
            if (!rec) return;
            
            currentRecommendationId = id;
            
            document.getElementById('recommendation-id').value = rec.id;
            document.getElementById('meeting-date').value = rec.meeting_date || '';
            document.getElementById('recommendation-no').value = rec.recommendation_no || '';
            document.getElementById('recommendation').value = rec.title;
            document.getElementById('department').value = rec.department;
            document.getElementById('responsible-person').value = rec.responsible_person || '';
            document.getElementById('contact-email').value = rec.contact_email || '';
            document.getElementById('status').value = rec.status;
            document.getElementById('priority').value = rec.priority;
            document.getElementById('completion-rate').value = rec.completion_percentage;
            document.getElementById('start-date').value = rec.start_date || '';
            document.getElementById('duration-days').value = rec.duration_days || '';
            document.getElementById('goal').value = rec.target_goal || '';
            document.getElementById('notes').value = rec.notes || '';
            
            document.querySelector('input[name="action"]').value = 'edit';
            document.getElementById('submit-btn').textContent = 'تحديث';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        function resetForm() {
            currentRecommendationId = null;
            document.getElementById('recommendation-form').reset();
            document.querySelector('input[name="action"]').value = 'add';
            document.getElementById('submit-btn').textContent = 'حفظ';
        }
        
        function confirmDelete(id) {
            currentRecommendationId = id;
            deleteAllMode = false;
            
            document.getElementById('modal-title').textContent = 'تأكيد الحذف';
            document.getElementById('modal-message').textContent = 'هل أنت متأكد من أنك تريد حذف هذه التوصية؟';
            document.getElementById('confirm-delete-btn').textContent = 'حذف';
            
            document.getElementById('confirm-modal').style.display = 'block';
        }
        
        function confirmDeleteAll() {
            deleteAllMode = true;
            
            document.getElementById('modal-title').textContent = 'تأكيد الحذف';
            document.getElementById('modal-message').textContent = 'هل أنت متأكد من أنك تريد حذف جميع التوصيات؟ لا يمكن التراجع عن هذا الإجراء.';
            document.getElementById('confirm-delete-btn').textContent = 'حذف الكل';
            
            document.getElementById('confirm-modal').style.display = 'block';
        }
        
        function confirmDeleteAction() {
            if (deleteAllMode) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete_all">
                    <input type="hidden" name="confirm_delete_all" value="1">
                `;
                document.body.appendChild(form);
                form.submit();
            } else {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="${currentRecommendationId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        function closeModal() {
            document.getElementById('confirm-modal').style.display = 'none';
        }
        
        function uploadExcel() {
            const fileInput = document.getElementById('excel-upload');
            const file = fileInput.files[0];
            
            if (!file) {
                alert('الرجاء اختيار ملف Excel');
                return;
            }
            
            // Show loading message
            const btn = event.target;
            const originalText = btn.textContent;
            btn.textContent = 'جاري الاستيراد...';
            btn.disabled = true;
            
            const formData = new FormData();
            formData.append('file', file);
            
            fetch('api/import_excel.php', {
                method: 'POST',
                body: formData,
                credentials: 'include'
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert('خطأ: ' + data.error);
                } else {
                    alert('تم استيراد ' + data.imported + ' توصية بنجاح!');
                    window.location.reload();
                }
            })
            .catch(error => {
                console.error('Error importing Excel:', error);
                alert('حدث خطأ أثناء استيراد البيانات');
            })
            .finally(() => {
                btn.textContent = originalText;
                btn.disabled = false;
            });
        }
        
        function getStatusText(status) {
            switch(status) {
                case 'Completed': return 'مكتملة';
                case 'In Progress': return 'قيد التنفيذ';
                case 'Not Started': return 'لم تبدأ';
                default: return status;
            }
        }
        
        function getStatusClass(status) {
            switch(status) {
                case 'Completed': return 'completed';
                case 'In Progress': return 'in-progress';
                case 'Not Started': return 'not-started';
                default: return '';
            }
        }
        
        function getPriorityText(priority) {
            switch(priority) {
                case 'High': return 'عالي';
                case 'Medium': return 'متوسط';
                case 'Low': return 'منخفض';
                default: return priority;
            }
        }
        
        function logout() {
            window.location.href = 'logout.php';
        }
        
        // PHP functions for JavaScript
        function getStatusClass(status) {
            switch(status) {
                case 'Completed': return 'completed';
                case 'In Progress': return 'in-progress';
                case 'Not Started': return 'not-started';
                default: return '';
            }
        }
        
        function getStatusText(status) {
            switch(status) {
                case 'Completed': return 'مكتملة';
                case 'In Progress': return 'قيد التنفيذ';
                case 'Not Started': return 'لم تبدأ';
                default: return status;
            }
        }
        
        function getPriorityText(priority) {
            switch(priority) {
                case 'High': return 'عالي';
                case 'Medium': return 'متوسط';
                case 'Low': return 'منخفض';
                default: return priority;
            }
        }
    </script>
</body>
</html>

<?php
// Helper functions for the view
function getStatusText($status) {
    switch($status) {
        case 'Completed': return 'مكتملة';
        case 'In Progress': return 'قيد التنفيذ';
        case 'Not Started': return 'لم تبدأ';
        default: return $status;
    }
}

function getStatusClass($status) {
    switch($status) {
        case 'Completed': return 'completed';
        case 'In Progress': return 'in-progress';
        case 'Not Started': return 'not-started';
        default: return '';
    }
}

function getPriorityText($priority) {
    switch($priority) {
        case 'High': return 'عالي';
        case 'Medium': return 'متوسط';
        case 'Low': return 'منخفض';
        default: return $priority;
    }
}
?>