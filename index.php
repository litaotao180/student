<?php
/**
 * 学生管理系统 - 首页
 * 显示学生列表
 */

require_once '../config/database.php';
require_once '../includes/Student.php';

$studentModel = new Student($pdo);

// 获取分页参数
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// 获取学生数据
$students = $studentModel->getAll($page, $limit, $search);
$totalCount = $studentModel->getTotalCount($search);
$totalPages = ceil($totalCount / $limit);

// 状态映射
$statusMap = [
    1 => ['text' => '在读', 'class' => 'badge-success'],
    2 => ['text' => '休学', 'class' => 'badge-warning'],
    3 => ['text' => '毕业', 'class' => 'badge-info'],
    4 => ['text' => '退学', 'class' => 'badge-danger']
];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>学生管理系统 - 首页</title>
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
                <h2>学生列表</h2>
                <a href="student_add.php" class="btn btn-primary">➕ 添加学生</a>
            </div>

            <!-- 搜索框 -->
            <form method="GET" class="search-box">
                <input type="text" name="search" placeholder="搜索学号、姓名、班级或专业..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-primary">🔍 搜索</button>
                <?php if (!empty($search)): ?>
                    <a href="index.php" class="btn btn-warning">清空</a>
                <?php endif; ?>
            </form>

            <!-- 学生表格 -->
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>学号</th>
                            <th>姓名</th>
                            <th>性别</th>
                            <th>班级</th>
                            <th>专业</th>
                            <th>联系电话</th>
                            <th>状态</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($students)): ?>
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 30px;">
                                    <p style="color: #888;">暂无学生数据</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['gender']); ?></td>
                                    <td><?php echo htmlspecialchars($student['class_name'] ?: '-'); ?></td>
                                    <td><?php echo htmlspecialchars($student['major'] ?: '-'); ?></td>
                                    <td><?php echo htmlspecialchars($student['phone'] ?: '-'); ?></td>
                                    <td>
                                        <span class="badge <?php echo $statusMap[$student['status']]['class']; ?>">
                                            <?php echo $statusMap[$student['status']]['text']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="student_view.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-primary">查看</a>
                                        <a href="student_edit.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-warning">编辑</a>
                                        <a href="student_delete.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('确定要删除该学生吗？')">删除</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- 分页 -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=1&search=<?php echo urlencode($search); ?>">首页</a>
                        <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">上一页</a>
                    <?php else: ?>
                        <span class="disabled">首页</span>
                        <span class="disabled">上一页</span>
                    <?php endif; ?>

                    <?php
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    for ($i = $startPage; $i <= $endPage; $i++):
                    ?>
                        <?php if ($i == $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">下一页</a>
                        <a href="?page=<?php echo $totalPages; ?>&search=<?php echo urlencode($search); ?>">末页</a>
                    <?php else: ?>
                        <span class="disabled">下一页</span>
                        <span class="disabled">末页</span>
                    <?php endif; ?>
                </div>
                <p style="text-align: center; margin-top: 15px; color: #888;">
                    共 <?php echo $totalCount; ?> 条记录，第 <?php echo $page; ?>/<?php echo $totalPages; ?> 页
                </p>
            <?php endif; ?>
        </div>

        <div class="footer">
            <p>&copy; 2024 学生管理系统 | Student Management System</p>
        </div>
    </div>
</body>
</html>
