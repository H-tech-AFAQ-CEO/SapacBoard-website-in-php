-- SapacBoard Database Schema
-- Board Recommendations Tracking System
-- Note: Database must be created in Hostinger control panel first
-- Import this file via phpMyAdmin after selecting the database

-- Use your database (update DB_NAME in .env to match): u325342171_sapacboard
-- USE u325342171_sapacboard;

-- Users table for authentication
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Recommendations table
CREATE TABLE recommendations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    meeting_date DATE,
    recommendation_no VARCHAR(50),
    title TEXT NOT NULL,
    department VARCHAR(100) NOT NULL,
    responsible_person VARCHAR(100),
    contact_email VARCHAR(100),
    status ENUM('Not Started', 'In Progress', 'Completed') DEFAULT 'Not Started',
    priority ENUM('Low', 'Medium', 'High') DEFAULT 'Medium',
    completion_percentage INT DEFAULT 0,
    start_date DATE,
    duration_days INT,
    target_goal TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Activity logs table for auditing
CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(50) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Create indexes for better performance
CREATE INDEX idx_recommendations_department ON recommendations(department);
CREATE INDEX idx_recommendations_status ON recommendations(status);
CREATE INDEX idx_recommendations_priority ON recommendations(priority);
CREATE INDEX idx_recommendations_meeting_date ON recommendations(meeting_date);
CREATE INDEX idx_activity_logs_user_id ON activity_logs(user_id);
CREATE INDEX idx_activity_logs_created_at ON activity_logs(created_at);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, password, full_name, email, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@sapacboard.com', 'admin');

-- Insert sample data (optional - can be removed for production)
INSERT INTO recommendations (meeting_date, recommendation_no, title, department, responsible_person, contact_email, status, priority, completion_percentage, start_date, duration_days, target_goal, notes) VALUES 
('2024-01-15', 'REC-2024-001', 'تحسين نظام إدارة الموارد البشرية', 'إدارة الموارد البشرية', 'أحمد محمد', 'ahmed@company.com', 'In Progress', 'High', 65, '2024-01-20', 30, 'تطبيق نظام جديد بنهاية الربع الأول', 'يتم العمل على تحليل المتطلبات'),
('2024-01-15', 'REC-2024-002', 'تطوير البنية التحتية التقنية', 'إدارة التقنية', 'محمد علي', 'mohammed@company.com', 'Completed', 'Medium', 100, '2024-01-10', 45, 'ترقية الخوادم والشبكات', 'تم الانتهاء من جميع المراحل'),
('2024-02-20', 'REC-2024-003', 'تحسين عمليات خدمة العملاء', 'إدارة خدمة العملاء', 'فاطمة أحمد', 'fatima@company.com', 'Not Started', 'High', 0, '2024-02-25', 60, 'تقليل وقت الاستجابة إلى 5 دقائق', 'في انتظار الموافقة على الميزانية'),
('2024-02-20', 'REC-2024-004', 'تطوير نظام المالية', 'إدارة المالية', 'عبدالله خالد', 'abdullah@company.com', 'In Progress', 'Medium', 40, '2024-02-15', 90, 'أتمتة التقارير المالية', 'جاري تطوير الوحدة الأولى'),
('2024-03-10', 'REC-2024-005', 'تحسين إدارة سلسلة التوريد', 'إدارة التوريد', 'مريم سعيد', 'mariam@company.com', 'In Progress', 'Low', 25, '2024-03-12', 45, 'تقليل تكاليف التوريد بنسبة 15%', 'تم توقيع العقود مع الموردين الجدد');
