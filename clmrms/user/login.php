<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - CLMRMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="auth-shell">

    <!-- HERO -->
    <section class="auth-hero">
        <div class="brand">
            <div class="brand-badge">ACLC</div>
            <div>
                <h2>ACLC College of Mandaue</h2>
                <small>Computer Laboratory Maintenance System</small>
            </div>
        </div>

        <h1>Report computer hardware issues quickly.</h1>

        <p>
            Students and employees can sign in using their school account,
            report damaged or missing computer parts, and monitor the status
            of their submitted reports.
        </p>

        <span class="role-pill">User / Employee Portal</span>
    </section>

    <!-- LOGIN PANEL -->
    <section class="auth-panel">
        <div class="auth-card">

            <h2>Welcome Back</h2>
            <p>Login to continue to your dashboard.</p>

            <div id="loginError" class="notice hidden" style="background:#ffe8e9;border-color:#ffc5c8;color:#b4232a;"></div>

            <form id="userLoginForm">
                <div class="form-group">
                    <label for="schoolId">School ID</label>
                    <input id="schoolId" name="schoolId" class="input" type="text" inputmode="numeric"
                           pattern="[0-9]+" maxlength="12" placeholder="School ID (e.g. 202412345)"
                           title="School ID must contain numbers only" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" name="password" class="input" type="password"
                           placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>

            <!-- Only user-related links. No admin link on this page. -->
            <div class="auth-links">
                <a href="register.php">Create Account</a>
            </div>

        </div>
    </section>
</div>

<script>
    // School ID: numbers only
    document.getElementById("schoolId").addEventListener("input", function (e) {
        e.target.value = e.target.value.replace(/\D/g, "");
    });

    document.getElementById("userLoginForm").addEventListener("submit", async function (e) {
        e.preventDefault();
        const errorBox = document.getElementById("loginError");
        errorBox.classList.add("hidden");

        const schoolId = document.getElementById("schoolId").value.trim();
        const password = document.getElementById("password").value;

        if (!/^\d+$/.test(schoolId)) {
            errorBox.textContent = "School ID must contain numbers only.";
            errorBox.classList.remove("hidden");
            return;
        }

        const body = new FormData();
        body.append("school_id", schoolId);
        body.append("password", password);

        try {
            const res = await fetch("../api/user_login.php", { method: "POST", body });
            const data = await res.json();
            if (!data.ok) {
                errorBox.textContent = data.error || "Login failed.";
                errorBox.classList.remove("hidden");
                return;
            }
            if (data.user) {
                sessionStorage.setItem("clmrms_user", JSON.stringify({
                    schoolId: data.user.schoolId,
                    name: data.user.name,
                    type: data.user.type
                }));
            }
            location.href = data.redirect || "dashboard.php";
        } catch (err) {
            errorBox.textContent = "Cannot reach server. Check that PHP and MySQL are running.";
            errorBox.classList.remove("hidden");
        }
    });
</script>
</body>
</html>