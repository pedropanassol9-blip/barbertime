<?php
session_start();
require_once 'php/db_connect.php';

$stmt = $pdo->query("SELECT * FROM servicos ORDER BY id");
$servicos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberTime - Agende seu Horário</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>

    <header>
        <nav class="navbar">
            <div class="logo">BarberTime</div>
            <ul class="nav-links">
                <li><a href="#servicos">Serviços</a></li>
                <li><a href="meus_agendamentos.php">Meus Agendamentos</a></li>
                <?php if (isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'admin'): ?>
                    <li><a href="admin.php" style="color: var(--cor-destaque);">Admin</a></li>
                <?php endif; ?>
            </ul>
            <div class="nav-auth">
                <?php if (isset($_SESSION['usuario_nome'])): ?>
                    <span>Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</span>
                    <a href="logout.php" class="btn btn-principal">Sair</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-principal">Entrar</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <main>
        <section id="servicos" class="container">
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
            <?php endif; ?>

            <h2>Nossos Serviços</h2>
            <div class="servicos-grid">
                <?php foreach ($servicos as $servico): ?>
                <div class="servico-card">
                    <h3><?php echo htmlspecialchars($servico['nome']); ?></h3>
                    <p><?php echo htmlspecialchars($servico['descricao']); ?></p>
                    <div class="servico-preco">R$ <?php echo number_format($servico['preco'], 2, ',', '.'); ?></div>
                    <button 
                        class="btn btn-secundario btn-agendar <?php echo !isset($_SESSION['usuario_id']) ? 'requer-login' : ''; ?>" 
                        data-servico-id="<?php echo $servico['id']; ?>" 
                        data-servico-nome="<?php echo htmlspecialchars($servico['nome']); ?>">
                        Agendar Agora
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <div id="modal-agendamento" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h2>Faça seu Agendamento</h2>
            <form id="form-agendamento" action="php/schedule_handler.php" method="POST">
                <div class="form-group">
                    <label>Serviço Escolhido</label>
                    <input type="text" id="servico-selecionado" readonly>
                    <input type="hidden" id="servico-id-input" name="servico_id">
                </div>
                <div class="form-group">
                    <label>Profissional</label>
                    <input type="text" value="Barbeiro Principal" readonly>
                </div>
                <div class="form-group">
                    <label for="data-agendamento">Escolha a Data</label>
                    <input type="date" id="data-agendamento" name="data_agendamento" required>
                </div>
                <label>Escolha o Horário</label>
                <div id="horarios-disponiveis" class="horarios-grid">
                    <button type="button" class="btn-horario" data-horario="08:00:00">08:00</button>
                    <button type="button" class="btn-horario" data-horario="09:00:00">09:00</button>
                    <button type="button" class="btn-horario" data-horario="10:00:00">10:00</button>
                    <button type="button" class="btn-horario" data-horario="11:00:00">11:00</button>
                    <button type="button" class="btn-horario" data-horario="13:00:00">13:00</button>
                    <button type="button" class="btn-horario" data-horario="14:00:00">14:00</button>
                    <button type="button" class="btn-horario" data-horario="15:00:00">15:00</button>
                    <button type="button" class="btn-horario" data-horario="16:00:00">16:00</button>
                    <button type="button" class="btn-horario" data-horario="17:00:00">17:00</button>
                    <button type="button" class="btn-horario" data-horario="18:00:00">18:00</button>
                </div>
                <input type="hidden" id="hora-agendamento" name="hora_agendamento" required>
                <button type="submit" class="btn btn-principal" style="width: 100%;">Confirmar Agendamento</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>