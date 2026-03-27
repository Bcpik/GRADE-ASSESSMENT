<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Information - Grades & Assessment</title>
    <link rel="stylesheet" href="css/font-awesome-local.css">
    <link rel="stylesheet" href="css/enhanced-style.css">
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-pattern"></div>
    <header class="header-green text-white px-8 py-4 shadow-md">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <i class="fas fa-info-circle" style="font-size: 1.5rem;"></i>
                <h1 style="font-size: 1.5rem; font-weight: bold; letter-spacing: 0.05em; margin: 0;">SYSTEM INFORMATION</h1>
            </div>
            <div style="display: flex; align-items: center; gap: 1.5rem;">
                <a href="index.php" style="padding: 0.5rem 1rem; background: rgba(255,255,255,0.2); border: none; border-radius: 8px; color: white; text-decoration: none; cursor: pointer; font-weight: 600; transition: all 0.3s;" onmouseover="this.style.backgroundColor='rgba(255,255,255,0.3)'" onmouseout="this.style.backgroundColor='rgba(255,255,255,0.2)'">
                    <i class="fas fa-arrow-right-to-bracket"></i> Back to Login
                </a>
            </div>
        </div>
    </header>

    <main class="container" style="margin-top: 2rem; margin-bottom: 3rem;">
        <!-- System Status -->
        <div class="card">
            <h2><i class="fas fa-info-circle"></i> Grades & Assessment System - Information</h2>
            
            <div style="margin-top: 1.5rem;">
                <h3 style="margin-bottom: 1rem;"><i class="fas fa-check"></i> System Status</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                    <?php
                    $checks = [
                        'PHP Version' => [
                            'status' => version_compare(PHP_VERSION, '7.4', '>='),
                            'value' => PHP_VERSION,
                            'required' => '7.4+'
                        ],
                        'Session Support' => [
                            'status' => function_exists('session_start'),
                            'value' => 'Enabled',
                            'required' => 'Required'
                        ],
                        'JSON Support' => [
                            'status' => function_exists('json_decode'),
                            'value' => 'Enabled',
                            'required' => 'Required'
                        ],
                        'Data Directory' => [
                            'status' => is_dir(__DIR__ . '/data') && is_writable(__DIR__ . '/data'),
                            'value' => is_dir(__DIR__ . '/data') ? 'Exists & Writable' : 'Missing or Read-only',
                            'required' => 'Required'
                        ]
                    ];

                    foreach ($checks as $check => $details):
                    ?>
                        <div style="padding: 1rem; background: var(--gray-50); border-radius: 12px; border-left: 4px solid <?php echo $details['status'] ? 'var(--success)' : 'var(--danger)'; ?>;">
                            <div style="font-weight: 600; margin-bottom: 0.5rem;">
                                <i class="fas fa-<?php echo $details['status'] ? 'check-circle' : 'times-circle'; ?>" style="color: <?php echo $details['status'] ? 'var(--success)' : 'var(--danger)'; ?>"></i>
                                <?php echo $check; ?>
                            </div>
                            <div style="font-size: 0.875rem; color: var(--gray-600);">
                                <div><?php echo $details['value']; ?></div>
                                <div style="color: #666;"><?php echo $details['required']; ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="card" style="margin-top: 2rem;">
            <h2><i class="fas fa-link"></i> Quick Links</h2>
            
            <div style="margin-top: 1rem;">
                <h3 style="margin-bottom: 1rem;">Authentication</h3>
                <div class="dashboard-grid">
                    <a href="index.php" class="btn btn-primary" style="justify-content: center; gap: 0.75rem;">
                        <i class="fas fa-arrow-right-to-bracket"></i> Login Page
                    </a>
                </div>
            </div>

            <div style="margin-top: 1.5rem;">
                <h3 style="margin-bottom: 1rem;">Teacher Functions</h3>
                <p style="color: var(--gray-600); margin-bottom: 0.75rem; font-size: 0.875rem;">Email: teacher@test.com | Password: 1234</p>
                <div class="dashboard-grid">
                    <a href="index.php" class="btn btn-secondary" style="justify-content: center; gap: 0.75rem;">
                        <i class="fas fa-pen-to-square"></i> Encode Grades
                    </a>
                    <a href="index.php" class="btn btn-secondary" style="justify-content: center; gap: 0.75rem;">
                        <i class="fas fa-eyes"></i> View Grades
                    </a>
                    <a href="index.php" class="btn btn-secondary" style="justify-content: center; gap: 0.75rem;">
                        <i class="fas fa-file-lines"></i> Correction Requests
                    </a>
                </div>
            </div>

            <div style="margin-top: 1.5rem;">
                <h3 style="margin-bottom: 1rem;">Registrar Functions</h3>
                <p style="color: var(--gray-600); margin-bottom: 0.75rem; font-size: 0.875rem;">Email: registrar@test.com | Password: 1234</p>
                <div class="dashboard-grid">
                    <a href="index.php" class="btn btn-secondary" style="justify-content: center; gap: 0.75rem;">
                        <i class="fas fa-circle-check"></i> Verify Grades
                    </a>
                    <a href="index.php" class="btn btn-secondary" style="justify-content: center; gap: 0.75rem;">
                        <i class="fas fa-file-lines"></i> Handle Requests
                    </a>
                    <a href="index.php" class="btn btn-secondary" style="justify-content: center; gap: 0.75rem;">
                        <i class="fas fa-chart-line"></i> Reports
                    </a>
                </div>
            </div>

            <div style="margin-top: 1.5rem;">
                <h3 style="margin-bottom: 1rem;">Public Functions</h3>
                <div class="dashboard-grid">
                    <a href="view_grades.php" class="btn btn-secondary" style="justify-content: center; gap: 0.75rem;">
                        <i class="fas fa-graduation-cap"></i> View Approved Grades
                    </a>
                </div>
            </div>
        </div>

        <!-- File Structure -->
        <div class="card" style="margin-top: 2rem;">
            <h2><i class="fas fa-folder"></i> System Files & Structure</h2>
            
            <div style="margin-top: 1rem; background: var(--gray-50); padding: 1.5rem; border-radius: 12px; font-family: 'Courier New', monospace; font-size: 0.875rem; overflow-x: auto;">
                <pre style="margin: 0;">grade&assessment/
