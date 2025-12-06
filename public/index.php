<?php
// Include database connection
include "../config/db.php";

// Initialize variables
$result = null;
$error_message = "";
$student_count = 0;
$has_data = false;

// Run query to get all students
if ($conn) {
    $result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
    
    if ($result) {
        $student_count = mysqli_num_rows($result);
        $has_data = ($student_count > 0);
    } else {
        $error_message = "Query Failed: " . mysqli_error($conn);
    }
} else {
    $error_message = "Database connection failed";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --success-color: #4cc9f0;
            --danger-color: #f72585;
            --warning-color: #f8961e;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --gray-color: #6c757d;
            --light-gray: #e9ecef;
            --border-radius: 8px;
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fb;
            color: var(--dark-color);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Error Message */
        .error-alert {
            background-color: #fee;
            border-left: 4px solid var(--danger-color);
            padding: 15px;
            margin-bottom: 20px;
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .error-alert i {
            color: var(--danger-color);
            font-size: 1.2rem;
        }

        .error-alert p {
            margin: 0;
        }

        /* Header Styles */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--light-gray);
        }

        .page-header h2 {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.8rem;
        }

        /* Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.95rem;
            gap: 8px;
        }

        .btn:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: var(--box-shadow);
        }

        .btn-add {
            background-color: var(--success-color);
        }

        .btn-add:hover {
            background-color: #2cb1d8;
        }

        .btn-edit {
            background-color: var(--warning-color);
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        .btn-edit:hover {
            background-color: #e0850b;
        }

        .btn-delete {
            background-color: var(--danger-color);
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        .btn-delete:hover {
            background-color: #e1156d;
        }

        /* Table Styles */
        .table-container {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        thead {
            background-color: var(--primary-color);
            color: white;
        }

        th {
            padding: 16px 12px;
            text-align: left;
            font-weight: 500;
            font-size: 0.95rem;
        }

        tbody tr {
            border-bottom: 1px solid var(--light-gray);
            transition: var(--transition);
        }

        tbody tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }

        td {
            padding: 14px 12px;
            color: var(--dark-color);
        }

        .action-cell {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* Status indicator */
        .status-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 8px;
        }

        .status-active {
            background-color: #4caf50;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: var(--gray-color);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: var(--light-gray);
        }

        /* Search and Filter */
        .table-controls {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .search-box {
            position: relative;
            flex-grow: 1;
            max-width: 300px;
        }

        .search-box input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border: 1px solid var(--light-gray);
            border-radius: var(--border-radius);
            font-family: 'Poppins', sans-serif;
            transition: var(--transition);
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-color);
        }

        .filter-options {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .filter-options select {
            padding: 10px 15px;
            border: 1px solid var(--light-gray);
            border-radius: var(--border-radius);
            font-family: 'Poppins', sans-serif;
            background-color: white;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            gap: 5px;
        }

        .pagination a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: var(--border-radius);
            background-color: white;
            color: var(--dark-color);
            text-decoration: none;
            border: 1px solid var(--light-gray);
            transition: var(--transition);
        }

        .pagination a:hover, .pagination a.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .table-controls {
                flex-direction: column;
            }
            
            .search-box {
                max-width: 100%;
            }
            
            th, td {
                padding: 12px 8px;
                font-size: 0.9rem;
            }
            
            .action-cell {
                flex-direction: column;
                gap: 5px;
            }
            
            .btn-edit, .btn-delete {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .page-header h2 {
                font-size: 1.5rem;
            }
            
            .btn {
                padding: 8px 14px;
                font-size: 0.9rem;
            }
            
            th, td {
                padding: 10px 6px;
                font-size: 0.85rem;
            }
        }

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: var(--box-shadow);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
        }

        .stat-icon.students {
            background-color: var(--primary-color);
        }

        .stat-icon.departments {
            background-color: var(--success-color);
        }

        .stat-content h3 {
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        .stat-content p {
            color: var(--gray-color);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if(!empty($error_message)): ?>
        <div class="error-alert">
            <i class="fas fa-exclamation-triangle"></i>
            <p><?php echo $error_message; ?></p>
        </div>
        <?php endif; ?>

        <div class="page-header">
            <div>
                <h2><i class="fas fa-users"></i> Student Management</h2>
                <p>Manage all student records in one place</p>
            </div>
            <a class="btn btn-add" href="create.php">
                <i class="fas fa-plus-circle"></i> Add New Student
            </a>
        </div>

        <!-- Stats Cards -->
        <?php if($conn && !$error_message): ?>
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon students">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $student_count; ?></h3>
                    <p>Total Students</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon departments">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-content">
                    <h3>5</h3>
                    <p>Departments</p>
                </div>
            </div>
        </div>

        <!-- Table Controls -->
        <div class="table-controls">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Search students by name, email or department...">
            </div>
            <div class="filter-options">
                <select id="departmentFilter">
                    <option value="">All Departments</option>
                    <option value="Computer Science">Computer Science</option>
                    <option value="Engineering">Engineering</option>
                    <option value="Business">Business</option>
                    <option value="Arts">Arts</option>
                    <option value="Science">Science</option>
                </select>
                <select id="sortBy">
                    <option value="newest">Newest First</option>
                    <option value="oldest">Oldest First</option>
                    <option value="name">Name A-Z</option>
                </select>
            </div>
        </div>

        <!-- Table -->
        <div class="table-container">
            <?php if($has_data): ?>
            <table id="studentsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Age</th>
                        <th>Department</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if($result) {
                        mysqli_data_seek($result, 0); // Reset pointer to beginning
                        while($row = mysqli_fetch_assoc($result)): 
                    ?>
                    <tr>
                        <td><span class="status-indicator status-active"></span> <?= htmlspecialchars($row['id']); ?></td>
                        <td>
                            <strong><?= htmlspecialchars($row['name']); ?></strong>
                        </td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><span class="age-badge"><?= htmlspecialchars($row['age']); ?></span></td>
                        <td><span class="dept-badge"><?= htmlspecialchars($row['department']); ?></span></td>
                        <td>
                            <div class="action-cell">
                                <a class="btn btn-edit" href="update.php?id=<?= $row['id']; ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a class="btn btn-delete" href="delete.php?id=<?= $row['id']; ?>" 
                                   onclick="return confirm('Are you sure you want to delete this student? This action cannot be undone.')">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    }
                    ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-user-graduate"></i>
                <h3>No Students Found</h3>
                <p><?php echo $error_message ? "Database error occurred" : "There are no student records in the database yet."; ?></p>
                <?php if(!$error_message): ?>
                <a class="btn btn-add" href="create.php" style="margin-top: 15px;">
                    <i class="fas fa-plus-circle"></i> Add Your First Student
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Pagination - Only show if there are students -->
        <?php if($has_data): ?>
        <div class="pagination">
            <a href="#" class="active">1</a>
            <a href="#">2</a>
            <a href="#">3</a>
            <a href="#"><i class="fas fa-chevron-right"></i></a>
        </div>
        <?php endif; ?>
        
        <?php endif; // End of if($conn && !$error_message) ?>
    </div>

    <script>
        // Search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const departmentFilter = document.getElementById('departmentFilter');
            const sortBy = document.getElementById('sortBy');
            
            // Only initialize these features if the table exists
            const studentsTable = document.getElementById('studentsTable');
            
            if (studentsTable && searchInput) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    const rows = studentsTable.querySelectorAll('tbody tr');
                    
                    rows.forEach(row => {
                        const name = row.cells[1].textContent.toLowerCase();
                        const email = row.cells[2].textContent.toLowerCase();
                        const department = row.cells[4].textContent.toLowerCase();
                        
                        if (name.includes(searchTerm) || email.includes(searchTerm) || department.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
            
            if (studentsTable && departmentFilter) {
                // Department filter functionality
                departmentFilter.addEventListener('change', function() {
                    const selectedDept = this.value;
                    const rows = studentsTable.querySelectorAll('tbody tr');
                    
                    rows.forEach(row => {
                        const department = row.cells[4].textContent;
                        
                        if (selectedDept === '' || department === selectedDept) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
            
            if (studentsTable && sortBy) {
                // Sort functionality
                sortBy.addEventListener('change', function() {
                    const sortByValue = this.value;
                    const table = studentsTable;
                    const tbody = table.querySelector('tbody');
                    const rows = Array.from(tbody.querySelectorAll('tr'));
                    
                    rows.sort((a, b) => {
                        if (sortByValue === 'name') {
                            const nameA = a.cells[1].textContent.toLowerCase();
                            const nameB = b.cells[1].textContent.toLowerCase();
                            return nameA.localeCompare(nameB);
                        } else if (sortByValue === 'newest') {
                            const idA = parseInt(a.cells[0].textContent);
                            const idB = parseInt(b.cells[0].textContent);
                            return idB - idA;
                        } else if (sortByValue === 'oldest') {
                            const idA = parseInt(a.cells[0].textContent);
                            const idB = parseInt(b.cells[0].textContent);
                            return idA - idB;
                        }
                        return 0;
                    });
                    
                    // Clear and re-append sorted rows
                    rows.forEach(row => tbody.appendChild(row));
                });
            }

            // Add visual effects for badges
            const ageBadges = document.querySelectorAll('.age-badge');
            ageBadges.forEach(badge => {
                const age = parseInt(badge.textContent);
                if (age < 20) {
                    badge.style.backgroundColor = '#e3f2fd';
                    badge.style.color = '#1565c0';
                } else if (age >= 20 && age <= 25) {
                    badge.style.backgroundColor = '#e8f5e9';
                    badge.style.color = '#2e7d32';
                } else {
                    badge.style.backgroundColor = '#fff3e0';
                    badge.style.color = '#ef6c00';
                }
                badge.style.padding = '4px 8px';
                badge.style.borderRadius = '12px';
                badge.style.fontWeight = '500';
                badge.style.fontSize = '0.85rem';
            });
            
            // Style department badges
            const deptBadges = document.querySelectorAll('.dept-badge');
            const deptColors = {
                'Computer Science': '#e3f2fd',
                'Engineering': '#f3e5f5',
                'Business': '#e8f5e9',
                'Arts': '#fff3e0',
                'Science': '#fce4ec'
            };
            
            deptBadges.forEach(badge => {
                const dept = badge.textContent;
                const color = deptColors[dept] || '#f5f5f5';
                badge.style.backgroundColor = color;
                badge.style.color = '#333';
                badge.style.padding = '5px 10px';
                badge.style.borderRadius = '15px';
                badge.style.fontSize = '0.85rem';
                badge.style.display = 'inline-block';
            });
        });
    </script>
</body>
</html>