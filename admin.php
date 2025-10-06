<?php
session_start();

// 1. VERIFICAÇÃO DE SEGURANÇA
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header("Location: index.php");
    exit();
}

require_once 'php/db_connect.php';

// 2. BUSCAR DADOS PARA EXIBIÇÃO
// Busca os próximos agendamentos
$agendamentosStmt = $pdo->query("
    SELECT 
        a.id, 
        u.nome AS cliente_nome, 
        s.nome AS servico_nome, 
        a.data_agendamento, 
        a.hora_agendamento, 
        a.status
    FROM agendamentos a
    JOIN usuarios u ON a.id_cliente = u.id
    JOIN servicos s ON a.id_servico = s.id
    WHERE a.status = 'pendente'
    ORDER BY a.data_agendamento, a.hora_agendamento
");
$agendamentos = $agendamentosStmt->fetchAll();

// Busca todos os serviços
$servicosStmt = $pdo->query("SELECT * FROM servicos ORDER BY nome");
$servicos = $servicosStmt->fetchAll();

// Busca todos os clientes
$clientesStmt = $pdo->query("SELECT id, nome, email, telefone FROM usuarios WHERE tipo_usuario = 'cliente' ORDER BY nome");
$clientes = $clientesStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Administrador - BarberTime</title>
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
                <li><a href="index.php">Ver Site</a></li>
            </ul>
            <div class="nav-auth">
                <span>Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</span>
                <a href="logout.php" class="btn btn-principal">Sair</a>
            </div>
        </nav>
    </header>

    <main class="container">
        
        <div id="edit-service-modal" class="modal">
            <div class="modal-content">
                <span class="close-button">&times;</span>
                <h2>Editar Serviço</h2>
                <form id="edit-service-form" action="php/service_action.php" method="POST">
                    <input type="hidden" name="action" value="editar">
                    <input type="hidden" name="id" id="edit-service-id">

                    <div class="form-group">
                        <label for="edit-service-nome">Nome do Serviço</label>
                        <input type="text" id="edit-service-nome" name="nome" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-service-descricao">Descrição</label>
                        <input type="text" id="edit-service-descricao" name="descricao" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-service-preco">Preço</label>
                        <input type="number" id="edit-service-preco" name="preco" step="0.01" required>
                    </div>
                    <button type="submit" class="btn btn-principal" style="width: 100%;">Salvar Alterações</button>
                </form>
            </div>
        </div>
        <h1>Painel de Controle</h1>

        <section class="admin-section">
            <h2>Próximos Agendamentos</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Serviço</th>
                            <th>Data</th>
                            <th>Hora</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($agendamentos) > 0): ?>
                            <?php foreach ($agendamentos as $agendamento): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($agendamento['cliente_nome']); ?></td>
                                    <td><?php echo htmlspecialchars($agendamento['servico_nome']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($agendamento['data_agendamento'])); ?></td>
                                    <td><?php echo date('H:i', strtotime($agendamento['hora_agendamento'])); ?></td>
                                    <td class="action-buttons">
                                        <a href="php/appointment_action.php?id=<?php echo $agendamento['id']; ?>&action=concluir" class="btn-action btn-concluir">Concluir</a>
                                        <a href="php/appointment_action.php?id=<?php echo $agendamento['id']; ?>&action=cancelar" class="btn-action btn-cancelar">Cancelar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">Nenhum agendamento pendente.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="admin-section">
            <h2>Gerenciar Serviços</h2>
            <form action="php/service_action.php" method="POST" class="add-form">
                <input type="hidden" name="action" value="adicionar">
                <input type="text" name="nome" placeholder="Nome do Serviço" required>
                <input type="text" name="descricao" placeholder="Descrição" required>
                <input type="number" name="preco" step="0.01" placeholder="Preço (ex: 40.00)" required>
                <button type="submit" class="btn btn-principal">Adicionar</button>
            </form>
            <div class="table-container">
                <table>
                    <tbody>
                        <?php foreach ($servicos as $servico): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($servico['nome']); ?></td>
                                <td>R$ <?php echo number_format($servico['preco'], 2, ',', '.'); ?></td>
                                <td class="action-buttons">
                                    <button class="btn-action btn-editar" 
                                            data-id="<?php echo $servico['id']; ?>"
                                            data-nome="<?php echo htmlspecialchars($servico['nome']); ?>"
                                            data-descricao="<?php echo htmlspecialchars($servico['descricao']); ?>"
                                            data-preco="<?php echo $servico['preco']; ?>">
                                        Editar
                                    </button>

                                    <form action="php/service_action.php" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este serviço?');">
                                        <input type="hidden" name="action" value="excluir">
                                        <input type="hidden" name="id" value="<?php echo $servico['id']; ?>">
                                        <button type="submit" class="btn-action btn-cancelar">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="admin-section">
            <h2>Clientes Cadastrados</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Telefone</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $cliente): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($cliente['nome']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['email']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['telefone']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="script.js"></script>
    
</body>
</html>