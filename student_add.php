<?php
/**
 * 添加学生页面
 */

require_once '../config/database.php';
require_once '../includes/Student.php';

$studentModel = new Student($pdo);
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'student_id' => trim($_POST['student_id'] ?? ''),
        'name' => trim($_POST['name'] ?? ''),
        'gender' => $_POST['gender'] ?? '男',
        'birth_date' => $_POST['birth_date'] ?? '',
        'phone' => trim($_POST['phone'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),
        'class_name' => trim($_POST['class_name'] ?? ''),
        'major' => trim($_POST['major'] ?? ''),
        'enrollment_year' => $_POST['enrollment_year'] ?? date('Y'),
        'status' => $_POST['status'] ?? 1
    ];

    // 验证必填字段
    if (empty($data['student_id'])) {
        $message = '学号不能为空';
        $messageType = 'danger';
    } elseif (empty($data['name'])) {
        $message = '姓名不能为空';
        $messageType = 'danger';
    } elseif ($studentModel->checkStudentIdExists($data['student_id'])) {
        $message = '该学号已存在';
        $messageType = 'danger';
    } else {
        // 添加学生
        if ($studentModel->add($data)) {
            header('Location: index.php?msg=success');
            exit;
        } else {
            $message = '添加失败，请稍后重试';
            $messageType = 'danger';
        }
    }
}

// 获取当前年份作为入学年份的默认值
$currentYear = date('Y');
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>添加学生 - 学生管理系统</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="header">
        <h1>🎓 学生管理系统</h1>
        <p>Student Management System</p>
    </div>

    <div class="container">
        <nav class="nav">
            <ul>
                <li><a href="index.php">📋 学生列表</a></li>
                <li><a href="student_add.php">➕ 添加学生</a></li>
                <li><a href="statistics.php">📊 统计分析</a></li>
            </ul>
        </nav>

        <div class="card">
            <div class="card-header">
                <h2>添加学生</h2>
                <a href="index.php" class="btn btn-primary">返回列表</a>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                    <div class="form-group">
                        <label for="student_id">学号 <span style="color: red;">*</span></label>
                        <input type="text" id="student_id" name="student_id" class="form-control" 
                               value="<?php echo htmlspecialchars($_POST['student_id'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="name">姓名 <span style="color: red;">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" 
                               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="gender">性别</label>
                        <select id="gender" name="gender" class="form-control">
                            <option value="男" <?php echo ($_POST['gender'] ?? '') === '男' ? 'selected' : ''; ?>>男</option>
                            <option value="女" <?php echo ($_POST['gender'] ?? '') === '女' ? 'selected' : ''; ?>>女</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="birth_date">出生日期</label>
                        <input type="date" id="birth_date" name="birth_date" class="form-control" 
                               value="<?php echo htmlspecialchars($_POST['birth_date'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="phone">联系电话</label>
                        <input type="tel" id="phone" name="phone" class="form-control" 
                               value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" placeholder="请输入手机号码">
                    </div>

                    <div class="form-group">
                        <label for="email">电子邮箱</label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" placeholder="example@email.com">
                    </div>

                    <div class="form-group">
                        <label for="class_name">班级</label>
                        <input type="text" id="class_name" name="class_name" class="form-control" 
                               value="<?php echo htmlspecialchars($_POST['class_name'] ?? ''); ?>" placeholder="例如：计算机 1 班">
                    </div>

                    <div class="form-group">
                        <label for="major">专业</label>
                        <input type="text" id="major" name="major" class="form-control" 
                               value="<?php echo htmlspecialchars($_POST['major'] ?? ''); ?>" placeholder="例如：计算机科学与技术">
                    </div>

                    <div class="form-group">
                        <label for="enrollment_year">入学年份</label>
                        <select id="enrollment_year" name="enrollment_year" class="form-control">
                            <?php for ($year = $currentYear; $year >= $currentYear - 10; $year--): ?>
                                <option value="<?php echo $year; ?>" <?php echo ($_POST['enrollment_year'] ?? $currentYear) == $year ? 'selected' : ''; ?>>
                                    <?php echo $year; ?>年
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status">状态</label>
                        <select id="status" name="status" class="form-control">
                            <option value="1" <?php echo ($_POST['status'] ?? 1) == 1 ? 'selected' : ''; ?>>在读</option>
                            <option value="2" <?php echo ($_POST['status'] ?? 1) == 2 ? 'selected' : ''; ?>>休学</option>
                            <option value="3" <?php echo ($_POST['status'] ?? 1) == 3 ? 'selected' : ''; ?>>毕业</option>
                            <option value="4" <?php echo ($_POST['status'] ?? 1) == 4 ? 'selected' : ''; ?>>退学</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">家庭住址</label>
                    <textarea id="address" name="address" class="form-control" rows="3" 
                              placeholder="请输入详细住址"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                </div>

                <div style="text-align: center; margin-top: 30px;">
                    <button type="submit" class="btn btn-success" style="padding: 12px 40px; font-size: 16px;">➕ 确认添加</button>
                    <a href="index.php" class="btn btn-warning" style="padding: 12px 40px; font-size: 16px;">取消</a>
                </div>
            </form>
        </div>

        <div class="footer">
            <p>&copy; 2024 学生管理系统 | Student Management System</p>
        </div>
    </div>
</body>
</html>
