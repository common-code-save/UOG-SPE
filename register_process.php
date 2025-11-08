<?php
require "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id    = trim($_POST['student_id']);
    $full_name     = trim($_POST['full_name']);
    $email         = trim($_POST['email']);
    $password_raw  = $_POST['password'];
    $department    = trim($_POST['department']);
    $year_of_study = $_POST['year_of_study'];
    
    $role = $_POST['role'] ?? "student";  

    // === SERVER-SIDE VALIDATION ===
    if (!preg_match("/^(?i)gur.*$/", $student_id)) {
    die("<script>alert('❌ Student ID must start with GUR (case-insensitive)'); window.history.back();</script>");
}


    if (!preg_match("/^[A-Za-z]+(\s+[A-Za-z]+)+$/", $full_name)) {
        die("<script>alert('❌ Full Name must contain only letters and at least two words'); window.history.back();</script>");
    }

    if (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.com$/", $email)) {
        die("<script>alert('❌ Email must end with .com'); window.history.back();</script>");
    }

    if (!preg_match("/^(?=.*[A-Za-z])(?=.*\d).{4,}$/", $password_raw)) {
        die("<script>alert('❌ Password must be at least 4 characters long and contain both letters and numbers'); window.history.back();</script>");
    }

    $password = password_hash($password_raw, PASSWORD_BCRYPT);

    // === Insert into DB ===
    $sql = "INSERT INTO users (student_id, full_name, email, password_hash, department, year_of_study, role) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssssis", $student_id, $full_name, $email, $password, $department, $year_of_study, $role);

        if ($stmt->execute()) {
            echo "<script>
                    alert('✅ Registration successful!');
                    window.location.href = 'login.php';
                  </script>";
            exit();
        } else {
            echo "<script>
                    alert('❌ Error: " . addslashes($stmt->error) . "');
                    window.history.back();
                  </script>";
            exit();
        }

        $stmt->close();
    } else {
        echo "<script>
                alert('❌ Database Error: " . addslashes($conn->error) . "');
                window.history.back();
              </script>";
        exit();
    }

    $conn->close();
}
?>
