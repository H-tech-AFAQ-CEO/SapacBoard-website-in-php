<?php
require_once 'config.php';

// Get recommendations from database
$db = Database::getInstance();
$recommendations = $db->fetchAll("SELECT * FROM recommendations ORDER BY meeting_date DESC, id DESC");

// Convert to JSON for JavaScript
$recommendationsJson = json_encode($recommendations);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة توصيات مجلس الإدارة</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;900&family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
/* =============================================
   DESIGN TOKENS & VARIABLES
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
    --shadow-gold:   0 0 30px rgba(201,168,76,0.15);
    --transition:    all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    --font-display:  'Cairo', 'Tajawal', sans-serif;
    --font-body:     'Tajawal', 'Cairo', sans-serif;
}

/* =============================================
   RESET & BASE
   ============================================= */
*, *::before, *::after {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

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

/* Subtle noise texture overlay */
body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
    pointer-events: none;
    z-index: 0;
    opacity: 0.4;
}

/* =============================================
   SCROLLBAR
   ============================================= */
::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: var(--navy); }
::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 3px; }

/* =============================================
   CONTAINER
   ============================================= */
.container {
    max-width: 1440px;
    margin: 0 auto;
    padding: 28px 20px;
    width: 100%;
    position: relative;
    z-index: 1;
}

/* =============================================
   HEADER
   ============================================= */
header {
    background: linear-gradient(145deg, var(--navy-card) 0%, var(--navy-mid) 100%);
    border: 1px solid var(--navy-border);
    border-radius: var(--radius-xl);
    padding: 44px 40px;
    text-align: center;
    margin-bottom: 36px;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-card), var(--shadow-gold);
}

header::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--gold), var(--gold-light), var(--gold), transparent);
}

header::after {
    content: '';
    position: absolute;
    bottom: -60px; left: 50%;
    transform: translateX(-50%);
    width: 400px; height: 120px;
    background: radial-gradient(ellipse, rgba(201,168,76,0.08) 0%, transparent 70%);
    pointer-events: none;
}

/* Decorative corner accent */
header .corner-accent {
    position: absolute;
    top: 20px; left: 20px;
    width: 60px; height: 60px;
    border-top: 1px solid rgba(201,168,76,0.4);
    border-left: 1px solid rgba(201,168,76,0.4);
    border-radius: 4px 0 0 0;
}
header .corner-accent-br {
    position: absolute;
    bottom: 20px; right: 20px;
    width: 60px; height: 60px;
    border-bottom: 1px solid rgba(201,168,76,0.4);
    border-right: 1px solid rgba(201,168,76,0.4);
    border-radius: 0 0 4px 0;
}

.header-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 70px; height: 70px;
    background: var(--gold-dim);
    border: 1px solid rgba(201,168,76,0.3);
    border-radius: 50%;
    margin-bottom: 20px;
    font-size: 28px;
    color: var(--gold);
    box-shadow: 0 0 20px rgba(201,168,76,0.2);
}

h1 {
    font-family: var(--font-display);
    font-size: clamp(22px, 4vw, 34px);
    font-weight: 900;
    letter-spacing: -0.5px;
    background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 50%, #A67C35 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 10px;
    line-height: 1.3;
}

header p {
    font-size: clamp(13px, 2vw, 15px);
    color: var(--text-secondary);
    font-weight: 300;
    letter-spacing: 0.3px;
}

/* =============================================
   ADMIN LINK
   ============================================= */
.admin-link {
    position: absolute;
    left: 28px;
    top: 50%;
    transform: translateY(-50%);
    background: linear-gradient(135deg, rgba(201,168,76,0.15), rgba(201,168,76,0.08));
    color: var(--gold-light);
    padding: 11px 20px;
    border-radius: var(--radius-md);
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    font-family: var(--font-display);
    transition: var(--transition);
    border: 1px solid rgba(201,168,76,0.25);
    display: flex;
    align-items: center;
    gap: 8px;
    backdrop-filter: blur(8px);
    z-index: 2;
}

.admin-link:hover {
    background: linear-gradient(135deg, rgba(201,168,76,0.28), rgba(201,168,76,0.15));
    border-color: rgba(201,168,76,0.5);
    transform: translateY(-50%) translateX(-3px);
    box-shadow: 0 4px 16px rgba(201,168,76,0.2);
    color: var(--gold);
}

.admin-link::before { content: none; }
.admin-link i { font-size: 13px; }

/* =============================================
   LOGO PLACEHOLDER
   ============================================= */
.logo-placeholder {
    height: 60px;
    margin-bottom: 16px;
}

/* =============================================
   DASHBOARD GRID
   ============================================= */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 24px;
    width: 100%;
}

/* =============================================
   CARDS - BASE
   ============================================= */
.card {
    background: linear-gradient(145deg, var(--navy-card) 0%, rgba(22,43,77,0.9) 100%);
    border-radius: var(--radius-lg);
    border: 1px solid var(--navy-border);
    padding: 24px;
    transition: var(--transition);
    width: 100%;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-card);
    animation: cardEntrance 0.6s ease-out forwards;
}

.card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(201,168,76,0.4), transparent);
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-hover), 0 0 20px rgba(201,168,76,0.08);
    border-color: rgba(201,168,76,0.32);
}

/* =============================================
   CARD HEADER
   ============================================= */
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

.card-title {
    font-family: var(--font-display);
    font-size: clamp(14px, 2vw, 17px);
    font-weight: 700;
    color: var(--text-primary);
    letter-spacing: -0.2px;
}

