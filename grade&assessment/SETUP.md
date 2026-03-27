# Grades & Assessment System - Quick Setup Guide

## 🚀 Quick Start (5 minutes)

### Step 1: Verify Installation
The system is already installed in:
```
C:\xampp\htdocs\grade&assessment\
```

### Step 2: Check Directory Structure
Verify all folders exist:
```
✓ includes/
✓ css/
✓ js/
✓ data/
```

### Step 3: Open in Browser
Navigate to:
```
http://localhost/grade&assessment/
```

### Step 4: Test Login
Use one of these accounts:

**Teacher:**
- Email: `teacher@test.com`
- Password: `1234`

**Registrar:**
- Email: `registrar@test.com`  
- Password: `1234`

## 📝 System Files Overview

| File | Purpose |
|------|---------|
| `index.php` | Login page |
| `dashboard.php` | Role-based dashboard |
| `teacher.php` | Grade encoding, viewing, correction requests |
| `registrar.php` | Grade approval, request handling, reports |
| `view_grades.php` | Public grades viewer (no login needed) |
| `includes/auth.php` | Authentication system |
| `includes/functions.php` | Business logic functions |
| `css/style.css` | All styling |
| `js/app.js` | Client-side validation |

## 🔑 User Workflows

### Teacher Workflow
1. Login with `teacher@test.com`
2. Go to **Encode Grades** tab
3. Fill in student name, subject, and grade
4. Click **Submit for Approval** (or save as draft)
5. Grade appears in pending list
6. Check status in **View Grades** tab
7. Once approved, can request corrections in **Requests** tab

### Registrar Workflow
1. Login with `registrar@test.com`
2. Go to **Verify Grades** tab
3. See pending grades in table
4. Click **Approve** or **Reject** for each grade
5. Go to **Requests** tab to handle correction requests
6. Go to **Reports** tab for statistics and print

### Student Workflow (No Login)
1. Visit `http://localhost/grade&assessment/view_grades.php`
2. Select student name from dropdown
3. View all approved grades
4. See grade statistics and performance

## 💾 Data Storage

Data is stored in JSON files:
- `data/grades.json` - All grades
- `data/correction_requests.json` - Correction requests

These files are created automatically on first use.

## Features Included

### Grade Encoding (Teacher)
- [✓] Save as draft
- [✓] Submit for approval
- [✓] View grade status
- [✓] Block new submissions if pending exists
- [✓] Validate grade input (0-100)

### Verification (Registrar)
- [✓] Approve pending grades
- [✓] Reject grades (send back to teacher)
- [✓] View approval history
- [✓] Handle correction requests

### Correction Requests
- [✓] Request corrections for approved grades
- [✓] Registrar can approve/reject requests
- [✓] Full audit trail

### Reports
- [✓] Grade statistics
- [✓] Average calculations
- [✓] Pass/fail counts
- [✓] Subject-wise breakdown
- [✓] Printable reports

## Security Notes

- **Session-based**: Login creates PHP session
- **Input validation**: Grade must be 0-100
- **Access control**: Teachers see only their grades
- **Status enforcement**: Can't edit approved/pending grades

## Technical Stack

- **Backend**: PHP 7.4+
- **Frontend**: HTML5, CSS3, JavaScript (vanilla)
- **Storage**: JSON files
- **Database**: None (file-based)

## Browser Compatibility

- [✓] Chrome/Chromium
- [✓] Firefox
- [✓] Safari
- [✓] Edge
- [✓] Mobile browsers

## Troubleshooting

### Check 1: Directory Permissions
```
data/ folder should be writable (755)
```

### Check 2: JSON Files Exist
```
data/grades.json
data/correction_requests.json
```

### Check 3: Browser Console
Press F12 → Console tab → Look for errors

### Check 4: Remove Session Cookie
- Clear cookies for localhost
- Close browser completely
- Reopen and try again

### Check 5: Check PHP
```
http://localhost/grade&assessment/index.php
```
If you see blank page, PHP may not be running

## 📊 Sample Workflow

1. **Teacher logs in** → Encodes grade "John Doe, Math, 85" → Submits
2. **Grade becomes pending** → Appears in registrar's review list
3. **Registrar approves** → Grade status becomes "approved"
4. **Now visible** in:
   - Teacher's "View Grades" tab
   - Student viewer page
   - Reports
5. **Teacher requests correction** → Fills reason → Registrar reviews
6. **If approved** → Teacher can now edit the grade

## 🎯 Common Tasks

### Task: Add a New User
Edit `includes/auth.php`:
```php
'newemail@test.com' => [
    'password' => '1234',
    'role' => 'teacher',
    'name' => 'User Name'
]
```

### Task: Change Subject List
Edit `teacher.php`:
```php
<option value="Physics">Physics</option>
<option value="Chemistry">Chemistry</option>
```

### Task: Change Passing Grade
Edit `includes/functions.php`:
```php
if ($grade['grade'] >= 75)  // Change 60 to 75
    $stats['pass_count']++;
```

### Task: Reset All Data
Delete these files (data will regenerate):
- `data/grades.json`
- `data/correction_requests.json`

## 📞 Support

All code is well-documented. Key files:
- `includes/auth.php` - User authentication logic
- `includes/functions.php` - Grade management logic
- `css/style.css` - Styling and animations
- `js/app.js` - Client-side functions

---

**System Ready!** 🎉

Start with teacher account to enter some sample grades, then switch to registrar to approve them.
