<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - CLMRMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="auth-shell">

    <section class="auth-hero">
        <div class="brand">
            <div class="brand-badge">ACLC</div>
            <div>
                <h2>ACLC College of Mandaue</h2>
                <small>User Registration</small>
            </div>
        </div>
        <h1>Create your school-based account.</h1>
        <p>
            Use your valid ACLC school ID number and official school email.
            Registration is for students and employees only. Connect this form
            to your database later for real ID verification.
        </p>
        <span class="role-pill">Student / Employee Registration</span>
    </section>

    <section class="auth-panel">
        <div class="auth-card">
            <h2>Create an Account</h2>
            <p>Register using your school information.</p>

            <div id="regError" class="notice hidden" style="background:#ffe8e9;border-color:#ffc5c8;color:#b4232a;"></div>

            <form id="registerForm">
                <div class="row">
                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <input id="fullName" class="input" type="text" maxlength="60"
                               placeholder="FullNAME" title="Full name must contain letters only" required>
                    </div>
                    <div class="form-group">
                        <label for="regSchoolId">School ID</label>
                        <input id="regSchoolId" class="input" type="text" inputmode="numeric"
                               pattern="[0-9]+" maxlength="12" placeholder="(e.g. 202412345)"
                               title="School ID must contain numbers only" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input id="email" class="input" type="email" placeholder="Enter your email address" required>
                </div>

                <!-- Only Student / Employee. No admin option. -->
                <div class="form-group">
                    <label for="userType">User Type</label>
                    <select id="userType" class="select" required>
                        <option value="">Select type</option>
                        <option value="Student">Student</option>
                        <option value="Employee">Employee</option>
                    </select>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label for="pw1">Password</label>
                        <input id="pw1" class="input" type="password" required>
                    </div>
                    <div class="form-group">
                        <label for="pw2">Confirm Password</label>
                        <input id="pw2" class="input" type="password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Register</button>
            </form>

            <div class="auth-links">
                <a href="login.php">Already have an account?</a>
            </div>
        </div>
    </section>
</div>

<script>
    document.getElementById("fullName").addEventListener("input", function (e) {
        e.target.value = e.target.value.replace(/[^\p{L}\s.'-]/gu, "");
    });
    document.getElementById("regSchoolId").addEventListener("input", function (e) {
        e.target.value = e.target.value.replace(/\D/g, "");
    });

    document.getElementById("registerForm").addEventListener("submit", async function (e) {
        e.preventDefault();
        const errorBox = document.getElementById("regError");
        const showError = msg => { errorBox.textContent = msg; errorBox.classList.remove("hidden"); };
        errorBox.classList.add("hidden");

        const name = document.getElementById("fullName").value.trim();
        const schoolId = document.getElementById("regSchoolId").value.trim();
        const email = document.getElementById("email").value.trim();
        const type = document.getElementById("userType").value;
        const pw1 = document.getElementById("pw1").value;
        const pw2 = document.getElementById("pw2").value;

        if (!/^[\p{L}\s.'-]+$/u.test(name) || !/\p{L}/u.test(name)) return showError("Full Name must contain letters only.");
        if (!/^\d+$/.test(schoolId)) return showError("School ID must contain numbers only.");
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return showError("Please enter a valid email address.");
        if (!["Student", "Employee"].includes(type)) return showError("Please select Student or Employee.");
        if (pw1 !== pw2) return showError("Passwords do not match.");

        const body = new FormData();
        body.append("full_name", name);
        body.append("school_id", schoolId);
        body.append("email", email);
        body.append("user_type", type);
        body.append("password", pw1);
        body.append("password_confirm", pw2);

        try {
            const res = await fetch("../api/user_register.php", { method: "POST", body });
            const data = await res.json();
            if (!data.ok) return showError(data.error || "Registration failed.");
            alert(data.message || "Account created! You can now log in.");
            location.href = "login.php";
        } catch (err) {
            showError("Cannot reach server. Check that PHP and MySQL are running.");
        }
    });
</script>
</body>
</html>