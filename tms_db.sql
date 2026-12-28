CREATE DATABASE IF NOT EXISTS tms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tms_db;

CREATE TABLE IF NOT EXISTS tasks (
  task_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  description TEXT NULL,
  start_date DATE NULL,
  due_date DATE NULL,
  priority ENUM('Cao','Trung bình','Thấp') NOT NULL DEFAULT 'Trung bình',
  status ENUM('Chưa thực hiện','Đang thực hiện','Hoàn thành') NOT NULL DEFAULT 'Chưa thực hiện',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_task_status(status), INDEX idx_task_due(due_date), INDEX idx_task_title(title)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS schedules (
  schedule_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  description TEXT NULL,
  schedule_date DATE NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_schedule_date(schedule_date)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reminders (
  reminder_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  content VARCHAR(255) NOT NULL,
  reminder_time DATETIME NOT NULL,
  status ENUM('Chưa nhắc','Đã nhắc','Đã hủy') NOT NULL DEFAULT 'Chưa nhắc',
  task_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_reminder_task FOREIGN KEY(task_id) REFERENCES tasks(task_id) ON DELETE CASCADE,
  INDEX idx_reminder_time_status(reminder_time,status)
) ENGINE=InnoDB;

-- Dữ liệu mẫu
INSERT INTO tasks(title,description,start_date,due_date,priority,status) VALUES
('Hoàn thiện giao diện TMS','Thiết kế các màn hình chức năng','2026-12-18','2026-12-28','Cao','Đang thực hiện'),
('Viết báo cáo môn học','Tổng hợp nội dung và chỉnh sửa','2026-12-17','2026-12-25','Trung bình','Chưa thực hiện'),
('Phân tích yêu cầu hệ thống','Rà soát tài liệu đặc tả','2026-12-12','2026-12-19','Cao','Hoàn thành'),
('Chuẩn bị thuyết trình','Tạo slide và phân chia nội dung','2026-12-20','2026-12-30','Thấp','Đang thực hiện');

INSERT INTO schedules(title,description,schedule_date,start_time,end_time) VALUES
('Ôn tập môn học','Ôn nội dung chương 3 và 4','2026-12-23','08:00','09:30'),
('Hoàn thiện bài tập nhóm','Trao đổi và cập nhật tiến độ','2026-12-23','14:00','15:00'),
('Chuẩn bị báo cáo dự án TMS','Rà soát tài liệu','2026-12-24','09:00','10:00');
