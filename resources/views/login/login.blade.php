<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banco Digital - Login Seguro</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #047857; /* Verde Escuro Profissional */
            --secondary-color: #1e293b; /* Preto / Slate Escuro para acento */
            --text-color: #333;
            --bg-color: #f9fafb; /* Fundo claro */
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            
            /* Adiciona Imagem de Fundo (Preto e Verde Abstrato) */
            background-image: url('https://placehold.co/1920x1080/1e293b/047857?text=Modern+Bank+Security+Pattern');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .login-card {
            max-width: 420px;
            width: 100%;
            border: none;
            border-radius: 1rem; /* Cantos arredondados */
            /* Fundo branco semi-transparente para legibilidade sobre a imagem */
            background-color: rgba(255, 255, 255, 0.95); 
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2); /* Sombra mais forte devido ao fundo escuro */
            padding: 30px;
        }

        .bank-logo {
            color: var(--primary-color);
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bank-logo::before {
            margin-right: 10px;
            font-size: 1.5em;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.25); /* Sombra de foco com cor primária verde */
        }

        .btn-primary-bank {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 600;
            transition: background-color 0.3s, transform 0.2s;
            border-radius: 0.5rem;
        }

        .btn-primary-bank:hover {
            background-color: #035d44; /* Verde mais escuro no hover */
            border-color: #035d44;
            transform: translateY(-1px);
        }

        .text-link {
            color: var(--secondary-color); /* Links em preto/slate */
            text-decoration: none;
            font-weight: 500;
        }
        
        .text-link:hover {
            color: var(--primary-color); /* Link hover em verde */
            text-decoration: underline;
        }

        /* Responsividade para tela pequena */
        @media (max-width: 576px) {
            .login-card {
                padding: 20px;
                border-radius: 0.75rem;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <!-- Cartão de Login -->
                <div class="card login-card">
                    <div class="card-body text-center">
                        
                        <!-- Logotipo/Título do Banco -->
                        <div class="bank-logo">Banco Seguro</div>
                        <h2 class="h5 text-secondary mb-4">Acesse sua conta digital</h2>

                        <form id="loginForm" action="{{ route('login') }}" method="POST">
                            @csrf
                            <!-- Campo de Usuário/CPF -->
                            <div class="mb-3">
                                <label for="accountNumber" class="form-label visually-hidden">Conta / CPF</label>
                                <input type="text" class="form-control form-control-lg rounded-3" id="accountNumber" placeholder="CPF ou Número da Conta" required>
                            </div>
                            
                            <!-- Campo de Senha -->
                            <div class="mb-4">
                                <label for="password" class="form-label visually-hidden">Senha</label>
                                <input type="password" class="form-control form-control-lg rounded-3" id="password" placeholder="Senha" required>
                            </div>

                            <!-- Botão de Login -->
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary-bank btn-lg">Entrar</button>
                            </div>
                            
                            <!-- Links de Ajuda -->
                            <div class="d-flex justify-content-between flex-wrap mt-3">
                                <a href="#" class="text-link small me-2 mb-2 mb-sm-0">Esqueci minha senha</a>
                                <a href="#" class="text-link small">Ainda não sou cliente</a>
                            </div>
                        </form>
                        
                    </div>
                    <!-- Footer do Card (opcional) -->
                    <div class="card-footer bg-transparent border-0 pt-3">
                        <p class="text-muted small text-center mb-0">Seus dados estão protegidos.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS CDN (Bundle with Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Função para simular o login (apenas para demonstração)
        document.getElementById('loginForm').addEventListener('submit', function(event) {
            event.preventDefault();
            
            // Simulação de validação e feedback
            const accountNumber = document.getElementById('accountNumber').value;
            const password = document.getElementById('password').value;
            
            if (accountNumber && password) {
                // Em um ambiente real, aqui ocorreria a chamada à API
                console.log(`Tentativa de Login com: ${accountNumber} e senha (oculta)`);
                
                // Exibir uma mensagem de sucesso (substituir por um modal ou redirecionamento em apps reais)
                alertUser("Aguarde...", "Estamos validando seus dados.", "info");

                setTimeout(() => {
                    // Após 2 segundos, simular sucesso
                    alertUser("Sucesso!", "Login simulado realizado com sucesso!", "success");
                    // Redirecionamento simulado
                    // window.location.href = "/dashboard"; 
                }, 2000);
                
            } else {
                alertUser("Erro!", "Por favor, preencha todos os campos.", "danger");
            }
        });

        // Função para mostrar alertas customizados (substitui alert() nativo)
        function alertUser(title, message, type) {
            // Cria um elemento de alerta
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show fixed-top mx-auto mt-3" 
                     role="alert" style="max-width: 90%; width: 400px; z-index: 1050;">
                    <strong>${title}</strong> ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            
            // Adiciona ao corpo do documento
            const alertContainer = document.createElement('div');
            alertContainer.innerHTML = alertHtml;
            document.body.appendChild(alertContainer.firstChild);

            // Remove o alerta após 5 segundos
            setTimeout(() => {
                const alertElement = alertContainer.querySelector('.alert');
                if (alertElement) {
                     const bsAlert = bootstrap.Alert.getOrCreateInstance(alertElement);
                     bsAlert.close();
                }
            }, 5000);
        }
    </script>

</body>
</html>