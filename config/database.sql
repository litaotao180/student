-- 学生管理系统数据库结构
-- 创建数据库
CREATE DATABASE IF NOT EXISTS student_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE student_management;

-- 学生表
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) UNIQUE NOT NULL COMMENT '学号',
    name VARCHAR(50) NOT NULL COMMENT '姓名',
    gender ENUM('男', '女') NOT NULL DEFAULT '男' COMMENT '性别',
    birth_date DATE COMMENT '出生日期',
    phone VARCHAR(20) COMMENT '联系电话',
    email VARCHAR(100) COMMENT '电子邮箱',
    address VARCHAR(255) COMMENT '家庭住址',
    class_name VARCHAR(50) COMMENT '班级',
    major VARCHAR(100) COMMENT '专业',
    enrollment_year YEAR COMMENT '入学年份',
    status TINYINT DEFAULT 1 COMMENT '状态：1-在读，2-休学，3-毕业，4-退学',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_student_id (student_id),
    INDEX idx_name (name),
    INDEX idx_class (class_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='学生信息表';

-- 插入示例数据
INSERT INTO students (student_id, name, gender, birth_date, phone, email, address, class_name, major, enrollment_year, status) VALUES
('2021001', '张三', '男', '2003-05-15', '13800138001', 'zhangsan@example.com', '北京市海淀区', '计算机1班', '计算机科学与技术', 2021, 1),
('2021002', '李四', '女', '2003-08-20', '13800138002', 'lisi@example.com', '上海市浦东新区', '计算机1班', '计算机科学与技术', 2021, 1),
('2021003', '王五', '男', '2002-12-10', '13800138003', 'wangwu@example.com', '广州市天河区', '软件1班', '软件工程', 2021, 1),
('2022001', '赵六', '女', '2004-03-25', '13800138004', 'zhaoliu@example.com', '深圳市南山区', '计算机2班', '计算机科学与技术', 2022, 1),
('2022002', '钱七', '男', '2004-07-08', '13800138005', 'qianqi@example.com', '杭州市西湖区', '软件2班', '软件工程', 2022, 1);
