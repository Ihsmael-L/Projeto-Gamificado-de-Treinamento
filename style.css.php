
/* ================================
   🎮 TEMA GAMIFICADO - CONFIGURAÇÕES
================================ */
:root {
    --bg-main: #0d0f17;
    --bg-card: #1a1e2e;
    --bg-secondary: #22283b;

    --text-light: #e4e8ff;
    --text-muted: #9aa0c6;

    --primary: #5865f2;      /* Roxo neon */
    --primary-hover: #4753ce;

    --success: #00d26a;
    --danger: #ff4d4d;

    --glow: 0 0 15px rgba(88, 101, 242, 0.7);
    --radius: 12px;

    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* ================================
   🎮 ESTILO GLOBAL
================================ */
body {
    background: var(--bg-main) !important;
    color: var(--text-light);
}

h1, h2, h3, h4 {
    font-weight: bold;
    text-shadow: 0 0 8px rgba(255,255,255,0.2);
}

.container {
    max-width: 800px;
}

/* ================================
   🎮 CARDS ESTILO GAMER
================================ */
.card {
    background: var(--bg-card) !important;
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: var(--radius);
    box-shadow: 0 0 15px rgba(0,0,0,0.3);
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.02);
    box-shadow: var(--glow);
}

/* ================================
   🎮 INPUTS ESTILIZADOS
================================ */
input[type="text"], input[type="radio"] {
    accent-color: var(--primary);
}

input[type="text"] {
    background: var(--bg-secondary);
    border: 1px solid rgba(255,255,255,0.1);
    color: var(--text-light);
}

input[type="text"]:focus {
    border-color: var(--primary);
    box-shadow: var(--glow);
}

/* ================================
   🎮 BOTÕES ESTILO GAMER
================================ */
.btn {
    font-size: 18px;
    font-weight: bold;
    border-radius: var(--radius);
    transition: 0.2s;
}

.btn-primary {
    background: var(--primary);
    border: none;
    box-shadow: var(--glow);
}

.btn-primary:hover {
    background: var(--primary-hover);
    transform: scale(1.04);
}

.btn-success {
    background: var(--success);
    box-shadow: 0 0 15px rgba(0,255,140,0.7);
}

.btn-danger {
    background: var(--danger);
    box-shadow: 0 0 15px rgba(255,50,50,0.7);
}

/* ================================
   🎮 QUESTÕES – ESTILO
================================ */
.card strong {
    font-size: 20px;
    color: var(--primary);
}

.card div {
    margin-top: 6px;
    padding: 6px;
    background: rgba(255,255,255,0.02);
    border-radius: 6px;
    transition: 0.2s;
}

.card div:hover {
    background: rgba(255,255,255,0.08);
    cursor: pointer;
}

/* ================================
   🎮 CERTIFICADO
================================ */

.logo-proz {
    width: 140px;      /* largura fixa */
    height: auto;      /* mantém proporção */
    object-fit: contain;
    vertical-align: middle;
}

.certificado {
    border: 2px solid var(--success);
    text-align: center;
    padding: 20px;
    border-radius: var(--radius);
    background: linear-gradient(135deg, #0d0f17, #1f3326);
    box-shadow: 0 0 20px rgba(0,255,140,0.4);
}

/* ================================
   🎮 ANIMAÇÃO DE RESULTADO
================================ */
@keyframes glowPulse {
    0% { box-shadow: 0 0 10px var(--primary); }
    50% { box-shadow: 0 0 20px var(--primary); }
    100% { box-shadow: 0 0 10px var(--primary); }
}

.result-highlight {
    animation: glowPulse 1.5s infinite;
}