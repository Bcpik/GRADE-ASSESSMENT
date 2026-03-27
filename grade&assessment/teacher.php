<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireRole('teacher');

$tab = $_GET['tab'] ?? 'encode';
$message = '';
$messageType = '';

// Sample sections with their assigned subjects (one subject per section)
$sectionSubjects = [
    'BSIT 30001' => 'IAS102',
    'BSIT 30002' => 'Database Systems',
    'BSIT 30003' => 'Web Development',
    'BSIT 30004' => 'Data Structures',
    'BSIT 30005' => 'Programming Logic',
    'BSIT 30006' => 'Computer Science',
    'BSIT 30007' => 'Cybersecurity',
    'BSIT 30008' => 'Network Administration',
    'BSIT 30009' => 'Cloud Computing'
];

// Get section list
$sections = array_keys($sectionSubjects);

// Grading periods
$gradingPeriods = ['Prelim', 'Midterm', 'Finals'];

// Grading components
$gradingComponents = [
    ['name' => 'Attendance', 'percentage' => 15],
    ['name' => 'Quizzes', 'percentage' => 15],
    ['name' => 'Assignments', 'percentage' => 15],
    ['name' => 'Exams', 'percentage' => 30],
    ['name' => 'Projects', 'percentage' => 20],
    ['name' => 'Class Activities', 'percentage' => 5]
];

// Get all enrolled students for a section from authentication data
function generateStudentList($section) {
    // Get all users from auth.php and filter by students in this section
    $students = [];
    
    // These are the actual student accounts that exist in the system
    $allStudents = [
        ['id' => 'STU-00001', 'name' => 'Abalos, Aaron', 'email' => 'abalos@student.com', 'rollNumber' => 1],
        ['id' => 'STU-00002', 'name' => 'Abercrombie, Bob', 'email' => 'abercrombie@student.com', 'rollNumber' => 2],
        ['id' => 'STU-00003', 'name' => 'Acosta, Carlos', 'email' => 'acosta@student.com', 'rollNumber' => 3]
    ];
    
    // Filter for this section (all 3 students are in BSIT 30001 by default)
    foreach ($allStudents as $student) {
        $students[] = $student;
    }
    
    return $students;
}

// Get students based on selected section
$selectedSection = $_POST['section'] ?? $_GET['section'] ?? null;
$selectedPeriod = $_POST['grading_period'] ?? $_GET['period'] ?? null;
// Automatically get subject from section mapping (no need to select)
$selectedSubject = $selectedSection && isset($sectionSubjects[$selectedSection]) ? $sectionSubjects[$selectedSection] : null;
$students = $selectedSection ? generateStudentList($selectedSection) : [];

// Handle grade submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_component_grades') {
    // For single student submission from the table
    $students = generateStudentList($_POST['section'] ?? '');
    $section = $_POST['section'] ?? '';
    $period = $_POST['grading_period'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $savedCount = 0;
    $totalErrorCount = 0;
    
    foreach ($students as $student) {
        $rollNumber = $student['rollNumber'];
        $studentId = $student['id'];
        
        // Get grades using rollNumber (as form uses rollNumber for inputs)
        // Check if value exists AND is not empty string
        $attendance = (!empty($_POST['grade_' . $rollNumber . '_attendance'])) ? floatval($_POST['grade_' . $rollNumber . '_attendance']) : -1;
        $quizzes = (!empty($_POST['grade_' . $rollNumber . '_quizzes'])) ? floatval($_POST['grade_' . $rollNumber . '_quizzes']) : -1;
        $assignments = (!empty($_POST['grade_' . $rollNumber . '_assignments'])) ? floatval($_POST['grade_' . $rollNumber . '_assignments']) : -1;
        $exams = (!empty($_POST['grade_' . $rollNumber . '_exams'])) ? floatval($_POST['grade_' . $rollNumber . '_exams']) : -1;
        $projects = (!empty($_POST['grade_' . $rollNumber . '_projects'])) ? floatval($_POST['grade_' . $rollNumber . '_projects']) : -1;
        $activities = (!empty($_POST['grade_' . $rollNumber . '_class_activities'])) ? floatval($_POST['grade_' . $rollNumber . '_class_activities']) : -1;
        
        // Only save if student has ALL grades entered (none can be -1)
        if ($attendance >= 0 && $quizzes >= 0 && $assignments >= 0 && $exams >= 0 && $projects >= 0 && $activities >= 0) {
            // Calculate total grade from components
            $totalGrade = ($attendance * 0.15) + ($quizzes * 0.15) + ($assignments * 0.15) + ($exams * 0.30) + ($projects * 0.20) + ($activities * 0.05);
            
            $gradeData = [
                'Attendance' => $attendance,
                'Quizzes' => $quizzes,
                'Assignments' => $assignments,
                'Exams' => $exams,
                'Projects' => $projects,
                'Class Activities' => $activities
            ];
            
            // Save the comprehensive grade record
            $result = saveGrade(
                $student['name'],
                $subject,
                $totalGrade,
                'draft',
                null,
                $section,
                $period,
                $gradeData,
                $studentId
            );
            
            if ($result['success']) {
                $savedCount++;
            } else {
                $totalErrorCount++;
            }
        }
    }
    
    // Show results message
    if ($savedCount > 0) {
        $message = "✓ Successfully saved $savedCount grade(s)!";
        $messageType = 'success';
        // Redirect back after brief moment
        header('Refresh: 2; url=teacher.php?tab=encode&section=' . urlencode($section) . '&period=' . urlencode($period));
    } else {
        $message = 'ERROR: No valid grades were filled in to save. Please enter all 6 components for each student.';
        $messageType = 'danger';
        // Redirect to clear POST data (prevents form re-submission on refresh)
        header('Refresh: 3; url=teacher.php?tab=encode');
        exit;
    }
    
    // Preserve section and period from POST
    if (empty($selectedSection)) {
        $selectedSection = $_POST['section'] ?? '';
    }
    if (empty($selectedPeriod)) {
        $selectedPeriod = $_POST['grading_period'] ?? '';
    }
}

