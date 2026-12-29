/**
 * Validação e envio do formulário de login.
 * Dispara no DOMContentLoaded.
 */
function validateForm() {

    let submitForm = true;

    const form       = document.querySelector('form');
    const email      = document.querySelector('input[name="userEmail"]');
    const password   = document.querySelector('input[name="senha"]');
    const resultMsg  = document.querySelector('#validateFields');
    const obs        = document.querySelector('#observation');
    const btnLogin   = document.querySelector('button[name="login"]');

    /**
     * Mostra mensagem de erro no label de validação.
     * @param {string} msg - Texto do erro.
     */
    function showError(msg) {
        resultMsg.textContent = msg;
        resultMsg.style.color = '#d62e2e';
        resultMsg.style.display = 'flex';
    }

    /**
     * Recarrega a página após um delay (ms).
     * @param {number} ms
     */
    function reload(ms) {
        setTimeout(() => location.reload(), ms);
    }

    // ─── SUBMIT (Enter no input ou clique no botão) ───
    form.addEventListener('submit', (event) => {

        event.preventDefault();
        submitForm = true;

        // Campos vazios
        if (email.value.trim() === '' || password.value.trim() === '') {
            reload(5000);
            return;
        }

        // E-mail inválido
        if (!validateEmail(email.value)) {
            showError('E-mail inválido');
            reload(10000);
            return;
        }

        // Senha curta
        if (!validatePassword(password.value)) {
            showError('Senha inválida — mínimo 8 caracteres');
            obs.style.display = 'inline-flex';
            submitForm = false;
            reload(10000);
            return;
        }

        // ─── ENVIO VIA FETCH ───
        if (submitForm) {
            // POST → api.php (proxy) → Laravel /api/login
            // Query string ?endpoint=login identifica a rota no proxy.
            // Body JSON com credenciais.
            // Resposta: { success: true } → token salvo em $_SESSION no servidor.
            fetch('?endpoint=login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    email: email.value,
                    password: password.value
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.href = '?rota=dashboard';
                } else {
                    showError(data.error || 'Falha no login');
                }
            })
            .catch(() => {
                showError('Erro de conexão com o servidor');
            });
        }
    });

    // ─── CLICK NO BOTÃO (redundante com submit, mas preserva comportamento original) ───
    btnLogin.addEventListener('click', (event) => {

        event.preventDefault();
        submitForm = true;

        if (email.value.trim() === '' || password.value.trim() === '') {
            submitForm = false;
            reload(10000);
            return;
        }

        if (!validateEmail(email.value)) {
            showError('E-mail inválido');
            reload(10000);
            return;
        }

        if (!validatePassword(password.value)) {
            showError('Senha inválida — mínimo 8 caracteres');
            obs.style.display = 'inline-flex';
            submitForm = false;
            reload(10000);
            return;
        }

        if (submitForm) {
            fetch('?endpoint=login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    email: email.value,
                    password: password.value
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.href = '?rota=dashboard';
                } else {
                    showError(data.error || 'Falha no login');
                }
            })
            .catch(() => {
                showError('Erro de conexão com o servidor');
            });
        }
    });
}


/**
 * Valida formato de e-mail e comprimento máximo (RFC 5321: 254 chars).
 * @param {string} email
 * @returns {boolean}
 */
const validateEmail = (email) => {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return email.trim().length <= 254 && regex.test(email);
};


/**
 * Valida comprimento mínimo da senha.
 * @param {string} pass
 * @returns {boolean}
 */
const validatePassword = (pass) => {
    return pass.trim().length >= 8;
};


// ─── BOOTSTRAP ───
// DOM pronto → inicia listeners
document.addEventListener('DOMContentLoaded', validateForm);   