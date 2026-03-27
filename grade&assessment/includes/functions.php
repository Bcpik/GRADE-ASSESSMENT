<?php
/**
 * Utility Functions for Grades & Assessment System
 */

define('GRADES_FILE', __DIR__ . '/../data/grades.json');
define('REQUESTS_FILE', __DIR__ . '/../data/correction_requests.json');
define('DATA_DIR', __DIR__ . '/../data');

/**
 * Ensure data directory exists
 */
function ensureDataDir() {
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0755, true);
    }
}

/**
 * Load grades from JSON
 */
function loadGrades() {
    ensureDataDir();
    if (!file_exists(GRADES_FILE)) {
        return [];
    }
    $json = file_get_contents(GRADES_FILE);
    return json_decode($json, true) ?? [];
}

/**
 * Save grades to JSON
 */
function saveGrades($grades) {
    ensureDataDir();
    $json = json_encode($grades, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents(GRADES_FILE, $json);
}

/**
 * Load correction requests from JSON
 */
function loadRequests() {
    ensureDataDir();
    if (!file_exists(REQUESTS_FILE)) {
        return [];
    }
    $json = file_get_contents(REQUESTS_FILE);
    return json_decode($json, true) ?? [];
}

/**
 * Save correction requests to JSON
 */
function saveRequests($requests) {
    ensureDataDir();
    $json = json_encode($requests, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents(REQUESTS_FILE, $json);
}

/**
 * Add or update a grade
 */
function saveGrade($studentName, $subject, $grade, $status = 'draft', $id = null, $section = null, $period = null, $gradeData = null, $studentId = null) {
    $grades = loadGrades();
    
    if ($id === null) {
        $id = uniqid('grade_');
    }
    
    // Validate grade is numeric
    if (!is_numeric($grade) || $grade < 0 || $grade > 100) {
        return ['success' => false, 'message' => 'Grade must be between 0 and 100'];
    }
    
    $gradeRecord = [
        'id' => $id,
        'student_name' => $studentName,
        'subject' => $subject,
        'grade' => (float)$grade,
        'status' => $status,
        'created_by' => getCurrentUser(),
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ];
    
    // Add optional fields if provided
    if ($section !== null) {
        $gradeRecord['section'] = $section;
    }
    if ($period !== null) {
        $gradeRecord['period'] = $period;
    }
    if ($gradeData !== null) {
        $gradeRecord['grade_components'] = $gradeData;
    }
    if ($studentId !== null) {
        $gradeRecord['student_id'] = $studentId;
    }
    
    $grades[$id] = $gradeRecord;
    
    saveGrades($grades);
    return ['success' => true, 'id' => $id, 'message' => 'Grade saved successfully'];
}

/**
 * Get grade by ID
 */
function getGradeById($id) {
    $grades = loadGrades();
    return $grades[$id] ?? null;
}

/**
 * Get grades by status
 */
function getGradesByStatus($status) {
    $grades = loadGrades();
    return array_filter($grades, function($g) use ($status) {
        return $g['status'] === $status;
    });
}

/**
 * Get all grades by teacher
 */
function getGradesByTeacher($email = null) {
    if ($email === null) {
        $email = getCurrentUser();
    }
    $grades = loadGrades();
    return array_filter($grades, function($g) use ($email) {
        return $g['created_by'] === $email;
    });
}

/**
 * Update grade status
 */
function updateGradeStatus($id, $status) {
    $grade = getGradeById($id);
    if (!$grade) {
        return ['success' => false, 'message' => 'Grade not found'];
    }
    
    $grade['status'] = $status;
    $grade['updated_at'] = date('Y-m-d H:i:s');
    
    $grades = loadGrades();
    $grades[$id] = $grade;
    saveGrades($grades);
    
    return ['success' => true, 'message' => 'Grade status updated'];
}

/**
 * Update multiple grades at once (bulk submission from teacher)
 * Changes all draft grades for section/period to pending
 */
function submitGradesForApproval($section, $period, $teacherEmail = null) {
    if ($teacherEmail === null) {
        $teacherEmail = getCurrentUser();
    }
    
    $grades = loadGrades();
    $updatedCount = 0;
    
    foreach ($grades as $id => $grade) {
        // Find all draft grades by this teacher for this section and period
        if ($grade['status'] === 'draft' 
            && $grade['created_by'] === $teacherEmail 
            && ($grade['section'] ?? null) === $section 
            && ($grade['period'] ?? null) === $period) {
            
            $grades[$id]['status'] = 'pending';
            $grades[$id]['updated_at'] = date('Y-m-d H:i:s');
            $updatedCount++;
        }
    }
    
    if ($updatedCount === 0) {
        return ['success' => false, 'message' => 'No draft grades found to submit', 'count' => 0];
    }
    
    saveGrades($grades);
    return ['success' => true, 'message' => "Successfully submitted $updatedCount grade(s) for registrar approval", 'count' => $updatedCount];
}

/**
 * Create correction request
 */
function createCorrectionRequest($gradeId, $reason) {
    $grade = getGradeById($gradeId);
    if (!$grade) {
        return ['success' => false, 'message' => 'Grade not found'];
    }
    
    $requests = loadRequests();
    $requestId = uniqid('req_');
    
    $requests[$requestId] = [
        'id' => $requestId,
        'grade_id' => $gradeId,
        'student_name' => $grade['student_name'],
        'subject' => $grade['subject'],
        'current_grade' => $grade['grade'],
        'reason' => $reason,
        'status' => 'pending',
        'requested_by' => getCurrentUser(),
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ];
    
    saveRequests($requests);
    return ['success' => true, 'id' => $requestId, 'message' => 'Correction request submitted'];
}

/**
 * Get correction requests by status
 */
function getRequestsByStatus($status) {
    $requests = loadRequests();
    return array_filter($requests, function($r) use ($status) {
        return $r['status'] === $status;
    });
}

/**
 * Update correction request status
 */
function updateRequestStatus($id, $status) {
    $requests = loadRequests();
    if (!isset($requests[$id])) {
        return ['success' => false, 'message' => 'Request not found'];
    }
    
    $requests[$id]['status'] = $status;
    $requests[$id]['updated_at'] = date('Y-m-d H:i:s');
    
    saveRequests($requests);
    return ['success' => true, 'message' => 'Request updated'];
}

/**
 * Check if teacher has pending grades
 */
function hasPendingGrades($email = null) {
    if ($email === null) {
        $email = getCurrentUser();
    }
    $pending = getGradesByStatus('pending');
    $teacherPending = array_filter($pending, function($g) use ($email) {
        return $g['created_by'] === $email;
    });
    return !empty($teacherPending);
}

/**
 * Get statistics for dashboard
 */
function getGradeStatistics() {
    $grades = loadGrades();
    $approved = array_filter($grades, function($g) { return $g['status'] === 'approved'; });
    
    $stats = [
        'total_grades' => count($grades),
        'approved_count' => count($approved),
        'pending_count' => count(getGradesByStatus('pending')),
        'rejected_count' => count(getGradesByStatus('rejected')),
        'average_grade' => 0,
        'pass_count' => 0,
        'fail_count' => 0
    ];
    
    // Calculate stats for approved grades
    if (!empty($approved)) {
        $sum = 0;
        foreach ($approved as $grade) {
            $sum += $grade['grade'];
            if ($grade['grade'] >= 60) {
                $stats['pass_count']++;
            } else {
                $stats['fail_count']++;
            }
        }
        $stats['average_grade'] = round($sum / count($approved), 2);
    }
    
    return $stats;
}

/**
 * Get unique subjects from all grades
 */
function getUniqueSubjects() {
    $grades = loadGrades();
    $subjects = [];
    foreach ($grades as $grade) {
        if (!in_array($grade['subject'], $subjects)) {
            $subjects[] = $grade['subject'];
        }
    }
    return $subjects;
}

?>
