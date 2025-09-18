<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gerenciamento de Qualidade</title>
    <link rel="icon" href="https://i.ibb.co/zHP3Mph3/Logo-Alta-com-Nome.jpg">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/phosphor-icons/1.4.2/css/phosphor.min.css">
    <style type="text/tailwindcss">
        @layer base {
            :root {
                --color-primary: #1a1a1a; --color-secondary: #ffffff; --color-accent: #F09AAC;
                --color-accent-dark: #d9899a; --color-text-base: #333333; --color-text-muted: #6b7280;
                --color-background: #f1f5f9; --color-surface: #ffffff;
            }
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--color-background); color: var(--color-text-base); }
        .bg-accent { background-color: var(--color-accent); } .text-accent { color: var(--color-accent); }
        .border-accent { border-color: var(--color-accent); } .hover\:bg-accent-dark:hover { background-color: var(--color-accent-dark); }
        .focus\:ring-accent:focus { --tw-ring-color: var(--color-accent); }
        .tab-active { border-color: var(--color-accent); color: var(--color-accent); background-color: rgba(240, 154, 172, 0.1); }
        .card { background-color: var(--color-surface); border-radius: 0.75rem; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05); }
        .range-slider::-webkit-slider-thumb { -webkit-appearance: none; appearance: none; width: 20px; height: 20px; background: var(--color-accent); cursor: pointer; border-radius: 50%; margin-top: -8px; }
        ::-webkit-scrollbar { width: 8px; } ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 4px; } ::-webkit-scrollbar-thumb:hover { background: #9ca3af; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }
    </style>
</head>
<body class="p-4 sm:p-6 lg:p-8">

    <div id="login-screen" class="max-w-md mx-auto animate-fade-in">
        <div class="card p-8 mt-16 sm:mt-20">
            <div class="text-center mb-8"><img src="https://i.ibb.co/zHP3Mph3/Logo-Alta-com-Nome.jpg" alt="Logo Inter Essências" class="mx-auto h-24 w-auto"><h1 class="text-2xl font-bold text-gray-800 mt-4">Sistema de Gerenciamento de Qualidade</h1><p class="text-gray-500">Faça login para continuar</p></div>
            <form id="login-form" class="space-y-6">
                <div><label for="username" class="block text-sm font-medium text-gray-600">Usuário</label><input type="text" id="username" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-accent focus:border-accent sm:text-sm p-3" placeholder="usuario"></div>
                <div><label for="password" class="block text-sm font-medium text-gray-600">Senha</label><input type="password" id="password" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-accent focus:border-accent sm:text-sm p-3" placeholder="senha"></div>
                <p id="login-error" class="text-red-500 text-sm text-center hidden"></p>
                <button type="submit" class="w-full bg-accent text-white font-semibold py-3 px-4 rounded-lg hover:bg-accent-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent transition-all shadow-sm">Entrar</button>
            </form>
            <div class="text-center mt-4 text-sm"><a href="#" id="forgot-password-link" class="font-medium text-accent hover:text-accent-dark">Esqueceu sua senha?</a></div>
            <div class="mt-6 text-center text-sm text-gray-500">Não tem uma conta? <a href="#" id="signup-link" class="font-semibold text-accent hover:text-accent-dark">Cadastre-se</a></div>
        </div>
    </div>
    
    <div id="main-app" class="max-w-7xl mx-auto hidden">
        <header class="mb-8 flex flex-wrap gap-4 justify-between items-center">
            <div class="flex items-center gap-4"><img src="https://i.ibb.co/zHP3Mph3/Logo-Alta-com-Nome.jpg" alt="Logo Inter Essências" class="mx-auto h-14 w-auto"><div><h1 class="text-3xl font-bold text-gray-800">Sistema de Gerenciamento de Qualidade</h1><p id="welcome-message" class="text-gray-500 mt-1"></p></div></div>
            <div class="flex items-center gap-2">
                <button id="decants-button" class="flex items-center gap-2 bg-white text-gray-600 font-semibold py-2 px-4 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300 transition-all shadow-sm border"><i class="ph-drop"></i> Decants</button>
                <button id="grade-loja-button" class="flex items-center gap-2 bg-white text-gray-600 font-semibold py-2 px-4 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300 transition-all shadow-sm border"><i class="ph-storefront"></i> Grade de Loja</button>
                <button id="report-btn" class="flex items-center gap-2 bg-white text-gray-600 font-semibold py-2 px-4 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300 transition-all shadow-sm border"><i class="ph-file-text"></i> Relatório</button>
                <button id="logout-button" class="flex items-center gap-2 bg-white text-gray-600 font-semibold py-2 px-4 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300 transition-all shadow-sm border"><i class="ph-sign-out"></i> Sair</button>
            </div>
        </header>
        <main class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg-col-span-1 space-y-8">
                <div id="manager-view" class="hidden"><div class="card p-6 animate-fade-in"><h2 class="text-xl font-semibold text-gray-700 mb-4 border-b pb-3 flex items-center gap-2"><i class="ph-package text-accent"></i> Lançar Nova Amostra</h2><form id="new-essence-form" class="space-y-4"><div><label for="codigo" class="block text-sm font-medium">Código da Essência</label><input type="text" id="codigo" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2"></div><div><label for="nome" class="block text-sm font-medium">Nome / Inspiração</label><input type="text" id="nome" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2"></div><div><label for="fornecedor" class="block text-sm font-medium">Fornecedor</label><input type="text" id="fornecedor" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2"></div><div><label for="lote" class="block text-sm font-medium">Lote</label><input type="text" id="lote" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2"></div><div><label for="dataChegada" class="block text-sm font-medium">Data de Chegada</label><input type="date" id="dataChegada" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2"></div><button type="submit" class="w-full bg-accent text-white font-semibold py-2 px-4 rounded-lg hover:bg-accent-dark transition-all shadow-sm">Gerar Demanda</button></form></div></div>
                <div id="purchase-demand-card" class="card p-6 animate-fade-in hidden">
                    <div class="flex justify-between items-center mb-4 border-b pb-3">
                        <h2 class="text-xl font-semibold text-gray-700 flex items-center gap-2"><i class="ph-shopping-cart text-accent"></i> Demandas de Compra</h2>
                    </div>
                    <div id="purchase-demand-list" class="space-y-3 max-h-[400px] overflow-y-auto pr-2"></div>
                </div>
                <div class="card p-6 animate-fade-in">
                    <div class="flex justify-between items-center mb-4 border-b pb-3">
                        <h2 class="text-xl font-semibold text-gray-700 flex items-center gap-2"><i class="ph-flask text-accent"></i> Demandas de CQ</h2>
                    </div>
                    <div id="task-list" class="space-y-3 max-h-[600px] overflow-y-auto pr-2"></div>
                </div>
            </div>
            <div class="lg:col-span-2"><div id="evaluation-details" class="card p-6 sm:p-8 sticky top-8"></div></div>
        </main>
    </div>

    <div id="signup-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 h-full w-full hidden z-50"><div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white animate-fade-in"><div class="flex justify-between items-center mb-4"><h3 class="text-lg font-medium text-gray-900">Criar Nova Conta</h3><button id="close-signup-modal" class="text-2xl">&times;</button></div><form id="signup-form" class="space-y-4 text-left"><div><label for="signup-name" class="text-sm">Nome Completo</label><input name="signup-name" type="text" id="signup-name" required class="mt-1 w-full p-2 border rounded-md"></div><div><label for="signup-username" class="text-sm">Nome de Usuário</label><input name="signup-username" type="text" id="signup-username" required class="mt-1 w-full p-2 border rounded-md"></div><div><label for="signup-password" class="text-sm">Senha</label><input name="signup-password" type="password" id="signup-password" required class="mt-1 w-full p-2 border rounded-md"></div><div><label for="signup-confirm-password" class="text-sm">Confirmar Senha</label><input name="signup-confirm-password" type="password" id="signup-confirm-password" required class="mt-1 w-full p-2 border rounded-md"></div><p id="signup-message" class="text-sm text-center h-4"></p><button type="submit" class="w-full bg-accent text-white p-2 rounded-lg">Registrar</button></form></div></div>
    <div id="reset-password-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 h-full w-full hidden z-50"><div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white animate-fade-in"><div class="flex justify-between items-center mb-4"><h3 class="text-lg font-medium text-gray-900">Redefinir Senha</h3><button id="close-reset-modal" class="text-2xl">&times;</button></div><form id="reset-form" class="space-y-4 text-left"><p class="text-sm text-gray-500">Insira seu nome de usuário. Enviaremos um link de redefinição (simulação).</p><div><label for="reset-username" class="text-sm">Nome de Usuário</label><input name="reset-username" type="text" id="reset-username" required class="mt-1 w-full p-2 border rounded-md"></div><p id="reset-message" class="text-sm text-center h-4"></p><button type="submit" class="w-full bg-accent text-white p-2 rounded-lg">Enviar Link</button></form></div></div>
    <div id="decants-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 h-full w-full hidden z-50"><div class="relative top-10 mx-auto p-5 border w-full max-w-lg shadow-lg rounded-md bg-white animate-fade-in"><div class="flex justify-between items-center mb-4 pb-3 border-b"><h3 class="text-xl font-bold text-gray-900 flex items-center gap-2"><i class="ph-drop text-accent"></i> Gerenciar Decants</h3><button id="close-decants-modal" class="text-2xl">&times;</button></div><div class="space-y-4"><form id="add-decant-form" class="flex flex-col sm:flex-row gap-2 items-center"><input name="decant-name" type="text" id="decant-name" required class="flex-grow w-full border-gray-300 rounded-md p-2" placeholder="Nome do novo decant..."><select name="decant-gender" id="decant-gender" required class="w-full sm:w-auto border-gray-300 rounded-md p-2"><option value="" disabled selected>Gênero</option><option value="Feminino">Feminino</option><option value="Masculino">Masculino</option></select><button type="submit" class="bg-accent text-white font-semibold py-2 px-4 rounded-lg w-full sm:w-auto">Adicionar</button></form><input type="text" id="search-decant" class="w-full p-2 border-gray-300 rounded-md" placeholder="Buscar decant..."><div id="decants-list" class="space-y-4 max-h-[50vh] overflow-y-auto pr-2"></div></div></div></div>
    <div id="grade-loja-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 h-full w-full hidden z-50"><div class="relative top-10 mx-auto p-5 border w-full max-w-lg shadow-lg rounded-md bg-white animate-fade-in"><div class="flex justify-between items-center mb-4 pb-3 border-b"><h3 class="text-xl font-bold text-gray-900 flex items-center gap-2"><i class="ph-storefront text-accent"></i> Gerenciar Grade de Loja</h3><button id="close-grade-loja-modal" class="text-2xl">&times;</button></div><div class="space-y-4"><form id="add-grade-loja-form" class="flex flex-col sm:flex-row gap-2 items-center"><input name="grade-loja-name" type="text" id="grade-loja-name" required class="flex-grow w-full border-gray-300 rounded-md p-2" placeholder="Nome do novo produto..."><select name="grade-loja-gender" id="grade-loja-gender" required class="w-full sm:w-auto border-gray-300 rounded-md p-2"><option value="" disabled selected>Gênero</option><option value="Feminino">Feminino</option><option value="Masculino">Masculino</option></select><button type="submit" class="bg-accent text-white font-semibold py-2 px-4 rounded-lg w-full sm:w-auto">Adicionar</button></form><input type="text" id="search-grade-loja" class="w-full p-2 border-gray-300 rounded-md" placeholder="Buscar produto..."><div id="grade-loja-list" class="space-y-4 max-h-[50vh] overflow-y-auto pr-2"></div></div></div></div>
    <div id="report-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 h-full w-full hidden z-50"><div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white animate-fade-in"><div class="flex justify-between items-center mb-4 pb-3 border-b"><h3 class="text-xl font-bold text-gray-900 flex items-center gap-2"><i class="ph-file-text text-accent"></i> Relatório de Atividades</h3><button id="close-report-modal" class="text-2xl">&times;</button></div><div class="space-y-4"><p class="text-sm text-gray-600">Selecione o período para gerar o relatório de atividades concluídas (Demandas de CQ e Compras).</p><div class="grid grid-cols-1 sm:grid-cols-2 gap-4"><div><label for="report-start-date" class="block text-sm font-medium text-gray-700">Data de Início</label><input type="date" id="report-start-date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2"></div><div><label for="report-end-date" class="block text-sm font-medium text-gray-700">Data de Fim</label><input type="date" id="report-end-date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2"></div></div><button id="generate-report-btn" class="w-full flex justify-center items-center gap-2 bg-gray-800 text-white font-semibold py-2 px-4 rounded-lg hover:bg-gray-700 transition-colors"><i class="ph-file-csv"></i> Gerar Relatório</button></div></div></div>

    <script type="module">
        const app = {
            EVALUATORS: ['Verônica', 'Dhanda', 'Duda'], CRITERIA_KEYS: ['semelhanca', 'fixacao', 'projecao', 'agradabilidade', 'equilibrio'],
            currentUser: null, samples: [], decants: [], gradeLoja: [], purchaseDemands: [],
            selectedSampleId: null, activeTab: 'Resumo',

            async init() {
                this.cacheDOMElements();
                this.bindEvents();
                await this.checkSession();
                this.render();
            },
            cacheDOMElements() {
                const ids = ['login-screen', 'login-form', 'login-error', 'main-app', 'welcome-message', 'logout-button', 'manager-view', 'new-essence-form', 'task-list', 'evaluation-details', 'forgot-password-link', 'signup-link', 'signup-modal', 'reset-password-modal', 'close-signup-modal', 'close-reset-modal', 'signup-form', 'reset-form', 'decants-button', 'grade-loja-button', 'report-btn', 'decants-modal', 'grade-loja-modal', 'report-modal', 'close-decants-modal', 'close-grade-loja-modal', 'close-report-modal', 'add-decant-form', 'add-grade-loja-form', 'decants-list', 'grade-loja-list', 'search-decant', 'search-grade-loja', 'purchase-demand-card', 'purchase-demand-list', 'generate-report-btn', 'report-start-date', 'report-end-date', 'signup-message', 'reset-message'];
                ids.forEach(id => {
                    const camelCaseId = id.replace(/-(\w)/g, (_, c) => c.toUpperCase());
                    this[camelCaseId] = document.getElementById(id);
                });
            },
            bindEvents() {
                this.loginForm.addEventListener('submit', e => { e.preventDefault(); this.handleLogin(); });
                this.logoutButton.addEventListener('click', () => this.handleLogout());
                const modalTriggers = { 'signup-link': 'signup-modal', 'forgot-password-link': 'reset-password-modal', 'decants-button': 'decants-modal', 'grade-loja-button': 'grade-loja-modal', 'report-btn': 'report-modal' };
                Object.keys(modalTriggers).forEach(triggerId => this[triggerId.replace(/-(\w)/g, (_, c) => c.toUpperCase())].addEventListener('click', e => { e.preventDefault(); this.openModal(modalTriggers[triggerId]); }));
                const closeButtons = ['close-signup-modal', 'close-reset-modal', 'close-decants-modal', 'close-grade-loja-modal', 'close-report-modal'];
                closeButtons.forEach(id => this[id.replace(/-(\w)/g, (_, c) => c.toUpperCase())].addEventListener('click', () => this.closeModal(id.replace('close-', ''))));
                const forms = ['signup-form', 'reset-form', 'add-decant-form', 'add-grade-loja-form', 'new-essence-form'];
                forms.forEach(id => this[id.replace(/-(\w)/g, (_, c) => c.toUpperCase())].addEventListener('submit', e => { e.preventDefault(); this.handleFormSubmits(id); }));
                this.searchDecant.addEventListener('input', e => this.renderDecantsList(e.target.value));
                this.searchGradeLoja.addEventListener('input', e => this.renderGradeLojaList(e.target.value));
                this.generateReportBtn.addEventListener('click', () => this.handleGenerateReport());
            },
            handleFormSubmits(id) {
                const formMap = { 'signup-form': 'handleSignUp', 'reset-form': 'handlePasswordReset', 'add-decant-form': 'handleAddDecant', 'add-grade-loja-form': 'handleAddGradeLoja', 'new-essence-form': 'addSample' };
                if (this[formMap[id]]) this[formMap[id]]();
            },
            async checkSession() {
                const result = await this.handleApiRequest('checkSession');
                if (result.success) this.currentUser = result.user;
            },
            openModal(modalId) { 
                document.getElementById(modalId)?.classList.remove('hidden');
                if(modalId === 'decants-modal') this.loadDecants(); 
                if(modalId === 'grade-loja-modal') this.loadGradeLoja();
                if (modalId === 'report-modal') {
                    const today = new Date();
                    const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
                    this.reportEndDate.value = today.toISOString().split('T')[0];
                    this.reportStartDate.value = firstDayOfMonth.toISOString().split('T')[0];
                }
            },
            closeModal(modalId) { 
                const modal = document.getElementById(modalId);
                if(modal) {
                    modal.classList.add('hidden');
                    const form = modal.querySelector('form');
                    if(form) form.reset();
                    const message = modal.querySelector('p[id$="-message"]');
                    if(message) message.textContent = '';
                }
            },
            async handleApiRequest(action, data = {}) {
                try {
                    const response = await fetch(`api.php?action=${action}`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
                    const result = await response.json();
                    if (!response.ok && response.status === 403) this.handleLogout();
                    if (!response.ok) throw new Error(result.message || `HTTP error! status: ${response.status}`);
                    return result;
                } catch (error) { console.error('API Error:', error); return { success: false, message: error.message || 'Erro de comunicação.' }; }
            },
            async handleLogin() {
                const result = await this.handleApiRequest('login', { username: this.loginForm.username.value.toLowerCase(), password: this.loginForm.password.value });
                if (result.success) { this.currentUser = result.user; this.render(); } 
                else { this.loginError.textContent = result.message || "Usuário ou senha inválidos."; this.loginError.classList.remove('hidden'); }
            },
            async handleLogout() {
                await this.handleApiRequest('logout');
                this.currentUser = null; this.samples = []; this.purchaseDemands = [];
                this.loginForm.reset(); this.loginError.classList.add('hidden'); this.render();
            },
            async handleSignUp() {
                const name = this.signupForm['signup-name'].value;
                const username = this.signupForm['signup-username'].value.toLowerCase();
                const password = this.signupForm['signup-password'].value;
                const confirmPassword = this.signupForm['signup-confirm-password'].value;
                
                this.signupMessage.textContent = '';
                if (!name || !username || !password) {
                    this.signupMessage.textContent = 'Por favor, preencha todos os campos.'; return;
                }
                if (password !== confirmPassword) {
                    this.signupMessage.textContent = 'As senhas não coincidem.'; return;
                }
                
                const result = await this.handleApiRequest('register', { name, username, password });
                if (result.success) {
                    this.signupMessage.textContent = 'Usuário criado com sucesso!';
                    setTimeout(() => this.closeModal('signup-modal'), 2000);
                } else {
                    this.signupMessage.textContent = result.message || 'Erro ao criar usuário.';
                }
            },
            async handlePasswordReset() {
                const username = this.resetForm['reset-username'].value.toLowerCase();
                if (!username) { this.resetMessage.textContent = 'Por favor, insira um nome de usuário.'; return; }
                const result = await this.handleApiRequest('reset_password', { username });
                this.resetMessage.textContent = result.message;
            },
            async loadData() {
                const isManagerOrDirector = this.currentUser.role === 'manager' || this.currentUser.role === 'director';
                this.taskList.innerHTML = `<div class="text-center p-8 text-gray-500"><i class="ph-spinner animate-spin text-4xl"></i><p class="mt-2">Carregando...</p></div>`;
                const [samplesResult, purchaseDemandsResult] = await Promise.all([
                    this.handleApiRequest('getSamples'),
                    isManagerOrDirector ? this.handleApiRequest('getPurchaseDemands') : Promise.resolve({ success: true, purchaseDemands: [] })
                ]);
                if (samplesResult.success) { this.samples = samplesResult.samples; } 
                else { this.taskList.innerHTML = `<div class="text-center p-8 text-red-500"><i class="ph-warning-circle text-4xl"></i><p class="mt-2">Erro ao carregar as demandas de CQ.</p></div>`; }
                if (purchaseDemandsResult.success) this.purchaseDemands = purchaseDemandsResult.purchaseDemands;
                this.renderMainApp();
            },
            async addSample() {
                const result = await this.handleApiRequest('addSample', { codigo: this.newEssenceForm.codigo.value, nome: this.newEssenceForm.nome.value, fornecedor: this.newEssenceForm.fornecedor.value, lote: this.newEssenceForm.lote.value, dataChegada: this.newEssenceForm.dataChegada.value });
                if (result.success) { this.newEssenceForm.reset(); document.getElementById('dataChegada').value = new Date().toISOString().split('T')[0]; await this.loadData(); }
                else { alert('Falha ao adicionar a amostra: ' + result.message); }
            },
            async deleteSample(id) {
                if (confirm('Tem certeza que deseja excluir esta amostra e todas as suas avaliações? Esta ação não pode ser desfeita.')) {
                    const result = await this.handleApiRequest('deleteSample', { id });
                    if (result.success) {
                        this.selectedSampleId = null; 
                        await this.loadData();
                    } else {
                        alert('Erro ao excluir amostra: ' + (result.message || 'Tente novamente.'));
                    }
                }
            },
            async loadDecants() { const res = await this.handleApiRequest('getDecants'); if(res.success) { this.decants = res.decants; this.renderDecantsList(); } },
            async loadGradeLoja() { const res = await this.handleApiRequest('getGradeLoja'); if(res.success) { this.gradeLoja = res.gradeLoja; this.renderGradeLojaList(); } },
            async handleAddDecant() {
                const name = this.addDecantForm['decant-name'].value;
                const gender = this.addDecantForm['decant-gender'].value;
                if (!name || !gender) { alert("Por favor, preencha o nome e o gênero."); return; }
                if ((await this.handleApiRequest('addDecant', { name, gender })).success) { this.closeModal('decants-modal'); await this.loadData(); }
            },
            async handleAddGradeLoja() {
                const name = this.addGradeLojaForm['grade-loja-name'].value;
                const gender = this.addGradeLojaForm['grade-loja-gender'].value;
                if (!name || !gender) { alert("Por favor, preencha o nome e o gênero."); return; }
                if ((await this.handleApiRequest('addGradeLoja', { name, gender })).success) { this.closeModal('grade-loja-modal'); await this.loadData(); }
            },
            async handleUpdateDecant(id, isChecked) {
                const newStatus = isChecked ? 'Suficiente' : 'Insuficiente';
                if ((await this.handleApiRequest('updateDecant', { id, status: newStatus })).success) { await this.loadData(); await this.loadDecants(); }
            },
            async handleUpdateGradeLoja(id, isChecked) {
                const newStatus = isChecked ? 'Contém' : 'Não Contém';
                if ((await this.handleApiRequest('updateGradeLoja', { id, status: newStatus })).success) { await this.loadData(); await this.loadGradeLoja(); }
            },
            async handleDeleteDecant(id) { if (!confirm('Excluir este decant?')) return; if((await this.handleApiRequest('deleteDecant', {id})).success) { this.closeModal('decants-modal'); await this.loadData(); } },
            async handleDeleteGradeLoja(id) { if (!confirm('Excluir este item?')) return; if((await this.handleApiRequest('deleteGradeLoja', {id})).success) { this.closeModal('grade-loja-modal'); await this.loadData(); } },
            async handleCompletePurchase(demandId) { if ((await this.handleApiRequest('completePurchaseDemand', { id: demandId })).success) await this.loadData(); },
            
            render() {
                if (this.currentUser) { this.loginScreen.classList.add('hidden'); this.mainApp.classList.remove('hidden'); document.getElementById('dataChegada').value = new Date().toISOString().split('T')[0]; this.loadData(); } 
                else { this.loginScreen.classList.remove('hidden'); this.mainApp.classList.add('hidden'); }
            },
            renderMainApp() {
                if (!this.currentUser) return;
                const isManagerOrDirector = this.currentUser.role === 'manager' || this.currentUser.role === 'director';
                this.managerView.classList.toggle('hidden', !isManagerOrDirector);
                this.purchaseDemandCard.classList.toggle('hidden', !isManagerOrDirector);
                this.reportBtn.classList.toggle('hidden', !isManagerOrDirector);
                if (isManagerOrDirector) this.renderPurchaseDemands();
                this.welcomeMessage.textContent = `Bem-vindo(a), ${this.currentUser.name}!`;
                this.renderTaskList(); this.renderSampleDetails();
            },
            renderDecantsList(searchTerm = '') { this.renderGroupedList(this.decantsList, this.decants, searchTerm, 'decant', 'handleUpdateDecant', 'handleDeleteDecant', 'Suficiente', 'Insuficiente'); },
            renderGradeLojaList(searchTerm = '') { this.renderGroupedList(this.gradeLojaList, this.gradeLoja, searchTerm, 'produto', 'handleUpdateGradeLoja', 'handleDeleteGradeLoja', 'Contém', 'Não Contém'); },
            renderGroupedList(element, items, searchTerm, itemType, updateFn, deleteFn, positiveStatus, negativeStatus) {
                const filtered = items.filter(i => i.name.toLowerCase().includes(searchTerm.toLowerCase()));
                
                const feminino = filtered.filter(i => i.gender === 'Feminino');
                const masculino = filtered.filter(i => i.gender === 'Masculino');
                const semGenero = filtered.filter(i => !i.gender);

                if(items.length === 0) { element.innerHTML = `<div class="p-4 text-center text-gray-500">Nenhum ${itemType} cadastrado.</div>`; return; }
                if(filtered.length === 0) { element.innerHTML = `<div class="p-4 text-center text-gray-500">Nenhum ${itemType} encontrado para "${searchTerm}".</div>`; return; }

                const renderSection = (title, sectionItems) => {
                    if (sectionItems.length === 0) return '';
                    return `
                        <div>
                            <h4 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-2">${title}</h4>
                            <div class="space-y-2">
                                ${sectionItems.map(item => this.renderGenericListItem(item, updateFn, deleteFn, positiveStatus, negativeStatus)).join('')}
                            </div>
                        </div>
                    `;
                };

                element.innerHTML = renderSection('Feminino', feminino) + renderSection('Masculino', masculino) + renderSection('Sem Categoria', semGenero);
            },
            renderGenericListItem(item, updateFn, deleteFn, positiveStatus, negativeStatus) {
                return `
                    <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50 border">
                        <span class="font-medium text-gray-700">${item.name}</span>
                        <div class="flex items-center gap-4">
                             <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" onchange="app.${updateFn}(${item.id}, this.checked)" ${item.status === positiveStatus ? 'checked' : ''} class="sr-only peer">
                                <div class="relative w-11 h-6 bg-red-400 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                                <span class="ms-3 text-sm font-semibold ${item.status === positiveStatus ? 'text-green-700' : 'text-red-700'}">${item.status}</span>
                            </label>
                            <button onclick="app.${deleteFn}(${item.id})" class="text-gray-400 hover:text-red-600"><i class="ph-trash"></i></button>
                        </div>
                    </div>`;
            },
            renderPurchaseDemands() {
                if (this.purchaseDemands.length === 0) { this.purchaseDemandList.innerHTML = `<div class="text-center p-4 text-gray-500">Nenhuma demanda de compra.</div>`; return; }
                const pending = this.purchaseDemands.filter(d => d.status === 'Pendente');
                const completed = this.purchaseDemands.filter(d => d.status === 'Concluído').slice(0, 5);
                let html = pending.map(d => `<div class="p-3 rounded-lg border border-yellow-300 bg-yellow-50"><div class="flex justify-between items-center"><div><p class="font-bold text-gray-800">${d.product_name}</p><p class="text-xs text-gray-500">Criada em ${new Date(d.created_at).toLocaleDateString('pt-BR')} via <span class="font-semibold px-1.5 py-0.5 rounded-md text-xs ${d.source === 'Decant' ? 'bg-sky-100 text-sky-800' : 'bg-purple-100 text-purple-800'}">${d.source}</span></p></div><button onclick="app.handleCompletePurchase(${d.id})" class="bg-green-600 text-white font-bold text-sm px-3 py-1 rounded-md hover:bg-green-700">Concluir</button></div></div>`).join('');
                if (completed.length > 0) {
                    html += `<div class="text-sm font-semibold text-gray-500 mt-4 pt-2 border-t">Concluídas Recentemente</div>`;
                    html += completed.map(d => `<div class="p-3 rounded-lg bg-gray-100 opacity-70"><p class="font-medium text-gray-600 line-through">${d.product_name}</p><p class="text-xs text-gray-500">Concluído por ${d.completed_by || ''} em ${new Date(d.completed_at).toLocaleDateString('pt-BR')}</p></div>`).join('');
                }
                this.purchaseDemandList.innerHTML = html || `<div class="text-center p-4 text-gray-500">Nenhuma demanda pendente.</div>`;
            },
            renderTaskList() {
                this.updateStatuses();
                const statusOrder = { 'Atrasado': 1, 'Em Avaliação': 2, 'Pendente': 3, 'Concluído': 4 };
                const sortedSamples = [...this.samples].sort((a, b) => statusOrder[this.getOverallStatus(a)] - statusOrder[this.getOverallStatus(b)] || new Date(b.dataChegada) - new Date(a.dataChegada));
                
                if (sortedSamples.length === 0) {
                     this.taskList.innerHTML = `<div class="text-center p-8 text-gray-500"><i class="ph-binoculars text-4xl"></i><p class="mt-2">Nenhuma demanda registrada.</p></div>`;
                     return;
                }
                this.taskList.innerHTML = sortedSamples.map(sample => {
                    const overallStatus = this.getOverallStatus(sample);
                    const statusInfo = this.getStatusInfo(overallStatus);
                    const deadline = new Date(sample.dataChegada + 'T00:00:00');
                    deadline.setDate(deadline.getDate() + 6);
                    const deadlineString = deadline.toLocaleDateString('pt-BR');
                    const isSelected = this.selectedSampleId === sample.id;
                    const completedCount = (sample.assessments || []).filter(a => a.status === 'Concluído').length;
                    const managerActions = (this.currentUser.role === 'manager' || this.currentUser.role === 'director') ? `<div class="mt-3 pt-3 border-t border-gray-200 flex justify-end gap-4"><button onclick="event.stopPropagation(); app.deleteSample(${sample.id})" class="text-sm text-red-600 hover:text-red-800 font-semibold flex items-center gap-1 transition-colors"><i class="ph-trash"></i> Excluir</button></div>` : '';
                    return `<div class="card p-4 rounded-xl transition-all duration-200 ${isSelected ? 'bg-gray-100 border-gray-400 shadow-lg' : 'bg-white'}"><div class="cursor-pointer" onclick="app.selectSample(${sample.id})"><div class="flex justify-between items-start"><div><p class="font-semibold text-gray-800">${sample.codigo} - ${sample.nome}</p><p class="text-sm text-gray-500">${sample.fornecedor} &bull; Lote: ${sample.lote} (${completedCount}/${this.EVALUATORS.length} concluídas)</p></div><span class="text-xs font-semibold px-2 py-1 rounded-full ${statusInfo.b} ${statusInfo.c}">${statusInfo.t}</span></div>${overallStatus !== 'Concluído' ? `<div class="mt-3 text-sm text-gray-600"><p><strong>Prazo:</strong> <span class="${overallStatus === 'Atrasado' ? 'font-bold text-red-600' : ''}">${deadlineString}</span></p></div>` : ''}</div>${managerActions}</div>`;
                }).join('');
            },
            renderSampleDetails() {
                if (!this.selectedSampleId) { this.evaluationDetails.innerHTML = `<div class="text-center text-gray-500 flex flex-col items-center justify-center h-full min-h-[400px]"><i class="ph-arrow-bend-up-left text-5xl text-gray-300"></i><p class="mt-4 font-medium">Selecione uma amostra</p><p class="text-sm">Os detalhes para avaliação aparecerão aqui.</p></div>`; return; }
                const sample = this.samples.find(s => s.id === this.selectedSampleId);
                if (!sample) { this.selectedSampleId = null; this.renderSampleDetails(); return; }
                const tabs = ['Resumo', ...this.EVALUATORS];
                const tabButtons = tabs.map(tab => {
                    const assessment = (sample.assessments || []).find(a => a.avaliador === tab); let indicator = '';
                    if(assessment){ if(assessment.status==='Concluído') indicator=`<span class="ml-2 w-2 h-2 bg-green-500 rounded-full"></span>`; else if(assessment.status==='Atrasado') indicator=`<span class="ml-2 w-2 h-2 bg-red-500 rounded-full"></span>`; else if(assessment.status==='Em Avaliação') indicator=`<span class="ml-2 w-2 h-2 bg-blue-500 rounded-full animate-pulse"></span>`; }
                    return `<button type="button" onclick="app.selectTab('${tab}')" class="flex items-center font-semibold text-sm p-3 border-b-2 transition-colors duration-200 ${this.activeTab === tab ? 'tab-active' : 'border-transparent text-gray-500 hover:text-gray-700'}">${tab}${indicator}</button>`;
                }).join('');
                let tabContent = (this.activeTab === 'Resumo') ? this.renderSummaryTab(sample) : this.renderEvaluatorTab(sample);
                this.evaluationDetails.innerHTML = `<div class="flex justify-between items-center mb-4 border-b pb-4"><div><h2 class="text-2xl font-bold text-gray-800">${sample.codigo} - ${sample.nome}</h2><p class="text-gray-500">Fornecedor: ${sample.fornecedor} <span class="text-gray-300 mx-2">|</span> Lote: ${sample.lote}</p></div></div><div class="border-b border-gray-200"><nav class="-mb-px flex space-x-4">${tabButtons}</nav></div><div class="pt-6 animate-fade-in">${tabContent}</div>`;
            },
            renderSummaryTab(sample) {
                const completed = (sample.assessments || []).filter(a => a.status === 'Concluído');
                if (completed.length === 0) { return `<div class="text-center p-8 text-gray-500"><i class="ph-hourglass-simple text-4xl"></i><p class="mt-2">Nenhuma avaliação foi concluída ainda.</p></div>`; }
                const averages = this.CRITERIA_KEYS.reduce((acc,key)=>{acc[key]=(completed.reduce((sum,a)=>sum+a.criterios[key],0)/completed.length).toFixed(1);return acc;},{});
                const potencialComercial = Math.round(this.CRITERIA_KEYS.reduce((sum,key)=>sum+parseFloat(averages[key]),0)/this.CRITERIA_KEYS.length);
                const comercialStatus = this.getCommercialStatus(potencialComercial);
                const commentsHtml = this.CRITERIA_KEYS.map(key=>{const c=completed.map(a=>a.comentarios[key]?`<li><strong class="font-semibold">${a.avaliador}:</strong> ${a.comentarios[key]}</li>`:'').filter(Boolean).join('');return c?`<div class="mt-2"><h4 class="font-semibold text-sm text-gray-600 capitalize">${key}</h4><ul class="list-disc list-inside text-sm text-gray-500 space-y-1">${c}</ul></div>`:''}).join('');
                return `<div class="space-y-6"><div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 text-center">${this.CRITERIA_KEYS.map(key=>`<div class="bg-gray-50 p-3 rounded-lg"><dt class="text-sm font-medium text-gray-500 capitalize">${key}</dt><dd class="mt-1 text-2xl font-semibold text-gray-700">${averages[key]}</dd></div>`).join('')}</div><div class="p-4 rounded-lg border-2 border-dashed bg-gray-50"><div class="flex justify-between items-center"><h3 class="text-lg font-bold text-gray-800">Potencial Comercial Final</h3><span class="text-2xl font-extrabold text-gray-800">${potencialComercial}</span></div><p class="text-center mt-2 font-semibold text-lg ${comercialStatus.color}">${comercialStatus.text}</p></div><div><h3 class="text-lg font-bold text-gray-800 mb-2">Comentários Consolidados</h3><div class="space-y-4 p-4 bg-gray-50 rounded-lg">${commentsHtml||'<p class="text-gray-500">Nenhum comentário.</p>'}</div></div></div>`;
            },
            renderEvaluatorTab(sample) {
                const assessment = (sample.assessments || []).find(a => a.avaliador === this.activeTab);
                if (!assessment) return `<div class="text-center p-8 text-gray-500"><p>Avaliação para ${this.activeTab} não encontrada.</p></div>`;
                const isManager = this.currentUser.role === 'manager'; const isCorrectEvaluator = this.currentUser.name === assessment.avaliador;
                const isCompleted = assessment.status === 'Concluído'; const isReadOnly = !isManager && (!isCorrectEvaluator || isCompleted);
                const onSliderInput = `const f=this.closest('form');const v=app.CRITERIA_KEYS.map(k=>parseInt(f[k].value));const p=Math.round(v.reduce((s,i)=>s+i,0)/v.length);const s=app.getCommercialStatus(p);f.querySelector('.potencial-value').textContent=p;const se=f.querySelector('.potencial-status');se.textContent=s.text;se.className='potencial-status text-center mt-2 font-semibold text-lg '+s.color;`;
                const renderCriterion=(k,l,d,v,c)=>`<div class="p-4 rounded-lg border bg-gray-50"><div class="flex justify-between items-center"><label for="${k}" class="block font-semibold">${l}</label><span id="${k}-value" class="font-bold text-lg">${v}</span></div><p class="text-sm text-gray-500 mb-2">${d}</p><input type="range" id="${k}" name="${k}" min="0" max="10" value="${v}" ${isReadOnly?'disabled':''} oninput="document.getElementById('${k}-value').textContent=this.value;${onSliderInput}" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer range-slider"><textarea id="comentario-${k}" name="comentario-${k}" rows="2" ${isReadOnly?'disabled':''} class="mt-2 block w-full border-gray-300 rounded-md shadow-sm p-2" placeholder="Comentários...">${c || ''}</textarea></div>`;
                const potencialComercial = Math.round(this.CRITERIA_KEYS.reduce((s,k)=>s+(assessment.criterios[k] || 0),0)/this.CRITERIA_KEYS.length);
                const comercialStatus = this.getCommercialStatus(potencialComercial); let actionButton = '';
                if (!isReadOnly) { const buttonText = isManager ? `Salvar Alterações` : `Finalizar Avaliação`; actionButton = `<div class="mt-8"><button type="submit" class="w-full ${isManager ? 'bg-blue-600 hover:bg-blue-700' : 'bg-accent hover:bg-accent-dark'} text-white font-semibold py-3 px-4 rounded-lg">${buttonText}</button></div>`; } 
                else if (isCompleted) { const dateString = assessment.dataAvaliacao ? new Date(assessment.dataAvaliacao+'T00:00:00').toLocaleDateString('pt-BR') : 'N/A'; actionButton = `<div class="mt-8 text-center p-4 bg-green-50 text-green-700 rounded-lg">Avaliação concluída em ${dateString}.</div>`; }
                const olfativoAgradavel = assessment.comparativo.olfativoAgradavel;
                const criteriaHiddenClass = olfativoAgradavel === 'Sim' ? '' : 'hidden';
                return `<form id="form-${assessment.avaliador}" onsubmit="event.preventDefault();app.saveAssessment(${sample.id},'${assessment.avaliador}');"><div class="space-y-6"><div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-4 rounded-lg border bg-gray-50"><div><label class="block font-semibold">Decante?</label><select name="decante" ${isReadOnly?'disabled':''} class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2"><option value="sim" ${assessment.comparativo.decante==='sim'?'selected':''}>Sim</option><option value="nao" ${assessment.comparativo.decante==='nao'?'selected':''}>Não, buscar na grade</option><option value="loja" ${assessment.comparativo.decante==='loja'?'selected':''}>Amostra da loja</option></select></div><div><label class="block font-semibold">Comparação</label><select name="semelhancaQualitativa" ${isReadOnly?'disabled':''} class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2"><option value="" disabled ${!assessment.comparativo.semelhancaQualitativa?'selected':''}>Selecione</option><option value="igual" ${assessment.comparativo.semelhancaQualitativa==='igual'?'selected':''}>Igual</option><option value="parecido" ${assessment.comparativo.semelhancaQualitativa==='parecido'?'selected':''}>Parecido</option><option value="diferente" ${assessment.comparativo.semelhancaQualitativa==='diferente'?'selected':''}>Diferente</option></select></div><div><label class="block font-semibold">Olfativo Agradável?</label><select name="olfativoAgradavel" onchange="app.handleOlfativoChange(this, '${assessment.avaliador}')" ${isReadOnly?'disabled':''} class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2"><option value="" disabled ${!olfativoAgradavel?'selected':''}>Selecione...</option><option value="Sim" ${olfativoAgradavel==='Sim'?'selected':''}>Sim</option><option value="Não" ${olfativoAgradavel==='Não'?'selected':''}>Não</option></select></div></div><div id="criteria-wrapper-${assessment.avaliador}" class="space-y-6 ${criteriaHiddenClass}">${this.CRITERIA_KEYS.map((k, i) => renderCriterion(k, this.CRITERIA_KEYS[i].charAt(0).toUpperCase() + this.CRITERIA_KEYS[i].slice(1), 'Descrição...', assessment.criterios[k] || 0, assessment.comentarios[k])).join('')}<div class="p-4 rounded-lg border-2 border-dashed bg-gray-50"><div class="flex justify-between items-center"><h3 class="text-lg font-bold">Potencial Comercial</h3><span class="potencial-value text-2xl font-extrabold">${potencialComercial}</span></div><p class="potencial-status text-center mt-2 font-semibold text-lg ${comercialStatus.color}">${comercialStatus.text}</p></div></div></div>${actionButton}</form>`;
            },
            async saveAssessment(sampleId, evaluatorName) {
                const form = document.getElementById(`form-${evaluatorName}`); const isManager = this.currentUser.role === 'manager';
                const dataToSave = { sampleId, avaliador: evaluatorName, isManagerEdit: isManager, comparativo: { decante: form.decante.value, semelhancaQualitativa: form.semelhancaQualitativa.value, olfativoAgradavel: form.olfativoAgradavel.value }, criterios: {}, comentarios: {} };
                if (dataToSave.comparativo.olfativoAgradavel === 'Não') {
                    this.CRITERIA_KEYS.forEach(key => { dataToSave.criterios[key] = 0; dataToSave.comentarios[key] = form[`comentario-${key}`]?.value || ''; });
                } else {
                    this.CRITERIA_KEYS.forEach(key => { dataToSave.criterios[key] = parseInt(form[key].value); dataToSave.comentarios[key] = form[`comentario-${key}`].value; });
                }
                const result = await this.handleApiRequest('saveAssessment', dataToSave);
                if (result.success) { this.activeTab = 'Resumo'; await this.loadData(); } else { alert('Erro ao salvar: ' + result.message); }
            },
            handleOlfativoChange(selectElement, avaliador) {
                const wrapper = document.getElementById(`criteria-wrapper-${avaliador}`);
                const form = selectElement.closest('form');
                const button = form.querySelector('button[type="submit"]');
                if (selectElement.value === 'Sim') {
                    wrapper.classList.remove('hidden');
                    button.textContent = `Finalizar Avaliação`;
                } else {
                    wrapper.classList.add('hidden');
                    button.textContent = `Finalizar como Não Comercial`;
                }
            },
            updateStatuses() { this.samples.forEach(s => (s.assessments||[]).forEach(a => { if (a.status !== 'Concluído') { const deadline = new Date(s.dataChegada + 'T00:00:00'); deadline.setDate(deadline.getDate() + 7); a.status = new Date() > deadline ? 'Atrasado' : 'Pendente'; } })); },
            getOverallStatus(sample) { const s = (sample.assessments||[]).map(a=>a.status); if(s.some(st=>st==='Atrasado')) return 'Atrasado'; if(s.every(st=>st==='Concluído')) return 'Concluído'; if(s.some(st=>['Em Avaliação','Concluído'].includes(st))) return 'Em Avaliação'; return 'Pendente'; },
            getStatusInfo(status) { return {'Pendente':{b:'bg-yellow-100',c:'text-yellow-800',t:'Pendente'},'Em Avaliação':{b:'bg-blue-100',c:'text-blue-800',t:'Em Avaliação'},'Concluído':{b:'bg-green-100',c:'text-green-800',t:'Concluído'},'Atrasado':{b:'bg-red-100',c:'text-red-800',t:'Atrasado'}}[status]; },
            getCommercialStatus(score) { if(score<=3)return{text:'Fraca / Não comercial',color:'text-red-600'};if(score<=6)return{text:'Mediana / Ajustes',color:'text-yellow-600'};if(score<=8)return{text:'Boa / Comercial',color:'text-blue-600'};return{text:'Excelente / Pronta',color:'text-green-600'}; },
            selectSample(id) { this.selectedSampleId = id; this.activeTab = 'Resumo'; this.renderMainApp(); },
            selectTab(tabName) { this.activeTab = tabName; this.renderMainApp(); },
            escapeCSV(str) { return `"${String(str || '').replace(/"/g, '""')}"`; },
            downloadCSV(csvContent, filename) {
                const blob = new Blob([`\uFEFF${csvContent}`], { type: 'text/csv;charset=utf-8;' });
                const link = document.createElement("a");
                const url = URL.createObjectURL(blob);
                link.setAttribute("href", url);
                link.setAttribute("download", filename);
                link.style.visibility = 'hidden';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            },
            async handleGenerateReport() {
                const startDate = new Date(this.reportStartDate.value + 'T00:00:00');
                const endDate = new Date(this.reportEndDate.value + 'T23:59:59');
                if (startDate > endDate) { alert('A data de início não pode ser posterior à data de fim.'); return; }

                const completedCqDemands = this.samples
                    .map(sample => {
                        const latestAssessment = (sample.assessments || [])
                            .filter(a => a.status === 'Concluído' && a.dataAvaliacao)
                            .sort((a, b) => new Date(b.dataAvaliacao) - new Date(a.dataAvaliacao))[0];
                        return { ...sample, completionDate: latestAssessment ? new Date(latestAssessment.dataAvaliacao + 'T00:00:00') : null };
                    })
                    .filter(sample => this.getOverallStatus(sample) === 'Concluído' && sample.completionDate && sample.completionDate >= startDate && sample.completionDate <= endDate);

                const completedPurchaseDemands = this.purchaseDemands
                    .filter(demand => demand.status === 'Concluído' && new Date(demand.completed_at) >= startDate && new Date(demand.completed_at) <= endDate);

                const reportDataCq = completedCqDemands.map(s => ({
                    completionDate: s.completionDate, type: 'Demanda CQ', id: s.id, product: `${s.codigo} - ${s.nome}`,
                    details: `Fornecedor: ${s.fornecedor}, Lote: ${s.lote}`, responsible: (s.assessments || []).map(a => a.avaliador).join(', ')
                }));
                const reportDataPurchase = completedPurchaseDemands.map(p => ({
                    completionDate: new Date(p.completed_at), type: `Compra (${p.source})`, id: p.id, product: p.product_name,
                    details: `Origem: ${p.source}`, responsible: p.completed_by
                }));

                const allReportData = [...reportDataCq, ...reportDataPurchase].sort((a, b) => b.completionDate - a.completionDate);
                if (allReportData.length === 0) { alert('Nenhuma atividade concluída encontrada para o período selecionado.'); return; }

                const headers = ["Data de Conclusão", "Tipo de Atividade", "ID", "Produto/Código", "Detalhes", "Responsável(is)"];
                const rows = allReportData.map(item => [ item.completionDate.toLocaleString('pt-BR'), item.type, item.id, item.product, item.details, item.responsible ]);
                
                let csvContent = headers.join(";") + "\n";
                rows.forEach(row => { csvContent += row.map(this.escapeCSV).join(";") + "\n"; });

                const formattedStartDate = this.reportStartDate.value.split('-').reverse().join('-');
                const formattedEndDate = this.reportEndDate.value.split('-').reverse().join('-');
                this.downloadCSV(csvContent, `relatorio_atividades_${formattedStartDate}_a_${formattedEndDate}.csv`);
                this.closeModal('report-modal');
            }
        };
        window.app = app; 
        app.init();
    </script>
</body>
</html>