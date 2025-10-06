<?php
session_start();

// Se o usuário não estiver logado, redireciona para a página de login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'php/db_connect.php';

$cliente_id = $_SESSION['usuario_id'];

// Busca os agendamentos do cliente logado
$stmt = $pdo->prepare("
    SELECT 
        a.id,
        s.nome AS servico_nome,
        a.data_agendamento,
        a.hora_agendamento,
        a.status
    FROM agendamentos a
    JOIN servicos s ON a.id_servico = s.id
    WHERE a.id_cliente = ?
    ORDER BY a.data_agendamento DESC, a.hora_agendamento DESC
");
$stmt->execute([$cliente_id]);
$agendamentos = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Agendamentos - BarberTime</title>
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
                <li><a href="index.php#servicos">Serviços</a></li>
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
        <div class="container">
            <h1>Meus Agendamentos</h1>
            <section class="agendamentos-section">
                <h2>Histórico de Agendamentos</h2>
                <?php if (count($agendamentos) > 0): ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Serviço</th>
                                    <th>Data</th>
                                    <th>Hora</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($agendamentos as $agendamento): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($agendamento['servico_nome']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($agendamento['data_agendamento'])); ?></td>
                                        <td><?php echo date('H:i', strtotime($agendamento['hora_agendamento'])); ?></td>
                                        <td><?php echo ucfirst(htmlspecialchars($agendamento['status'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>Você ainda não fez nenhum agendamento.</p>
                <?php endif; ?>
            </section>
        </div>
    </main>
    
</body>
</html>