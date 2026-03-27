<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Check if student is logged in
requireRole('student');

// Get current student's name and section
$currentStudent = getCurrentUserName();
$currentSection = $_SESSION['section'] ?? null;

// Get all approved grades
$allApprovedGrades = getGradesByStatus('approved');

// Filter to show ONLY current student's grades
$studentGrades = [];
foreach ($allApprovedGrades as $grade) {
    if ($grade['student_name'] === $currentStudent) {
        $studentGrades[] = $grade;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Approved Grades - Grades & Assessment System</title>
    <link rel="stylesheet" href="css/font-awesome-local.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-pattern"></div>
    <!-- Header -->
    <header class="header-green text-white px-8 py-4 shadow-md">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <i class="fas fa-eyes" style="font-size: 1.5rem; animation: bounce 2s infinite;"></i>
                <div>
                    <h1 style="font-size: 1.5rem; font-weight: bold; letter-spacing: 0.05em; margin: 0;">MY GRADES</h1>
                    <small style="font-size: 0.875rem; opacity: 0.9;">Welcome, <?php echo htmlspecialchars($currentStudent); ?> | <?php echo htmlspecialchars($currentSection); ?></small>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <button onclick="window.print()" class="btn btn-secondary" style="background: rgba(255,255,255,0.2); color: white; border: none; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    <i class="fas fa-print"></i> Print
                </button>
                <a href="index.php?logout=1" style="padding: 0.5rem 1rem; background: rgba(255,255,255,0.2); border: none; border-radius: 8px; color: white; text-decoration: none; cursor: pointer; font-weight: 600; transition: all 0.3s;" onmouseover="this.style.backgroundColor='rgba(255,255,255,0.3)'" onmouseout="this.style.backgroundColor='rgba(255,255,255,0.2)'">
                    <i class="fas fa-arrow-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container" style="margin-top: 2rem; margin-bottom: 3rem;">
        <div class="card">
            <h2><i class="fas fa-check-circle"></i> Your Approved Grades</h2>
            <p style="color: var(--gray-600); margin-top: 0.5rem;">View your finalized grades and performance statistics.</p>

            <?php if (empty($studentGrades)): ?>
                <div class="alert alert-info" style="margin-top: 1rem;">
                    <i class="fas fa-info-circle"></i>
                    <span>No approved grades available yet. Check back soon!</span>
                </div>
            <?php else: ?>
                    <!-- Grades Table -->
                    <div class="card" style="margin-top: 2rem;">
                        <h3><i class="fas fa-table"></i> Grade Details</h3>
                        
                        <div class="table-responsive" style="margin-top: 1rem;">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Grade</th>
                                        <th>Status</th>
                                        <th>Performance</th>
                                        <th>Submitted Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($studentGrades as $grade): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($grade['subject']); ?></td>
                                            <td><strong style="font-size: 1.25rem;"><?php echo $grade['grade']; ?></strong></td>
                                            <td><span class="badge badge-success"><?php echo $grade['status']; ?></span></td>
                                            <td>
                                                <?php 
                                                $gradeValue = $grade['grade'];
                                                if ($gradeValue >= 90) $performance = 'Excellent';
                                                elseif ($gradeValue >= 80) $performance = 'Very Good';
                                                elseif ($gradeValue >= 70) $performance = 'Good';
                                                elseif ($gradeValue >= 60) $performance = 'Satisfactory';
                                                else $performance = 'Needs Improvement';
                                                ?>
                                                <span style="padding: 0.25rem 0.75rem; border-radius: 6px; background: var(--gray-100); font-size: 0.875rem;">
                                                    <?php echo $performance; ?>
                                                </span>
                                            </td>
                                            <td style="font-size: 0.875rem;"><?php echo date('M d, Y', strtotime($grade['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div style="margin-top: 1.5rem; padding: 1rem; background: var(--gray-50); border-radius: 12px;">
                            <h4 style="margin-bottom: 0.5rem;">Grade Scale</h4>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; font-size: 0.875rem;">
                                <div>90-100: <strong>Excellent (A)</strong></div>
                                <div>80-89: <strong>Very Good (B)</strong></div>
                                <div>70-79: <strong>Good (C)</strong></div>
                                <div>60-69: <strong>Satisfactory (D)</strong></div>
                                <div>Below 60: <strong>Needs Improvement (F)</strong></div>
                            </div>
                        </div>

                        <div style="margin-top: 1.5rem;">
                            <button onclick="window.print()" class="btn btn-primary">
                                <i class="fas fa-print"></i> Print Grades
                            </button>
                        </div>
                    </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
