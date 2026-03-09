# CSV & Excel Import Guide for SapacBoard

## 📁 Available Templates

### 1. **Sample Data Template** (`sample_template.csv`)
- **50 sample recommendations** with realistic data
- Perfect for testing and demonstration
- Covers all departments and scenarios

### 2. **Excel Sample Template** (`sample_template_excel.csv`)
- **5 sample recommendations** in CSV format
- Can be opened in Excel and saved as .xlsx
- Ready for Excel users who prefer spreadsheets

### 3. **Blank Template** (`blank_template.csv`)
- Empty template with headers only
- Use this to create your own data
- Follow the exact column structure

## 🎯 **NEW: Full Excel Support!**

The admin portal now supports **ALL major file formats**:
- ✅ **CSV files** (.csv)
- ✅ **Excel 2007+** (.xlsx) 
- ✅ **Excel 97-2003** (.xls)

### How to Use Excel Files:

1. **Download the Excel sample template** (`sample_template_excel.csv`)
2. **Open in Microsoft Excel**
3. **Edit your data** in Excel
4. **Save as Excel Workbook** (.xlsx)
5. **Import through Admin Panel**

## 📋 Column Structure

| Column Name | Required | Format | Example | Description |
|-------------|----------|--------|---------|-------------|
| `meeting_date` | Optional | YYYY-MM-DD | 2024-01-15 | Date of the meeting |
| `recommendation_no` | Optional | Text | REC-2024-001 | Recommendation number |
| `title` | **Required** | Text | تحسين نظام الموارد البشرية | Main recommendation text |
| `department` | **Required** | Text | إدارة الموارد البشرية | Department name |
| `responsible_person` | Optional | Text | أحمد محمد | Person responsible |
| `contact_email` | Optional | Email | ahmed@company.com | Contact email |
| `status` | Optional | Text | In Progress | Status of recommendation |
| `priority` | Optional | Text | High | Priority level |
| `completion_percentage` | Optional | Number (0-100) | 65 | Completion percentage |
| `start_date` | Optional | YYYY-MM-DD | 2024-01-20 | Start date of implementation |
| `duration_days` | Optional | Number | 30 | Duration in days |
| `target_goal` | Optional | Text | تطبيق نظام جديد | Target goal description |
| `notes` | Optional | Text | ملاحظات إضافية | Additional notes |

## 🎯 Valid Values

### Status Options:
- `Not Started` (لم تبدأ)
- `In Progress` (قيد التنفيذ)
- `Completed` (مكتملة)

### Priority Options:
- `Low` (منخفض)
- `Medium` (متوسط)
- `High` (عالي)

## 📝 How to Use

### Method 1: Import Sample Data (Quick Start)
1. Download `sample_template.csv` (50 records) OR `sample_template_excel.csv` (5 records)
2. Go to Admin Panel: `http://localhost/SapacBoard/admin.php`
3. Click "استيراد من ملف (CSV, Excel)"
4. Select your file (CSV, XLS, or XLSX)
5. Click "استيراد البيانات"
6. **Data will be imported instantly!**

### Method 2: Create Your Own Data in Excel
1. Download `sample_template_excel.csv`
2. Open in Microsoft Excel
3. Edit your data following the column structure
4. **Save as Excel Workbook (.xlsx)**
5. Import through Admin Panel

### Method 3: Create Your Own CSV Data
1. Download `blank_template.csv`
2. Open in Excel, Google Sheets, or any spreadsheet program
3. Fill in your data following the column structure
4. Save as CSV (UTF-8 encoding recommended)
5. Import through Admin Panel

## 📊 **Excel File Preparation**

### Step-by-Step Excel Guide:
1. **Open Excel**
2. **File → Open** → Select `sample_template_excel.csv`
3. **Edit your data** in the spreadsheet
4. **File → Save As** → Choose "Excel Workbook (*.xlsx)"
5. **Select this file** in the admin import form