// Handle submit all grades for approval (to registrar) - saves and submits in one action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit_all_approval') {
    $section = $_POST['section'] ?? '';
    $period = $_POST['grading_period'] ?? '';  // Match the hidden input name
    $subject = isset($sectionSubjects[$section]) ? $sectionSubjects[$section] : '';
    
    if (empty($section)) {
        $message = 'ERROR: Please select a section.';
        $messageType = 'danger';
        // Redirect to clear POST data
        header('Refresh: 3; url=teacher.php?tab=encode');
        exit;
    } elseif (empty($period)) {
        $message = 'ERROR: Please select a grading period.';
        $messageType = 'danger';
        // Redirect to clear POST data
        header('Refresh: 3; url=teacher.php?tab=encode');
        exit;
    } else {
        // First, save all grades directly as 'pending' in one action
        $students = generateStudentList($section);
        $savedCount = 0;
        $totalErrorCount = 0;
        
        foreach ($students as $student) {
            $rollNumber = $student['rollNumber'];
            $studentId = $student['id'];
            
            // Get grades from form data
            $attendance = (!empty($_POST['grade_' . $rollNumber . '_attendance'])) ? floatval($_POST['grade_' . $rollNumber . '_attendance']) : -1;
            $quizzes = (!empty($_POST['grade_' . $rollNumber . '_quizzes'])) ? floatval($_POST['grade_' . $rollNumber . '_quizzes']) : -1;
            $assignments = (!empty($_POST['grade_' . $rollNumber . '_assignments'])) ? floatval($_POST['grade_' . $rollNumber . '_assignments']) : -1;
            $exams = (!empty($_POST['grade_' . $rollNumber . '_exams'])) ? floatval($_POST['grade_' . $rollNumber . '_exams']) : -1;
            $projects = (!empty($_POST['grade_' . $rollNumber . '_projects'])) ? floatval($_POST['grade_' . $rollNumber . '_projects']) : -1;
            $activities = (!empty($_POST['grade_' . $rollNumber . '_class_activities'])) ? floatval($_POST['grade_' . $rollNumber . '_class_activities']) : -1;
            
            // Only save if student has ALL grades entered
            if ($attendance >= 0 && $quizzes >= 0 && $assignments >= 0 && $exams >= 0 && $projects >= 0 && $activities >= 0) {
                // Calculate total grade
                $totalGrade = ($attendance * 0.15) + ($quizzes * 0.15) + ($assignments * 0.15) + ($exams * 0.30) + ($projects * 0.20) + ($activities * 0.05);
                
                $gradeData = [
                    'Attendance' => $attendance,
                    'Quizzes' => $quizzes,
                    'Assignments' => $assignments,
                    'Exams' => $exams,
                    'Projects' => $projects,
                    'Class Activities' => $activities
                ];
                
                // Save directly as 'pending' (skip draft stage)
                $result = saveGrade(
                    $student['name'],
                    $subject,
                    $totalGrade,
                    'pending',  // Save directly as pending, not draft
                    null,
                    $section,
                    $period,
                    $gradeData,
                    $studentId
                );
                
                if ($result['success']) {
                    $savedCount++;
                } else {
                    $totalErrorCount++;
                }
            }
        }
        
        // Show results
        if ($savedCount > 0) {
            $message = "✓ Successfully submitted $savedCount grade(s) for registrar approval!";
            $messageType = 'success';
            // Redirect back
            header('Refresh: 2; url=teacher.php?tab=encode&section=' . urlencode($section) . '&period=' . urlencode($period));
        } else {
            $message = 'ERROR: No valid grades were filled in to submit. Please enter all 6 components for each student.';
            $messageType = 'danger';
            // Redirect to clear POST data
            header('Refresh: 3; url=teacher.php?tab=encode');
            exit;
        }
    }
}

// Handle grade correction request submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'request_correction') {
    $gradeId = $_POST['grade_id'] ?? '';
    $reason = $_POST['reason'] ?? '';
    
    if (empty($gradeId)) {
        $message = 'ERROR: Please select a grade to correct.';
        $messageType = 'danger';
    } elseif (empty($reason)) {
        $message = 'ERROR: Please provide a reason for the correction.';
        $messageType = 'danger';
    } else {
        $result = createCorrectionRequest($gradeId, $reason);
        if ($result['success']) {
            $message = $result['message'];
            $messageType = 'success';
        } else {
            $message = 'ERROR: ' . $result['message'];
            $messageType = 'danger';
        }
    }
}

