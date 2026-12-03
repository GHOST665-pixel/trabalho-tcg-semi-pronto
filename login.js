const loginForm = document.getElementById("login-form");
const emailInput = document.getElementById("email");
const passwordInput = document.getElementById("password");
const togglePasswordBtn = document.getElementById("toggle-password");
const submitBtn = document.getElementById("submit-btn");
const feedbackMsg = document.getElementById("feedback-msg");

// Alternar visualização da senha
togglePasswordBtn.addEventListener("click", () => {
  const isPassword = passwordInput.type === "password";
  passwordInput.type = isPassword ? "text" : "password";
  togglePasswordBtn.textContent = isPassword ? "🙈" : "👁";
});

// Exibe alertas visuais na tela
function showFeedback(message, type) {
  feedbackMsg.textContent = message;
  feedbackMsg.className = `feedback-msg ${type}`;
}

// Envio do formulário para validação no banco de dados
loginForm.addEventListener("submit", async (e) => {
  e.preventDefault();

  const credenciais = {
    email: emailInput.value.trim(),
    password: passwordInput.value,
    remember: document.getElementById("remember-me").checked
  };

  submitBtn.disabled = true;
  submitBtn.textContent = "Verificando...";
  feedbackMsg.className = "feedback-msg";

  try {
    // =========================================================================
    // INTEGRAÇÃO COM SEU BACKEND / BANCO DE DADOS
    // Substitua '/api/login' pela rota do seu servidor (Node, PHP, Python, etc.)
    // =========================================================================
    const response = await fetch("/api/login", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify(credenciais)
    });

    const data = await response.json();

    if (!response.ok) {
      throw new Error(data.message || "E-mail ou senha incorretos.");
    }

    // Salva o token/sessão do usuário retornado pelo banco
    localStorage.setItem("dexfolio_token", data.token);
    localStorage.setItem("dexfolio_user", JSON.stringify(data.user));

    showFeedback("Login realizado! Abrindo seu fichário...", "success");

    // Redireciona para a página do fichário criado anteriormente
    setTimeout(() => {
      window.location.href = "index.html";
    }, 800);

  } catch (error) {
    showFeedback(error.message, "error");
    submitBtn.disabled = false;
    submitBtn.textContent = "Entrar no Fichário";
  }
});
