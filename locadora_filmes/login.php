<?php
require 'conexao.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$erro = $_SESSION['login_erro'] ?? '';
unset($_SESSION['login_erro']);
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Login - CHH Locadora</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Fonte Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap + CSS próprio -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body class="login-page">

    <div class="login-card">
        <img src="assets/img/logo_chh.png" alt="CHH Locadora" class="login-logo">

        <h3 class="mb-1">CHH Locadora</h3>
        <p class="text-muted mb-4">Acesso do funcionário</p>

        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="login_action.php" method="POST">
            
            <div class="mb-3 text-start">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>

            
            <div class="mb-3 text-start">
                <label for="senha" class="form-label">Senha</label>
                <div class="password-wrapper">
                    <input type="password" name="senha" id="senha" class="form-control" required>

                    <span
                        class="toggle-password"
                        onclick="togglePassword()"
                        title="Toque para ver sua senha"
                        aria-label="Mostrar ou ocultar senha"
                    >
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                             viewBox="0 0 24 24" fill="none" stroke="#6b7280" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            
                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </span>
                </div>
            </div>

            <button class="btn btn-primary login-btn">Entrar</button>
        </form>
    </div>

    
    <script>
    function togglePassword() {
        const input = document.getElementById("senha");
        const icon = document.getElementById("eyeIcon");
        if (!input || !icon) return;

        if (input.type === "password") {
            input.type = "text";
            icon.innerHTML = `
                <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8
                         a21.81 21.81 0 0 1 5.06-7.94"/>
                <path d="M1 1l22 22" />
                <path d="M9.53 9.53A3 3 0 0 0 12 15a3 3 0 0 0 2.47-4.47"/>
            `;
        } else {
            input.type = "password";
            icon.innerHTML = `
                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                <circle cx="12" cy="12" r="3"/>
            `;
        }
    }
    </script>

</body>
</html>
