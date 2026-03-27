<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireRole('registrar');

$tab = $_GET['tab'] ?? 'verification';
$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'approve_grade':
                $result = updateGradeStatus($_POST['grade_id'] ?? '', 'approved');
                $message = $result['message'];
                $messageType = $result['success'] ? 'success' : 'danger';
                break;

            case 'reject_grade':
                $result = updateGradeStatus($_POST['grade_id'] ?? '', 'rejected');
                $message = $result['message'];
                $messageType = $result['success'] ? 'success' : 'danger';
                break;

            case 'approve_section':
                // Bulk approve all pending grades for a section/period
                $section = $_POST['section'] ?? '';
                $period = $_POST['period'] ?? '';
                $approvedCount = 0;
                
                if (!empty($section) && !empty($period)) {
                    $pendingGrades = getGradesByStatus('pending');
                    foreach ($pendingGrades as $grade) {
                        if ($grade['section'] === $section && $grade['period'] === $period) {
                            $result = updateGradeStatus($grade['id'], 'approved');
                            if ($result['success']) {
                                $approvedCount++;
                            }
                        }
                    }
                    $message = "✓ Successfully approved $approvedCount grade(s) for $section - $period!";
                    $messageType = 'success';
                } else {
                    $message = 'ERROR: Section and period are required.';
                    $messageType = 'danger';
                }
                break;

            case 'approve_request':
                $result = updateRequestStatus($_POST['request_id'] ?? '', 'approved');
                $message = $result['message'];
                $messageType = $result['success'] ? 'success' : 'danger';
                break;

            case 'reject_request':
                $result = updateRequestStatus($_POST['request_id'] ?? '', 'rejected');
                $message = $result['message'];
                $messageType = $result['success'] ? 'success' : 'danger';
                break;
        }
    }
}

