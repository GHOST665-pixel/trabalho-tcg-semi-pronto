<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DexFolio - Criar Conta</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #131118;
            background-image: 
                radial-gradient(circle at 20% 25%, rgba(62, 34, 68, 0.45) 0%, transparent 50%),
                radial-gradient(circle at 80% 75%, rgba(88, 39, 32, 0.35) 0%, transparent 50%);
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 48px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            background-color: rgba(19, 17, 24, 0.6);
            backdrop-filter: blur(8px);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #fff;
        }

        .logo-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(180deg, #f05a28 0%, #f05a28 46%, #18161f 46%, #18161f 54%, #ffffff 54%, #ffffff 100%);
            border: 2px solid #2b2736;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-icon::after {
            content: '';
            width: 10px;
            height: 10px;
            background: #ffffff;
            border: 2.5px solid #18161f;
            border-radius: 50%;
        }

        .brand-text h1 {
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
        }

        .brand-text span {
            font-size: 11px;
            color: #9ca3af;
            display: block;
        }

        .btn-home {
            background-color: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #f3f4f6;
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s;
        }

        .btn-home:hover {
            background-color: rgba(255, 255, 255, 0.12);
        }

        main {
            flex: 1;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 48px 32px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 64px;
            align-items: center;
        }

        .pill-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            color: #d1d5db;
            margin-bottom: 24px;
        }

        .pill-badge span {
            color: #f05a28;
            font-weight: bold;
        }

        .hero-title {
            font-size: 54px;
            font-weight: 800;
            line-height: 1.08;
            letter-spacing: -0.02em;
            margin-bottom: 20px;
        }

        .hero-subtitle {
            font-size: 16px;
            color: #9ca3af;
            line-height: 1.6;
            max-width: 480px;
            margin-bottom: 44px;
        }

        .features-list {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }

        .feature-number {
            background-color: rgba(240, 90, 40, 0.12);
            border: 1px solid rgba(240, 90, 40, 0.25);
            color: #f05a28;
            font-size: 12px;
            font-weight: 700;
            padding: 6px 10px;
            border-radius: 8px;
            min-width: 38px;
            text-align: center;
        }

        .feature-info h3 {
            font-size: 14px;
            font-weight: 700;
            color: #f9fafb;
            margin-bottom: 4px;
        }

        .feature-info p {
            font-size: 13px;
            color: #9ca3af;
        }

        .form-card {
            background-color: #191720;
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 20px;
            padding: 36px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .form-tag {
            color: #f05a28;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            display: block;
            margin-bottom: 8px;
        }

        .form-card h2 {
            font-size: 28px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 8px;
        }

        .form-desc {
            font-size: 13px;
            color: #9ca3af;
            margin-bottom: 24px;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #fca5a5;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.15);
            border: 1px solid rgba(34, 197, 94, 0.35);
            color: #86efac;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #e5e7eb;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            background-color: #121017;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 12px 14px;
            color: #ffffff;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        input::placeholder {
            color: #6b7280;
        }

        input:focus {
            border-color: #f05a28;
        }

        .input-hint {
            display: block;
            font-size: 11px;
            color: #6b7280;
            margin-top: 6px;
        }

        .btn-submit {
            width: 100%;
            background-color: #f05a28;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn-submit:hover {
            background-color: #e04d1c;
        }

        .btn-submit:active {
            transform: scale(0.99);
        }

        .security-note {
            text-align: center;
            font-size: 11px;
            color: #6b7280;
            margin-top: 14px;
        }

        @media (max-width: 900px) {
            main {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            header {
                padding: 16px 24px;
            }
            .hero-title {
                font-size: 40px;
            }
        }
    </style>
</head>
<body>

    <header>
        <a href="index.html" class="brand">
 <div class="logo-icon"></div>
            <div class="brand-text">
                <h1>DexFolio</h1>
                <span>Seu fichário de cartas</span>
            </div>
        </a>
        <a href="index.html" class="btn-home">Voltar para a home</a>
    </header>

    <main>
        <section class="left-content">
            <div class="pill-badge">
                <span>✦</span> Sua coleção, do seu jeito
            </div>

            <h2 class="hero-title">Comece a organizar o que importa.</h2>
            <p class="hero-subtitle">
                Crie sua conta para guardar sua coleção, reorganizar cartas entre as folhas e acompanhar valores sem perder o seu fichário de verdade.
            </p>

            <div class="features-list">
                <div class="feature-item">
                    <div class="feature-number">01</div>
                    <div class="feature-info">
                        <h3>Organize em 3×3</h3>
                        <p>Visualize cada folha como no fichário físico.</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-number">02</div>
                    <div class="feature-info">
                        <h3>Encontre rapidamente</h3>
                        <p>Busque por nome, set, número ou raridade.</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-number">03</div>
                    <div class="feature-info">
                        <h3>Acompanhe valores</h3>
                        <p>Consulte os totais Liga e Myp da coleção.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="form-card">
            <span class="form-tag">Novo cadastro</span>
            <h2>Crie sua conta</h2>
            <p class="form-desc">Preencha seus dados para começar a organizar suas cartas.</p>

            <?php if (isset($_GET['erro'])): ?>
                <div class="alert alert-error"><?= htmlspecialchars($_GET['erro']) ?></div>
            <?php endif; ?>

            <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == '1'): ?>
                <div class="alert alert-success">Conta criada com sucesso! Você já pode fazer login.</div>
            <?php endif; ?>

            <form action="salvar.php" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="primnome">Primeiro nome</label>
                        <input type="text" id="primnome" name="usuario_primnome" maxlength="45" placeholder="Ex: Ash" required>
                    </div>

                    <div class="form-group">
                        <label for="sobrenome">Sobrenome</label>
                        <input type="text" id="sobrenome" name="usuario_sobrenome" maxlength="90" placeholder="Ex: Ketchum" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="username">Nome de usuário</label>
                        <input type="text" id="username" name="usuario_username" maxlength="45" placeholder="Ex: ash_ketchum" required>
                    </div>

                    <div class="form-group">
                        <label for="telefone">Telefone (opcional)</label>
                        <input type="text" id="telefone" name="usuario_telefone" maxlength="14" placeholder="11999999999">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="usuario_email" maxlength="60" placeholder="seuemail@exemplo.com" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="senha">Senha</label>
                        <input type="password" id="senha" name="usuario_senha" placeholder="Mínimo 8 caracteres" required>
                    </div>

                    <div class="form-group">
                        <label for="confirmar_senha">Confirmar senha</label>
                        <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="Repita a senha" required>
                    </div>
                </div>

                <span class="input-hint">A senha deve ter pelo menos 8 caracteres, uma letra e um número.</span>

                <button type="submit" class="btn-submit">Criar minha conta</button>
                <p class="security-note">Seus dados estão protegidos e não serão compartilhados.</p>
            </form>
        </section>
    </main>

</body>
</html>



