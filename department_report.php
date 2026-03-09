<?php
require_once 'config.php';

// Get department from query parameter
$department = sanitize($_GET['department'] ?? '');

if (empty($department)) {
    die('الإدارة مطلوبة');
}

// Get recommendations for the specific department
$db = Database::getInstance();
$recommendations = $db->fetchAll(
    "SELECT * FROM recommendations WHERE department = ? ORDER BY meeting_date DESC, id DESC", 
    [$department]
);

// Calculate statistics
$total = count($recommendations);
$completed = count(array_filter($recommendations, fn($r) => $r['status'] === 'Completed'));
$inProgress = count(array_filter($recommendations, fn($r) => $r['status'] === 'In Progress'));
$notStarted = count(array_filter($recommendations, fn($r) => $r['status'] === 'Not Started'));
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير إدارة <?= htmlspecialchars($department) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;900&family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
:root {
    --gold:          #C9A84C;
    --gold-light:    #E8C97A;
    --gold-dim:      rgba(201,168,76,0.15);
    --navy:          #0B1628;
    --navy-mid:      #112240;
    --navy-card:     #162B4D;
    --navy-border:   rgba(201,168,76,0.18);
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
    padding: 28px 16px;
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
    max-width: 1200px;
    margin: 0 auto;
    padding: 0;
    width: 100%;
    position: relative;
    z-index: 1;
}

/* REPORT HEADER */
.report-header {
    background: linear-gradient(145deg, var(--navy-card) 0%, var(--navy-mid) 100%);
    border: 1px solid var(--navy-border);
    border-radius: var(--radius-xl);
    padding: 40px 36px;
    text-align: center;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-card), 0 0 30px rgba(201,168,76,0.12);
}
.report-header::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--gold), var(--gold-light), var(--gold), transparent);
}
.report-header .corner-tl {
    position: absolute; top: 18px; left: 18px;
    width: 50px; height: 50px;
    border-top: 1px solid rgba(201,168,76,0.35);
    border-left: 1px solid rgba(201,168,76,0.35);
    border-radius: 4px 0 0 0;
}
.report-header .corner-br {
    position: absolute; bottom: 18px; right: 18px;
    width: 50px; height: 50px;
    border-bottom: 1px solid rgba(201,168,76,0.35);
    border-right: 1px solid rgba(201,168,76,0.35);
    border-radius: 0 0 4px 0;
}

h1 {
    font-family: var(--font-display);
    font-size: clamp(18px, 3.5vw, 28px);
    font-weight: 900;
    background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 50%, #A67C35 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 8px;
    border-bottom: none;
    padding-bottom: 0;
}

.report-date {
    font-size: 13px;
    color: var(--text-muted);
    font-weight: 300;
}

h2 {
    font-family: var(--font-display);
    font-size: clamp(14px, 2vw, 17px);
    font-weight: 700;
    color: var(--gold-light);
    border-bottom: 1px solid rgba(201,168,76,0.2);
    padding-bottom: 10px;
    margin-bottom: 18px;
    -webkit-text-fill-color: var(--gold-light);
    background: none;
}

/* SUMMARY CARDS */
.summary-cards {
    display: flex;
    justify-content: space-between;
    margin-bottom: 28px;
    gap: 14px;
    flex-wrap: wrap;
}

.summary-card {
    flex: 1;
    min-width: 130px;
    text-align: center;
    padding: 22px 16px;
    border-radius: var(--radius-lg);
    background: linear-gradient(145deg, var(--navy-card) 0%, rgba(22,43,77,0.9) 100%);
    border: 1px solid var(--navy-border);
    box-shadow: var(--shadow-card);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}
.summary-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(201,168,76,0.4), transparent);
}
.summary-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.45), 0 0 20px rgba(201,168,76,0.08);
    border-color: rgba(201,168,76,0.32);
}

.summary-card.total   { border-color: rgba(201,168,76,0.4); }
.summary-card.completed  { border-color: rgba(46,204,130,0.3); }
.summary-card.in-progress { border-color: rgba(245,166,35,0.3); }
.summary-card.not-started { border-color: rgba(255,92,92,0.3); }

.summary-number {
    font-family: var(--font-display);
    font-size: clamp(32px, 5vw, 46px);
    font-weight: 900;
    line-height: 1;
    margin-bottom: 8px;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}
