<?php
require_once 'Student.php';
require_once 'Teacher.php';
require_once 'Course.php';
require_once 'Enrollment.php';

// Get all enrollments with student and course details
$enrollments = Enrollment::getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Enrollment System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary no-print">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap"></i> Enrollment System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="students.php">Students</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="teachers.php">Teachers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="courses.php">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="enrollments.php">Enrollments</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="reports.php">Reports</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h2><i class="fas fa-chart-bar"></i> Student Enrollment Report</h2>
            <button class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print"></i> Print Report
            </button>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Complete Enrollment Details</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Enrollment ID</th>
                                <th>Student Name</th>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Credits</th>
                                <th>Teacher Name</th>
                                <th>Enrollment Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($enrollments as $enrollment): ?>
                                <tr>
                                    <td><?= $enrollment['enrollment_id'] ?></td>
                                    <td><?= htmlspecialchars($enrollment['student_name']) ?></td>
                                    <td><?= htmlspecialchars($enrollment['course_code']) ?></td>
                                    <td><?= htmlspecialchars($enrollment['course_name']) ?></td>
                                    <td><?= $enrollment['credits'] ?? 'N/A' ?></td>
                                    <td><?= htmlspecialchars($enrollment['teacher_name']) ?></td>
                                    <td><?= $enrollment['enrollment_date'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= $enrollment['status'] == 'Active' ? 'success' : ($enrollment['status'] == 'Completed' ? 'primary' : 'warning') ?>">
                                            <?= $enrollment['status'] ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Students and Their Courses -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Students and Their Enrolled Courses</h5>
            </div>
            <div class="card-body">
                <?php
                $students = Student::getAll();
                foreach ($students as $studentData) {
                    $student = new Student();
                    $student->setId($studentData['student_id']);
                    $courses = $student->getEnrolledCourses();
                    
                    if (!empty($courses)) {
                        echo '<div class="mb-4">';
                        echo '<h6 class="text-primary"><i class="fas fa-user"></i> ' . htmlspecialchars($studentData['student_name']) . '</h6>';
                        echo '<table class="table table-sm table-bordered">';
                        echo '<thead class="table-light">';
                        echo '<tr><th>Course Code</th><th>Course Name</th><th>Teacher</th><th>Enrollment Date</th><th>Status</th></tr>';
                        echo '</thead><tbody>';
                        
                        foreach ($courses as $course) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($course['course_code']) . '</td>';
                            echo '<td>' . htmlspecialchars($course['course_name']) . '</td>';
                            echo '<td>' . htmlspecialchars($course['teacher_name']) . '</td>';
                            echo '<td>' . $course['enrollment_date'] . '</td>';
                            echo '<td><span class="badge bg-' . ($course['status'] == 'Active' ? 'success' : 'secondary') . '">' . $course['status'] . '</span></td>';
                            echo '</tr>';
                        }
                        
                        echo '</tbody></table>';
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>

        <!-- Courses and Their Students -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Courses and Enrolled Students</h5>
            </div>
            <div class="card-body">
                <?php
                $courses = Course::getAll();
                foreach ($courses as $courseData) {
                    $course = new Course();
                    $course->setCourseId($courseData['course_id']);
                    $students = $course->getEnrolledStudents();
                    
                    echo '<div class="mb-4">';
                    echo '<h6 class="text-info"><i class="fas fa-book"></i> ' . htmlspecialchars($courseData['course_code']) . ' - ' . htmlspecialchars($courseData['course_name']) . '</h6>';
                    echo '<p class="text-muted mb-2"><strong>Teacher:</strong> ' . htmlspecialchars($courseData['teacher_name']) . ' | <strong>Credits:</strong> ' . $courseData['credits'] . '</p>';
                    
                    if (!empty($students)) {
                        echo '<table class="table table-sm table-bordered">';
                        echo '<thead class="table-light">';
                        echo '<tr><th>Student ID</th><th>Student Name</th><th>Email</th><th>Enrollment Date</th><th>Status</th></tr>';
                        echo '</thead><tbody>';
                        
                        foreach ($students as $student) {
                            echo '<tr>';
                            echo '<td>' . $student['student_id'] . '</td>';
                            echo '<td>' . htmlspecialchars($student['student_name']) . '</td>';
                            echo '<td>' . htmlspecialchars($student['email']) . '</td>';
                            echo '<td>' . $student['enrollment_date'] . '</td>';
                            echo '<td><span class="badge bg-' . ($student['status'] == 'Active' ? 'success' : 'secondary') . '">' . $student['status'] . '</span></td>';
                            echo '</tr>';
                        }
                        
                        echo '</tbody></table>';
                    } else {
                        echo '<p class="text-muted">No students enrolled yet.</p>';
                    }
                    
                    echo '</div>';
                }
                ?>
            </div>
        </div>

        <!-- Statistics -->
        <div class="card mb-4">
            <div class="card-header bg-warning">
                <h5 class="mb-0">Enrollment Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-primary"><?= count(Student::getAll()) ?></h3>
                            <p>Total Students</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-success"><?= count(Course::getAll()) ?></h3>
                            <p>Total Courses</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-info"><?= count(Teacher::getAll()) ?></h3>
                            <p>Total Teachers</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-warning"><?= count($enrollments) ?></h3>
                            <p>Total Enrollments</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>