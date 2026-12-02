<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personnel Login - CLMRMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body{min-height:100vh;display:grid;place-items:center;margin:0;padding:20px;box-sizing:border-box;background:var(--bg,#f3f6fb)}
        .login-box{width:min(400px,100%);background:#fff;border:1px solid var(--line,#e3e8ef);border-radius:16px;padding:28px;box-shadow:var(--shadow,0 10px 30px rgba(15,23,42,.08))}
        .login-box h1{margin:0 0 4px;font-size:22px;color:var(--navy,#0b1f4d)}
        .login-box p{margin:0 0 18px;color:var(--muted,#64748b);font-size:14px}
        .login-box label{display:block;font-size:12px;color:var(--muted,#64748b);margin-top:12px}
        .login-box input{width:100%;box-sizing:border-box;margin-top:4px;padding:11px 12px;border:1px solid var(--line,#e3e8ef);border-radius:10px;font-size:14px}
        .login-box button{width:100%;margin-top:18px;padding:12px;border:0;border-radius:10px;background:var(--blue,#165dff);color:#fff;font-size:15px;font-weight:600;cursor:pointer}
        .err{color:#c0262d;font-size:13px;min-height:18px;margin-top:10px}
        .alt{display:block;text-align:center;margin-top:16px;font-size:13px;color:var(--muted,#64748b)}
    </style>
</head>
<body>
<form class="login-box" id="loginForm" autocomplete="off">
    <h1>Personnel Login</h1>
    <p>Sign in to view reports and add verification comments.</p>
    <label>Username<input id="user" required autofocus></label>
    <label>Password<input id="pass" type="password" required></label>
    <div class="err" id="err"></div>
    <button type="submit">Sign in</button>
    <a class="alt" href="../admin/login.php">Administrator login</a>
</form>

<script>

    document.getElementById("loginForm").addEventListener("submit", async function (e) {
        e.preventDefault();
        const err = document.getElementById("err");
        if (err) err.textContent = "";

        const username = document.getElementById("user").value.trim();
        const password = document.getElementById("pass").value;

        const body = new FormData();
        body.append("username", username);
        body.append("password", password);

        try {
            const res = await fetch("../api/admin_login.php", { method: "POST", body });
            const data = await res.json();
            if (!data.ok) {
                if (err) err.textContent = data.error || "Login failed.";
                else alert(data.error || "Login failed.");
                return;
            }
            if (data.role !== "technician") {
                if (err) err.textContent = "This portal is for technicians only.";
                else alert("This portal is for technicians only.");
                return;
            }
            if (data.user) {
                sessionStorage.setItem("clmrms_admin", JSON.stringify({
                    username: data.user.username,
                    name: data.user.name,
                    role: "technician",
                    staffId: data.user.staffId
                }));
            }
            location.href = data.redirect || "dashboard.php";
        } catch (ex) {
            if (err) err.textContent = "Cannot reach server. Check PHP and MySQL.";
            else alert("Cannot reach server.");
        }
    });

</script>
</body>
</html>