.summary-card.total   .summary-number { background: linear-gradient(135deg, #fff 30%, var(--gold-light) 100%); }
.summary-card.completed  .summary-number { background: linear-gradient(135deg, #fff 30%, var(--success) 100%); }
.summary-card.in-progress .summary-number { background: linear-gradient(135deg, #fff 30%, var(--warning) 100%); }
.summary-card.not-started .summary-number { background: linear-gradient(135deg, #fff 30%, var(--danger) 100%); }

.summary-label {
    font-size: 12px;
    color: var(--text-muted);
    font-weight: 500;
    padding: 4px 12px;
    border-radius: 20px;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.07);
    display: inline-block;
}

/* SECTION WRAPPER */
.section-wrapper {
    background: linear-gradient(145deg, var(--navy-card) 0%, rgba(22,43,77,0.9) 100%);
    border: 1px solid var(--navy-border);
    border-radius: var(--radius-lg);
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: var(--shadow-card);
    position: relative;
    overflow: hidden;
}
.section-wrapper::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(201,168,76,0.4), transparent);
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 6px;
    font-size: clamp(12px, 1.5vw, 13.5px);
    font-family: var(--font-body);
}
th, td {
    padding: 12px 12px;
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
tbody tr:hover { background-color: rgba(201,168,76,0.05); transition: background-color 0.3s ease; }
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
.action-buttons {
    margin-top: 28px;
    text-align: center;
    padding: 20px;
    background: rgba(11,22,40,0.4);
    border-radius: var(--radius-md);
    border: 1px solid rgba(255,255,255,0.04);
}

.btn {
    padding: 12px 28px;
    border: none;
    border-radius: var(--radius-md);
    cursor: pointer;
    font-size: 14px;
    font-weight: 700;
    font-family: var(--font-display);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin: 0 8px;
    transition: var(--transition);
    letter-spacing: 0.3px;
}

.btn-print {
    background: linear-gradient(135deg, var(--gold) 0%, #A67C35 100%);
    color: var(--navy);
    box-shadow: 0 4px 16px rgba(201,168,76,0.3);
}
.btn-print:hover {
    background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(201,168,76,0.45);
}

.btn-close {
    background: rgba(255,92,92,0.12);
    color: var(--danger);
    border: 1px solid rgba(255,92,92,0.3);
}
.btn-close:hover {
    background: rgba(255,92,92,0.22);
    border-color: rgba(255,92,92,0.55);
    transform: translateY(-2px);
}

.no-data {
    text-align: center;
    padding: 48px;
    color: var(--text-muted);
    font-size: 16px;
    font-family: var(--font-display);
}

@media print {
    body { background: white; padding: 0; color: #000; }
    body::before { display: none; }
    .container { padding: 10px; }
    .action-buttons { display: none; }
    .report-header {
        background: #2c3e50 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    h1 { color: #C9A84C !important; -webkit-text-fill-color: #C9A84C !important; }
    th { background: #2c3e50 !important; color: white !important; -webkit-print-color-adjust: exact; }
    .summary-card { break-inside: avoid; }
    tr { page-break-inside: avoid; }
}

@media (max-width: 768px) {
    body { padding: 16px 12px; }
    .summary-cards { flex-direction: column; }
    table { display: block; overflow-x: auto; white-space: nowrap; }
    th, td { white-space: nowrap; }
    .btn { margin: 6px 4px; }
    .report-header { padding: 28px 18px; }
}

@media (max-width: 480px) {
    .action-buttons { padding: 14px; }
    .btn { width: 100%; justify-content: center; margin: 5px 0; }
}
    </style>
</head>
<body>
    <div class="container">
        <div class="report-header">
            <div class="corner-tl"></div>
            <div class="corner-br"></div>
            <h1>تقرير توصيات إدارة <?= htmlspecialchars($department) ?></h1>
            <div class="report-date">تاريخ التقرير: <?= date('Y/m/d') ?></div>
        </div>
        
        <?php if ($recommendations): ?>
            <div class="section-wrapper" style="margin-bottom: 28px;">
                <h2>ملخص التوصيات</h2>
                <div class="summary-cards">
                    <div class="summary-card total">
                        <div class="summary-number"><?= $total ?></div>
                        <div class="summary-label">إجمالي التوصيات</div>
                    </div>
                    <div class="summary-card completed">
                        <div class="summary-number"><?= $completed ?></div>
                        <div class="summary-label">مكتملة</div>
                    </div>
                    <div class="summary-card in-progress">
                        <div class="summary-number"><?= $inProgress ?></div>
                        <div class="summary-label">قيد التنفيذ</div>
                    </div>
                    <div class="summary-card not-started">
                        <div class="summary-number"><?= $notStarted ?></div>
                        <div class="summary-label">لم تبدأ</div>
                    </div>
                </div>
            </div>
            
            <div class="section-wrapper">
                <h2>كافة التوصيات</h2>
            <table>
                <thead>
                    <tr>
                        <th>رقم</th>
                        <th>تاريخ الاجتماع</th>
                        <th>رقم التوصية</th>
                        <th>التوصية</th>
                        <th>المسؤول</th>
                        <th>الحالة</th>
                        <th>الأولوية</th>
                        <th>معدل الإنجاز</th>
                        <th>تاريخ البدء</th>
                        <th>المدة (أيام)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recommendations as $rec): ?>
                    <tr>
                        <td><?= $rec['id'] ?></td>
                        <td><?= $rec['meeting_date'] ?? '-' ?></td>
                        <td><?= $rec['recommendation_no'] ?? '-' ?></td>
                        <td><?= htmlspecialchars($rec['title']) ?></td>
                        <td><?= $rec['responsible_person'] ?? '-' ?></td>
                        <td>
                            <span class="status-badge 
                                <?php if ($rec['status'] === 'Completed'): ?>completed
                                <?php elseif ($rec['status'] === 'In Progress'): ?>in-progress
                                <?php else: ?>not-started<?php endif; ?>">
                                <?php if ($rec['status'] === 'Completed'): ?>مكتملة
                                <?php elseif ($rec['status'] === 'In Progress'): ?>قيد التنفيذ
                                <?php else: ?>لم تبدأ<?php endif; ?>
                            </span>
                        </td>
                        <td>
                            <span class="priority-<?php echo strtolower($rec['priority']); ?>">
                                <?php if ($rec['priority'] === 'High'): ?>عالي
                                <?php elseif ($rec['priority'] === 'Medium'): ?>متوسط
                                <?php else: ?>منخفض<?php endif; ?>
                            </span>
                        </td>
                        <td><?= $rec['completion_percentage'] ?>%</td>
                        <td><?= $rec['start_date'] ?? '-' ?></td>
                        <td><?= $rec['duration_days'] ?? '-' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php else: ?>
            <div class="no-data">
                لا توجد توصيات مسجلة لإدارة <?= htmlspecialchars($department) ?>
            </div>
        <?php endif; ?>
        
        <div class="action-buttons">
            <button class="btn btn-print" onclick="window.print()">
                🖨️ طباعة التقرير
            </button>
            <button class="btn btn-close" onclick="window.close()">
                ✖️ إغلاق
            </button>
        </div>
    </div>
</body>
</html>