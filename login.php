<?php
include("conexão.php");

$erro = "";

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['Usuario'] ?? '');
    $senha = trim($_POST['Senha'] ?? '');

    if (empty($usuario)) {
        $erro = "Preencha seu e-mail.";
    } elseif (empty($senha)) {
        $erro = "Preencha sua senha.";
    } else {
        $stmt = $mysqli->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($usuario_bd = $resultado->fetch_assoc()) {
            // Comparação direta ou por hash
            if ($senha === $usuario_bd['senha'] || password_verify($senha, $usuario_bd['senha'])) {
                session_start();
                $_SESSION['id'] = $usuario_bd['id'];
                $_SESSION['nome'] = $usuario_bd['nome'];
                header("Location: painel.php");
                exit();
            } else {
                $erro = "E-mail ou senha incorretos.";
            }
        } else {
            $erro = "E-mail ou senha incorretos.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Laboratórios — Login</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #080918; min-height: 100vh; display: flex; flex-direction: column; }

    .page { display: flex; min-height: 100vh; }

    /* LEFT PANEL */
    .left {
      display: none;
      flex: 1;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
      background: linear-gradient(135deg, #090b1f 0%, #0f1035 60%, #1a1060 100%);
    }
    @media (min-width: 1024px) { .left { display: flex; } }

    .left-glow {
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 80% 60% at 50% 80%, rgba(80,60,180,0.28) 0%, transparent 70%),
        radial-gradient(ellipse 60% 40% at 50% 100%, rgba(60,40,160,0.35) 0%, transparent 60%);
    }

    .lab-rows { position: absolute; bottom: 0; left: 0; right: 0; height: 256px; pointer-events: none; }
    .lab-row { position: absolute; display: flex; gap: 24px; justify-content: center; width: 100%; }
    .lab-monitor { display: flex; flex-direction: column; align-items: center; gap: 4px; }
    .mon-screen { width: 54px; height: 38px; background: #2d2080; border: 1.5px solid #4a38c4; border-radius: 3px; }
    .mon-neck { width: 12px; height: 18px; background: #1e165c; border-radius: 2px; }
    .mon-base { width: 38px; height: 5px; background: #1a1250; border-radius: 2px; }

    .left-content { position: relative; z-index: 10; display: flex; flex-direction: column; align-items: center; text-align: center; padding: 0 40px; }
    .icon-box {
      margin-bottom: 24px; width: 96px; height: 96px;
      background: rgba(90,70,220,0.22); border: 1.5px solid rgba(120,100,240,0.45);
      border-radius: 20px; display: flex; align-items: center; justify-content: center;
    }
    .left-title { font-size: 36px; font-weight: 700; color: #fff; margin-bottom: 8px; }
    .left-sub { font-size: 15px; color: #9b99c8; margin-bottom: 16px; }
    .left-desc { font-size: 14px; color: #7472a8; line-height: 1.6; }

    /* RIGHT PANEL */
    .right { flex: 1; display: flex; align-items: center; justify-content: center; padding: 48px 24px; }

    .card {
      width: 100%; max-width: 440px;
      background: #111228; border: 1px solid rgba(255,255,255,0.06);
      border-radius: 20px; padding: 32px;
    }

    .card-header { text-align: center; margin-bottom: 32px; }
    .card-title { font-size: 22px; font-weight: 700; color: #fff; margin-bottom: 8px; }
    .card-subtitle { font-size: 14px; color: #8b89b8; }

    .form { display: flex; flex-direction: column; gap: 20px; }

    .field { display: flex; flex-direction: column; gap: 6px; }
    .field label { font-size: 13px; font-weight: 500; color: #fff; }

    .input-wrap {
      display: flex; align-items: center; gap: 12px;
      background: #0c0d20; border: 1px solid rgba(255,255,255,0.08);
      border-radius: 12px; padding: 0 16px; height: 52px;
      transition: border-color 0.2s;
    }
    .input-wrap:focus-within { border-color: rgba(91,79,233,0.5); }
    .input-wrap input {
      flex: 1; background: transparent; border: none; outline: none;
      font-size: 14px; color: #d4d2f0;
    }
    .input-wrap input::placeholder { color: #4a4870; }
    .input-wrap svg { flex-shrink: 0; }
    .icon-btn { background: none; border: none; cursor: pointer; opacity: 0.6; transition: opacity 0.2s; display: flex; }
    .icon-btn:hover { opacity: 1; }

    .forgot { display: flex; justify-content: flex-end; }
    .forgot button { background: none; border: none; cursor: pointer; font-size: 13px; font-weight: 500; color: #6b5ee8; }

    .btn-primary {
      display: flex; align-items: center; justify-content: center; gap: 8px;
      width: 100%; height: 52px; background: #5b4fe9;
      border: none; border-radius: 12px; color: #fff;
      font-size: 15px; font-weight: 600; cursor: pointer; transition: opacity 0.2s;
    }
    .btn-primary:hover { opacity: 0.9; }

    .alert-error {
      background: rgba(239, 68, 68, 0.15);
      border: 1px solid rgba(239, 68, 68, 0.4);
      color: #f87171;
      padding: 12px 16px;
      border-radius: 12px;
      font-size: 14px;
      text-align: center;
    }

    /* FOOTER */
    .footer {
      position: fixed; bottom: 0; left: 0; right: 0;
      display: flex; align-items: center; justify-content: center; gap: 8px;
      padding: 10px; border-top: 1px solid rgba(255,255,255,0.04);
      background: #080918;
    }
    .footer span { font-size: 12px; color: #55537a; text-align: center; }

    .card-link { background: none; border: none; cursor: pointer; font-weight: 500; color: #6b5ee8; }
  </style>
</head>
<body>

<div class="page">
  <!-- LEFT PANEL -->
  <div class="left">
    <div class="left-glow"></div>
    <div class="lab-rows" id="labRows"></div>
    <div class="left-content">
      <div class="icon-box">
        <svg width="52" height="52" viewBox="0 0 52 52" fill="none">
          <rect x="4" y="8" width="44" height="28" rx="3" stroke="#7c6ee8" stroke-width="2.5"/>
          <rect x="8" y="12" width="36" height="20" rx="1.5" fill="rgba(90,70,200,0.25)"/>
          <line x1="20" y1="36" x2="32" y2="36" stroke="#7c6ee8" stroke-width="2.5"/>
          <rect x="18" y="36" width="16" height="5" rx="1" fill="rgba(90,70,200,0.3)"/>
          <ellipse cx="26" cy="44" rx="8" ry="2" fill="rgba(90,70,200,0.25)"/>
          <line x1="26" y1="36" x2="26" y2="42" stroke="#7c6ee8" stroke-width="2"/>
        </svg>
      </div>
      <p class="left-title">Laboratórios</p>
      <p class="left-sub">Agendamento de laboratórios de informática</p>
      <p class="left-desc">Facilidade, organização e eficiência<br>para o seu dia a dia.</p>
    </div>
  </div>

  <!-- RIGHT PANEL -->
  <div class="right">
    <div class="card">
      <div id="loginView">
        <div class="card-header">
          <p class="card-title">Bem-vindo de volta!</p>
          <p class="card-subtitle">Faça login para acessar o sistema de agendamento.</p>
        </div>

        <form action="" method="POST" class="form">
          
          <?php if (!empty($erro)): ?>
            <div class="alert-error">
              <?php echo htmlspecialchars($erro); ?>
            </div>
          <?php endif; ?>

          <!-- Email -->
          <div class="field">
            <label for="inputUsuario">E-mail</label>
            <div class="input-wrap">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6b68a0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
              </svg>
              <input type="email" id="inputUsuario" name="Usuario" placeholder="seu@email.com" value="<?php echo isset($_POST['Usuario']) ? htmlspecialchars($_POST['Usuario']) : ''; ?>" />
            </div>
          </div>

          <!-- Password -->
          <div class="field">
            <label for="mainPw">Senha</label>
            <div class="input-wrap">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6b68a0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
              <input type="password" id="mainPw" name="Senha" placeholder="Digite sua senha" />
              <button type="button" class="icon-btn" onclick="togglePw('mainPw', this)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6b68a0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                </svg>
              </button>
            </div>
            <div class="forgot"><button type="button">Esqueceu sua senha?</button></div>
          </div>

          <!-- Submit -->
          <button type="submit" class="btn-primary">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
              <polyline points="10 17 15 12 10 7"/>
              <line x1="15" y1="12" x2="3" y2="12"/>
            </svg>
            Entrar
          </button>
        </form>

        <p style="margin-top:24px;text-align:center;font-size:14px;color:#6b69a0">
          Não tem uma conta? <button type="button" class="card-link">Fale com o administrador.</button>
        </p>
      </div>
    </div>
  </div>
</div>

<!-- FOOTER -->
<div class="footer">
  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#55537a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
    <rect x="9" y="11" width="6" height="5" rx="1"/>
    <path d="M12 11V9a2 2 0 0 0-4 0v2"/>
  </svg>
  <span>Sistema seguro e exclusivo para alunos e professores. Todos os direitos reservados.</span>
</div>

<script>
  const labRows = document.getElementById('labRows');
  [0,1,2].forEach(row => {
    const div = document.createElement('div');
    div.className = 'lab-row';
    div.style.bottom = (row * 52) + 'px';
    div.style.opacity = (0.18 - row * 0.04);
    for (let i = 0; i < 5; i++) {
      div.innerHTML += `<div class="lab-monitor"><div class="mon-screen"></div><div class="mon-neck"></div><div class="mon-base"></div></div>`;
    }
    labRows.appendChild(div);
  });

  function togglePw(id, btn) {
    const input = document.getElementById(id);
    const isText = input.type === 'text';
    input.type = isText ? 'password' : 'text';
    btn.innerHTML = isText
      ? `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6b68a0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`
      : `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6b68a0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>`;
  }
</script>
</body>
</html>