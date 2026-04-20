<?php
/**
 * 删除学生
 */

require_once '../config/database.php';
require_once '../includes/Student.php';

$studentModel = new Student($pdo);

// 获取学生 ID
$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// 获取学生信息（用于确认）
$student = $studentModel->getById($id);
if (!$student) {
    header('Location: index.php');
    exit;
}

// 执行删除
if ($studentModel->delete($id)) {
    // 删除成功，重定向到首页
    header('Location: index.php?msg=deleted');
    exit;
} else {
    // 删除失败
    echo "<script>alert('删除失败，请稍后重试'); window.location.href='index.php';</script>";
    exit;
}