.card-icon {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: var(--radius-sm);
    background: var(--gold-dim);
    border: 1px solid rgba(201,168,76,0.2);
    font-size: 18px;
    color: var(--gold);
    flex-shrink: 0;
    transition: var(--transition);
}

.card:hover .card-icon {
    background: rgba(201,168,76,0.2);
    border-color: rgba(201,168,76,0.4);
    box-shadow: 0 0 12px rgba(201,168,76,0.2);
}

/* =============================================
   STAT CARDS
   ============================================= */
.stat-card {
    text-align: center;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
}

.stat-card .card-header {
    width: 100%;
    justify-content: center;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    border-bottom: none;
    padding-bottom: 0;
    margin-bottom: 12px;
}

.stat-card .card-icon {
    width: 54px;
    height: 54px;
    border-radius: 50%;
    font-size: 20px;
    background: var(--gold-dim);
}

.stat-card .card-title {
    font-size: 14px;
    color: var(--text-secondary);
    font-weight: 500;
    letter-spacing: 0.3px;
    text-transform: uppercase;
    font-size: 11px;
}

.stat-value {
    font-family: var(--font-display);
    font-size: clamp(40px, 5vw, 56px);
    font-weight: 900;
    color: var(--text-primary);
    line-height: 1;
    margin: 8px 0;
    background: linear-gradient(135deg, #fff 30%, var(--gold-light) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Stat-specific accent colors */
.stat-card:nth-child(1) .card-icon { background: rgba(201,168,76,0.15); border-color: rgba(201,168,76,0.3); color: var(--gold); }
.stat-card:nth-child(2) .card-icon { background: var(--success-bg); border-color: rgba(46,204,130,0.3); color: var(--success); }
.stat-card:nth-child(3) .card-icon { background: var(--warning-bg); border-color: rgba(245,166,35,0.3); color: var(--warning); }
.stat-card:nth-child(4) .card-icon { background: var(--danger-bg); border-color: rgba(255,92,92,0.3); color: var(--danger); }

.stat-card:nth-child(2) .stat-value { background: linear-gradient(135deg, #fff 30%, var(--success) 100%); -webkit-background-clip: text; background-clip: text; }
.stat-card:nth-child(3) .stat-value { background: linear-gradient(135deg, #fff 30%, var(--warning) 100%); -webkit-background-clip: text; background-clip: text; }
.stat-card:nth-child(4) .stat-value { background: linear-gradient(135deg, #fff 30%, var(--danger) 100%); -webkit-background-clip: text; background-clip: text; }

.stat-label {
    font-size: 12px;
    color: var(--text-muted);
    padding: 5px 14px;
    border-radius: 20px;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.07);
    display: inline-block;
    margin-top: 6px;
    font-weight: 400;
}

/* =============================================
   CHART CARDS
   ============================================= */
.chart-card {
    grid-column: 1 / -1;
    height: 380px;
}

/* =============================================
   TABLE CARD
   ============================================= */
.table-card {
    grid-column: 1 / -1;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* =============================================
   FILTERS
   ============================================= */
.filters {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 14px;
    margin-bottom: 24px;
    background: rgba(11,22,40,0.6);
    padding: 20px;
    border-radius: var(--radius-md);
    border: 1px solid rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
}

.filter-group { width: 100%; }

label {
    display: block;
    margin-bottom: 7px;
    font-weight: 600;
    font-size: 12px;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.6px;
    font-family: var(--font-display);
}

select, input[type="text"] {
    width: 100%;
    padding: 11px 16px;
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: var(--radius-sm);
    font-size: 14px;
    transition: var(--transition);
    background-color: rgba(11,22,40,0.7);
    color: var(--text-primary);
    font-family: var(--font-body);
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236B829E' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: left 12px center;
    background-size: 15px;
}

select:focus, input[type="text"]:focus {
    outline: none;
    border-color: rgba(201,168,76,0.5);
    box-shadow: 0 0 0 3px rgba(201,168,76,0.08);
    background-color: rgba(17,34,64,0.9);
}

input[type="text"]::placeholder { color: var(--text-muted); }

/* =============================================
   TABLE
   ============================================= */
#recommendations-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 4px;
    font-size: 13.5px;
    font-family: var(--font-body);
}

#recommendations-table th,
#recommendations-table td {
    padding: 13px 14px;
    text-align: right;
    border-bottom: 1px solid rgba(255,255,255,0.04);
    word-break: break-word;
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
    vertical-align: middle;
}

#recommendations-table thead {
    position: sticky;
    top: 0;
    z-index: 5;
}

#recommendations-table th {
    background: linear-gradient(135deg, #0D1E38, #0B1628);
    color: var(--gold);
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 11px;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    white-space: nowrap;
    border-bottom: 1px solid rgba(201,168,76,0.2);
}

#recommendations-table th:first-child { border-radius: 0 var(--radius-sm) 0 0; }
#recommendations-table th:last-child  { border-radius: var(--radius-sm) 0 0 0; }

#recommendations-table tbody tr:nth-child(even) {
    background-color: rgba(255,255,255,0.02);
}

#recommendations-table tbody tr:hover {
    background-color: rgba(201,168,76,0.05);
}

#recommendations-table td {
    color: var(--text-secondary);
    font-size: 13px;
}

#recommendations-table td:first-child {
    color: var(--text-muted);
    font-size: 12px;
}

/* =============================================
   STATUS BADGES
   ============================================= */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    font-family: var(--font-display);
    letter-spacing: 0.2px;
    white-space: nowrap;
}

