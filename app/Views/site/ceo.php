<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CEO | Tech-Code</title>
    <meta name="description" content="Conheca a visao tecnica e criativa por tras da Tech-Code.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style/theme.css">
    <link rel="stylesheet" href="style/front-ux.css">
</head>
<body>
    <div class="bg-grid"></div>

    <header class="site-header">
        <div class="container nav-shell">
            <a class="brand-mark" href="index.php">
                <img class="brand-logo" src="imgs/tech-code-logo-160.jpg" srcset="imgs/tech-code-logo-160.jpg 160w, imgs/tech-code-logo-640.jpg 640w" sizes="46px" width="46" height="46" alt="" aria-hidden="true" decoding="async">
                <strong>TECH-CODE</strong>
                <span>Agency Lab</span>
            </a>

            <nav class="desktop">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="portifolio.php">Portfolio</a></li>
                    <li><a href="index.php#servicos">Servicos</a></li>
                    <li><a href="index.php#sobre">Metodo</a></li>
                    <li><a class="is-active" href="ceo.php">CEO</a></li>
                    <li><a href="contato.php">Contato</a></li>
                </ul>
            </nav>

            <button id="menu-btn" class="menu-btn" type="button" aria-label="Abrir menu" aria-expanded="false"><span></span></button>
        </div>
    </header>

    <div class="overlay-menu"></div>
    <nav class="mobile">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="portifolio.php">Portfolio</a></li>
            <li><a href="index.php#servicos">Servicos</a></li>
            <li><a href="index.php#sobre">Metodo</a></li>
            <li><a class="is-active" href="ceo.php">CEO</a></li>
            <li><a href="contato.php">Contato</a></li>
        </ul>
    </nav>

    <main>
        <section class="ceo-hero">
            <div class="container ceo-layout">
                <div class="profile-stage">
                    <div class="profile-frame" data-tilt>
                        <img src="imgs/ceo.webp" alt="CEO da Tech-Code" decoding="async">
                        <div class="profile-badge">
                            <strong>DEV CEO</strong>
                            <span>Full Stack / UX / Estrategia</span>
                        </div>
                    </div>
                </div>

                <div class="ceo-content">
                    <span class="section-kicker">Visao tecnica</span>
                    <h1>O cerebro por tras do <span>codigo.</span></h1>
                    <p>A Tech-Code junta pensamento de produto, design de alto impacto e desenvolvimento full stack. A ideia e simples: criar tecnologia que parece premium na primeira olhada e continua solida quando o negocio cresce.</p>
                    <p>O foco do CEO aqui nao e so entregar tela bonita. E entender venda, operacao, manutencao, prazo e experiencia para transformar cada projeto em uma ferramenta de verdade.</p>

                    <div class="stat-grid">
                        <div class="stat-card">
                            <strong>4+</strong>
                            <span>anos de pratica</span>
                        </div>
                        <div class="stat-card">
                            <strong>Full</strong>
                            <span>front, back e banco</span>
                        </div>
                        <div class="stat-card">
                            <strong>UX</strong>
                            <span>produto com conversao</span>
                        </div>
                    </div>

                    <div class="cta-row">
                        <a class="btn-neo" href="contato.php">Falar com o CEO <i class="fas fa-comments"></i></a>
                        <a class="btn-ghost" href="portifolio.php">Ver entregas</a>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container split-section">
                <div>
                    <span class="section-kicker">Modo de trabalho</span>
                    <h2>Design e engenharia andando juntos.</h2>
                    <p style="color:var(--front-muted);line-height:1.75;font-size:1.12rem;">Cada decisao visual precisa ter motivo. Cada decisao tecnica precisa facilitar manutencao. Essa combinacao evita projetos bonitos que travam a operacao e sistemas uteis que parecem antigos.</p>
                </div>

                <div class="control-panel" data-tilt>
                    <div class="panel-row">
                        <i class="fas fa-bullseye"></i>
                        <div>
                            <strong>Objetivo antes da tela</strong>
                            <span>Venda, agendamento, gestao ou automacao.</span>
                        </div>
                        <em>01</em>
                    </div>
                    <div class="panel-row">
                        <i class="fas fa-cube"></i>
                        <div>
                            <strong>Experiencia premium</strong>
                            <span>Visual com profundidade, ritmo e clareza.</span>
                        </div>
                        <em>02</em>
                    </div>
                    <div class="panel-row">
                        <i class="fas fa-database"></i>
                        <div>
                            <strong>Estrutura gerenciavel</strong>
                            <span>Painel, dados, tarefas e evolucao.</span>
                        </div>
                        <em>03</em>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="section-title">
                    <span class="section-kicker">Stack</span>
                    <h2>Ferramentas para produto serio.</h2>
                    <p>O stack muda conforme o problema, mas a base e sempre performance, manutencao e uma experiencia que vende bem.</p>
                </div>

                <div class="tabs-wrapper">
                    <div class="tab-buttons">
                        <button class="tab-btn active" type="button" data-tab="backend">Backend</button>
                        <button class="tab-btn" type="button" data-tab="frontend">Frontend</button>
                        <button class="tab-btn" type="button" data-tab="produto">Produto</button>
                    </div>

                    <div class="tab-content-container">
                        <div class="tab-pane active" id="backend">
                            <h3>Arquitetura e dados</h3>
                            <p>PHP, Node.js, Python, MySQL, APIs e regras de negocio para sistemas que precisam operar todo dia.</p>
                            <div class="tech-tags-list">
                                <span class="tech-tag">PHP</span>
                                <span class="tech-tag">Node.js</span>
                                <span class="tech-tag">Python</span>
                                <span class="tech-tag">MySQL</span>
                                <span class="tech-tag">APIs</span>
                            </div>
                        </div>

                        <div class="tab-pane" id="frontend">
                            <h3>Interface e experiencia</h3>
                            <p>HTML, CSS, JavaScript, React, Next.js e microinteracoes para criar telas rapidas e memoraveis.</p>
                            <div class="tech-tags-list">
                                <span class="tech-tag">HTML</span>
                                <span class="tech-tag">CSS</span>
                                <span class="tech-tag">JavaScript</span>
                                <span class="tech-tag">React</span>
                                <span class="tech-tag">Next.js</span>
                            </div>
                        </div>

                        <div class="tab-pane" id="produto">
                            <h3>UX, vendas e manutencao</h3>
                            <p>Fluxos, copy, componentes, painel administrativo e melhoria continua para a entrega nao morrer depois do lancamento.</p>
                            <div class="tech-tags-list">
                                <span class="tech-tag">UI/UX</span>
                                <span class="tech-tag">SEO tecnico</span>
                                <span class="tech-tag">CRM</span>
                                <span class="tech-tag">Manutencao mensal</span>
                                <span class="tech-tag">Automacao</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="section-title">
                    <span class="section-kicker">Expertise</span>
                    <h2>O que entra na direcao tecnica.</h2>
                </div>

                <div class="value-grid">
                    <article class="value-card" data-tilt>
                        <i class="fas fa-code"></i>
                        <h3>Arquitetura limpa</h3>
                        <p>Codigo organizado para o projeto continuar evoluindo sem virar uma bagunca.</p>
                    </article>
                    <article class="value-card" data-tilt>
                        <i class="fas fa-brain"></i>
                        <h3>Estrategia digital</h3>
                        <p>Decisoes de interface ligadas a venda, confianca e operacao real do cliente.</p>
                    </article>
                    <article class="value-card" data-tilt>
                        <i class="fas fa-rocket"></i>
                        <h3>Lancamento e evolucao</h3>
                        <p>Entrega, ajustes, manutencao e novas funcionalidades conforme o negocio pede.</p>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>TECH-CODE &copy; <?php echo date('Y'); ?> | Todos os direitos reservados</p>
    </footer>

    <script src="js/front-ux.js"></script>
</body>
</html>
