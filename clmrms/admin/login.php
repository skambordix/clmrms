<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - CLMRMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="auth-shell">

    <section class="auth-hero">
        <div class="brand">
            <div class="brand-badge">ACLC</div>
            <div>
                <h2>ACLC College of Mandaue</h2>
                <small>Computer Laboratory Maintenance System</small>
            </div>
        </div>

        <h1>Monitor all five laboratories in one place.</h1>

        <p>
            Administrators and technical personnel can review reported hardware
            issues, monitor 45 computer sets per laboratory, update repair
            status, and prepare consolidated reports.
        </p>

        <span class="role-pill">Admin / Technical Portal</span>
    </section>

    <section class="auth-panel">
        <div class="auth-card">

            <h2>Admin Login</h2>
            <p>Enter your authorized account.</p>

            <div id="loginError" class="notice hidden" style="background:#ffe8e9;border-color:#ffc5c8;color:#b4232a;"></div>

            <form id="adminLoginForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input id="username" name="username" class="input" type="text" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" name="password" class="input" type="password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>

            <!-- No link to the user portal: the two portals are fully separate. -->

        </div>
    </section>
</div>

<script>

    document.getElementById("adminLoginForm").addEventListener("submit", async function (e) {
        e.preventDefault();
        const errorBox = document.getElementById("loginError");
        if (errorBox) errorBox.classList.add("hidden");

        const username = (document.getElementById("username") || document.querySelector("[name=username]")).value.trim();
        const password = (document.getElementById("password") || document.querySelector("[name=password]")).value;

        const body = new FormData();
        body.append("username", username);
        body.append("password", password);

        try {
            const res = await fetch("../api/admin_login.php", { method: "POST", body });
            const data = await res.json();
            if (!data.ok) {
                if (errorBox) {
                    errorBox.textContent = data.error || "Login failed.";
                    errorBox.classList.remove("hidden");
                } else {
                    alert(data.error || "Login failed.");
                }
                return;
            }
            // Only allow admin role on this portal
            if (data.role && data.role !== "admin") {
                if (errorBox) {
                    errorBox.textContent = "This portal is for administrators only.";
                    errorBox.classList.remove("hidden");
                }
                return;
            }
            // Keep dashboard working (it still reads sessionStorage)
            if (data.user) {
                sessionStorage.setItem("clmrms_admin", JSON.stringify({
                    username: data.user.username,
                    name: data.user.name,
                    role: data.user.role,
                    staffId: data.user.staffId
                }));
            }
            location.href = data.redirect || "dashboard.php";
        } catch (err) {
            if (errorBox) {
                errorBox.textContent = "Cannot reach server. Check PHP and MySQL.";
                errorBox.classList.remove("hidden");
            } else {
                alert("Cannot reach server. Check PHP and MySQL.");
            }
        }
    });

</script>
</body>
</html>