$pendingGrades = getGradesByStatus('pending');
$approvedGrades = getGradesByStatus('approved');
$rejectedGrades = getGradesByStatus('rejected');
$stats = getGradeStatistics();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Module - Grades & Assessment</title>
    <link rel="stylesheet" href="css/font-awesome-local.css">
    <link rel="stylesheet" href="css/enhanced-style.css">
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-pattern"></div>
    <!-- Header -->
    <!-- Header -->
    <header class="header-green text-white px-8 py-4 shadow-md">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <i class="fas fa-user-tie" style="font-size: 1.5rem; animation: bounce 2s infinite;"></i>
                <h1 style="font-size: 1.5rem; font-weight: bold; letter-spacing: 0.05em; margin: 0;">REGISTRAR MODULE</h1>
            </div>
            <div style="display: flex; align-items: center; gap: 1.5rem;">
                <!-- Navigation -->
                <nav style="display: flex; gap: 1.5rem; font-size: 0.875rem; font-weight: 500;">
                    <a href="main.php" style="border-bottom: 2px solid transparent; padding-bottom: 0.25rem; text-decoration: none; color: inherit; cursor: pointer;" onmouseover="this.style.borderBottomColor='white'" onmouseout="this.style.borderBottomColor='transparent'">Home</a>
                    <a href="dashboard.php" style="border-bottom: 2px solid transparent; padding-bottom: 0.25rem; text-decoration: none; color: inherit; cursor: pointer;" onmouseover="this.style.borderBottomColor='white'" onmouseout="this.style.borderBottomColor='transparent'">Dashboard</a>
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
                                    <i class="fas fa-user-tie"></i>
                                    Registrar
                                </span>
                            </small>
                        </div>
                        <div style="padding: 0.5rem;">
                            <a href="main.php" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; color: #374151; text-decoration: none; border-radius: 8px; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#f3f4f6'" onmouseout="this.style.backgroundColor='transparent'">
                                <i class="fas fa-home" style="width: 1rem;"></i>
                                Home
                            </a>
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

    <!-- Main Content -->
    <main class="container" style="margin-top: 2rem; margin-bottom: 3rem;">
        <!-- Message Alert -->
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <span><?php echo htmlspecialchars($message); ?></span>
            </div>
        <?php endif; ?>

        <!-- Grade Verification Workflow Progress -->
        <div class="progress-steps">
            <a href="registrar.php?tab=verification" class="step-arrow <?php echo $tab === 'verification' ? 'active' : ''; ?>" style="text-decoration: none; color: inherit;">
                <i class="fas fa-circle-check"></i> Verify
            </a>
            <a href="registrar.php?tab=requests" class="step-arrow <?php echo $tab === 'requests' ? 'active' : ''; ?>" style="text-decoration: none; color: inherit;">
                <i class="fas fa-file-lines"></i> Requests
            </a>
            <a href="registrar.php?tab=reports" class="step-arrow <?php echo $tab === 'reports' ? 'active' : ''; ?>" style="text-decoration: none; color: inherit;">
                <i class="fas fa-chart-line"></i> Reports
            </a>
        </div>

        <!-- Grade Verification Tab -->
        <?php if ($tab === 'verification'): ?>
            <div class="dashboard-grid">
                <div class="card">
                    <h3><i class="fas fa-hourglass-start"></i> Pending Review</h3>
                    <div class="card-stat">
                        <div style="flex: 1;">
                            <div class="card-stat-value"><?php echo count($pendingGrades); ?></div>
                            <div class="card-stat-label">Awaiting decision</div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <h3><i class="fas fa-circle-check"></i> Approved</h3>
                    <div class="card-stat">
                        <div style="flex: 1;">
                            <div class="card-stat-value"><?php echo count($approvedGrades); ?></div>
                            <div class="card-stat-label">Already verified</div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <h3><i class="fas fa-xmark"></i> Rejected</h3>
                    <div class="card-stat">
                        <div style="flex: 1;">
                            <div class="card-stat-value"><?php echo count($rejectedGrades); ?></div>
                            <div class="card-stat-label">Sent back for revision</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Grades for Approval -->
            <div class="card" style="margin-top: 2rem;">
                <h2><i class="fas fa-clipboard-list"></i> Grades Pending Approval</h2>
                
                <?php if (empty($pendingGrades)): ?>
                    <div class="alert alert-info" style="margin-top: 1rem;">
                        <i class="fas fa-check-circle"></i>
                        <span>No pending grades. All grades have been processed.</span>
                    </div>
                <?php else: ?>
                    <?php
                    // Group pending grades by section and period
                    $groupedGrades = [];
                    foreach ($pendingGrades as $grade) {
                        $key = $grade['section'] . '|' . $grade['period'];
                        if (!isset($groupedGrades[$key])) {
                            $groupedGrades[$key] = [
                                'section' => $grade['section'],
                                'period' => $grade['period'],
                                'subject' => $grade['subject'],
                                'grades' => []
                            ];
                        }
                        $groupedGrades[$key]['grades'][] = $grade;
                    }
                    ?>
                    
                    <?php foreach ($groupedGrades as $group): ?>
                    <div style="margin-bottom: 2rem; padding: 1.5rem; background: #f9fafb; border-radius: 12px; border-left: 4px solid #3b82f6;">
                        <!-- Section Header with Bulk Approve Button -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                            <div>
                                <h3 style="margin: 0; color: #1f2937;"><?php echo htmlspecialchars($group['section']); ?> - <?php echo htmlspecialchars($group['period']); ?> Period</h3>
                                <p style="margin: 0.5rem 0 0 0; color: #6b7280; font-size: 0.875rem;">
                                    <?php echo htmlspecialchars($group['subject']); ?> (<?php echo count($group['grades']); ?> students)
                                </p>
                            </div>
                            
                            <!-- Bulk Approve Button -->
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="approve_section">
                                <input type="hidden" name="section" value="<?php echo htmlspecialchars($group['section']); ?>">
                                <input type="hidden" name="period" value="<?php echo htmlspecialchars($group['period']); ?>">
                                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                                    <i class="fas fa-check-double"></i> Approve All (<?php echo count($group['grades']); ?>)
                                </button>
                            </form>
                        </div>
                        
                        <!-- Individual Grades Table -->
                        <div class="table-responsive">
                            <table style="width: 100%; background: white;">
                                <thead>
                                    <tr style="border-bottom: 2px solid #e5e7eb;">
                                        <th style="padding: 0.75rem; text-align: left;">Student Name</th>
                                        <th style="padding: 0.75rem; text-align: center;">Grade</th>
                                        <th style="padding: 0.75rem; text-align: right;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($group['grades'] as $grade): ?>
                                    <tr style="border-bottom: 1px solid #e5e7eb;">
                                        <td style="padding: 0.75rem;">
                                            <div style="font-weight: 500;"><?php echo htmlspecialchars($grade['student_name']); ?></div>
                                            <div style="font-size: 0.75rem; color: #6b7280;"><?php echo htmlspecialchars($grade['student_id']); ?></div>
                                        </td>
                                        <td style="padding: 0.75rem; text-align: center;">
                                            <strong style="font-size: 1.1rem;"><?php echo $grade['grade']; ?></strong>
                                        </td>
                                        <td style="padding: 0.75rem; text-align: right;">
                                            <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="approve_grade">
                                                    <input type="hidden" name="grade_id" value="<?php echo $grade['id']; ?>">
                                                    <button type="submit" class="btn btn-success btn-xs">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="reject_grade">
                                                    <input type="hidden" name="grade_id" value="<?php echo $grade['id']; ?>">
                                                    <button type="submit" class="btn btn-danger btn-xs">
                                                        <i class="fas fa-xmark"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- All Approved Grades -->
            <div class="card" style="margin-top: 2rem;">
                <h3><i class="fas fa-check-circle"></i> Approved Grades</h3>
                <?php if (empty($approvedGrades)): ?>
                    <p style="color: var(--gray-600); margin-top: 1rem;">No approved grades yet.</p>
                <?php else: ?>
                    <div class="table-responsive" style="margin-top: 1rem;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Subject</th>
                                    <th>Grade</th>
                                    <th>Submitted By</th>
                                    <th>Approved Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($approvedGrades as $grade): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($grade['student_name']); ?></td>
                                        <td><?php echo htmlspecialchars($grade['subject']); ?></td>
                                        <td><strong><?php echo $grade['grade']; ?></strong></td>
                                        <td><?php echo htmlspecialchars($grade['created_by']); ?></td>
                                        <td style="font-size: 0.875rem;"><?php echo date('M d, Y', strtotime($grade['updated_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        <!-- Correction Requests Tab -->
        <?php elseif ($tab === 'requests'): ?>
            <div class="card">
                <h2><i class="fas fa-file-lines"></i> Grade Correction Requests</h2>
                <p style="color: var(--gray-600); margin-top: 0.5rem;">Review and approve or reject correction requests from teachers.</p>

                <?php
                $allRequests = loadRequests();
                $pendingRequests = array_filter($allRequests, function($r) { return $r['status'] === 'pending'; });
                $approvedRequests = array_filter($allRequests, function($r) { return $r['status'] === 'approved'; });
                $rejectedRequests = array_filter($allRequests, function($r) { return $r['status'] === 'rejected'; });
                ?>

                <!-- Pending Requests -->
                <div style="margin-top: 1.5rem;">
                    <h3 style="color: var(--gray-800); margin-bottom: 1rem;">
                        <i class="fas fa-hourglass-start"></i> Pending Requests (<?php echo count($pendingRequests); ?>)
                    </h3>

                    <?php if (empty($pendingRequests)): ?>
                        <p style="color: var(--gray-600); padding: 1rem; background: var(--gray-50); border-radius: 12px;">No pending correction requests.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Subject</th>
                                        <th>Current</th>
                                        <th>Reason</th>
                                        <th>Requested By</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pendingRequests as $request): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($request['student_name']); ?></td>
                                            <td><?php echo htmlspecialchars($request['subject']); ?></td>
                                            <td><?php echo $request['current_grade']; ?></td>
                                            <td title="<?php echo htmlspecialchars($request['reason']); ?>">
                                                <?php echo htmlspecialchars(substr($request['reason'], 0, 40) . (strlen($request['reason']) > 40 ? '...' : '')); ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($request['requested_by']); ?></td>
                                            <td>
                                                <div style="display: flex; gap: 0.5rem;">
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="action" value="approve_request">
                                                        <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                                        <button type="submit" class="btn btn-success btn-xs" title="Approve - Allow teacher to edit">
                                                            <i class="fas fa-check"></i> Allow
                                                        </button>
                                                    </form>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="action" value="reject_request">
                                                        <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                                        <button type="submit" class="btn btn-danger btn-xs">
                                                            <i class="fas fa-xmark"></i> Deny
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Approved Requests -->
                <div style="margin-top: 2rem;">
                    <h3 style="color: var(--gray-800); margin-bottom: 1rem;">
                        <i class="fas fa-check-circle"></i> Approved Requests
                    </h3>

                    <?php if (empty($approvedRequests)): ?>
                        <p style="color: var(--gray-600); padding: 1rem; background: var(--gray-50); border-radius: 12px;">No approved requests yet.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Subject</th>
                                        <th>Original Grade</th>
                                        <th>Requested By</th>
                                        <th>Approved Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($approvedRequests as $request): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($request['student_name']); ?></td>
                                            <td><?php echo htmlspecialchars($request['subject']); ?></td>
                                            <td><?php echo $request['current_grade']; ?></td>
                                            <td><?php echo htmlspecialchars($request['requested_by']); ?></td>
                                            <td style="font-size: 0.875rem;"><?php echo date('M d, Y', strtotime($request['updated_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Rejected Requests -->
                <div style="margin-top: 2rem;">
                    <h3 style="color: var(--gray-800); margin-bottom: 1rem;">
                        <i class="fas fa-circle-xmark"></i> Rejected Requests
                    </h3>

                    <?php if (empty($rejectedRequests)): ?>
                        <p style="color: var(--gray-600); padding: 1rem; background: var(--gray-50); border-radius: 12px;">No rejected requests.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Subject</th>
                                        <th>Grade</th>
                                        <th>Requested By</th>
                                        <th>Rejected Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rejectedRequests as $request): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($request['student_name']); ?></td>
                                            <td><?php echo htmlspecialchars($request['subject']); ?></td>
                                            <td><?php echo $request['current_grade']; ?></td>
                                            <td><?php echo htmlspecialchars($request['requested_by']); ?></td>
                                            <td style="font-size: 0.875rem;"><?php echo date('M d, Y', strtotime($request['updated_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        <!-- Reports Tab -->
        <?php elseif ($tab === 'reports'): ?>
            <div class="card">
                <h2><i class="fas fa-chart-bar"></i> Grade Reports & Summary</h2>
                
                <div class="dashboard-grid" style="margin-top: 1.5rem;">
                    <div class="card">
                        <h3>Total Grades</h3>
                        <div class="card-stat">
                            <div style="flex: 1;">
                                <div class="card-stat-value"><?php echo $stats['total_grades']; ?></div>
                                <div class="card-stat-label">All submitted grades</div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <h3>Approved Count</h3>
                        <div class="card-stat">
                            <div style="flex: 1;">
                                <div class="card-stat-value"><?php echo $stats['approved_count']; ?></div>
                                <div class="card-stat-label">% Completion: <?php echo $stats['total_grades'] > 0 ? round(($stats['approved_count']/$stats['total_grades'])*100, 1) : 0; ?>%</div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <h3>Average Grade</h3>
                        <div class="card-stat">
                            <div style="flex: 1;">
                                <div class="card-stat-value"><?php echo number_format($stats['average_grade'], 2); ?></div>
                                <div class="card-stat-label">For approved grades</div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <h3>Pass/Fail Ratio</h3>
                        <div class="card-stat">
                            <div style="flex: 1;">
                                <div class="card-stat-value" style="color: var(--success);"><?php echo $stats['pass_count']; ?></div>
                                <div class="card-stat-label">Passed (Fail: <?php echo $stats['fail_count']; ?>)</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Summary Statistics -->
                <div style="margin-top: 2rem; padding: 1.5rem; background: var(--gray-50); border-radius: 12px; border-left: 4px solid var(--primary);">
                    <h3 style="margin-bottom: 1rem;">Summary Overview</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div>
                            <div style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.5rem;">Total Grades</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary);"><?php echo $stats['total_grades']; ?></div>
                        </div>
                        <div>
                            <div style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.5rem;">Pending</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: var(--warning);"><?php echo $stats['pending_count']; ?></div>
                        </div>
                        <div>
                            <div style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.5rem;">Approved</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: var(--success);"><?php echo $stats['approved_count']; ?></div>
                        </div>
                        <div>
                            <div style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.5rem;">Rejected</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: var(--danger);"><?php echo $stats['rejected_count']; ?></div>
                        </div>
                    </div>
                </div>

                <!-- Grade Distribution by Subject -->
                <div style="margin-top: 2rem;">
                    <h3 style="margin-bottom: 1rem;">Grade Distribution by Subject</h3>
                    
                    <?php
                    $grades = loadGrades();
                    $subjectStats = [];
                    
                    foreach ($grades as $grade) {
                        if ($grade['status'] === 'approved') {
                            if (!isset($subjectStats[$grade['subject']])) {
                                $subjectStats[$grade['subject']] = ['grades' => [], 'count' => 0, 'average' => 0];
                            }
                            $subjectStats[$grade['subject']]['grades'][] = $grade['grade'];
                            $subjectStats[$grade['subject']]['count']++;
                        }
                    }

                    // Calculate averages
                    foreach ($subjectStats as &$subject) {
                        $subject['average'] = array_sum($subject['grades']) / $subject['count'];
                    }
                    unset($subject);
                    ?>

                    <?php if (!empty($subjectStats)): ?>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Count</th>
                                        <th>Average</th>
                                        <th>Min</th>
                                        <th>Max</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($subjectStats as $subject => $data): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($subject); ?></strong></td>
                                            <td><?php echo $data['count']; ?></td>
                                            <td><?php echo number_format($data['average'], 2); ?></td>
                                            <td><?php echo min($data['grades']); ?></td>
                                            <td><?php echo max($data['grades']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p style="color: var(--gray-600); padding: 1rem; background: var(--gray-50); border-radius: 12px;">No approved grades to analyze.</p>
                    <?php endif; ?>
                </div>

                <!-- Print Button -->
                <div style="margin-top: 2rem;">
                    <button onclick="window.print()" class="btn btn-primary">
                        <i class="fas fa-print"></i> Print Report
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
