<?php
/**
 * 统计分析页面
 */

require_once '../config/database.php';
require_once '../includes/Student.php';

$studentModel = new Student($pdo);
$pdo = $pdo; // 保持变量名一致

// 获取统计数据
// 总人数
$totalStmt = $pdo->query("SELECT COUNT(*) as count FROM students");
$totalStudents = $totalStmt->fetch()['count'];

// 性别分布
$genderStmt = $pdo->query("SELECT gender, COUNT(*) as count FROM students GROUP BY gender");
$genderStats = $genderStmt->fetchAll();

// 状态分布
$statusStmt = $pdo->query("SELECT status, COUNT(*) as count FROM students GROUP BY status");
$statusStats = $statusStmt->fetchAll();

// 年级分布（按入学年份）
$yearStmt = $pdo->query("SELECT enrollment_year, COUNT(*) as count FROM students WHERE enrollment_year IS NOT NULL GROUP BY enrollment_year ORDER BY enrollment_year DESC");
$yearStats = $yearStmt->fetchAll();

// 班级分布
$classStmt = $pdo->query("SELECT class_name, COUNT(*) as count FROM students WHERE class_name IS NOT NULL AND class_name != '' GROUP BY class_name ORDER BY count DESC LIMIT 10");
$classStats = $classStmt->fetchAll();

