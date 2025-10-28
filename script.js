document.addEventListener('DOMContentLoaded', function() {
    // 1. Efeito de bolinhas flutuantes
    function createFloatingDots() {
        const container = document.createElement('div');
        container.className = 'floating-dots-container';
        container.style.position = 'fixed';
        container.style.top = '0';
        container.style.left = '0';
        container.style.width = '100%';
        container.style.height = '100%';
        container.style.pointerEvents = 'none';
        container.style.zIndex = '-1';
        document.body.appendChild(container);

        const dotCount = 100;
        const colors = ['rgba(255,255,255,0.8)', 'rgba(0,0,0,0.8)'];

        for (let i = 0; i < dotCount; i++) {
            const dot = document.createElement('div');
            dot.style.position = 'absolute';
            dot.style.width = `${Math.random() * 4 + 2}px`;
            dot.style.height = dot.style.width;
            dot.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
            dot.style.borderRadius = '50%';
            dot.style.left = `${Math.random() * 100}%`;
            dot.style.top = `${Math.random() * 100}%`;
            
            dot.style.animation = `float ${Math.random() * 20 + 10}s linear infinite`;
            
            const keyframes = `
                @keyframes float {
                    0% { transform: translate(0, 0); }
                    50% { transform: translate(${Math.random() * 100 - 50}px, ${Math.random() * 100 - 50}px); }
                    100% { transform: translate(0, 0); }
                }
            `;
            
            const style = document.createElement('style');
            style.innerHTML = keyframes;
            document.head.appendChild(style);
            
            container.appendChild(dot);
        }
    }

    // 2. Funcionalidade do FAQ (Corrigida)
    function setupFAQ() {
        const faqItems = document.querySelectorAll('.faq-item');
        
        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question');
            const answer = item.querySelector('.faq-answer');
            const icon = question.querySelector('i');
            
            question.addEventListener('click', () => {
                // Fecha todos os outros itens
                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                        otherItem.querySelector('.faq-answer').style.maxHeight = '0';
                        const otherIcon = otherItem.querySelector('.faq-question i');
                        if (otherIcon) otherIcon.style.transform = 'rotate(0deg)';
                    }
                });
                
                // Alterna o item clicado
                const isActive = item.classList.contains('active');
                item.classList.toggle('active', !isActive);
                
                if (!isActive) {
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                    if (icon) icon.style.transform = 'rotate(180deg)';
                } else {
                    answer.style.maxHeight = '0';
                    if (icon) icon.style.transform = 'rotate(0deg)';
                }
            });
        });
    }

    // 3. Configuração dos formulários
    function setupForms() {
        // Formulário de Login
        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const email = this.querySelector('#email').value;
                const password = this.querySelector('#password').value;
                
                if (email && password) {
                    alert('Login realizado com sucesso! Redirecionando...');
                    // window.location.href = 'index.html';
                } else {
                    alert('Por favor, preencha todos os campos!');
                }
            });
        }

        // Formulário de Registro
        const registerForm = document.getElementById('registerForm');
        if (registerForm) {
            registerForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const password = this.querySelector('#password').value;
                const confirmPassword = this.querySelector('#confirmPassword').value;
                
                if (password !== confirmPassword) {
                    alert('As senhas não coincidem!');
                    return;
                }
                
                if (!this.querySelector('#terms').checked) {
                    alert('Você deve aceitar os termos de serviço!');
                    return;
                }
                
                alert('Cadastro realizado com sucesso! Faça login para continuar.');
                // window.location.href = 'login.html';
            });
        }

        // Formulário de Suporte
        const supportForm = document.getElementById('supportForm');
        if (supportForm) {
            supportForm.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Mensagem enviada com sucesso! Entraremos em contato em breve.');
                this.reset();
            });
        }
    }

    // 4. Página de Compras
    function setupBuyPage() {
        if (!document.querySelector('.buy-page')) return;

        // Seleção de jogos
        document.querySelectorAll('.game-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.game-option').forEach(opt => {
                    opt.classList.remove('active');
                });
                this.classList.add('active');
                
                const game = this.getAttribute('data-game');
                document.getElementById('game').value = game;
                
                const gameOption = document.querySelector(`#game option[value="${game}"]`);
                if (gameOption) {
                    document.getElementById('selected-game-display').textContent = gameOption.textContent;
                }
                
                updatePrice();
            });
        });

        // Seleção de método de pagamento
        document.querySelectorAll('.method-option').forEach(method => {
            method.addEventListener('click', function() {
                document.querySelectorAll('.method-option').forEach(m => {
                    m.classList.remove('active');
                });
                this.classList.add('active');
            });
        });

        // Atualizar preço
        function updatePrice() {
            const quantity = parseInt(document.getElementById('quantity').value) || 1;
            const selectedOption = document.querySelector('#game option:checked');
            
            if (selectedOption) {
                const priceText = selectedOption.textContent.split('-')[1].trim();
                const priceValue = parseFloat(priceText.replace('R$', '').replace(',', '.').trim());
                const total = (priceValue * quantity).toFixed(2);
                
                document.getElementById('unit-price').textContent = priceText;
                document.getElementById('show-quantity').textContent = quantity;
                document.getElementById('total-price').textContent = `R$ ${total.replace('.', ',')}`;
            }
        }

        // Evento de quantidade
        document.getElementById('quantity').addEventListener('input', updatePrice);
        
        // Inicializar preço
        updatePrice();
    }

    // 5. Botão de Chat
    function setupChatButton() {
        const chatBtn = document.getElementById('openChatBtn');
        if (chatBtn) {
            chatBtn.addEventListener('click', function() {
                const isAvailable = Math.random() > 0.3;
                if (isAvailable) {
                    alert('Conectando você com um atendente...');
                } else {
                    alert('Atendimento indisponível no momento. Por favor, tente mais tarde ou envie um e-mail.');
                }
            });
        }
    }

    // 6. Scroll para seções
    function setupScrollTo() {
        document.querySelectorAll('[data-scroll-to]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('data-scroll-to');
                const targetElement = document.getElementById(targetId);
                
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    }

    // Inicializar todas as funções
    createFloatingDots();
    setupFAQ();
    setupForms();
    setupBuyPage();
    setupChatButton();
    setupScrollTo();

    // Ativar o primeiro jogo na página de compras
    if (document.querySelector('.buy-page')) {
        const firstGameOption = document.querySelector('.game-option');
        if (firstGameOption) {
            firstGameOption.click();
        }
    }
});

