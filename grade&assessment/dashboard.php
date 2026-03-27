<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireLogin();

// Block students from accessing dashboard
if (getCurrentRole() === 'student') {
    header('Location: main.php');
    exit;
}

$stats = getGradeStatistics();
$userRole = getCurrentRole();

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
    <title>Dashboard - Grades & Assessment</title>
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
                <i class="fas fa-chart-bar" style="font-size: 1.5rem; animation: bounce 2s infinite;"></i>
                <h1 style="font-size: 1.5rem; font-weight: bold; letter-spacing: 0.05em; margin: 0;">DASHBOARD & STATISTICS</h1>
            </div>
            <div style="display: flex; align-items: center; gap: 1.5rem;">
                <!-- Navigation -->
                <nav style="display: flex; gap: 1.5rem; font-size: 0.875rem; font-weight: 500;">
                    <a href="main.php" style="border-bottom: 2px solid transparent; padding-bottom: 0.25rem; text-decoration: none; color: inherit; cursor: pointer;" onmouseover="this.style.borderBottomColor='white'" onmouseout="this.style.borderBottomColor='transparent'">Home</a>
                    <a href="dashboard.php" style="border-bottom: 2px solid white; padding-bottom: 0.25rem; text-decoration: none; color: inherit;">Dashboard</a>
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
                            <a href="main.php" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; color: #374151; text-decoration: none; border-radius: 8px; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#f3f4f6'" onmouseout="this.style.backgroundColor='transparent'">
                                <i class="fas fa-home" style="width: 1rem;"></i>
                                Home
                            </a>
                            <a href="dashboard.php?logout=1" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; color: #dc2626; text-decoration: none; border-radius: 8px; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#fee2e2'" onmouseout="this.style.backgroundColor='transparent'">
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

    <!-- Main Content -->
    <main class="container" style="margin-top: 2rem; margin-bottom: 3rem;">
        <!-- Workflow Module Arrow Cards -->
        <div class="progress-steps">
            <?php if ($userRole === 'teacher'): ?>
                <a href="teacher.php?tab=encode" class="step-arrow" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-pen-to-square"></i> Encode
                </a>
                <a href="teacher.php?tab=view" class="step-arrow" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-eyes"></i> View
                </a>
                <a href="teacher.php?tab=requests" class="step-arrow" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-file-lines"></i> Requests
                </a>
            <?php else: ?>
                <a href="registrar.php?tab=verification" class="step-arrow" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-circle-check"></i> Verify
                </a>
                <a href="registrar.php?tab=requests" class="step-arrow" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-file-lines"></i> Requests
                </a>
                <a href="registrar.php?tab=reports" class="step-arrow" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-chart-line"></i> Reports
                </a>
            <?php endif; ?>
        </div>

        <!-- Statistics Section -->
        <div style="margin-top: 3rem;">
            <h2 style="text-align: center; margin-bottom: 2rem;"><i class="fas fa-chart-line"></i> System Statistics</h2>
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
                    <div style="flex: 1;">
                        <div class="card-stat-value"><?php echo $stats['approved_count']; ?></div>
                        <div class="card-stat-label">Completed grades</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3><i class="fas fa-hourglass-start"></i> Pending</h3>
                <div class="card-stat">
                    <div style="flex: 1;">
                        <div class="card-stat-value"><?php echo $stats['pending_count']; ?></div>
                        <div class="card-stat-label">Awaiting approval</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3><i class="fas fa-star"></i> Average Grade</h3>
                <div class="card-stat">
                    <div style="flex: 1;">
                        <div class="card-stat-value"><?php echo number_format($stats['average_grade'], 2); ?></div>
                        <div class="card-stat-label">For approved grades</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grade Summary -->
        <div class="card" style="margin-top: 2rem;">
            <h3><i class="fas fa-chart-pie"></i> Grade Summary</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-top: 1rem;">
                <div style="text-align: center; padding: 1rem; background: var(--gray-50); border-radius: 12px;">
                    <div style="font-size: 2rem; font-weight: 700; color: var(--success);"><?php echo $stats['pass_count']; ?></div>
                    <div style="color: var(--gray-600); font-size: 0.875rem;">Passed</div>
                </div>
                <div style="text-align: center; padding: 1rem; background: var(--gray-50); border-radius: 12px;">
                    <div style="font-size: 2rem; font-weight: 700; color: var(--danger);"><?php echo $stats['fail_count']; ?></div>
                    <div style="color: var(--gray-600); font-size: 0.875rem;">Failed</div>
                </div>
                <div style="text-align: center; padding: 1rem; background: var(--gray-50); border-radius: 12px;">
                    <div style="font-size: 2rem; font-weight: 700; color: var(--warning);"><?php echo $stats['rejected_count']; ?></div>
                    <div style="color: var(--gray-600); font-size: 0.875rem;">Rejected</div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