// 专业分布
$majorStmt = $pdo->query("SELECT major, COUNT(*) as count FROM students WHERE major IS NOT NULL AND major != '' GROUP BY major ORDER BY count DESC LIMIT 10");
$majorStats = $majorStmt->fetchAll();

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
    <title>统计分析 - 学生管理系统</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        .stat-number {
            font-size: 3em;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .stat-label {
            font-size: 1.1em;
            opacity: 0.9;
        }
        .chart-container {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .chart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .chart-item:last-child {
            border-bottom: none;
        }
        .chart-label {
            font-weight: 500;
        }
        .chart-bar {
            flex: 1;
            margin: 0 20px;
            height: 20px;
            background: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
        }
        .chart-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 10px;
            transition: width 0.5s ease;
        }
        .chart-value {
            font-weight: bold;
            min-width: 60px;
            text-align: right;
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
                <h2>📊 统计分析</h2>
            </div>

            <!-- 总览统计 -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $totalStudents; ?></div>
                    <div class="stat-label">学生总数</div>
                </div>
                <?php
                $maleCount = 0;
                $femaleCount = 0;
                foreach ($genderStats as $stat) {
                    if ($stat['gender'] === '男') $maleCount = $stat['count'];
                    if ($stat['gender'] === '女') $femaleCount = $stat['count'];
                }
                ?>
                <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #667eea 100%);">
                    <div class="stat-number"><?php echo $maleCount; ?></div>
                    <div class="stat-label">男生人数</div>
                </div>
                <div class="stat-card" style="background: linear-gradient(135deg, #764ba2 0%, #764ba2 100%);">
                    <div class="stat-number"><?php echo $femaleCount; ?></div>
                    <div class="stat-label">女生人数</div>
                </div>
                <?php
                $inSchoolCount = 0;
                foreach ($statusStats as $stat) {
                    if ($stat['status'] == 1) $inSchoolCount = $stat['count'];
                }
                ?>
                <div class="stat-card" style="background: linear-gradient(135deg, #28a745 0%, #28a745 100%);">
                    <div class="stat-number"><?php echo $inSchoolCount; ?></div>
                    <div class="stat-label">在读人数</div>
                </div>
            </div>

            <!-- 性别分布 -->
            <h3 class="section-title">👥 性别分布</h3>
            <div class="chart-container">
                <?php
                $maxGender = max(array_column($genderStats, 'count')) ?: 1;
                foreach ($genderStats as $stat):
                    $percentage = round(($stat['count'] / $totalStudents) * 100, 1);
                    $barWidth = ($stat['count'] / $maxGender) * 100;
                ?>
                <div class="chart-item">
                    <div class="chart-label"><?php echo htmlspecialchars($stat['gender']); ?></div>
                    <div class="chart-bar">
                        <div class="chart-bar-fill" style="width: <?php echo $barWidth; ?>%;"></div>
                    </div>
                    <div class="chart-value"><?php echo $stat['count']; ?>人 (<?php echo $percentage; ?>%)</div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- 状态分布 -->
            <h3 class="section-title">📈 学生状态分布</h3>
            <div class="chart-container">
                <?php
                $maxStatus = max(array_column($statusStats, 'count')) ?: 1;
                foreach ($statusStats as $stat):
                    $percentage = round(($stat['count'] / $totalStudents) * 100, 1);
                    $barWidth = ($stat['count'] / $maxStatus) * 100;
                    $statusInfo = $statusMap[$stat['status']] ?? ['text' => '未知', 'class' => 'badge-info'];
                ?>
                <div class="chart-item">
                    <div class="chart-label">
                        <span class="badge <?php echo $statusInfo['class']; ?>"><?php echo $statusInfo['text']; ?></span>
                    </div>
                    <div class="chart-bar">
                        <div class="chart-bar-fill" style="width: <?php echo $barWidth; ?>%;"></div>
                    </div>
                    <div class="chart-value"><?php echo $stat['count']; ?>人 (<?php echo $percentage; ?>%)</div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- 年级分布 -->
            <?php if (!empty($yearStats)): ?>
            <h3 class="section-title">🎓 年级分布（按入学年份）</h3>
            <div class="chart-container">
                <?php
                $maxYear = max(array_column($yearStats, 'count')) ?: 1;
                foreach ($yearStats as $stat):
                    $percentage = round(($stat['count'] / $totalStudents) * 100, 1);
                    $barWidth = ($stat['count'] / $maxYear) * 100;
                ?>
                <div class="chart-item">
                    <div class="chart-label"><?php echo htmlspecialchars($stat['enrollment_year']); ?>级</div>
                    <div class="chart-bar">
                        <div class="chart-bar-fill" style="width: <?php echo $barWidth; ?>%;"></div>
                    </div>
                    <div class="chart-value"><?php echo $stat['count']; ?>人 (<?php echo $percentage; ?>%)</div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- 班级分布 -->
            <?php if (!empty($classStats)): ?>
            <h3 class="section-title">🏫 班级人数 TOP 10</h3>
            <div class="chart-container">
                <?php
                $maxClass = max(array_column($classStats, 'count')) ?: 1;
                foreach ($classStats as $stat):
                    $percentage = round(($stat['count'] / $totalStudents) * 100, 1);
                    $barWidth = ($stat['count'] / $maxClass) * 100;
                ?>
                <div class="chart-item">
                    <div class="chart-label"><?php echo htmlspecialchars($stat['class_name']); ?></div>
                    <div class="chart-bar">
                        <div class="chart-bar-fill" style="width: <?php echo $barWidth; ?>%;"></div>
                    </div>
                    <div class="chart-value"><?php echo $stat['count']; ?>人 (<?php echo $percentage; ?>%)</div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- 专业分布 -->
            <?php if (!empty($majorStats)): ?>
            <h3 class="section-title">📚 专业人数 TOP 10</h3>
            <div class="chart-container">
                <?php
                $maxMajor = max(array_column($majorStats, 'count')) ?: 1;
                foreach ($majorStats as $stat):
                    $percentage = round(($stat['count'] / $totalStudents) * 100, 1);
                    $barWidth = ($stat['count'] / $maxMajor) * 100;
                ?>
                <div class="chart-item">
                    <div class="chart-label"><?php echo htmlspecialchars($stat['major']); ?></div>
                    <div class="chart-bar">
                        <div class="chart-bar-fill" style="width: <?php echo $barWidth; ?>%;"></div>
                    </div>
                    <div class="chart-value"><?php echo $stat['count']; ?>人 (<?php echo $percentage; ?>%)</div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

        </div>

        <div class="footer">
            <p>&copy; 2024 学生管理系统 | Student Management System</p>
        </div>
    </div>
</body>
</html>
