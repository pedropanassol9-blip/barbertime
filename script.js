// Aguarda o DOM (a estrutura da página) ser totalmente carregado
document.addEventListener('DOMContentLoaded', () => {

    // Animação suave para os cards de serviço ao carregar a página
    const cards = document.querySelectorAll('.servico-card');
    if (cards.length > 0) { // Verifica se existem cards na página
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
            
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100);
        });
    }

    // --- Lógica para o Modal de Agendamento (SÓ RODA SE O MODAL EXISTIR) ---
    const modalAgendamento = document.getElementById('modal-agendamento');
    if (modalAgendamento) {
        const agendarButtons = document.querySelectorAll('.btn-agendar');
        const closeButton = modalAgendamento.querySelector('.close-button');

        agendarButtons.forEach(button => {
            button.addEventListener('click', () => {
                if (button.classList.contains('requer-login')) {
                    alert('Por favor, faça login ou cadastre-se para agendar um horário.');
                    window.location.href = 'login.php';
                    return;
                }
                
                const servicoNome = button.getAttribute('data-servico-nome');
                const servicoId = button.getAttribute('data-servico-id');
                document.getElementById('servico-selecionado').value = servicoNome;
                document.getElementById('servico-id-input').value = servicoId;
                
                modalAgendamento.style.display = 'block';
            });
        });

        if (closeButton) {
            closeButton.addEventListener('click', () => {
                modalAgendamento.style.display = 'none';
            });
        }

        window.addEventListener('click', (event) => {
            if (event.target == modalAgendamento) {
                modalAgendamento.style.display = 'none';
            }
        });

        const horariosGrid = document.querySelector('.horarios-grid');
        if (horariosGrid) {
            horariosGrid.addEventListener('click', (e) => {
                if (e.target && e.target.classList.contains('btn-horario')) {
                    document.querySelectorAll('.btn-horario').forEach(btn => btn.classList.remove('selected'));
                    e.target.classList.add('selected');
                    document.getElementById('hora-agendamento').value = e.target.getAttribute('data-horario');
                }
            });
        }
    }

    // --- Lógica para alternar entre Login e Cadastro (SÓ RODA SE OS ELEMENTOS EXISTIREM) ---
    const loginContainer = document.getElementById('login-form-container');
    if (loginContainer) { // Se encontrarmos o container de login, então a lógica deve rodar
        const registerContainer = document.getElementById('register-form-container');
        const showRegisterLink = document.getElementById('show-register');
        const showLoginLink = document.getElementById('show-login');

        if (showRegisterLink) {
            showRegisterLink.addEventListener('click', (e) => {
                e.preventDefault();
                loginContainer.style.display = 'none';
                registerContainer.style.display = 'block';
            });
        }

        if (showLoginLink) {
            showLoginLink.addEventListener('click', (e) => {
                e.preventDefault();
                loginContainer.style.display = 'block';
                registerContainer.style.display = 'none';
            });
        }
    }
    
    // --- Lógica para o Modal de Edição de Serviço (SÓ RODA NO ADMIN) ---
    const editModal = document.getElementById('edit-service-modal');
    if (editModal) {
        const closeEditModalButton = editModal.querySelector('.close-button');
        const editServiceButtons = document.querySelectorAll('.btn-editar');
        
        const editIdInput = document.getElementById('edit-service-id');
        const editNomeInput = document.getElementById('edit-service-nome');
        const editDescricaoInput = document.getElementById('edit-service-descricao');
        const editPrecoInput = document.getElementById('edit-service-preco');

        editServiceButtons.forEach(button => {
            button.addEventListener('click', () => {
                const id = button.dataset.id;
                const nome = button.dataset.nome;
                const descricao = button.dataset.descricao;
                const preco = button.dataset.preco;

                editIdInput.value = id;
                editNomeInput.value = nome;
                editDescricaoInput.value = descricao;
                editPrecoInput.value = preco;

                editModal.style.display = 'block';
            });
        });

        const closeEditModal = () => {
            editModal.style.display = 'none';
        };

        closeEditModalButton.addEventListener('click', closeEditModal);
        window.addEventListener('click', (event) => {
            if (event.target == editModal) {
                closeEditModal();
            }
        });
    }
});