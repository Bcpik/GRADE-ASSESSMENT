<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireLogin();

$userRole = getCurrentRole();
$stats = getGradeStatistics();

// Get student grades if logged in as student
$studentGrades = [];
$currentStudent = null;
$currentSection = null;
if ($userRole === 'student') {
    $currentStudent = getCurrentUserName();
    $currentSection = $_SESSION['section'] ?? null;
    $allApprovedGrades = getGradesByStatus('approved');
    foreach ($allApprovedGrades as $grade) {
        if ($grade['student_name'] === $currentStudent) {
            $studentGrades[] = $grade;
        }
    }
    
    // Group grades by subject and period
    $gradesBySubject = [];
    foreach ($studentGrades as $grade) {
        $subject = $grade['subject'];
        $period = $grade['period'] ?? 'N/A';
        if (!isset($gradesBySubject[$subject])) {
            $gradesBySubject[$subject] = ['Prelim' => null, 'Midterm' => null, 'Finals' => null, 'grades' => []];
        }
        $gradesBySubject[$subject][$period] = $grade['grade'];
        $gradesBySubject[$subject]['grades'][] = $grade;
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    logoutUser();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grades & Assessment System</title>
    <link rel="stylesheet" href="css/font-awesome-local.css">
    <link rel="stylesheet" href="css/enhanced-style.css">
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-pattern"></div>
    <!-- Header -->
    <header class="header-green text-white px-8 py-4 shadow-md">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <i class="fas fa-graduation-cap" style="font-size: 1.5rem; animation: bounce 2s infinite;"></i>
                <h1 style="font-size: 1.5rem; font-weight: bold; letter-spacing: 0.05em; margin: 0;">GRADES & ASSESSMENT SYSTEM</h1>
            </div>
            <div style="display: flex; align-items: center; gap: 1.5rem;">
                <!-- Navigation -->
                <nav style="display: flex; gap: 1.5rem; font-size: 0.875rem; font-weight: 500;">
                    <a href="main.php" style="border-bottom: 2px solid white; padding-bottom: 0.25rem; text-decoration: none; color: inherit; hover-transition: transform 0.2s;">Home</a>
                </nav>
                
                <!-- User Menu -->
                <div style="position: relative;">
                    <button onclick="toggleUserMenu()" style="display: flex; align-items: center; gap: 0.5rem; background: transparent; border: none; color: white; cursor: pointer; font-weight: 600; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s;">
                        <div style="width: 32px; height: 32px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold;"><?php echo substr(getCurrentUserName(), 0, 2); ?></div>
                        <span style="display: none; margin: 0 0.5rem;"><?php echo htmlspecialchars(getCurrentUserName()); ?></span>
                        <i class="fas fa-chevron-down" style="font-size: 0.75rem;"></i>
                    </button>
                    <div id="userDropdown" style="position: absolute; top: 100%; right: 0; margin-top: 0.5rem; background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); min-width: 250px; display: none; z-index: 50;">
                        <div style="padding: 1rem; border-bottom: 1px solid #e5e7eb;">
                            <div style="font-weight: 600; color: #1f2937;"><?php echo htmlspecialchars(getCurrentUserName()); ?></div>
                            <small style="color: #6b7280; font-size: 0.75rem;">
                                <span style="display: inline-block; padding: 0.25rem 0.5rem; background: #dbeafe; color: #1e40af; border-radius: 4px; margin-top: 0.25rem;">
                                    <i class="fas fa-<?php echo $userRole === 'teacher' ? 'chalkboard-user' : 'user-tie'; ?>"></i>
                                    <?php echo ucfirst($userRole); ?>
                                </span>
                            </small>
                        </div>
                        <div style="padding: 0.5rem;">
                            <a href="main.php?logout=1" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; color: #dc2626; text-decoration: none; border-radius: 8px; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#fee2e2'" onmouseout="this.style.backgroundColor='transparent'">
                                <i class="fas fa-arrow-right-from-bracket" style="width: 1rem;"></i>
                                Sign Out
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <script>
        function toggleUserMenu() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
        }
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const userMenu = event.target.closest('button[onclick="toggleUserMenu()"]');
            if (!userMenu && !dropdown.contains(event.target)) {
                dropdown.style.display = 'none';
            }
        });
    </script>

    <!-- Main Content - Module Navigation & Statistics -->
    <main class="container" style="margin-top: 2rem; margin-bottom: 3rem;">
        <!-- Workflow Module Arrow Cards (Teachers & Registrars) -->
        <?php if ($userRole !== 'student'): ?>
        <div class="progress-steps" style="justify-content: center; gap: 1rem; max-width: 900px; margin-left: auto; margin-right: auto;">
            <?php if ($userRole === 'teacher'): ?>
                <a href="teacher.php?tab=encode" class="step-arrow" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-pen-to-square"></i> Encode Grades
                </a>
                <a href="teacher.php?tab=view" class="step-arrow" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-eyes"></i> View Grades
                </a>
                <a href="teacher.php?tab=requests" class="step-arrow" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-file-lines"></i> Correction Requests
                </a>
            <?php elseif ($userRole === 'registrar'): ?>
                <a href="registrar.php?tab=verification" class="step-arrow" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-circle-check"></i> Verify Grades
                </a>
                <a href="registrar.php?tab=requests" class="step-arrow" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-file-lines"></i> Correction Requests
                </a>
                <a href="registrar.php?tab=reports" class="step-arrow" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-chart-line"></i> Reports
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Student Grades Display (Direct Content) -->
        <?php if ($userRole === 'student'): ?>
        <h2 style="margin-top: 2rem; margin-bottom: 0.5rem;"><i class="fas fa-check-circle"></i> Your Approved Grades</h2>
        <p style="color: var(--gray-600); margin-bottom: 2rem;">Welcome, <?php echo htmlspecialchars($currentStudent); ?> | <?php echo htmlspecialchars($currentSection); ?></p>

        <?php if (empty($gradesBySubject)): ?>
            <div class="alert alert-info" style="margin-top: 1rem;">
                <i class="fas fa-info-circle"></i>
                <span>No approved grades available yet. Check back soon!</span>
            </div>
        <?php else: ?>
            <div class="card">
                <h3><i class="fas fa-table"></i> Grade Details (<?php echo count($gradesBySubject); ?> Subjects)</h3>
                <div class="table-responsive" style="margin-top: 1rem;">
                    <table class="subject-table">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Prelim</th>
                                <th>Midterm</th>
                                <th>Finals</th>
                                <th>Average</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($gradesBySubject as $subject => $periods): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($subject); ?></strong></td>
                                    <td>
                                        <?php if ($periods['Prelim'] !== null): ?>
                                            <strong style="font-size: 1.1rem;"><?php echo $periods['Prelim']; ?></strong>
                                        <?php else: ?>
                                            <span style="color: #9ca3af;">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($periods['Midterm'] !== null): ?>
                                            <strong style="font-size: 1.1rem;"><?php echo $periods['Midterm']; ?></strong>
                                        <?php else: ?>
                                            <span style="color: #9ca3af;">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($periods['Finals'] !== null): ?>
                                            <strong style="font-size: 1.1rem;"><?php echo $periods['Finals']; ?></strong>
                                        <?php else: ?>
                                            <span style="color: #9ca3af;">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $grades = array_filter([$periods['Prelim'], $periods['Midterm'], $periods['Finals']]);
                                        // Only show average when ALL 3 periods are complete
                                        if (count($grades) === 3) {
                                            $average = round(array_sum($grades) / 3, 2);
                                            echo '<strong style="font-size: 1.1rem;">' . $average . '</strong>';
                                        } else {
                                            echo '<span style="color: #9ca3af;">-</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <span class="badge" style="background: #dcfce7; color: #166534; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">Approved</span>
                                    </td>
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
        <?php endif; ?>

        <!-- Statistics Section -->
        <?php if ($userRole !== 'student'): ?>
        <div style="margin-top: 3rem;">
            <h2 style="text-align: center; margin-bottom: 2rem;"><i class="fas fa-chart-line"></i> System Statistics</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                <div class="card">
                    <h3><i class="fas fa-layer-group"></i> Total Grades</h3>
                    <div class="card-stat">
                        <div>
                            <div class="card-stat-value"><?php echo $stats['total_grades']; ?></div>
                            <div class="card-stat-label">All submitted grades</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3><i class="fas fa-check-circle"></i> Approved</h3>
                    <div class="card-stat">
                        <div>
                            <div class="card-stat-value"><?php echo $stats['approved_count']; ?></div>
                            <div class="card-stat-label">Completed grades</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3><i class="fas fa-hourglass-start"></i> Pending</h3>
                    <div class="card-stat">
                        <div>
                            <div class="card-stat-value"><?php echo $stats['pending_count']; ?></div>
                            <div class="card-stat-label">Awaiting approval</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3><i class="fas fa-circle-xmark"></i> Rejected</h3>
                    <div class="card-stat">
                        <div>
                            <div class="card-stat-value"><?php echo $stats['rejected_count']; ?></div>
                            <div class="card-stat-label">Needs correction</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3><i class="fas fa-chart-line"></i> Average Grade</h3>
                    <div class="card-stat">
                        <div>
                            <div class="card-stat-value"><?php echo number_format($stats['average_grade'], 1); ?></div>
                            <div class="card-stat-label">Approved grades only</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3><i class="fas fa-graduation-cap"></i> Pass Rate</h3>
                    <div class="card-stat">
                        <div>
                            <div class="card-stat-value">
                                <?php 
                                $passTotal = $stats['pass_count'] + $stats['fail_count'];
                                if ($passTotal > 0) {
                                    echo round(($stats['pass_count'] / $passTotal) * 100, 1) . '%';
                                } else {
                                    echo '0%';
                                }
                                ?>
                            </div>
                            <div class="card-stat-label">Passing students</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </main>

    <script src="js/app.js"></script>
</body>
</html>
