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

@media screen {
    body {
        font-family: var(--font-body);
        background-color: var(--navy);
        color: var(--text-primary);
        line-height: 1.75;
        direction: rtl;
        min-height: 100vh;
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
        max-width: 860px;
        margin: 0 auto;
        padding: 0;
        position: relative;
        z-index: 1;
    }

    h1 {
        font-family: var(--font-display);
        font-size: clamp(16px, 3vw, 24px);
        font-weight: 900;
        background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 50%, #A67C35 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-align: center;
        margin-bottom: 8px;
        border-bottom: none;
    }

    .report-info {
        text-align: center;
        margin-bottom: 24px;
        color: var(--text-muted);
        font-size: 13px;
    }

    .report-header-block {
        background: linear-gradient(145deg, var(--navy-card) 0%, var(--navy-mid) 100%);
        border: 1px solid var(--navy-border);
        border-radius: var(--radius-xl);
        padding: 34px 30px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-card), 0 0 30px rgba(201,168,76,0.1);
    }
    .report-header-block::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--gold), var(--gold-light), var(--gold), transparent);
    }
    .report-header-block .corner-tl {
        position: absolute; top: 16px; left: 16px;
        width: 44px; height: 44px;
        border-top: 1px solid rgba(201,168,76,0.35);
        border-left: 1px solid rgba(201,168,76,0.35);
        border-radius: 4px 0 0 0;
    }
    .report-header-block .corner-br {
        position: absolute; bottom: 16px; right: 16px;
        width: 44px; height: 44px;
        border-bottom: 1px solid rgba(201,168,76,0.35);
        border-right: 1px solid rgba(201,168,76,0.35);
        border-radius: 0 0 4px 0;
    }

    .table-wrapper {
        background: linear-gradient(145deg, var(--navy-card) 0%, rgba(22,43,77,0.9) 100%);
        border: 1px solid var(--navy-border);
        border-radius: var(--radius-lg);
        padding: 24px;
        box-shadow: var(--shadow-card);
        position: relative;
        overflow: hidden;
        overflow-x: auto;
    }
    .table-wrapper::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(201,168,76,0.4), transparent);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 6px;
        font-size: clamp(12px, 1.5vw, 13.5px);
        font-family: var(--font-body);
    }
    th, td {
        padding: 12px 10px;
        text-align: right;
        border-bottom: 1px solid rgba(255,255,255,0.04);
        vertical-align: middle;
    }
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

    .print-btn {
        background: linear-gradient(135deg, var(--gold) 0%, #A67C35 100%);
        color: var(--navy);
        border: none;
        padding: 12px 28px;
        border-radius: var(--radius-md);
        cursor: pointer;
        font-size: 14px;
        font-weight: 700;
        font-family: var(--font-display);
        margin: 22px auto;
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: center;
        transition: var(--transition);
        box-shadow: 0 4px 16px rgba(201,168,76,0.3);
    }
    .print-btn:hover {
        background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(201,168,76,0.45);
    }

    .no-data {
        text-align: center;
        padding: 48px;
        color: var(--text-muted);
        font-size: 16px;
        font-family: var(--font-display);
    }

    @media (max-width: 768px) {
        body { padding: 16px 12px; }
        .report-header-block { padding: 24px 16px; }
        table { white-space: nowrap; }
    }
    @media (max-width: 480px) {
        .print-btn { width: 100%; }
    }
}

/* STATUS CLASSES (screen and print) */
.status-completed  { color: #2ECC82; font-weight: 600; }
.status-in-progress { color: #F5A623; font-weight: 600; }
.status-not-started { color: #FF5C5C; font-weight: 600; }

@media print {
    body {
        font-family: 'Tajawal', sans-serif;
        direction: rtl;
        padding: 20px;
        margin: 0;
        background: white;
        color: #000;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        padding: 8px;
        border: 1px solid #ddd;
        text-align: right;
    }
    th {
        background-color: #2c3e50;
        color: white;
        font-weight: 600;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .no-print { display: none; }
    .report-header-block, .table-wrapper { box-shadow: none; }
}
    </style>
</head>
<body>
    <div class="container">
        <div class="report-header-block">
            <div class="corner-tl"></div>
            <div class="corner-br"></div>
            <h1>تقرير توصيات إدارة <?= htmlspecialchars($department) ?></h1>
            <div class="report-info">تاريخ التقرير: <?= date('Y-m-d') ?></div>
        </div>
        
        <?php if ($recommendations): ?>
            <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>رقم</th>
                        <th>التوصية</th>
                        <th>الحالة</th>
                        <th>معدل الإنجاز</th>
                        <th>تاريخ البدء</th>
                        <th>المدة (أيام)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recommendations as $rec): ?>
                    <tr>
                        <td><?= $rec['id'] ?></td>
                        <td><?= htmlspecialchars($rec['title']) ?></td>
                        <td>
                            <span class="<?php 
                                if ($rec['status'] === 'Completed') echo 'status-completed';
                                elseif ($rec['status'] === 'In Progress') echo 'status-in-progress';
                                else echo 'status-not-started';
                            ?>">
                                <?php 
                                if ($rec['status'] === 'Completed') echo 'مكتملة';
                                elseif ($rec['status'] === 'In Progress') echo 'قيد التنفيذ';
                                else echo 'لم تبدأ';
                                ?>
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
            
            <div class="no-print">
                <button class="print-btn" onclick="window.print()"><i class="fa-solid fa-print"></i> طباعة التقرير</button>
            </div>
        <?php else: ?>
            <div class="no-data">
                لا توجد توصيات مسجلة لإدارة <?= htmlspecialchars($department) ?>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        // Auto print when loaded with print parameter
        if (window.location.search.includes('print=1')) {
            window.onload = function() {
                setTimeout(() => {
                    window.print();
                }, 500);
            };
        }
    </script>
</body>
</html>