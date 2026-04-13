<?php
session_start();

// Check if logged in
if (!isset($_SESSION['parent'])) {
    header('Location: index.php');
    exit;
}

// Load data
$data_file = __DIR__ . '/data.json';
$data = json_decode(file_get_contents($data_file), true);

$parent = $_SESSION['parent'];
$student_id = $parent['student_id'];

// Get student details
$student = null;
foreach ($data['students'] as $s) {
    if ($s['id'] == $student_id) {
        $student = $s;
        break;
    }
}

// Get attendance for this student
$attendance = array_filter($data['attendance'], function($a) use ($student_id) {
    return $a['student_id'] == $student_id;
});

// Get results for this student
$results = array_filter($data['results'], function($r) use ($student_id) {
    return $r['student_id'] == $student_id;
});

// Calculate attendance percentage
$total_days = count($attendance);
$present_days = 0;
foreach ($attendance as $a) {
    if ($a['status'] == 'Present') {
        $present_days++;
    }
}
$attendance_percentage = $total_days > 0 ? round(($present_days / $total_days) * 100) : 0;

// Calculate total marks percentage
$total_marks_obtained = 0;
$total_marks_max = 0;
foreach ($results as $r) {
    $total_marks_obtained += $r['marks'];
    $total_marks_max += $r['total_marks'];
}
$result_percentage = $total_marks_max > 0 ? round(($total_marks_obtained / $total_marks_max) * 100) : 0;