├── 📄 index.php                 ← Login page
├── 📄 dashboard.php             ← Main dashboard (after login)
├── 📄 teacher.php               ← Teacher module
├── 📄 registrar.php             ← Registrar module
├── 📄 view_grades.php           ← Public grades viewer
├── 📄 README.md                 ← Full documentation
├── 📄 SETUP.md                  ← Quick setup guide
│
├── 📁 includes/
│   ├── 📄 auth.php              ← Authentication & sessions
│   └── 📄 functions.php         ← Business logic & utilities
│
├── 📁 css/
│   └── 📄 style.css             ← All styling
│
├── 📁 js/
│   └── 📄 app.js                ← Client-side functions
│
└── 📁 data/
    ├── 📄 grades.json           ← Grade records
    └── 📄 correction_requests.json ← Requests</pre>
            </div>
        </div>

        <!-- Features Overview -->
        <div class="card" style="margin-top: 2rem;">
            <h2><i class="fas fa-list"></i> System Features</h2>
            
            <div style="margin-top: 1rem;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                    <div style="padding: 1rem; border-left: 4px solid var(--primary);">
                        <h4 style="margin-bottom: 0.5rem;"><i class="fas fa-lock"></i> Authentication</h4>
                        <ul style="list-style: none; padding: 0; color: var(--gray-600); font-size: 0.875rem;">
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Session-based login</li>
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Role-based access</li>
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Secure logout</li>
                        </ul>
                    </div>

                    <div style="padding: 1rem; border-left: 4px solid var(--success);">
                        <h4 style="margin-bottom: 0.5rem;"><i class="fas fa-pen-to-square"></i> Grade Management</h4>
                        <ul style="list-style: none; padding: 0; color: var(--gray-600); font-size: 0.875rem;">
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Grade encoding</li>
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Draft/submit workflow</li>
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Status tracking</li>
                        </ul>
                    </div>

                    <div style="padding: 1rem; border-left: 4px solid var(--secondary);">
                        <h4 style="margin-bottom: 0.5rem;"><i class="fas fa-check"></i> Verification</h4>
                        <ul style="list-style: none; padding: 0; color: var(--gray-600); font-size: 0.875rem;">
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Approve/reject grades</li>
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Pending queue</li>
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Audit trail</li>
                        </ul>
                    </div>

                    <div style="padding: 1rem; border-left: 4px solid var(--warning);">
                        <h4 style="margin-bottom: 0.5rem;"><i class="fas fa-file-lines"></i> Corrections</h4>
                        <ul style="list-style: none; padding: 0; color: var(--gray-600); font-size: 0.875rem;">
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Request corrections</li>
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Approve/deny requests</li>
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Reason tracking</li>
                        </ul>
                    </div>

                    <div style="padding: 1rem; border-left: 4px solid var(--danger);">
                        <h4 style="margin-bottom: 0.5rem;"><i class="fas fa-chart-line"></i> Reports</h4>
                        <ul style="list-style: none; padding: 0; color: var(--gray-600); font-size: 0.875rem;">
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Statistics dashboard</li>
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Subject breakdown</li>
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Printable reports</li>
                        </ul>
                    </div>

                    <div style="padding: 1rem; border-left: 4px solid #16a34a;">
                        <h4 style="margin-bottom: 0.5rem;"><i class="fas fa-database"></i> Data Storage</h4>
                        <ul style="list-style: none; padding: 0; color: var(--gray-600); font-size: 0.875rem;">
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>JSON file storage</li>
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>No database needed</li>
                            <li><i class="fas fa-check" style="color: #16a34a; margin-right: 0.5rem;"></i>Auto-save on submission</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tech Stack -->
        <div class="card" style="margin-top: 2rem;">
            <h2><i class="fas fa-cogs"></i> Technology Stack</h2>
            
            <div style="margin-top: 1rem;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                    <div style="padding: 1rem; background: var(--gray-50); border-radius: 12px;">
                        <h4><i class="fas fa-server"></i> Backend</h4>
                        <p style="color: var(--gray-600); font-size: 0.875rem; margin: 0.5rem 0;">PHP 7.4+</p>
                    </div>
                    <div style="padding: 1rem; background: var(--gray-50); border-radius: 12px;">
                        <h4><i class="fas fa-code"></i> Frontend</h4>
                        <p style="color: var(--gray-600); font-size: 0.875rem; margin: 0.5rem 0;">HTML5, CSS3, JavaScript</p>
                    </div>
                    <div style="padding: 1rem; background: var(--gray-50); border-radius: 12px;">
                        <h4><i class="fas fa-database"></i> Storage</h4>
                        <p style="color: var(--gray-600); font-size: 0.875rem; margin: 0.5rem 0;">JSON Files</p>
                    </div>
                    <div style="padding: 1rem; background: var(--gray-50); border-radius: 12px;">
                        <h4><i class="fas fa-palette"></i> Styling</h4>
                        <p style="color: var(--gray-600); font-size: 0.875rem; margin: 0.5rem 0;">Custom CSS + Responsive</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documentation Links -->
        <div class="card" style="margin-top: 2rem;">
            <h2><i class="fas fa-book"></i> Documentation</h2>
            <p style="color: var(--gray-600); margin-top: 0.5rem;">Detailed guides and references:</p>
            
            <div style="margin-top: 1.5rem;">
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--gray-200);">
                        <div style="font-weight: 600; margin-bottom: 0.25rem;">
                            <i class="fas fa-info-circle" style="color: var(--primary);"></i>
                            <a href="README.md" style="text-decoration: none; color: var(--primary);">README.md</a>
                        </div>
                        <div style="color: var(--gray-600); font-size: 0.875rem;">Complete system documentation, features, and API reference</div>
                    </li>
                    <li style="margin-bottom: 1rem;">
                        <div style="font-weight: 600; margin-bottom: 0.25rem;">
                            <i class="fas fa-rocket" style="color: var(--success);"></i>
                            <a href="SETUP.md" style="text-decoration: none; color: var(--success);">SETUP.md</a>
                        </div>
                        <div style="color: var(--gray-600); font-size: 0.875rem;">Quick setup guide with common tasks and troubleshooting</div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Get Started -->
        <div class="card" style="margin-top: 2rem; background: linear-gradient(135deg, rgba(22, 163, 74, 0.1) 0%, rgba(220, 252, 231, 0.5) 100%); border-left: 4px solid var(--primary);">
            <h2><i class="fas fa-play-circle"></i> Get Started Now</h2>
            
            <p style="margin-top: 1rem; color: var(--gray-800);">Choose your role and login:</p>
            
            <div class="dashboard-grid" style="margin-top: 1.5rem;">
                <a href="index.php" class="btn btn-primary" style="justify-content: center; gap: 0.75rem; padding: 1rem;">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <div style="text-align: left;">
                        <div>Login as Teacher</div>
                        <small>teacher@test.com</small>
                    </div>
                </a>
                <a href="index.php" class="btn btn-primary" style="justify-content: center; gap: 0.75rem; padding: 1rem;">
                    <i class="fas fa-user-tie"></i>
                    <div style="text-align: left;">
                        <div>Login as Registrar</div>
                        <small>registrar@test.com</small>
                    </div>
                </a>
                <a href="view_grades.php" class="btn btn-secondary" style="justify-content: center; gap: 0.75rem; padding: 1rem;">
                    <i class="fas fa-eyes"></i>
                    <div style="text-align: left;">
                        <div>View Grades</div>
                        <small>Public viewer</small>
                    </div>
                </a>
            </div>
        </div>
    </main>
</body>
</html>
