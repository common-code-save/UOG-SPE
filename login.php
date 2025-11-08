<?php include 'header.php'; ?>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #006d70; /* teal background */
        color: white;
    }

    /* Main container - 2 column layout */
    main {
        display: flex;
        min-height: 90vh;
    }

    /* Left section */
    .welcome-section {
        flex: 1;
        background: #006d70;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 60px;
    }

    .welcome-section h1 {
        font-size: 60px;
        font-weight: bold;
        color: #5cc6b2; /* lighter teal */
        line-height: 1.2;
    }

    .welcome-section h2 {
        font-size: 28px;
        font-weight: bold;
        color: #ff4081; /* pink */
        margin-bottom: 20px;
    }

    .welcome-section .dots {
        color: white;
        margin: 15px 0;
        font-size: 20px;
        letter-spacing: 5px;
    }

    /* Right section (Login box) */
    .login-section {
        flex: 0.6;
        background: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 40px;
    }

    .login-box {
        width: 100%;
        max-width: 400px;
        background: white;
        padding: 30px;
        border-radius: 8px;
        text-align: center;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    }

    .login-box img {
        height: 60px;
        margin-bottom: 20px;
    }

    /* Primary login button */
    .btn-primary {
        display: block;
        width: 100%;
        padding: 12px;
        background: #ff4081;
        color: white;
        font-size: 16px;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        margin: 15px 0;
        transition: background 0.3s;
    }

    .btn-primary:hover {
        background: #e73370;
    }

    /* Secondary button */
    .btn-secondary {
        display: block;
        width: 100%;
        padding: 12px;
        background: white;
        color: black;
        font-size: 15px;
        font-weight: bold;
        border: 2px solid black;
        cursor: pointer;
        margin-bottom: 20px;
        transition: background 0.3s;
    }

    .btn-secondary:hover {
        background: #f4f4f4;
    }

    /* Form inputs */
    form {
        text-align: left;
        margin-top: 20px;
    }

    label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
        color: #333;
    }

    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        margin-bottom: 15px;
        font-size: 16px;
    }

    button[type="submit"] {
        width: 100%;
        padding: 12px;
        background: black;
        color: white;
        font-size: 16px;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    button[type="submit"]:hover {
        background: #333;
    }

    .register-link {
        margin-top: 15px;
        font-size: 14px;
        color: #333;
    }

    .register-link a {
        color: #008080;
        text-decoration: none;
        font-weight: bold;
    }

    .register-link a:hover {
        text-decoration: underline;
    }
</style>

<main>
    <!-- Left Section -->
    <div class="welcome-section">
        <h2>WELCOME</h2>
        <div class="dots">••••••••••••••••••••••••••••••</div>
        <h1>WE ARE YOUR<br>STUDENTS' UNION</h1>
    </div>

    <!-- Right Section -->
    <div class="login-section">
        <div class="login-box">
            <img src="image/image4.jpg" alt="University Logo">

            <button class="btn-primary">University Student (Raven) Login</button>
            <button class="btn-secondary">STAFF & GUEST</button>

            <form action="login_process.php" method="POST">
    <label for="student_id">Student ID:</label>
    <input type="text" name="student_id" id="student_id" required>

    <label for="password">Password:</label>
    <input type="password" name="password" id="password" required>

    <button type="submit">Login</button>
</form>

            <div class="register-link">
                <p>New user? <a href="register.php">Register New Account</a></p>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
