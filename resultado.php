<?php
// ============================================
// PARTE 1: RECEBER OS DADOS DO FORMULÁRIO
// ============================================

$nome = $_POST["nome"];
$disciplina = $_POST["disciplina"];
$nota1 = floatval($_POST["nota1"]);
$nota2 = floatval($_POST["nota2"]);
$nota3 = floatval($_POST["nota3"]);

// Colocar as notas em um array (lista)
$notas = array($nota1, $nota2, $nota3);


// ============================================
// PARTE 2: CRIAR AS FUNÇÕES
// ============================================

// Função que calcula a média das 3 notas
function calcularMedia($n1, $n2, $n3) {
    return ($n1 + $n2 + $n3) / 3;
}

// Função que verifica se o aluno passou, ficou em recuperação ou reprovou
function verificarSituacao($media) {
    if ($media >= 7) {
        return "Aprovado";
    } elseif ($media >= 5) {
        return "Recuperação";
    } else {
        return "Reprovado";
    }
}

// Função que calcula o total (soma) das notas usando foreach
function calcularTotal($notas) {
    $total = 0;
    foreach ($notas as $nota) {
        $total += $nota;
    }
    return $total;
}

// Função que gera o conceito (A, B, C, D)
function gerarConceito($media) {
    if ($media >= 9) {
        return "A";
    } elseif ($media >= 7) {
        return "B";
    } elseif ($media >= 5) {
        return "C";
    } else {
        return "D";
    }
}

// Função que gera observação final
function gerarObservacao($media) {
    if ($media >= 8) {
        return "Parabéns pelo desempenho excepcional!";
    } elseif ($media >= 5) {
        return "Continue se esforçando, você consegue melhorar!";
    } else {
        return "É necessário reforço nos estudos. Não desista!";
    }
}


// ============================================
// PARTE 3: EXECUTAR AS FUNÇÕES
// ============================================

$media = calcularMedia($nota1, $nota2, $nota3);
$situacao = verificarSituacao($media);
$totalNotas = calcularTotal($notas);
$maiorNota = max($notas);
$menorNota = min($notas);
$conceito = gerarConceito($media);
$observacao = gerarObservacao($media);

// Define a cor e ícone da situação
if ($situacao == "Aprovado") {
    $cor = "#10b981";
    $corBg = "rgba(16, 185, 129, 0.15)";
    $icone = "🎉";
    $gradient = "linear-gradient(135deg, #10b981 0%, #059669 100%)";
} elseif ($situacao == "Recuperação") {
    $cor = "#f59e0b";
    $corBg = "rgba(245, 158, 11, 0.15)";
    $icone = "⚠️";
    $gradient = "linear-gradient(135deg, #f59e0b 0%, #d97706 100%)";
} else {
    $cor = "#ef4444";
    $corBg = "rgba(239, 68, 68, 0.15)";
    $icone = "📚";
    $gradient = "linear-gradient(135deg, #ef4444 0%, #dc2626 100%)";
}