// Get semester - FIXED
if (isset($student['semester'])) {
    $semester = $student['semester'];
} elseif (isset($student['class'])) {
    $semester = $student['class'];
} else {
    $semester = 'N/A';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>ACE Edutrack - <?php echo $student['name']; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5, user-scalable=yes">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: #f5f7f5;
            min-height: 100vh;
        }
        
        .header {
            background: linear-gradient(145deg, #1a472a, #0d2818);
            color: white;
            padding: 20px 20px;
            text-align: center;
            position: relative;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 10px;
        }
        
        .logo-circle {
            background: rgba(255,255,255,0.15);
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .logo-circle span {
            font-size: 30px;
            font-weight: bold;
        }
        
        .logo-text h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 2px;
        }
        
        .logo-text .since {
            font-size: 10px;
            opacity: 0.8;
        }
        
        .header p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .logout-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255,255,255,0.15);
            color: white;
            padding: 8px 20px;
            text-decoration: none;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .logout-btn:hover {
            background: rgba(255,255,255,0.25);
            transform: translateY(-2px);
        }
        
        .container {
            max-width: 1300px;
            margin: -30px auto 40px;
            padding: 0 25px;
        }
        
        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 25px 30px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            flex-wrap: wrap;
            border-left: 5px solid #1a472a;
        }
        
        .avatar {
            width: 85px;
            height: 85px;
            background: linear-gradient(145deg, #1a472a, #0d2818);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            font-weight: bold;
            color: white;
        }
        
        .student-details h2 {
            font-size: 26px;
            color: #1a472a;
            margin-bottom: 8px;
        }
        
        .student-details p {
            color: #555;
            margin: 5px 0;
            font-size: 14px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid #e8ece8;
        }
        
        .stat-value {
            font-size: 34px;
            font-weight: 700;
            color: #1a472a;
        }
        
        .stat-label {
            color: #666;
            font-size: 13px;
            margin-top: 5px;
        }
        
        .two-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid #e8ece8;
        }
        
        .card h3 {
            color: #1a472a;
            font-size: 20px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #e8ece8;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            text-align: left;
            padding: 12px 8px;
            background: #f8faf8;
            color: #1a472a;
            font-weight: 600;
            border-bottom: 2px solid #e0e8e0;
        }
        
        td {
            padding: 12px 8px;
            border-bottom: 1px solid #e8ece8;
            color: #444;
        }
        
        .present {
            color: #28a745;
            font-weight: 600;
            background: #e8f5e8;
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-block;
        }
        
        .absent {
            color: #dc3545;
            font-weight: 600;
            background: #fee;
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-block;
        }
        
        .grade {
            font-weight: 700;
            color: #1a472a;
        }
        
        .announcement-list {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .announcement-item {
            padding: 15px 0;
            border-bottom: 1px solid #e8ece8;
        }
        
        .announcement-item:last-child {
            border-bottom: none;
        }
        
        .announcement-title {
            font-weight: 700;
            color: #1a472a;
            font-size: 16px;
            margin-bottom: 8px;
        }
        
        .announcement-desc {
            color: #555;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 8px;
        }
        
        .announcement-date {
            color: #888;
            font-size: 12px;
        }
        
        .full-width-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-top: 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid #e8ece8;
        }
        
        .footer {
            text-align: center;
            margin-top: 35px;
            padding: 20px;
            color: #888;
            font-size: 12px;
            border-top: 1px solid #e0e8e0;
        }
        
        @media (max-width: 900px) {
            .two-columns {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 0 20px;
            }
            
            .logout-btn {
                position: relative;
                top: 0;
                right: 0;
                display: inline-block;
                margin-top: 15px;
            }
            
            .profile-card {
                flex-direction: column;
                text-align: center;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            
            .stat-value {
                font-size: 28px;
            }
            
            .logo-circle {
                width: 45px;
                height: 45px;
            }
            
            .logo-circle span {
                font-size: 24px;
            }
            
            .logo-text h1 {
                font-size: 22px;
            }
        }
        
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .card {
                padding: 18px;
            }
            
            th, td {
                padding: 8px 5px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
<div class="header">
    <div style="display: flex; align-items: center; justify-content: center; gap: 15px; margin-bottom: 10px;">
        <img src="logo.png" alt="ACE Logo" style="width: 50px; height: auto;">
        <div>
            <h1 style="margin: 0; font-size: 28px;">ACE</h1>
            <div class="since">Since 2007</div>
        </div>
    </div>
    <p>Edutrack - Parent Dashboard</p>
    <a href="logout.php" class="logout-btn">🚪 Logout</a>
</div>
            <p>Edutrack - Parent Dashboard</p>
        <a href="logout.php" class="logout-btn">🚪 Logout</a>
    </div>
    
    <div class="container">
        <!-- Student Profile -->
        <div class="profile-card">
            <div class="avatar"><?php echo substr($student['name'], 0, 1); ?></div>
            <div class="student-details">
                <h2><?php echo $student['name']; ?></h2>
                <p>📚 Semester: <?php echo $semester; ?> | Roll No: <?php echo $student['roll_no']; ?></p>
                <p>📋 Admission: <?php echo $student['admission_no']; ?> | 🎂 DOB: <?php echo date('d M Y', strtotime($student['dob'])); ?></p>
                <p>👨 Father: <?php echo $student['father_name']; ?> | 👩 Mother: <?php echo $student['mother_name']; ?></p>
            </div>
        </div>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo $attendance_percentage; ?>%</div>
                <div class="stat-label">📊 Attendance</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $result_percentage; ?>%</div>
                <div class="stat-label">📝 Overall Marks</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $total_days; ?></div>
                <div class="stat-label">📅 Total Days</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $present_days; ?></div>
                <div class="stat-label">✅ Present</div>
            </div>
        </div>
        
        <!-- Two Column Layout: Attendance + Results -->
        <div class="two-columns">
            <!-- Attendance Card -->
            <div class="card">
                <h3>📊 Attendance Record</h3>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($attendance, 0, 10) as $a): ?>
                            <tr>
                                <td><?php echo date('d M Y', strtotime($a['date'])); ?></td>
                                <td>
                                    <span class="<?php echo strtolower($a['status']); ?>">
                                        <?php echo $a['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Results Card -->
            <div class="card">
                <h3>📝 Exam Results</h3>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Marks</th>
                                <th>Grade</th>
                                <th>Exam Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $r): ?>
                            <tr>
                                <td><strong><?php echo $r['subject']; ?></strong></td>
                                <td><?php echo $r['marks']; ?>/<?php echo $r['total_marks']; ?></td>
                                <td><span class="grade"><?php echo $r['grade']; ?></span></td>
                                <td><?php echo date('d M Y', strtotime($r['exam_date'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Announcements Card -->
        <div class="full-width-card">
            <h3 style="color: #1a472a; font-size: 20px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid #e8ece8; display: flex; align-items: center; gap: 10px;">
                📢 College Announcements
            </h3>
            <div class="announcement-list">
                <?php foreach ($data['announcements'] as $a): ?>
                <div class="announcement-item">
                    <div class="announcement-title"><?php echo $a['title']; ?></div>
                    <div class="announcement-desc"><?php echo $a['description']; ?></div>
                    <div class="announcement-date">📅 <?php echo date('d M Y', strtotime($a['date'])); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p>© <?php echo date('Y'); ?> ACE Engineering College - Edutrack Parent Portal</p>
            <p>Each parent can only view their own child's information. Secure & Private.</p>
        </div>
    </div>
</body>
</html>