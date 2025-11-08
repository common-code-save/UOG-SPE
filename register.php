<?php include 'header.php'; ?>
<style>
    body {
        background: #f0f6f6;
        font-family: Arial, sans-serif;
    }
    .container {
        max-width: 500px;
        margin: 50px auto;
        background: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: #004d4d;
    }
    label {
        font-weight: bold;
        display: block;
        margin: 10px 0 5px;
    }
    input, select {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }
    button {
        width: 100%;
        padding: 12px;
        background: #008080;
        color: white;
        border: none;
        border-radius: 6px;
        margin-top: 20px;
        cursor: pointer;
    }
    button:hover {
        background: #004d4d;
    }
</style>

<div class="container">
    <h2>Register</h2>
    <form action="register_process.php" method="POST">
        <label for="student_id" style="color:black">Student ID</label>
        <input type="text" name="student_id" required pattern="^(?i)gur[0-9]+$" title="Student ID must start with GUR followed by numbers">

        <label for="full_name" style="color:black">Full Name</label>
        <input type="text" name="full_name" required pattern="^[A-Za-z]+(\s+[A-Za-z]+)+$" title="Full name must contain only letters and at least two words">

        <label for="email" style="color:black">Email</label>
        <input type="email" name="email" required pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.com$" title="Only .com emails are allowed">

        <label for="password" style="color:black">Password</label>
        <input type="password" name="password" required pattern="^(?=.*[A-Za-z])(?=.*\d).{4,}$" title="Password must be at least 4 characters, contain letters and numbers">

        <label for="department" style="color:black">Department</label>
        <input type="text" name="department">

        <label for="year_of_study" style="color:black">Year of Study</label>
        <select name="year_of_study">
            <option value="">Select Year</option>
            <option value="1">1st Year</option>
            <option value="2">2nd Year</option>
            <option value="3">3rd Year</option>
            <option value="4">4th Year</option>
        </select>

        <button type="submit">Register</button>
    </form>
</div>

<?php include 'footer.php'; ?>