// Define cor do conceito
$conceitoCores = array(
    "A" => "#10b981",
    "B" => "#3b82f6",
    "C" => "#f59e0b",
    "D" => "#ef4444"
);
$conceitoCor = $conceitoCores[$conceito];
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boletim de <?php echo htmlspecialchars($nome); ?> | Resultado</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 25%, #4c1d95 50%, #701a75 75%, #9d174d 100%);
            background-size: 400% 400%;
            animation: gradientBG 20s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            overflow-x: hidden;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Partículas animadas de fundo */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 10px;
            height: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float-particle 25s infinite linear;
        }

        @keyframes float-particle {
            0% {
                transform: translateY(100vh) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) translateX(100px);
                opacity: 0;
            }
        }

        .container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 600px;
            animation: slideIn 0.8s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(40px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .boletim-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 
                0 25px 50px -12px rgba(0, 0, 0, 0.5),
                0 0 0 1px rgba(255, 255, 255, 0.1) inset;
        }

        .boletim-header {
            background: <?php echo $gradient; ?>;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .boletim-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, transparent 70%);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            padding: 12px 24px;
            border-radius: 50px;
            color: white;
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            z-index: 1;
            animation: pulse-badge 2s infinite;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        @keyframes pulse-badge {
            0%, 100% { box-shadow: 0 0 0 0 rgba(255,255,255,0.4); }
            50% { box-shadow: 0 0 0 15px rgba(255,255,255,0); }
        }

        .status-icon {
            font-size: 24px;
        }

        .conceito-display {
            margin-top: 20px;
            position: relative;
            z-index: 1;
        }

        .conceito-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        .conceito-value {
            font-size: 72px;
            font-weight: 800;
            color: white;
            text-shadow: 0 4px 20px rgba(0,0,0,0.3);
            line-height: 1;
            animation: bounceIn 0.8s ease-out 0.3s both;
        }

        @keyframes bounceIn {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); opacity: 1; }
        }

        .boletim-body {
            padding: 35px;
        }

        .info-section {
            margin-bottom: 25px;
        }

        .info-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .info-title {
            color: rgba(255, 255, 255, 0.6);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 500;
        }

        .info-value {
            color: white;
            font-size: 20px;
            font-weight: 600;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            margin: 25px 0;
        }

        .notas-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .nota-item {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .nota-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .nota-item:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .nota-item:hover::before {
            transform: scaleX(1);
        }

        .nota-label {
            color: rgba(255, 255, 255, 0.5);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .nota-value {
            color: white;
            font-size: 28px;
            font-weight: 700;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-box {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.5);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .stat-value {
            color: white;
            font-size: 24px;
            font-weight: 700;
        }

        .stat-value.destaque {
            font-size: 32px;
            background: linear-gradient(135deg, #fff 0%, #a5b4fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .observacao-box {
            background: <?php echo $corBg; ?>;
            border: 1px solid <?php echo $cor; ?>;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .observacao-box::before {
            content: '"';
            position: absolute;
            top: -10px;
            left: 10px;
            font-size: 80px;
            color: <?php echo $cor; ?>;
            opacity: 0.2;
            font-family: Georgia, serif;
        }

        .observacao-text {
            color: white;
            font-size: 15px;
            font-style: italic;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }

        .btn-voltar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 16px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .btn-voltar:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        /* Animação de entrada escalonada */
        .animate-in {
            animation: fadeUp 0.6s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }

        @media (max-width: 480px) {
            .boletim-header {
                padding: 30px 20px;
            }
            
            .conceito-value {
                font-size: 56px;
            }
            
            .notas-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .boletim-body {
                padding: 25px;
            }
        }

        /* Efeito de confete para aprovados */
        .confetti {
            position: fixed;
            width: 10px;
            height: 10px;
            background: #f0f;
            position: absolute;
            animation: confetti-fall 3s ease-out forwards;
            z-index: 100;
        }

        @keyframes confetti-fall {
            0% {
                transform: translateY(-100px) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(720deg);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Partículas de fundo -->
    <div class="particles" id="particles"></div>

    <div class="container">
        <div class="boletim-card">
            <!-- Header com gradiente da situação -->
            <div class="boletim-header">
                <div class="status-badge">
                    <span class="status-icon"><?php echo $icone; ?></span>
                    <span><?php echo $situacao; ?></span>
                </div>
                
                <div class="conceito-display">
                    <div class="conceito-label">Conceito Final</div>
                    <div class="conceito-value" style="color: <?php echo $conceitoCor; ?>"><?php echo $conceito; ?></div>
                </div>
            </div>

            <div class="boletim-body">
                <!-- Informações do Aluno -->
                <div class="info-section animate-in delay-1">
                    <div class="info-header">
                        <div class="info-icon">👤</div>
                        <div>
                            <div class="info-title">Aluno</div>
                            <div class="info-value"><?php echo htmlspecialchars($nome); ?></div>
                        </div>
                    </div>
                </div>

                <div class="info-section animate-in delay-2">
                    <div class="info-header">
                        <div class="info-icon">📖</div>
                        <div>
                            <div class="info-title">Disciplina</div>
                            <div class="info-value"><?php echo htmlspecialchars($disciplina); ?></div>
                        </div>
                    </div>
                </div>

                <div class="divider"></div>

                <!-- Notas Individuais -->
                <div class="notas-grid animate-in delay-3">
                    <?php
                    $coresNotas = array('#667eea', '#764ba2', '#f093fb');
                    foreach ($notas as $indice => $nota) {
                        $corNota = $coresNotas[$indice];
                        echo '
                        <div class="nota-item">
                            <div class="nota-label">Nota ' . ($indice + 1) . '</div>
                            <div class="nota-value" style="color: ' . $corNota . '">' . number_format($nota, 2, ',', '.') . '</div>
                        </div>';
                    }
                    ?>
                </div>

                <!-- Estatísticas -->
                <div class="stats-grid animate-in delay-3">
                    <div class="stat-box">
                        <div class="stat-label">Total</div>
                        <div class="stat-value"><?php echo number_format($totalNotas, 2, ',', '.'); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Média Final</div>
                        <div class="stat-value destaque"><?php echo number_format($media, 2, ',', '.'); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Maior Nota</div>
                        <div class="stat-value" style="color: #10b981;"><?php echo number_format($maiorNota, 2, ',', '.'); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Menor Nota</div>
                        <div class="stat-value" style="color: #ef4444;"><?php echo number_format($menorNota, 2, ',', '.'); ?></div>
                    </div>
                </div>

                <!-- Observação -->
                <div class="observacao-box animate-in delay-4">
                    <div class="observacao-text">
                        <?php echo $observacao; ?>
                    </div>
                </div>

                <!-- Botão Voltar -->
                <a href="index.php" class="btn-voltar animate-in delay-4">
                    <span>←</span>
                    <span>Gerar Novo Boletim</span>
                </a>
            </div>
        </div>
    </div>

    <script>
        // Criar partículas de fundo
        const particlesContainer = document.getElementById('particles');
        for (let i = 0; i < 50; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 25 + 's';
            particle.style.animationDuration = (20 + Math.random() * 10) + 's';
            particlesContainer.appendChild(particle);
        }

        // Efeito de confete para aprovados
        <?php if ($situacao == "Aprovado") : ?>
        function createConfetti() {
            const colors = ['#10b981', '#3b82f6', '#f59e0b', '#ec4899', '#8b5cf6'];
            for (let i = 0; i < 30; i++) {
                setTimeout(() => {
                    const confetti = document.createElement('div');
                    confetti.className = 'confetti';
                    confetti.style.left = Math.random() * 100 + '%';
                    confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                    confetti.style.animationDelay = Math.random() * 0.5 + 's';
                    document.body.appendChild(confetti);
                    
                    setTimeout(() => confetti.remove(), 3000);
                }, i * 100);
            }
        }
        createConfetti();
        <?php endif; ?>

        // Animação de contador para os números
        function animateValue(element, start, end, duration) {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const value = progress * (end - start) + start;
                element.textContent = value.toFixed(2).replace('.', ',');
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }

        // Aplicar animação de contador aos valores
        window.addEventListener('load', () => {
            const statValues = document.querySelectorAll('.stat-value');
            statValues.forEach(el => {
                const finalValue = parseFloat(el.textContent.replace(',', '.'));
                if (!isNaN(finalValue)) {
                    el.textContent = '0,00';
                    setTimeout(() => animateValue(el, 0, finalValue, 1500), 500);
                }
            });
        });
    </script>
</body>
</html>