### Excel Tips:
- ✅ **Keep headers exactly as shown** (case-sensitive)
- ✅ **Don't add extra columns** or remove required ones
- ✅ **Use valid dates** (YYYY-MM-DD format)
- ✅ **Use exact status/priority values** from the guide
- ✅ **Save as .xlsx** for best compatibility

## ⚠️ Important Notes

### Required Fields:
- `title` (التوصية) - **Must be filled**
- `department` (الإدارة) - **Must be filled**

### Date Format:
- Use `YYYY-MM-DD` format (e.g., 2024-01-15)
- Leave empty if no date is available

### Percentage:
- Must be between 0 and 100
- Use whole numbers (e.g., 65, not 0.65)

### Text Encoding:
- Save CSV files with UTF-8 encoding for Arabic text
- Most spreadsheet programs handle this automatically

## 🚀 Quick Import Steps

1. **Login to Admin Panel**
   - URL: `http://localhost/SapacBoard/admin.php`
   - Username: `admin`
   - Password: `admin123`

2. **Navigate to Import Section**
   - Scroll down to "استيراد من ملف Excel"
   - Click "Choose File"

3. **Select CSV File**
   - Choose `sample_template.csv` for quick demo
   - Choose your custom CSV for your data

4. **Import Data**
   - Click "استيراد البيانات"
   - Wait for success message
   - Check main dashboard to see results

## 📊 Sample Data Overview

The sample template includes:

### **Departments (10 different departments):**
- إدارة الموارد البشرية
- إدارة التقنية
- إدارة خدمة العملاء
- إدارة المالية
- إدارة التوريد
- إدارة الجودة
- إدارة التسويق
- إدارة المشاريع
- إدارة القانونية
- إدارة البحث والتطوير

### **Status Distribution:**
- 15 Completed (مكتملة)
- 20 In Progress (قيد التنفيذ)
- 15 Not Started (لم تبدأ)

### **Priority Distribution:**
- 15 High (عالي)
- 20 Medium (متوسط)
- 15 Low (منخفض)

### **Date Range:**
- January 2024 to November 2024
- Realistic implementation timelines
- Various completion percentages

## 🔧 Troubleshooting

### Import Errors:
1. **"Invalid file type"** - Ensure file is CSV, XLS, or XLSX format
2. **"Missing required columns"** - Check all required fields are filled
3. **"Invalid status/priority"** - Use exact values from guide above
4. **"Date format error"** - Use YYYY-MM-DD format
5. **"Failed to process Excel file"** - Ensure Excel file is not corrupted

### Excel-Specific Issues:
1. **"Excel file not supported"** - Save as .xlsx format (not .xlsb or .xlsm)
2. **"Headers not found"** - Ensure first row contains exact column names
3. **"Corrupted file"** - Open Excel file, verify data, save again
4. **"Empty rows"** - Remove empty rows in Excel before saving

### Display Issues:
1. **Data not showing** - Refresh main page (Ctrl+F5)
2. **Arabic text issues** - Ensure UTF-8 encoding for CSV files
3. **Charts not updating** - Check browser console for errors

## 📈 After Import

Once imported, you can:
- ✅ View all recommendations on main dashboard
- ✅ Filter by department, status, priority
- ✅ Generate department-specific reports
- ✅ Edit individual recommendations
- ✅ Export data back to CSV
- ✅ Print comprehensive reports

## 💡 Pro Tips

1. **Test with sample data first** - Use `sample_template.csv` to test the system
2. **Backup before import** - Export existing data before importing new data
3. **Validate data** - Check all required fields before importing
4. **Use consistent naming** - Keep department names consistent
5. **Plan your dates** - Use realistic start dates and durations

## 🎉 Success!

After successful import:
- Your main dashboard will show all recommendations
- Charts will update automatically
- Statistics will reflect your data
- Reports will be ready to print

Enjoy your fully populated SapacBoard system! 🚀
