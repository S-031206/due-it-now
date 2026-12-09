CREATE DATABASE due_it_now;
USE due_it_now;

-- 1. Users: one row per student account
CREATE TABLE users (
  user_id       INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 2. Subjects: each subject belongs to one user
CREATE TABLE subjects (
  subject_id   INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  subject_name VARCHAR(100) NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- 3. Tasks: each task belongs to one user and one subject
CREATE TABLE tasks (
  task_id      INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  subject_id   INT,
  title        VARCHAR(150) NOT NULL,
  description  TEXT,
  due_date     DATE NOT NULL,
  priority     VARCHAR(10) DEFAULT 'Medium',   -- Low, Medium, High
  status       VARCHAR(10) DEFAULT 'Pending',  -- Pending, Completed
  created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
  completed_at DATETIME,
  FOREIGN KEY (user_id) REFERENCES users(user_id),
  FOREIGN KEY (subject_id) REFERENCES subjects(subject_id)
);

-- 4. Notifications: reminders for upcoming deadlines
CREATE TABLE notifications (
  notification_id INT AUTO_INCREMENT PRIMARY KEY,
  task_id         INT NOT NULL,
  user_id         INT NOT NULL,
  message         VARCHAR(255) NOT NULL,
  notify_at       DATETIME NOT NULL,
  is_read         BOOLEAN DEFAULT FALSE,
  FOREIGN KEY (task_id) REFERENCES tasks(task_id),
  FOREIGN KEY (user_id) REFERENCES users(user_id)
);