$myGrades = getGradesByTeacher();
$myDrafts = array_filter($myGrades, function($g) { return $g['status'] === 'draft'; });
$myPending = array_filter($myGrades, function($g) { return $g['status'] === 'pending'; });
$myApproved = array_filter($myGrades, function($g) { return $g['status'] === 'approved'; });
$myRejected = array_filter($myGrades, function($g) { return $g['status'] === 'rejected'; });
$hasPending = !empty($myPending);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Module - Grades & Assessment</title>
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
                <i class="fas fa-chalkboard-teacher" style="font-size: 1.5rem; animation: bounce 2s infinite;"></i>
                <h1 style="font-size: 1.5rem; font-weight: bold; letter-spacing: 0.05em; margin: 0;">TEACHER MODULE</h1>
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
                                    <i class="fas fa-chalkboard-teacher"></i>
                                    Teacher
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
        /**
         * Save section and period selection to sessionStorage for persistence
         */
        function saveSectionSelection() {
            const section = document.getElementById('section').value;
            if (section) {
                sessionStorage.setItem('selectedSection', section);
            }
        }

        function savePeriodSelection() {
            const period = document.getElementById('grading_period').value;
            if (period) {
                sessionStorage.setItem('selectedPeriod', period);
            }
        }

        /**
         * Restore section and period selection from sessionStorage on page load
         */
        document.addEventListener('DOMContentLoaded', function() {
            const savedSection = sessionStorage.getItem('selectedSection');
            const savedPeriod = sessionStorage.getItem('selectedPeriod');
            
            // Clear if switching tabs away from encode
            if (document.querySelector('#sectionForm') === null) {
                sessionStorage.removeItem('selectedSection');
                sessionStorage.removeItem('selectedPeriod');
            }
        });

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
            <div class="alert alert-<?php echo $messageType; ?>" id="messageAlert" style="animation: slideDown 0.3s ease;">
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <span><?php echo htmlspecialchars($message); ?></span>
            </div>
        <?php endif; ?>

        <!-- Show success message if returning from successful save -->
        <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const successMsg = document.createElement('div');
                    successMsg.className = 'alert alert-success';
                    successMsg.id = 'successAlert';
                    successMsg.style.animation = 'slideDown 0.3s ease, successPop 0.5s ease';
                    successMsg.innerHTML = '<i class="fas fa-check-circle"></i><span> Grade saved successfully! You can now encode another student.</span>';
                    
                    const mainContent = document.querySelector('main');
                    mainContent.insertBefore(successMsg, mainContent.firstChild);
                    
                    // Auto-dismiss success message after 4 seconds
                    setTimeout(() => {
                        successMsg.style.opacity = '0';
                        successMsg.style.transform = 'translateY(-20px)';
                        successMsg.style.transition = 'all 0.3s ease';
                        setTimeout(() => {
                            successMsg.remove();
                            // Clean up URL
                            window.history.replaceState({}, document.title, window.location.pathname + window.location.search.replace('&success=1', ''));
                        }, 300);
                    }, 4000);
                });
            </script>
        <?php endif; ?>

        <!-- Warning for pending grades -->
        <?php if ($hasPending): ?>
            <div class="alert alert-warning">
                <i class="fas fa-info-circle"></i>
                <span>You have <?php echo count($myPending); ?> pending grade(s) awaiting registrar approval. Cannot submit new grades until they are processed.</span>
            </div>
        <?php endif; ?>

        <!-- Grade Workflow Progress -->
        <div class="progress-steps">
            <a href="teacher.php?tab=encode" class="step-arrow <?php echo $tab === 'encode' ? 'active' : ''; ?>" style="text-decoration: none; color: inherit;">
                <i class="fas fa-pen-to-square"></i> Encode
            </a>
            <a href="teacher.php?tab=view" class="step-arrow <?php echo $tab === 'view' ? 'active' : ''; ?>" style="text-decoration: none; color: inherit;">
                <i class="fas fa-eyes"></i> View
            </a>
            <a href="teacher.php?tab=requests" class="step-arrow <?php echo $tab === 'requests' ? 'active' : ''; ?>" style="text-decoration: none; color: inherit;">
                <i class="fas fa-file-lines"></i> Requests
            </a>
        </div>

        <?php if ($tab === 'encode'): ?>
            <!-- Step 1: Section Selection & Grading Period -->
            <div class="card">
                <h2><i class="fas fa-sitemap"></i> Select Section & Grading Period</h2>
                
                <form method="POST" style="margin-top: 1.5rem;" id="sectionForm">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
                        <!-- Section Selection -->
                        <div class="form-group">
                            <label for="section">
                                <i class="fas fa-sitemap"></i> Select Section <span class="required">*</span>
                            </label>
                            <select id="section" name="section" onchange="saveSectionSelection(); this.form.submit()" required>
                                <option value="">-- Choose a Section --</option>
                                <?php foreach ($sections as $sec): ?>
                                    <option value="<?php echo htmlspecialchars($sec); ?>" <?php echo ($selectedSection === $sec) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($sec); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Subject Display (Auto-assigned based on Section) -->
                        <?php if ($selectedSection && $selectedSubject): ?>
                        <div class="form-group">
                            <label for="subject_display">
                                <i class="fas fa-book"></i> Subject <span class="required">*</span>
                            </label>
                            <div id="subject_display" style="padding: 12px 16px; background: #f3f4f6; border: 2px solid #e5e7eb; border-radius: 12px; font-weight: 600; color: #374151;">
                                <?php echo htmlspecialchars($selectedSubject); ?>
                            </div>
                        </div>
                        
                        <!-- Grading Period Selection -->
                        <div class="form-group">
                            <label for="grading_period">
                                <i class="fas fa-calendar-alt"></i> Grading Period <span class="required">*</span>
                            </label>
                            <select id="grading_period" name="grading_period" onchange="savePeriodSelection(); document.getElementById('period_submit').click()" required>
                                <option value="">-- Choose Grading Period --</option>
                                <?php foreach ($gradingPeriods as $period): ?>
                                    <option value="<?php echo htmlspecialchars($period); ?>" <?php echo ($selectedPeriod === $period) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($period); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                    </div>
                    <button type="submit" id="period_submit" style="display: none;"></button>
                </form>
            </div>

            <!-- Step 2: Student List & Component Grading Table -->
            <?php if ($selectedSection && $selectedSubject && $selectedPeriod): ?>
            <div class="card" style="margin-top: 2rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <div>
                        <h3 style="margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-table"></i> Grade Encoding Table
                        </h3>
                        <p style="color: #6b7280; margin: 0.5rem 0; font-size: 0.875rem;">
                            <?php echo htmlspecialchars($selectedSection); ?> - <?php echo htmlspecialchars($selectedSubject); ?> - <?php echo htmlspecialchars($selectedPeriod); ?> Period 
                            <strong>(<?php echo count($students); ?> Students)</strong>
                        </p>
                    </div>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <button type="button" onclick="saveAllGrades()" class="btn btn-primary" style="padding: 10px 20px; font-size: 0.875rem;">
                            <i class="fas fa-save"></i> Save All Grades
                        </button>
                    </div>
                </div>

                <!-- Grade Encoding Table -->
                <form id="gradeTableForm" method="POST" class="grade-encoding-wrapper">
                    <table class="grade-encoding-table">
                        <thead>
                            <tr>
                                <th>
                                    <i class="fas fa-user"></i>
                                    <span class="component-label">Student Name</span>
                                </th>
                                <th>
                                    <i class="fas fa-clipboard-check"></i>
                                    <span class="component-label">Attendance</span>
                                    <span class="component-percentage">(15%)</span>
                                </th>
                                <th>
                                    <i class="fas fa-pen-fancy"></i>
                                    <span class="component-label">Quizzes</span>
                                    <span class="component-percentage">(15%)</span>
                                </th>
                                <th>
                                    <i class="fas fa-tasks"></i>
                                    <span class="component-label">Assignments</span>
                                    <span class="component-percentage">(15%)</span>
                                </th>
                                <th>
                                    <i class="fas fa-book"></i>
                                    <span class="component-label">Exams</span>
                                    <span class="component-percentage">(30%)</span>
                                </th>
                                <th>
                                    <i class="fas fa-lightbulb"></i>
                                    <span class="component-label">Projects</span>
                                    <span class="component-percentage">(20%)</span>
                                </th>
                                <th>
                                    <i class="fas fa-shapes"></i>
                                    <span class="component-label">Activities</span>
                                    <span class="component-percentage">(5%)</span>
                                </th>
                                <th>
                                    <i class="fas fa-star"></i>
                                    <span class="component-label">Final Grade</span>
                                    <span class="component-percentage">Calculated</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $index => $student): ?>
                            <tr>
                                <!-- Student Name and ID -->
                                <td>
                                    <span class="student-name"><?php echo htmlspecialchars($student['name']); ?></span>
                                    <span class="student-id"><?php echo htmlspecialchars($student['id']); ?> | Roll: <?php echo $student['rollNumber']; ?></span>
                                </td>

                                <!-- Attendance Input -->
                                <td style="text-align: center;">
                                    <input type="number" 
                                           name="grade_<?php echo $student['rollNumber']; ?>_attendance"
                                           placeholder="0-100" 
                                           min="0" 
                                           max="100" 
                                           step="0.5"
                                           onchange="calculateFinalGrade(<?php echo $student['rollNumber']; ?>)"
                                           class="grade-input">
                                </td>

                                <!-- Quizzes Input -->
                                <td style="text-align: center;">
                                    <input type="number" 
                                           name="grade_<?php echo $student['rollNumber']; ?>_quizzes"
                                           placeholder="0-100" 
                                           min="0" 
                                           max="100" 
                                           step="0.5"
                                           onchange="calculateFinalGrade(<?php echo $student['rollNumber']; ?>)"
                                           class="grade-input">
                                </td>

                                <!-- Assignments Input -->
                                <td style="text-align: center;">
                                    <input type="number" 
                                           name="grade_<?php echo $student['rollNumber']; ?>_assignments"
                                           placeholder="0-100" 
                                           min="0" 
                                           max="100" 
                                           step="0.5"
                                           onchange="calculateFinalGrade(<?php echo $student['rollNumber']; ?>)"
                                           class="grade-input">
                                </td>

                                <!-- Exams Input -->
                                <td style="text-align: center;">
                                    <input type="number" 
                                           name="grade_<?php echo $student['rollNumber']; ?>_exams"
                                           placeholder="0-100" 
                                           min="0" 
                                           max="100" 
                                           step="0.5"
                                           onchange="calculateFinalGrade(<?php echo $student['rollNumber']; ?>)"
                                           class="grade-input">
                                </td>

                                <!-- Projects Input -->
                                <td style="text-align: center;">
                                    <input type="number" 
                                           name="grade_<?php echo $student['rollNumber']; ?>_projects"
                                           placeholder="0-100" 
                                           min="0" 
                                           max="100" 
                                           step="0.5"
                                           onchange="calculateFinalGrade(<?php echo $student['rollNumber']; ?>)"
                                           class="grade-input">
                                </td>

                                <!-- Activities Input -->
                                <td style="text-align: center;">
                                    <input type="number" 
                                           name="grade_<?php echo $student['rollNumber']; ?>_class_activities"
                                           placeholder="0-100" 
                                           min="0" 
                                           max="100" 
                                           step="0.5"
                                           onchange="calculateFinalGrade(<?php echo $student['rollNumber']; ?>)"
                                           class="grade-input">
                                </td>

                                <!-- Final Grade Display -->
                                <td>
                                    <div id="final_grade_<?php echo $student['rollNumber']; ?>" class="final-grade-display">
                                        -
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <!-- Hidden inputs for form submission (OUTSIDE loop) -->
                    <input type="hidden" name="section" id="hiddenSection" value="<?php echo htmlspecialchars($selectedSection); ?>">
                    <input type="hidden" name="subject" value="<?php echo htmlspecialchars($selectedSubject); ?>">
                    <input type="hidden" name="grading_period" id="hiddenGradingPeriod" value="<?php echo htmlspecialchars($selectedPeriod); ?>">
                    <input type="hidden" name="action" value="save_component_grades" id="formAction">
                </form>

                <!-- Action Buttons -->
                <div class="grade-encoding-actions">
                    <button type="button" onclick="submitAllGrades('submit')" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Submit All for Approval
                    </button>
                    <button type="button" onclick="clearAllGrades()" class="btn btn-outline">
                        <i class="fas fa-redo"></i> Clear Table
                    </button>
                </div>

                <!-- Grading Components Legend -->
                <div class="grade-legend">
                    <h4>
                        <i class="fas fa-info-circle"></i> Grading Components & Weights
                    </h4>
                    <div class="grade-legend-items">
                        <?php foreach ($gradingComponents as $component): ?>
                        <div class="grade-legend-item">
                            <div class="grade-legend-item-name">
                                <?php echo htmlspecialchars($component['name']); ?>
                            </div>
                            <div class="grade-legend-item-percentage">
                                <?php echo $component['percentage']; ?>%
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- My Recent Encodings -->
            <div class="card" style="margin-top: 2rem;">
                <h3><i class="fas fa-file-alt"></i> My Grade Encodings (<?php echo count($myDrafts); ?> Draft, <?php echo count($myPending); ?> Pending)</h3>
                <?php if (empty($myDrafts) && empty($myPending)): ?>
                    <p style="color: #6b7280; margin-top: 1rem; text-align: center;">
                        <i class="fas fa-inbox" style="font-size: 2rem; opacity: 0.5;"></i><br>
                        No grade encodings yet. Select a section and grading period to start encoding grades.
                    </p>
                <?php else: ?>
                    <div class="table-responsive" style="margin-top: 1rem;">
                        <table class="subject-table">
                            <thead>
                                <tr>
                                    <th>Student ID</th>
                                    <th>Section</th>
                                    <th>Period</th>
                                    <th>Grade</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_merge($myDrafts, $myPending) as $grade): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($grade['student_name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($grade['subject'] ?? 'N/A'); ?></td>
                                        <td><span class="badge" style="background: #dbeafe; color: #1e40af; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">
                                            <?php echo htmlspecialchars($grade['period'] ?? 'N/A'); ?></span></td>
                                        <td><strong><?php echo number_format($grade['grade'], 2); ?></strong></td>
                                        <td>
                                            <span class="badge" style="padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600;
                                                background: <?php echo ($grade['status'] === 'draft' ? '#fef3c7; color: #92400e;' : '#dcfce7; color: #166534;'); ?>">
                                                <?php echo ucfirst($grade['status']); ?>
                                            </span>
                                        </td>
                                        <td style="font-size: 0.875rem; color: #6b7280;">
                                            <?php echo date('M d, H:i', strtotime($grade['created_at'])); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        <!-- View Grades Tab -->
        <?php elseif ($tab === 'view'): ?>
            <div style="display: flex; gap: 1.5rem; margin: 0.5rem 0 2rem 0; flex-wrap: nowrap;">
                <div class="card" style="flex: 1; min-width: 140px;">
                    <h3><i class="fas fa-check"></i> Approved</h3>
                    <div class="card-stat">
                        <div style="flex: 1;">
                            <div class="card-stat-value"><?php echo count($myApproved); ?></div>
                            <div class="card-stat-label">Finalized grades</div>
                        </div>
                    </div>
                </div>
                <div class="card" style="flex: 1; min-width: 140px;">
                    <h3><i class="fas fa-hourglass-start"></i> Pending</h3>
                    <div class="card-stat">
                        <div style="flex: 1;">
                            <div class="card-stat-value"><?php echo count($myPending); ?></div>
                            <div class="card-stat-label">Under review</div>
                        </div>
                    </div>
                </div>
                <div class="card" style="flex: 1; min-width: 140px;">
                    <h3><i class="fas fa-xmark"></i> Rejected</h3>
                    <div class="card-stat">
                        <div style="flex: 1;">
                            <div class="card-stat-value"><?php echo count($myRejected); ?></div>
                            <div class="card-stat-label">Need revision</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Approved Grades -->
            <div class="card" style="margin-top: 2rem;">
                <h3><i class="fas fa-check-circle"></i> Approved Grades</h3>
                <?php if (empty($myApproved)): ?>
                    <p style="color: var(--gray-600); margin-top: 1rem;">No approved grades yet.</p>
                <?php else: ?>
                    <div class="table-responsive" style="margin-top: 1rem;">
                        <table>
                            <thead>
                                <tr>
                                    <th style="padding: 1.5rem 1rem;">Student Name</th>
                                    <th style="padding: 1.5rem 1rem;">Grade</th>
                                    <th style="padding: 1.5rem 1rem;">Approved Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($myApproved as $grade): ?>
                                    <tr>
                                        <td style="padding: 1.5rem 1rem;"><?php echo htmlspecialchars($grade['student_name']); ?></td>
                                        <td style="padding: 1.5rem 1rem;"><strong><?php echo $grade['grade']; ?></strong></td>
                                        <td style="padding: 1.5rem 1rem; font-size: 0.875rem;"><?php echo date('M d, Y', strtotime($grade['updated_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pending Grades -->
            <div class="card" style="margin-top: 2rem;">
                <h3><i class="fas fa-hourglass-start"></i> Pending Approval</h3>
                <?php if (empty($myPending)): ?>
                    <p style="color: var(--gray-600); margin-top: 1rem;">No pending grades.</p>
                <?php else: ?>
                    <div class="table-responsive" style="margin-top: 1rem;">
                        <table>
                            <thead>
                                <tr>
                                    <th style="padding: 1.5rem 1rem;">Student Name</th>
                                    <th style="padding: 1.5rem 1rem;">Grade</th>
                                    <th style="padding: 1.5rem 1rem;">Submitted</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($myPending as $grade): ?>
                                    <tr>
                                        <td style="padding: 1.5rem 1rem;"><?php echo htmlspecialchars($grade['student_name']); ?></td>
                                        <td style="padding: 1.5rem 1rem;"><strong><?php echo $grade['grade']; ?></strong></td>
                                        <td style="padding: 1.5rem 1rem; font-size: 0.875rem;"><?php echo date('M d, H:i', strtotime($grade['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Rejected Grades -->
            <div class="card" style="margin-top: 2rem;">
                <h3><i class="fas fa-exclamation-circle"></i> Rejected Grades</h3>
                <?php if (empty($myRejected)): ?>
                    <p style="color: var(--gray-600); margin-top: 1rem;">No rejected grades.</p>
                <?php else: ?>
                    <div class="table-responsive" style="margin-top: 1rem;">
                        <table>
                            <thead>
                                <tr>
                                    <th style="padding: 1.5rem 1rem;">Student Name</th>
                                    <th style="padding: 1.5rem 1rem;">Grade</th>
                                    <th style="padding: 1.5rem 1rem;">Rejected Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($myRejected as $grade): ?>
                                    <tr>
                                        <td style="padding: 1.5rem 1rem;"><?php echo htmlspecialchars($grade['student_name']); ?></td>
                                        <td style="padding: 1.5rem 1rem;"><strong><?php echo $grade['grade']; ?></strong></td>
                                        <td style="padding: 1.5rem 1rem; font-size: 0.875rem;"><?php echo date('M d, Y', strtotime($grade['updated_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <p style="color: var(--gray-600); margin-top: 1rem; font-size: 0.875rem;">
                        <i class="fas fa-info-circle"></i> Rejected grades can be re-submitted after revision.
                    </p>
                <?php endif; ?>
            </div>

        <!-- Requests Tab -->
        <?php elseif ($tab === 'requests'): ?>
            <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $messageType; ?>" style="margin-bottom: 1.5rem;">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <h2><i class="fas fa-exclamation-circle"></i> Request Grade Correction</h2>
                <p style="color: var(--gray-600); margin-top: 0.5rem;">Submit a correction request for an approved grade. The registrar will review and either approve or reject your request.</p>

                <?php 
                $approvedForRequest = array_filter($myApproved);
                if (!empty($approvedForRequest)): 
                ?>
                    <form method="POST" style="margin-top: 1.5rem;">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                            <div class="form-group">
                                <label for="correction_section">Select Section <span class="required">*</span></label>
                                <select id="correction_section" name="section" required onchange="filterGradesBySection()">
                                    <option value="">-- Choose a section --</option>
                                    <?php foreach ($sections as $section): ?>
                                        <option value="<?php echo htmlspecialchars($section); ?>"><?php echo htmlspecialchars($section); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="correction_period">Grading Period <span class="required">*</span></label>
                                <select id="correction_period" name="period" required onchange="filterGradesBySection()">
                                    <option value="">-- Choose a period --</option>
                                    <?php foreach ($gradingPeriods as $period): ?>
                                        <option value="<?php echo htmlspecialchars($period); ?>"><?php echo htmlspecialchars($period); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="grade_id">Select Student Grade <span class="required">*</span></label>
                                <select id="grade_id" name="grade_id" required>
                                    <option value="">-- Choose section and period first --</option>
                                    <?php foreach ($approvedForRequest as $grade): ?>
                                        <option value="<?php echo $grade['id']; ?>" data-section="<?php echo isset($grade['section']) ? htmlspecialchars($grade['section']) : ''; ?>" data-period="<?php echo isset($grade['period']) ? htmlspecialchars($grade['period']) : ''; ?>" style="display: none;">
                                            <?php echo htmlspecialchars($grade['student_name']) . ' (Grade: ' . $grade['grade'] . ')'; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group" style="grid-column: 1 / -1;">
                                <label for="reason">Reason for Correction <span class="required">*</span></label>
                                <textarea id="reason" name="reason" placeholder="Explain why you need to correct this grade..." rows="4" required style="padding: 12px 16px; border: 2px solid var(--gray-200); border-radius: 12px; font-family: inherit; font-size: 0.9375rem; resize: vertical;"></textarea>
                            </div>
                        </div>

                        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                            <button type="submit" name="action" value="request_correction" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Submit Request
                            </button>
                        </div>
                    </form>

                    <script>
                        /**
                         * Filter grade options based on selected section and period
                         */
                        function filterGradesBySection() {
                            const selectedSection = document.getElementById('correction_section').value;
                            const selectedPeriod = document.getElementById('correction_period').value;
                            const gradeSelect = document.getElementById('grade_id');
                            const options = gradeSelect.querySelectorAll('option');
                            
                            // Show/hide options based on selected section and period
                            options.forEach(option => {
                                if (option.value === '') {
                                    option.style.display = 'block'; // Always show the placeholder
                                } else {
                                    const optionSection = option.getAttribute('data-section');
                                    const optionPeriod = option.getAttribute('data-period');
                                    
                                    if (selectedSection && selectedPeriod && 
                                        optionSection === selectedSection && 
                                        optionPeriod === selectedPeriod) {
                                        option.style.display = 'block';
                                    } else {
                                        option.style.display = 'none';
                                    }
                                }
                            });
                            
                            // Reset grade selection
                            gradeSelect.value = '';
                        }
                    </script>
                <?php else: ?>
                    <div class="alert alert-info" style="margin-top: 1rem;">
                        <i class="fas fa-info-circle"></i>
                        <span>No approved grades to request corrections for. Submit and get your grades approved first.</span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- My Pending Requests -->
            <div class="card" style="margin-top: 2rem;">
                <h3><i class="fas fa-list"></i> My Correction Requests</h3>
                <?php 
                $allRequests = loadRequests();
                $myRequests = array_filter($allRequests, function($r) { 
                    return $r['requested_by'] === getCurrentUser(); 
                });

                if (empty($myRequests)): 
                ?>
                    <p style="color: var(--gray-600); margin-top: 1rem;">No correction requests yet.</p>
                <?php else: ?>
                    <div class="table-responsive" style="margin-top: 1rem;">
                        <table>
                            <thead>
                                <tr>
                                    <th style="padding: 1.5rem 1rem;">Student</th>
                                    <th style="padding: 1.5rem 1rem;">Subject</th>
                                    <th style="padding: 1.5rem 1rem;">Current Grade</th>
                                    <th style="padding: 1.5rem 1rem;">Reason</th>
                                    <th style="padding: 1.5rem 1rem;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($myRequests as $request): ?>
                                    <tr>
                                        <td style="padding: 1.5rem 1rem;"><?php echo htmlspecialchars($request['student_name']); ?></td>
                                        <td style="padding: 1.5rem 1rem;"><?php echo htmlspecialchars($request['subject']); ?></td>
                                        <td style="padding: 1.5rem 1rem;"><strong><?php echo $request['current_grade']; ?></strong></td>
                                        <td style="padding: 1.5rem 1rem;"><?php echo htmlspecialchars(substr($request['reason'], 0, 50) . (strlen($request['reason']) > 50 ? '...' : '')); ?></td>
                                        <td style="padding: 1.5rem 1rem;"><span class="badge badge-<?php echo $request['status'] === 'pending' ? 'warning' : ($request['status'] === 'approved' ? 'success' : 'danger'); ?>"><?php echo $request['status']; ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>

    <script>
        // Grading component weights
        const componentWeights = {
            'attendance': 0.20,
            'quizzes': 0.20,
            'assignments': 0.20,
            'exams': 0.30,
            'class_activities': 0.10
        };

        /**
         * Calculate final grade for a student based on component scores
         */
        function calculateFinalGrade(rollNumber) {
            const attendance = parseFloat(document.querySelector(`input[name="grade_${rollNumber}_attendance"]`)?.value) || 0;
            const quizzes = parseFloat(document.querySelector(`input[name="grade_${rollNumber}_quizzes"]`)?.value) || 0;
            const assignments = parseFloat(document.querySelector(`input[name="grade_${rollNumber}_assignments"]`)?.value) || 0;
            const exams = parseFloat(document.querySelector(`input[name="grade_${rollNumber}_exams"]`)?.value) || 0;
            const projects = parseFloat(document.querySelector(`input[name="grade_${rollNumber}_projects"]`)?.value) || 0;
            const activities = parseFloat(document.querySelector(`input[name="grade_${rollNumber}_class_activities"]`)?.value) || 0;

            const finalGradeCell = document.getElementById(`final_grade_${rollNumber}`);
            
            // Check if all fields have values
            if (attendance && quizzes && assignments && exams && projects && activities) {
                const finalGrade = (attendance * 0.15) + (quizzes * 0.15) + (assignments * 0.15) + (exams * 0.30) + (projects * 0.20) + (activities * 0.05);
                const gradeDisplay = finalGrade.toFixed(2);
                
                // Set color based on grade
                let color = '#16a34a'; // Default green
                if (finalGrade < 60) {
                    color = '#dc2626'; // Red for failing
                } else if (finalGrade < 75) {
                    color = '#f59e0b'; // Orange for warning
                } else if (finalGrade < 85) {
                    color = '#0ea5e9'; // Blue
                }
                
                finalGradeCell.style.color = color;
                finalGradeCell.textContent = gradeDisplay;
                finalGradeCell.style.fontSize = '1.5rem';
            } else {
                finalGradeCell.textContent = '-';
                finalGradeCell.style.color = '#9ca3af';
                finalGradeCell.style.fontSize = '1.25rem';
            }
        }

        /**
         * Submit all grades from the table for registrar approval
         */
        function submitAllGrades(saveType) {
            const form = document.getElementById('gradeTableForm');
            const inputs = form.querySelectorAll('input[type="number"]');
            
            let gradeCount = 0;
            let emptyCount = 0;
            
            inputs.forEach(input => {
                if (input.value.trim() !== '') {
                    gradeCount++;
                } else {
                    emptyCount++;
                }
            });
            
            // Check if NO grades are entered at all
            if (gradeCount === 0) {
                alert('❌ Error: Please enter at least some grades before submitting.');
                return;
            }
            
            // All fields must be complete before submitting
            if (emptyCount > 0) {
                const incompleteStudents = Math.ceil(emptyCount / 6);
                alert(`❌ Error: ${incompleteStudents} student(s) have incomplete grades.\n\nAll 6 components must be filled for each student to submit for approval.`);
                return;
            }
            
            // Get values from hidden inputs in the form (which are always populated)
            const sectionValue = document.getElementById('hiddenSection')?.value || '';
            const periodValue = document.getElementById('hiddenGradingPeriod')?.value || '';
            
            if (!sectionValue || !periodValue) {
                alert('❌ Error: Please select both Section and Grading Period before submitting.');
                return;
            }
            
            // Change form action and submit
            const actionInput = document.getElementById('formAction');
            actionInput.value = 'submit_all_approval';
            
            // Disable button with loading state
            const submitBtn = event.target;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner" style="animation: spin 1s linear infinite;"></i> Submitting...';
            submitBtn.style.opacity = '0.6';
            
            // Submit the form
            form.submit();
        }

        /**
         * Clear all grade inputs in the table
         */
        function clearAllGrades() {
            const confirmed = confirm('Are you sure you want to clear all grades? This cannot be undone.');
            if (!confirmed) return;
            
            const form = document.getElementById('gradeTableForm');
            const inputs = form.querySelectorAll('input[type="number"]');
            
            inputs.forEach(input => {
                input.value = '';
                input.style.borderColor = '#e5e7eb';
            });
            
            // Clear all final grade displays
            const finalGrades = form.querySelectorAll('[id^="final_grade_"]');
            finalGrades.forEach(elem => {
                elem.textContent = '-';
                elem.style.color = '#9ca3af';
            });
        }

        /**
         * Toggle the grading form for a specific student
         */
        function toggleGradingForm(rollNumber) {
            const form = document.getElementById('form_' + rollNumber);
            const arrow = document.getElementById('arrow_' + rollNumber);
            
            if (form && arrow) {
                if (form.style.display === 'none' || form.style.display === '') {
                    form.style.display = 'block';
                    arrow.style.transform = 'rotate(180deg)';
                } else {
                    form.style.display = 'none';
                    arrow.style.transform = 'rotate(0deg)';
                }
            }
        }

        /**
         * Initialize table with real-time validation
         */
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('gradeTableForm');
            if (!form) return;
            
            const inputs = form.querySelectorAll('input[type="number"]');
            
            inputs.forEach(input => {
                // Real-time validation
                input.addEventListener('input', function() {
                    const value = this.value.trim();
                    
                    if (value === '') {
                        this.style.borderColor = '#e5e7eb';
                        this.style.backgroundColor = '#ffffff';
                    } else {
                        const numValue = parseFloat(value);
                        if (isNaN(numValue) || numValue < 0 || numValue > 100) {
                            this.style.borderColor = '#ef4444';
                            this.style.backgroundColor = '#fee2e2';
                        } else {
                            this.style.borderColor = '#22c55e';
                            this.style.backgroundColor = '#f0fdf4';
                        }
                    }
                });
                
                // Clamp value to 0-100 on blur
                input.addEventListener('blur', function() {
                    if (this.value !== '') {
                        let value = parseFloat(this.value);
                        if (value < 0) {
                            this.value = 0;
                        } else if (value > 100) {
                            this.value = 100;
                        }
                        // Re-validate after clamping
                        this.dispatchEvent(new Event('input'));
                    }
                });
                
                // Update final grade on change
                input.addEventListener('change', function() {
                    const match = this.name.match(/grade_(\d+)_/);
                    if (match) {
                        calculateFinalGrade(match[1]);
                    }
                });
            });
        });

        /**
         * Save section selection to sessionStorage
         */
        function saveSectionSelection() {
            const section = document.getElementById('section').value;
            if (section) {
                sessionStorage.setItem('selectedSection', section);
            }
        }

        /**
         * Save subject selection to sessionStorage
         */
        function saveSubjectSelection() {
            const subject = document.getElementById('subject').value;
            if (subject) {
                sessionStorage.setItem('selectedSubject', subject);
            }
        }

        /**
         * Save period selection to sessionStorage
         */
        function savePeriodSelection() {
            const period = document.getElementById('grading_period').value;
            if (period) {
                sessionStorage.setItem('selectedPeriod', period);
            }
        }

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

        // Grade form submission handler
        function handleGradeSubmit(e) {
            event.preventDefault();
            event.stopPropagation();

            const form = event.target;
            const inputs = form.querySelectorAll('input[name^="component_"]');
            let isValid = true;
            const emptyFields = [];

            // Validate all component fields are filled and within range
            inputs.forEach(input => {
                const value = input.value.trim();
                
                if (value === '') {
                    input.style.borderColor = '#ef4444';
                    input.style.backgroundColor = '#fee2e2';
                    emptyFields.push(input.previousElementSibling.textContent.trim());
                    isValid = false;
                } else {
                    const numValue = parseFloat(value);
                    if (isNaN(numValue) || numValue < 0 || numValue > 100) {
                        input.style.borderColor = '#ef4444';
                        input.style.backgroundColor = '#fee2e2';
                        isValid = false;
                    } else {
                        input.style.borderColor = '#e5e7eb';
                        input.style.backgroundColor = '#ffffff';
                    }
                }
            });

            if (!isValid) {
                const fieldList = emptyFields.length > 0 ? emptyFields.join(', ') : 'one or more';
                alert('Please fill in all grade components with values between 0 and 100.\\n\\nMissing or invalid: ' + fieldList);
                return false;
            }

            // Prevent double submission
            if (isSubmitting) {
                alert('Please wait, your grade is being saved...');
                return false;
            }

            isSubmitting = true;

            // Disable submit buttons to prevent double-click
            const submitButtons = form.querySelectorAll('button[type="submit"]');
            submitButtons.forEach(btn => {
                btn.disabled = true;
                btn.style.opacity = '0.6';
                btn.style.cursor = 'not-allowed';
            });

            // Show saving indicator
            const cancelBtn = form.querySelector('button[type="button"]');
            const originalText = submitButtons[0].innerHTML;
            submitButtons[0].innerHTML = '<i class="fas fa-spinner" style="animation: spin 1s linear infinite;"></i> Saving...';

            // Submit the form after a brief delay to show the loading state
            setTimeout(() => {
                form.submit();
            }, 300);
        }

        /**
         * Calculate total grade based on component scores and their percentages
         */
        function calculateTotalGrade(rollNumber) {
            const components = [
                { key: 'attendance', percentage: 15 },
                { key: 'quizzes', percentage: 15 },
                { key: 'assignments', percentage: 15 },
                { key: 'exams', percentage: 30 },
                { key: 'projects', percentage: 20 },
                { key: 'class_activities', percentage: 5 }
            ];

            let total = 0;
            let allFilled = true;

            components.forEach(comp => {
                const input = document.querySelector(
                    `input[name="component_${comp.key}"]`
                );
                if (input && input.value) {
                    const score = parseFloat(input.value);
                    total += (score * comp.percentage) / 100;
                } else {
                    allFilled = false;
                }
            });

            return allFilled ? total.toFixed(2) : null;
        }

        /**
         * Initialize component input validation and event handlers
         */
        document.addEventListener('DOMContentLoaded', function() {
            // Find all component input fields and add event listeners for real-time validation
            const componentInputs = document.querySelectorAll('input[name^="component_"]');
            
            componentInputs.forEach(input => {
                // Real-time validation on input
                input.addEventListener('input', function() {
                    const value = this.value.trim();
                    
                    if (value === '') {
                        this.style.borderColor = '#e5e7eb';
                        this.style.backgroundColor = '#ffffff';
                    } else {
                        const numValue = parseFloat(value);
                        if (isNaN(numValue) || numValue < 0 || numValue > 100) {
                            this.style.borderColor = '#ef4444';
                            this.style.backgroundColor = '#fee2e2';
                        } else {
                            this.style.borderColor = '#22c55e';
                            this.style.backgroundColor = '#f0fdf4';
                        }
                    }
                });

                // Clamp value to 0-100 on blur
                input.addEventListener('blur', function() {
                    if (this.value !== '') {
                        let value = parseFloat(this.value);
                        if (value < 0) this.value = 0;
                        if (value > 100) this.value = 100;
                    }
                });
            });

            // Re-enable submit buttons if page is still open (undo the disabled state)
            const forms = document.querySelectorAll('form[id^="form_"]');
            forms.forEach(form => {
                const submitButtons = form.querySelectorAll('button[type="submit"]');
                submitButtons.forEach(btn => {
                    btn.disabled = false;
                    btn.style.opacity = '1';
                    btn.style.cursor = 'pointer';
                });
            });

            // Reset submitting flag if user navigates away but comes back with back button
            window.addEventListener('pageshow', function(event) {
                if (event.persisted) {
                    isSubmitting = false;
                }
            });

            // Add smooth scroll to any anchors
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });
        });

        /**
         * Keyboard shortcut for form submission (Ctrl+Enter or Cmd+Enter)
         */
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                const activeForm = e.target.closest('form[id^="form_"]');
                if (activeForm) {
                    const submitBtn = activeForm.querySelector('button[type="submit"][name="save_type"][value="draft"]');
                    if (submitBtn) {
                        submitBtn.click();
                    }
                }
            }
        });
    </script>
</body>
</html>