.status-badge::before {
    content: '';
    display: inline-block;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
    flex-shrink: 0;
}

.completed {
    background: var(--success-bg);
    color: var(--success);
    border: 1px solid rgba(46,204,130,0.25);
}

.in-progress {
    background: var(--warning-bg);
    color: var(--warning);
    border: 1px solid rgba(245,166,35,0.25);
}

.not-started {
    background: var(--danger-bg);
    color: var(--danger);
    border: 1px solid rgba(255,92,92,0.25);
}

/* =============================================
   PRIORITY
   ============================================= */
.priority-high   { color: var(--danger);  font-weight: 700; }
.priority-medium { color: var(--warning); font-weight: 700; }
.priority-low    { color: var(--success); font-weight: 700; }

/* =============================================
   PROGRESS BAR
   ============================================= */
.progress-container {
    height: 5px;
    background: rgba(255,255,255,0.06);
    border-radius: 3px;
    margin-top: 6px;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    border-radius: 3px;
    background: linear-gradient(90deg, var(--gold), var(--gold-light));
    transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.progress-bar::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%);
    animation: shimmer 2.5s infinite;
}

@keyframes shimmer {
    0%   { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

/* =============================================
   PAGINATION
   ============================================= */
.pagination {
    display: flex;
    justify-content: center;
    margin-top: 28px;
    gap: 6px;
    flex-wrap: wrap;
    align-items: center;
}

.pagination button {
    padding: 9px 14px;
    border: 1px solid rgba(255,255,255,0.08);
    background: rgba(255,255,255,0.03);
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: var(--transition);
    font-size: 13px;
    font-family: var(--font-body);
    color: var(--text-secondary);
    min-width: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.pagination button:hover:not(:disabled) {
    background: rgba(201,168,76,0.1);
    border-color: rgba(201,168,76,0.3);
    color: var(--gold-light);
    transform: translateY(-2px);
}

.pagination button.active {
    background: linear-gradient(135deg, rgba(201,168,76,0.3), rgba(201,168,76,0.15));
    color: var(--gold-light);
    border-color: rgba(201,168,76,0.5);
    box-shadow: 0 0 12px rgba(201,168,76,0.15);
    font-weight: 700;
}

.pagination button:disabled {
    opacity: 0.3;
    cursor: not-allowed;
}

.pagination span {
    color: var(--text-muted);
    padding: 0 4px;
    font-size: 16px;
    line-height: 1;
}

/* =============================================
   PRINT BUTTON
   ============================================= */
.print-btn {
    background: linear-gradient(135deg, var(--gold) 0%, #A67C35 100%);
    color: var(--navy);
    border: none;
    padding: 14px 32px;
    border-radius: var(--radius-md);
    cursor: pointer;
    font-size: 15px;
    font-weight: 700;
    font-family: var(--font-display);
    transition: var(--transition);
    margin: 28px auto 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    box-shadow: 0 4px 16px rgba(201,168,76,0.3);
    letter-spacing: 0.3px;
}

.print-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 28px rgba(201,168,76,0.45);
    background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 100%);
}

.print-btn::before { content: none; }
.print-btn i { font-size: 16px; }

/* =============================================
   LOADING OVERLAY
   ============================================= */
.loading-overlay {
    position: fixed;
    inset: 0;
    background: rgba(11,22,40,0.92);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    backdrop-filter: blur(4px);
}

.loading-spinner {
    width: 48px;
    height: 48px;
    border: 3px solid rgba(201,168,76,0.15);
    border-top: 3px solid var(--gold);
    border-radius: 50%;
    animation: spin 0.9s linear infinite;
}

@keyframes spin {
    0%   { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* =============================================
   REPORT LINK
   ============================================= */
.report-link {
    margin-right: 8px;
    color: var(--gold);
    text-decoration: none;
    font-size: 11px;
    font-weight: 600;
    border-bottom: 1px dashed rgba(201,168,76,0.4);
    transition: var(--transition);
}

.report-link:hover {
    color: var(--gold-light);
    border-bottom-color: var(--gold-light);
}

/* =============================================
   ANIMATIONS
   ============================================= */
@keyframes cardEntrance {
    from { opacity: 0; transform: translateY(18px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}

/* =============================================
   PRINT STYLES
   ============================================= */
#print-section { display: none; }

@media print {
    body * { visibility: hidden; }
    #print-section, #print-section * { visibility: visible; }
    #print-section {
        position: absolute;
        left: 0; top: 0;
        width: 100%;
        padding: 20px;
        display: block !important;
        background: white;
        color: black;
    }
    .no-print { display: none; }
    table { min-width: 100%; }
}

/* =============================================
   RESPONSIVE
   ============================================= */
@media (max-width: 1200px) {
    .dashboard-grid { grid-template-columns: repeat(2, 1fr); }
    .stat-card { grid-column: span 1; }
    .chart-card, .table-card { grid-column: 1 / -1; }
    #recommendations-table th,
    #recommendations-table td { padding: 10px 8px; max-width: 150px; }
}

@media (max-width: 768px) {
    header { padding: 28px 20px 80px; }
    .admin-link {
        position: static;
        transform: none;
        margin: 14px auto 0;
        width: fit-content;
        display: inline-flex;
    }
    .dashboard-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
    .filters { grid-template-columns: 1fr; }
    .card { padding: 18px; }
    #recommendations-table {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    }
    #recommendations-table th,
    #recommendations-table td { white-space: nowrap; max-width: none; }
    .print-btn { width: 100%; }
    .chart-card { height: 300px; }
}

@media (max-width: 576px) {
    .container { padding: 14px 12px; }
    .dashboard-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
    .stat-value { font-size: 32px; }
    .pagination button { padding: 8px 11px; min-width: 34px; }
    select, input[type="text"] { padding: 10px 14px; }
    #recommendations-table { font-size: 12px; }
    #recommendations-table th,
    #recommendations-table td { padding: 8px 6px; }
    h1 { font-size: 20px; }
}

@media (max-width: 400px) {
    .dashboard-grid { grid-template-columns: 1fr; }
    .stat-card { padding: 16px; }
    .pagination { gap: 4px; }
}
    </style>
</head>

<body>
    <div class="loading-overlay" id="loadingOverlay" style="display: none;">
        <div class="loading-spinner"></div>
    </div>

    <div class="container">
        <header>
            <div class="corner-accent"></div>
            <div class="corner-accent-br"></div>
            <a href="admin.php" class="admin-link no-print">
                <i class="fa-solid fa-arrow-right"></i>
                لوحة التحكم
            </a>
            <div class="logo-placeholder"></div>
            <div class="header-icon">
                <i class="fa-solid fa-landmark"></i>
            </div>
            <h1 id="page-title">لوحة متابعة توصيات مجلس الإدارة</h1>
            <p>نظام متكامل لمتابعة تنفيذ توصيات اجتماعات مجلس الإدارة</p>
        </header>

        <div class="dashboard-grid">
            <div class="card stat-card" style="animation-delay: 0.1s;">
                <div class="card-header">
                    <div class="card-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                    <div class="card-title">إجمالي التوصيات</div>
                </div>
                <div class="stat-value" id="total-recommendations"><?= count($recommendations) ?></div>
                <div class="stat-label">جميع التوصيات المسجلة</div>
            </div>

            <div class="card stat-card" style="animation-delay: 0.2s;">
                <div class="card-header">
                    <div class="card-icon"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="card-title">مكتملة</div>
                </div>
                <div class="stat-value" id="completed-recommendations">
                    <?= count(array_filter($recommendations, fn($r) => $r['status'] === 'Completed')) ?>
                </div>
                <div class="stat-label">توصيات منفذة بالكامل</div>
            </div>

            <div class="card stat-card" style="animation-delay: 0.3s;">
                <div class="card-header">
                    <div class="card-icon"><i class="fa-solid fa-rotate"></i></div>
                    <div class="card-title">قيد التنفيذ</div>
                </div>
                <div class="stat-value" id="inprogress-recommendations">
                    <?= count(array_filter($recommendations, fn($r) => $r['status'] === 'In Progress')) ?>
                </div>
                <div class="stat-label">توصيات قيد التنفيذ</div>
            </div>

            <div class="card stat-card" style="animation-delay: 0.4s;">
                <div class="card-header">
                    <div class="card-icon"><i class="fa-solid fa-hourglass-start"></i></div>
                    <div class="card-title">لم تبدأ</div>
                </div>
                <div class="stat-value" id="notstarted-recommendations">
                    <?= count(array_filter($recommendations, fn($r) => $r['status'] === 'Not Started')) ?>
                </div>
                <div class="stat-label">توصيات لم يبدأ تنفيذها</div>
            </div>

            <div class="card chart-card" style="animation-delay: 0.5s;">
                <div class="card-header">
                    <div class="card-title">التوصيات حسب الإدارات</div>
                    <div class="card-icon"><i class="fa-solid fa-chart-bar"></i></div>
                </div>
                <div id="department-chart" style="height: 280px;"></div>
            </div>

            <div class="card chart-card" style="animation-delay: 0.6s;">
                <div class="card-header">
                    <div class="card-title">حالة التوصيات</div>
                    <div class="card-icon"><i class="fa-solid fa-chart-pie"></i></div>
                </div>
                <div id="status-chart" style="height: 280px;"></div>
            </div>

            <div class="card chart-card" style="animation-delay: 0.7s;">
                <div class="card-header">
                    <div class="card-title">أولوية التوصيات</div>
                    <div class="card-icon"><i class="fa-solid fa-arrow-up-wide-short"></i></div>
                </div>
                <div id="priority-chart" style="height: 280px;"></div>
            </div>

            <div class="card chart-card" style="animation-delay: 0.8s;">
                <div class="card-header">
                    <div class="card-title">معدل الإنجاز</div>
                    <div class="card-icon"><i class="fa-solid fa-chart-line"></i></div>
                </div>
                <div id="timeline-chart" style="height: 280px;"></div>
            </div>

            <div class="card table-card" style="animation-delay: 0.9s;">
                <div class="card-header">
                    <div class="card-title">قائمة التوصيات</div>
                    <div class="card-icon"><i class="fa-solid fa-table-list"></i></div>
                </div>

                <div class="filters no-print">
                    <div class="filter-group">
                        <label for="department-filter"><i class="fa-solid fa-building" style="margin-left:5px;opacity:0.7;"></i>الإدارة</label>
                        <select id="department-filter">
                            <option value="">جميع الإدارات</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="status-filter"><i class="fa-solid fa-circle-half-stroke" style="margin-left:5px;opacity:0.7;"></i>الحالة</label>
                        <select id="status-filter">
                            <option value="">جميع الحالات</option>
                            <option value="Completed">مكتملة</option>
                            <option value="In Progress">قيد التنفيذ</option>
                            <option value="Not Started">لم تبدأ</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="priority-filter"><i class="fa-solid fa-signal" style="margin-left:5px;opacity:0.7;"></i>الأولوية</label>
                        <select id="priority-filter">
                            <option value="">جميع الأولويات</option>
                            <option value="High">عالي</option>
                            <option value="Medium">متوسط</option>
                            <option value="Low">منخفض</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="search"><i class="fa-solid fa-magnifying-glass" style="margin-left:5px;opacity:0.7;"></i>بحث</label>
                        <input type="text" id="search" placeholder="ابحث في التوصيات...">
                    </div>
                </div>

                <table id="recommendations-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>تاريخ الاجتماع</th>
                            <th>رقم التوصية</th>
                            <th>التوصية</th>
                            <th>الإدارة</th>
                            <th>المسؤول</th>
                            <th>الحالة</th>
                            <th>الأولوية</th>
                            <th>معدل الإنجاز</th>
                            <th>تاريخ البدء</th>
                            <th>المدة (أيام)</th>
                            <th>الهدف</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>

                <div class="pagination no-print" id="pagination"></div>

                <button class="print-btn no-print" onclick="preparePrint()">
                    <i class="fa-solid fa-print"></i>
                    طباعة التقرير
                </button>
            </div>
        </div>
    </div>

    <!-- PRINT SECTION — unchanged structure -->
    <div id="print-section" class="print-section">
        <h2 style="text-align: center; margin-bottom: 20px;">تقرير توصيات مجلس الإدارة</h2>
        <p style="text-align: center; margin-bottom: 30px;">تاريخ التقرير: <span id="report-date"></span></p>

        <div style="margin-bottom: 30px;">
            <h3 style="border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 15px;">ملخص التوصيات</h3>
            <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
                <div style="flex: 1; text-align: center; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin: 0 5px;">
                    <div style="font-size: 24px; font-weight: bold;" id="print-total"><?= count($recommendations) ?></div>
                    <div>إجمالي التوصيات</div>
                </div>
                <div style="flex: 1; text-align: center; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin: 0 5px;">
                    <div style="font-size: 24px; font-weight: bold; color: #27ae60;" id="print-completed">
                        <?= count(array_filter($recommendations, fn($r) => $r['status'] === 'Completed')) ?>
                    </div>
                    <div>مكتملة</div>
                </div>
                <div style="flex: 1; text-align: center; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin: 0 5px;">
                    <div style="font-size: 24px; font-weight: bold; color: #f39c12;" id="print-inprogress">
                        <?= count(array_filter($recommendations, fn($r) => $r['status'] === 'In Progress')) ?>
                    </div>
                    <div>قيد التنفيذ</div>
                </div>
                <div style="flex: 1; text-align: center; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin: 0 5px;">
                    <div style="font-size: 24px; font-weight: bold; color: #e74c3c;" id="print-notstarted">
                        <?= count(array_filter($recommendations, fn($r) => $r['status'] === 'Not Started')) ?>
                    </div>
                    <div>لم تبدأ</div>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 30px;">
            <h3 style="border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 15px;">التوصيات حسب الإدارات</h3>
            <div id="print-department-chart" style="height: 300px;"></div>
        </div>

        <div style="margin-bottom: 30px;">
            <h3 style="border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 15px;">التوصيات حسب الحالة</h3>
            <div id="print-status-chart" style="height: 300px;"></div>
        </div>

        <div style="margin-bottom: 30px;">
            <h3 style="border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 15px;">التوصيات المتأخرة</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                    <tr style="background-color: #2c3e50; color: white;">
                        <th style="padding: 10px; border: 1px solid #ddd;">رقم</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">التوصية</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">الإدارة</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">المسؤول</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">تاريخ البدء</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">المدة (أيام)</th>
                    </tr>
                </thead>
                <tbody id="print-delayed-table"></tbody>
            </table>
        </div>

        <div>
            <h3 style="border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 15px;">كافة التوصيات</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                    <tr style="background-color: #2c3e50; color: white;">
                        <th style="padding: 10px; border: 1px solid #ddd;">رقم</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">تاريخ الاجتماع</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">رقم التوصية</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">التوصية</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">الإدارة</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">المسؤول</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">الحالة</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">الأولوية</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">معدل الإنجاز</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">تاريخ البدء</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">المدة (أيام)</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">الهدف</th>
                    </tr>
                </thead>
                <tbody id="print-all-table"></tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/echarts@5.4.3/dist/echarts.min.js"></script>
    <script>
        let recommendationsData = <?= $recommendationsJson ?>;

        function initDashboard() {
            initDepartmentChart();
            initStatusChart();
            initPriorityChart();
            initTimelineChart();
            initFilters();
            renderTable(recommendationsData);
            document.getElementById('report-date').textContent = new Date().toLocaleDateString('ar-SA');
            addDepartmentReportLinks();
        }

        function addDepartmentReportLinks() {
            const departments = [...new Set(recommendationsData.map(item => item.department))];
            departments.forEach(dept => {
                document.querySelectorAll(`td:contains('${dept}')`).forEach(td => {
                    if (!td.querySelector('.report-link')) {
                        const link = document.createElement('a');
                        link.href = `department_report.php?department=${encodeURIComponent(dept)}`;
                        link.textContent = 'عرض التقرير';
                        link.className = 'report-link';
                        link.target = '_blank';
                        td.insertBefore(link, td.firstChild);
                    }
                });
            });
        }

        function initFilters() {
            const departmentFilter = document.getElementById('department-filter');
            const departments = [...new Set(recommendationsData.map(item => item.department))];

            departments.forEach(department => {
                const option = document.createElement('option');
                option.value = department;
                option.textContent = department;
                departmentFilter.appendChild(option);
            });
            departmentFilter.addEventListener('change', filterTable);
            document.getElementById('status-filter').addEventListener('change', filterTable);
            document.getElementById('priority-filter').addEventListener('change', filterTable);
            document.getElementById('search').addEventListener('input', filterTable);
        }

        function filterTable() {
            const department = document.getElementById('department-filter').value;
            const status = document.getElementById('status-filter').value;
            const priority = document.getElementById('priority-filter').value;
            const searchText = document.getElementById('search').value.toLowerCase();

            const filteredData = recommendationsData.filter(item => {
                return (department === '' || item.department === department) &&
                    (status === '' || item.status === status) &&
                    (priority === '' || item.priority === priority) &&
                    (searchText === '' ||
                        item.title.toLowerCase().includes(searchText) ||
                        item.department.toLowerCase().includes(searchText) ||
                        (item.responsible_person && item.responsible_person.toLowerCase().includes(searchText)) ||
                        (item.recommendation_no && item.recommendation_no.toLowerCase().includes(searchText)));
            });

            renderTable(filteredData);
        }

        function renderTable(data) {
            const tableBody = document.querySelector('#recommendations-table tbody');
            const pagination = document.getElementById('pagination');

            tableBody.innerHTML = '';
            pagination.innerHTML = '';

            const itemsPerPage = 10;
            const pageCount = Math.ceil(data.length / itemsPerPage);

            const urlParams = new URLSearchParams(window.location.search);
            let currentPage = parseInt(urlParams.get('page')) || 1;

            if (currentPage < 1) currentPage = 1;
            if (currentPage > pageCount && pageCount > 0) currentPage = pageCount;

            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, data.length);

            for (let i = startIndex; i < endIndex; i++) {
                const item = data[i];
                const row = document.createElement('tr');

                row.innerHTML = `
                    <td>${item.id}</td>
                    <td>${item.meeting_date || ''}</td>
                    <td>${item.recommendation_no || ''}</td>
                    <td>${item.title}</td>
                    <td>${item.department}</td>
                    <td>${item.responsible_person || ''}</td>
                    <td><span class="status-badge ${getStatusClass(item.status)}">${getStatusText(item.status)}</span></td>
                    <td class="priority-${item.priority.toLowerCase()}">${getPriorityText(item.priority)}</td>
                    <td>
                        ${item.completion_percentage}%
                        <div class="progress-container">
                            <div class="progress-bar" style="width: ${item.completion_percentage}%"></div>
                        </div>
                    </td>
                    <td>${item.start_date || ''}</td>
                    <td>${item.duration_days || ''}</td>
                    <td>${item.target_goal || ''}</td>
                `;

                tableBody.appendChild(row);
            }

            if (pageCount > 1) {
                const prevButton = document.createElement('button');
                prevButton.textContent = 'السابق';
                prevButton.disabled = currentPage === 1;
                prevButton.addEventListener('click', () => {
                    navigateToPage(currentPage - 1);
                });
                pagination.appendChild(prevButton);

                const maxVisiblePages = 5;
                let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
                let endPage = Math.min(pageCount, startPage + maxVisiblePages - 1);

                if (endPage - startPage + 1 < maxVisiblePages) {
                    startPage = Math.max(1, endPage - maxVisiblePages + 1);
                }

                if (startPage > 1) {
                    const firstButton = document.createElement('button');
                    firstButton.textContent = '1';
                    firstButton.addEventListener('click', () => {
                        navigateToPage(1);
                    });
                    pagination.appendChild(firstButton);

                    if (startPage > 2) {
                        const ellipsis = document.createElement('span');
                        ellipsis.textContent = '...';
                        pagination.appendChild(ellipsis);
                    }
                }
                for (let i = startPage; i <= endPage; i++) {
                    const pageButton = document.createElement('button');
                    pageButton.textContent = i;
                    if (i === currentPage) {
                        pageButton.classList.add('active');
                    }
                    pageButton.addEventListener('click', () => {
                        navigateToPage(i);
                    });
                    pagination.appendChild(pageButton);
                }
                if (endPage < pageCount) {
                    if (endPage < pageCount - 1) {
                        const ellipsis = document.createElement('span');
                        ellipsis.textContent = '...';
                        pagination.appendChild(ellipsis);
                    }

                    const lastButton = document.createElement('button');
                    lastButton.textContent = pageCount;
                    lastButton.addEventListener('click', () => {
                        navigateToPage(pageCount);
                    });
                    pagination.appendChild(lastButton);
                }

                const nextButton = document.createElement('button');
                nextButton.textContent = 'التالي';
                nextButton.disabled = currentPage === pageCount;
                nextButton.addEventListener('click', () => {
                    navigateToPage(currentPage + 1);
                });
                pagination.appendChild(nextButton);
            }
            updatePrintTables(data);
            addDepartmentReportLinks();
        }

        function navigateToPage(page) {
            const url = new URL(window.location.href);
            url.searchParams.set('page', page);
            window.location.href = url.toString();
        }

        function getStatusText(status) {
            switch (status) {
                case 'Completed': return 'مكتملة';
                case 'In Progress': return 'قيد التنفيذ';
                case 'Not Started': return 'لم تبدأ';
                default: return status;
            }
        }

        function getStatusClass(status) {
            switch (status) {
                case 'Completed': return 'completed';
                case 'In Progress': return 'in-progress';
                case 'Not Started': return 'not-started';
                default: return '';
            }
        }

        function getPriorityText(priority) {
            switch (priority) {
                case 'High': return 'عالي';
                case 'Medium': return 'متوسط';
                case 'Low': return 'منخفض';
                default: return priority;
            }
        }

        function preparePrint() {
            document.getElementById('print-section').style.display = 'block';
            updatePrintTables(recommendationsData);
            setTimeout(() => {
                window.print();
                setTimeout(() => {
                    document.getElementById('print-section').style.display = 'none';
                }, 500);
            }, 100);
        }

        function updatePrintTables(data) {
            const printAllTable = document.getElementById('print-all-table');
            const printDelayedTable = document.getElementById('print-delayed-table');
            printAllTable.innerHTML = '';
            printDelayedTable.innerHTML = '';

            data.forEach(item => {
                const row = document.createElement('tr');

                row.innerHTML = `
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.id}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.meeting_date || ''}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.recommendation_no || ''}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.title}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.department}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.responsible_person || ''}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${getStatusText(item.status)}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${getPriorityText(item.priority)}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.completion_percentage}%</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.start_date || ''}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.duration_days || ''}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.target_goal || ''}</td>
                `;

                printAllTable.appendChild(row);
            });

            const today = new Date();
            today.setHours(0, 0, 0, 0);

            const delayedItems = data.filter(item => {
                if (item.status === 'Completed') return false;
                if (!item.start_date || !item.duration_days) return false;

                const startDate = new Date(item.start_date);
                const finishDate = new Date(startDate);
                finishDate.setDate(finishDate.getDate() + parseInt(item.duration_days));
                return finishDate < today;
            });

            delayedItems.forEach(item => {
                const row = document.createElement('tr');

                row.innerHTML = `
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.id}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.title}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.department}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.responsible_person || ''}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.start_date || ''}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${item.duration_days || ''}</td>
                `;

                printDelayedTable.appendChild(row);
            });

            document.getElementById('report-date').textContent = new Date().toLocaleDateString('ar-SA');
            initPrintCharts();
        }

        function initPrintCharts() {
            const departmentCounts = {};
            recommendationsData.forEach(item => {
                departmentCounts[item.department] = (departmentCounts[item.department] || 0) + 1;
            });

            const departments = Object.keys(departmentCounts);
            const counts = departments.map(dept => departmentCounts[dept]);

            const deptOption = {
                tooltip: {
                    trigger: 'axis',
                    axisPointer: { type: 'shadow' },
                    formatter: '{b}: {c} توصية'
                },
                grid: { left: '3%', right: '4%', bottom: '3%', containLabel: true },
                xAxis: { type: 'value' },
                yAxis: { type: 'category', data: departments },
                series: [{
                    name: 'التوصيات',
                    type: 'bar',
                    data: counts,
                    itemStyle: {
                        color: function (params) {
                            const colorList = ['#3498db', '#2ecc71', '#e74c3c', '#f39c12', '#9b59b6', '#1abc9c', '#d35400', '#34495e'];
                            return colorList[params.dataIndex % colorList.length];
                        }
                    },
                    label: { show: true, position: 'right' }
                }]
            };

            const deptChart = echarts.init(document.getElementById('print-department-chart'));
            deptChart.setOption(deptOption);

            const statusCounts = {
                'مكتملة': recommendationsData.filter(item => item.status === 'Completed').length,
                'قيد التنفيذ': recommendationsData.filter(item => item.status === 'In Progress').length,
                'لم تبدأ': recommendationsData.filter(item => item.status === 'Not Started').length
            };

            const statusOption = {
                tooltip: { trigger: 'item', formatter: '{a} <br/>{b}: {c} ({d}%)' },
                legend: { orient: 'vertical', left: 'left', data: Object.keys(statusCounts) },
                series: [{
                    name: 'حالة التوصيات',
                    type: 'pie',
                    radius: ['50%', '70%'],
                    data: Object.entries(statusCounts).map(([name, value]) => ({
                        value,
                        name,
                        itemStyle: {
                            color: name === 'مكتملة' ? '#27ae60' :
                                name === 'قيد التنفيذ' ? '#f39c12' : '#e74c3c'
                        }
                    }))
                }]
            };

            const statusChart = echarts.init(document.getElementById('print-status-chart'));
            statusChart.setOption(statusOption);
        }

        function initDepartmentChart() {
            const chartDom = document.getElementById('department-chart');
            const myChart = echarts.init(chartDom);
            const departmentCounts = {};
            recommendationsData.forEach(item => {
                departmentCounts[item.department] = (departmentCounts[item.department] || 0) + 1;
            });

            const departments = Object.keys(departmentCounts);
            const counts = departments.map(dept => departmentCounts[dept]);

            const option = {
                tooltip: {
                    trigger: 'axis',
                    axisPointer: { type: 'shadow' },
                    formatter: '{b}: {c} توصية'
                },
                grid: { left: '3%', right: '4%', bottom: '3%', containLabel: true },
                xAxis: { type: 'value', axisLabel: { formatter: '{value}' } },
                yAxis: { type: 'category', data: departments, axisLabel: { interval: 0, rotate: 0 } },
                series: [{
                    name: 'التوصيات',
                    type: 'bar',
                    data: counts,
                    itemStyle: {
                        color: function (params) {
                            const colorList = ['#3498db', '#2ecc71', '#e74c3c', '#f39c12', '#9b59b6', '#1abc9c', '#d35400', '#34495e'];
                            return colorList[params.dataIndex % colorList.length];
                        }
                    },
                    label: { show: true, position: 'right', formatter: '{c}' }
                }]
            };

            myChart.setOption(option);
            window.addEventListener('resize', function () { myChart.resize(); });
        }

        function initStatusChart() {
            const chartDom = document.getElementById('status-chart');
            const myChart = echarts.init(chartDom);

            const statusCounts = {
                'مكتملة': recommendationsData.filter(item => item.status === 'Completed').length,
                'قيد التنفيذ': recommendationsData.filter(item => item.status === 'In Progress').length,
                'لم تبدأ': recommendationsData.filter(item => item.status === 'Not Started').length
            };

            const option = {
                tooltip: { trigger: 'item', formatter: '{a} <br/>{b}: {c} ({d}%)' },
                legend: { orient: 'vertical', left: 'left', data: Object.keys(statusCounts) },
                series: [{
                    name: 'حالة التوصيات',
                    type: 'pie',
                    radius: ['50%', '70%'],
                    avoidLabelOverlap: false,
                    itemStyle: { borderRadius: 10, borderColor: '#fff', borderWidth: 2 },
                    label: { show: false, position: 'center' },
                    emphasis: { label: { show: true, fontSize: '18', fontWeight: 'bold' } },
                    labelLine: { show: false },
                    data: Object.entries(statusCounts).map(([name, value]) => ({
                        value,
                        name,
                        itemStyle: {
                            color: name === 'مكتملة' ? '#27ae60' :
                                name === 'قيد التنفيذ' ? '#f39c12' : '#e74c3c'
                        }
                    }))
                }]
            };

            myChart.setOption(option);
            window.addEventListener('resize', function () { myChart.resize(); });
        }

        function initPriorityChart() {
            const chartDom = document.getElementById('priority-chart');
            const myChart = echarts.init(chartDom);
            const priorityCounts = {
                'عالي': recommendationsData.filter(item => item.priority === 'High').length,
                'متوسط': recommendationsData.filter(item => item.priority === 'Medium').length,
                'منخفض': recommendationsData.filter(item => item.priority === 'Low').length
            };

            const option = {
                tooltip: { trigger: 'item', formatter: '{a} <br/>{b}: {c} ({d}%)' },
                legend: { orient: 'vertical', left: 'left', data: Object.keys(priorityCounts) },
                series: [{
                    name: 'أولوية التوصيات',
                    type: 'pie',
                    radius: ['50%', '70%'],
                    avoidLabelOverlap: false,
                    itemStyle: { borderRadius: 10, borderColor: '#fff', borderWidth: 2 },
                    label: { show: false, position: 'center' },
                    emphasis: { label: { show: true, fontSize: '18', fontWeight: 'bold' } },
                    labelLine: { show: false },
                    data: Object.entries(priorityCounts).map(([name, value]) => ({
                        value,
                        name,
                        itemStyle: {
                            color: name === 'عالي' ? '#e74c3c' :
                                name === 'متوسط' ? '#f39c12' : '#27ae60'
                        }
                    }))
                }]
            };

            myChart.setOption(option);
            window.addEventListener('resize', function () { myChart.resize(); });
        }

        function initTimelineChart() {
            const chartDom = document.getElementById('timeline-chart');
            const myChart = echarts.init(chartDom);
            const timelineData = {};
            recommendationsData.forEach(item => {
                const date = new Date(item.start_date || item.meeting_date);
                const monthYear = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`;

                if (!timelineData[monthYear]) {
                    timelineData[monthYear] = { completed: 0, inProgress: 0, notStarted: 0 };
                }

                if (item.status === 'Completed') {
                    timelineData[monthYear].completed++;
                } else if (item.status === 'In Progress') {
                    timelineData[monthYear].inProgress++;
                } else {
                    timelineData[monthYear].notStarted++;
                }
            });
            const sortedMonths = Object.keys(timelineData).sort();

            const option = {
                tooltip: { trigger: 'axis', axisPointer: { type: 'shadow' } },
                legend: { data: ['مكتملة', 'قيد التنفيذ', 'لم تبدأ'] },
                grid: { left: '3%', right: '4%', bottom: '3%', containLabel: true },
                xAxis: {
                    type: 'category',
                    data: sortedMonths.map(month => { const [year, m] = month.split('-'); return `${year}-${m}`; })
                },
                yAxis: { type: 'value' },
                series: [
                    {
                        name: 'مكتملة',
                        type: 'bar',
                        stack: 'total',
                        emphasis: { focus: 'series' },
                        data: sortedMonths.map(month => timelineData[month].completed),
                        itemStyle: { color: '#27ae60' }
                    },
                    {
                        name: 'قيد التنفيذ',
                        type: 'bar',
                        stack: 'total',
                        emphasis: { focus: 'series' },
                        data: sortedMonths.map(month => timelineData[month].inProgress),
                        itemStyle: { color: '#f39c12' }
                    },
                    {
                        name: 'لم تبدأ',
                        type: 'bar',
                        stack: 'total',
                        emphasis: { focus: 'series' },
                        data: sortedMonths.map(month => timelineData[month].notStarted),
                        itemStyle: { color: '#e74c3c' }
                    }
                ]
            };

            myChart.setOption(option);
            window.addEventListener('resize', function () { myChart.resize(); });
        }

        // Initialize dashboard when DOM is loaded
        document.addEventListener('DOMContentLoaded', initDashboard);
    </script>
</body>
</html>