<?php
/**
 * 查看学生详情页面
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

// 获取学生信息
$student = $studentModel->getById($id);
if (!$student) {
    header('Location: index.php');
    exit;
}

// 状态映射
$statusMap = [
    1 => ['text' => '在读', 'class' => 'badge-success'],
    2 => ['text' => '休学', 'class' => 'badge-warning'],
    3 => ['text' => '毕业', 'class' => 'badge-info'],
    4 => ['text' => '退学', 'class' => 'badge-danger']
];

// 计算年龄
$age = '';
if (!empty($student['birth_date'])) {
    $birthDate = new DateTime($student['birth_date']);
    $today = new DateTime();
    $age = $today->diff($birthDate)->y . '岁';
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>学生详情 - 学生管理系统</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .detail-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        .detail-label {
            font-size: 13px;
            color: #888;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        .detail-value {
            font-size: 18px;
            color: #333;
            font-weight: 500;
        }
        .section-title {
            font-size: 1.3em;
            color: #667eea;
            margin: 30px 0 15px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
    </style>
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
                <h2>学生详情</h2>
                <div>
                    <a href="student_edit.php?id=<?php echo $id; ?>" class="btn btn-warning">✏️ 编辑</a>
                    <a href="index.php" class="btn btn-primary">返回列表</a>
                </div>
            </div>

            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'success'): ?>
                <div class="alert alert-success">
                    ✅ 操作成功！
                </div>
            <?php endif; ?>

            <!-- 基本信息 -->
            <h3 class="section-title">📝 基本信息</h3>
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">学号</div>
                    <div class="detail-value"><?php echo htmlspecialchars($student['student_id']); ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">姓名</div>
                    <div class="detail-value"><?php echo htmlspecialchars($student['name']); ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">性别</div>
                    <div class="detail-value"><?php echo htmlspecialchars($student['gender']); ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">出生日期</div>
                    <div class="detail-value"><?php echo !empty($student['birth_date']) ? htmlspecialchars($student['birth_date']) : '-'; ?></div>
                </div>

                <?php if ($age): ?>
                <div class="detail-item">
                    <div class="detail-label">年龄</div>
                    <div class="detail-value"><?php echo $age; ?></div>
                </div>
                <?php endif; ?>

                <div class="detail-item">
                    <div class="detail-label">状态</div>
                    <div class="detail-value">
                        <span class="badge <?php echo $statusMap[$student['status']]['class']; ?>">
                            <?php echo $statusMap[$student['status']]['text']; ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- 联系信息 -->
            <h3 class="section-title">📞 联系信息</h3>
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">联系电话</div>
                    <div class="detail-value"><?php echo !empty($student['phone']) ? htmlspecialchars($student['phone']) : '-'; ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">电子邮箱</div>
                    <div class="detail-value"><?php echo !empty($student['email']) ? htmlspecialchars($student['email']) : '-'; ?></div>
                </div>

                <div class="detail-item" style="grid-column: 1 / -1;">
                    <div class="detail-label">家庭住址</div>
                    <div class="detail-value"><?php echo !empty($student['address']) ? htmlspecialchars($student['address']) : '-'; ?></div>
                </div>
            </div>

            <!-- 学业信息 -->
            <h3 class="section-title">📚 学业信息</h3>
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">班级</div>
                    <div class="detail-value"><?php echo !empty($student['class_name']) ? htmlspecialchars($student['class_name']) : '-'; ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">专业</div>
                    <div class="detail-value"><?php echo !empty($student['major']) ? htmlspecialchars($student['major']) : '-'; ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">入学年份</div>
                    <div class="detail-value"><?php echo !empty($student['enrollment_year']) ? htmlspecialchars($student['enrollment_year']) . '年' : '-'; ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">创建时间</div>
                    <div class="detail-value"><?php echo htmlspecialchars($student['created_at']); ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">更新时间</div>
                    <div class="detail-value"><?php echo htmlspecialchars($student['updated_at']); ?></div>
                </div>
            </div>

            <!-- 操作按钮 -->
            <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e0e0;">
                <a href="student_edit.php?id=<?php echo $id; ?>" class="btn btn-warning" style="padding: 12px 40px; font-size: 16px; margin: 0 10px;">✏️ 编辑信息</a>
                <a href="student_delete.php?id=<?php echo $id; ?>" class="btn btn-danger" style="padding: 12px 40px; font-size: 16px; margin: 0 10px;" onclick="return confirm('⚠️ 确定要删除该学生吗？此操作不可恢复！')">🗑️ 删除学生</a>
                <a href="index.php" class="btn btn-primary" style="padding: 12px 40px; font-size: 16px; margin: 0 10px;">📋 返回列表</a>
            </div>
        </div>

        <div class="footer">
            <p>&copy; 2024 学生管理系统 | Student Management System</p>
        </div>
    </div>
</body>
</html>