function updateCartDisplay() {
    const cartItemsContainer = document.getElementById('cart-items');
    const cartTotalElement = document.getElementById('cart-total-price');
    const cartCountElement = document.getElementById('cart-count');
    
    // Atualiza contador
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    cartCountElement.textContent = `(${totalItems})`;
    
    // Limpa o carrinho
    cartItemsContainer.innerHTML = '';
    
    if (cart.length === 0) {
        cartItemsContainer.innerHTML = '<p class="empty-cart-message">Seu carrinho está vazio</p>';
        cartTotalElement.textContent = 'R$ 0,00';
        return;
    }
    
    let total = 0;
    
    // Adiciona cada item do carrinho
    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        
        const itemElement = document.createElement('div');
        itemElement.className = 'cart-item';
        itemElement.innerHTML = `
            <div class="cart-item-info">
                <span class="cart-item-name">${item.name}</span>
                <span class="cart-item-price">R$ ${item.price.toFixed(2).replace('.', ',')}</span>
            </div>
            <div class="cart-item-controls">
                <button class="cart-item-decrease" data-id="${item.id}">-</button>
                <span class="cart-item-quantity">${item.quantity}</span>
                <button class="cart-item-increase" data-id="${item.id}">+</button>
                <button class="cart-item-remove" data-id="${item.id}">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <div class="cart-item-total">
                R$ ${itemTotal.toFixed(2).replace('.', ',')}
            </div>
        `;
        
        cartItemsContainer.appendChild(itemElement);
    });
    
    // Atualiza o total
    cartTotalElement.textContent = `R$ ${total.toFixed(2).replace('.', ',')}`;
    
    // Adiciona eventos aos botões
    addCartItemEvents();
}

function addCartItemEvents() {
    document.querySelectorAll('.cart-item-increase').forEach(button => {
        button.addEventListener('click', function() {
            const gameId = this.getAttribute('data-id');
            const item = cart.find(item => item.id === gameId);
            if (item) {
                item.quantity += 1;
                updateCartDisplay();
                // Scroll suave para o item modificado
                this.closest('.cart-item').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
    });
    
    // ... (mantenha os outros event listeners)
}
