<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio | Tech-Code</title>
    <meta name="description" content="Projetos de sites, sistemas, CRMs automotivos e apps criados pela Tech-Code.">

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
                    <li><a class="is-active" href="portifolio.php">Portfolio</a></li>
                    <li><a href="index.php#servicos">Servicos</a></li>
                    <li><a href="index.php#sobre">Metodo</a></li>
                    <li><a href="ceo.php">CEO</a></li>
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
            <li><a class="is-active" href="portifolio.php">Portfolio</a></li>
            <li><a href="index.php#servicos">Servicos</a></li>
            <li><a href="index.php#sobre">Metodo</a></li>
            <li><a href="ceo.php">CEO</a></li>
            <li><a href="contato.php">Contato</a></li>
        </ul>
    </nav>

    <main>
        <section class="portfolio-hero">
            <div class="portfolio-wall" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="container portfolio-hero-grid">
                <div class="portfolio-hero-copy">
                    <span class="section-kicker">Portfolio Tech-Code</span>
                    <h1>Projetos com cara de <span>produto premium.</span></h1>
                    <p>Uma selecao de sites, sistemas, CRMs e interfaces criadas para vender melhor, organizar operacao e dar mais autoridade para a marca.</p>
                    <div class="hero-actions">
                        <a class="btn-neo" href="contato.php">Quero algo nesse nivel</a>
                        <a class="btn-ghost" href="ceo.php">Ver direcao tecnica</a>
                    </div>
                </div>

                <div class="portfolio-logo-stage" data-tilt>
                    <img src="imgs/tech-code-logo-640.jpg" srcset="imgs/tech-code-logo-160.jpg 160w, imgs/tech-code-logo-640.jpg 640w" sizes="(max-width: 700px) 72vw, 420px" width="640" height="640" alt="Logo Tech-Code Software e Marketing" fetchpriority="high" decoding="async">
                    <span class="logo-scanline" aria-hidden="true"></span>
                </div>
            </div>
        </section>

        <div class="portfolio-ticker" aria-hidden="true">
            <div class="ticker-track">
                <span>CRM</span><i></i><span>E-commerce</span><i></i><span>Inteligencia Artificial</span><i></i><span>UI/UX</span><i></i><span>Sistemas sob medida</span><i></i>
                <span>CRM</span><i></i><span>E-commerce</span><i></i><span>Inteligencia Artificial</span><i></i><span>UI/UX</span><i></i><span>Sistemas sob medida</span><i></i>
            </div>
        </div>

        <section class="project-showcase" id="projetos" aria-labelledby="showcaseTitle">
            <div class="container showcase-heading">
                <div>
                    <span class="section-kicker">Cases em destaque</span>
                    <h2 id="showcaseTitle">Projetos que viraram <span>produto.</span></h2>
                </div>
                <p>Arraste, use as setas ou navegue pelos indicadores para conhecer cada projeto.</p>
            </div>

            <div class="showcase-shell container">
                <div class="showcase-viewport" tabindex="0" aria-label="Projetos em destaque">
                    <div class="showcase-track">
                        <article class="showcase-slide is-active" data-project data-accent="green"
                            data-title="ADLMRMOTORS"
                            data-desc="Sistema CRM completo para loja de veiculos, feito em PHP com arquitetura MVC e Bootstrap. Centraliza estoque, vendas, compras, clientes, vendedores, oficina, reservas, comissoes, financeiro, auditoria, movimentacoes e dashboards com indicadores em tempo real. A operacao acompanha o ciclo inteiro do veiculo: entrada, custo, status, venda, entrega e resultado."
                            data-img="imgs/adlmrmotors-case.webp"
                            data-tech="PHP MVC, MySQL, Bootstrap, JavaScript, CRM, Dashboard"
                            data-link="https://adlmrmotors.com">
                            <div class="showcase-copy">
                                <span class="project-index">01 <small>/ 07</small></span>
                                <div>
                                    <span class="project-type">Sistema completo</span>
                                    <h3>ADLMR<br>MOTORS</h3>
                                    <p>Uma operacao automotiva inteira conectada: estoque, vendas, financeiro, oficina e indicadores.</p>
                                    <div class="showcase-tags"><span>CRM</span><span>PHP MVC</span><span>Dashboard</span></div>
                                </div>
                                <button class="project-open" type="button">Explorar case <i class="fas fa-arrow-up-right-from-square"></i></button>
                            </div>
                            <div class="showcase-visual">
                                <div class="visual-glow"></div>
                                <div class="browser-frame">
                                    <div class="browser-bar"><i></i><i></i><i></i><span>adlmrmotors.com / dashboard</span></div>
                                    <img src="imgs/adlmrmotors-thumb.webp" alt="Dashboard do CRM ADLMRMOTORS" decoding="async" fetchpriority="high">
                                </div>
                                <span class="floating-label label-top">OPERACAO 360</span>
                                <span class="floating-label label-bottom"><b></b> SISTEMA ONLINE</span>
                            </div>
                        </article>

                        <article class="showcase-slide" data-project data-accent="violet"
                            data-title="Nutri AI"
                            data-desc="Aplicativo web inteligente para nutricao, com IA para gerar dietas personalizadas, acompanhar medidas e acelerar o trabalho de profissionais."
                            data-img="imgs/nutri-ai-case.webp"
                            data-tech="Python, OpenAI API, React, Node.js"
                            data-link="https://appnutri-ai.com/cadastro.php">
                            <div class="showcase-copy">
                                <span class="project-index">02 <small>/ 07</small></span>
                                <div>
                                    <span class="project-type">IA aplicada</span>
                                    <h3>NUTRI<br>AI</h3>
                                    <p>Inteligencia artificial transformada em ferramenta pratica para nutricionistas e pacientes.</p>
                                    <div class="showcase-tags"><span>IA</span><span>Web App</span><span>Dashboard</span></div>
                                </div>
                                <button class="project-open" type="button">Explorar case <i class="fas fa-arrow-up-right-from-square"></i></button>
                            </div>
                            <div class="showcase-visual">
                                <div class="visual-glow"></div>
                                <div class="browser-frame">
                                    <div class="browser-bar"><i></i><i></i><i></i><span>nutri.ai / analise</span></div>
                                    <img src="imgs/nutri-ai-thumb.webp" alt="Tela de analise do Nutri AI" loading="lazy" decoding="async">
                                </div>
                                <span class="floating-label label-top">DIETA INTELIGENTE</span>
                                <span class="floating-label label-bottom"><b></b> IA INTEGRADA</span>
                            </div>
                        </article>

                        <article class="showcase-slide" data-project data-accent="gold"
                            data-title="GYMSTORE"
                            data-desc="E-commerce de moda fitness com foco em conversao, operacao de loja, integracao com venda fisica e CRM para relacionamento."
                            data-img="imgs/gymstore-case.webp"
                            data-tech="Next.js, PostgreSQL, Stripe API, UI/UX Premium"
                            data-link="https://gymstoreloja.com">
                            <div class="showcase-copy">
                                <span class="project-index">03 <small>/ 07</small></span>
                                <div>
                                    <span class="project-type">Comercio conectado</span>
                                    <h3>GYM<br>STORE</h3>
                                    <p>E-commerce, PDV e relacionamento com clientes unidos em uma experiencia de compra unica.</p>
                                    <div class="showcase-tags"><span>E-commerce</span><span>PDV</span><span>CRM</span></div>
                                </div>
                                <button class="project-open" type="button">Explorar case <i class="fas fa-arrow-up-right-from-square"></i></button>
                            </div>
                            <div class="showcase-visual">
                                <div class="visual-glow"></div>
                                <div class="browser-frame">
                                    <div class="browser-bar"><i></i><i></i><i></i><span>gymstore.com / produtos</span></div>
                                    <img src="imgs/gymstore-banner.webp" alt="Banner da loja virtual GYMSTORE" loading="lazy" decoding="async">
                                </div>
                                <span class="floating-label label-top">VENDA OMNICHANNEL</span>
                                <span class="floating-label label-bottom"><b></b> LOJA + PDV + CRM</span>
                            </div>
                        </article>

                        <article class="showcase-slide" data-project data-accent="silver"
                            data-title="JK Store"
                            data-desc="E-commerce de moda masculina com catalogo, busca, categorias, carrinho e uma experiencia visual voltada para apresentar os produtos e facilitar a compra."
                            data-img="imgs/jkstore-case.webp"
                            data-tech="E-commerce, Loja virtual, UI/UX, Responsivo"
                            data-link="https://jkstoreloja.com/">
                            <div class="showcase-copy">
                                <span class="project-index">04 <small>/ 07</small></span>
                                <div>
                                    <span class="project-type">Moda e e-commerce</span>
                                    <h3>JK<br>STORE</h3>
                                    <p>Loja virtual de moda masculina com busca, catalogo e uma experiencia visual premium.</p>
                                    <div class="showcase-tags"><span>E-commerce</span><span>Moda</span><span>Responsivo</span></div>
                                </div>
                                <button class="project-open" type="button">Explorar case <i class="fas fa-arrow-up-right-from-square"></i></button>
                            </div>
                            <div class="showcase-visual">
                                <div class="visual-glow"></div>
                                <div class="browser-frame">
                                    <div class="browser-bar"><i></i><i></i><i></i><span>jkstoreloja.com / inicio</span></div>
                                    <img src="imgs/jkstore-thumb.webp" alt="Pagina inicial da JK Store" loading="lazy" decoding="async">
                                </div>
                                <span class="floating-label label-top">MODA PREMIUM</span>
                                <span class="floating-label label-bottom"><b></b> LOJA ONLINE</span>
                            </div>
                        </article>

                        <article class="showcase-slide" data-project data-accent="orange"
                            data-title="TechPDV"
                            data-desc="Sistema de ponto de venda e gestao para acompanhar vendas, caixa, estoque, produtos, categorias e pedidos em uma operacao simples e profissional."
                            data-img="imgs/techpdv-case.webp"
                            data-tech="PHP, Tailwind CSS, JavaScript, PDV, Gestao"
                            data-link="https://techpdv.com.br">
                            <div class="showcase-copy">
                                <span class="project-index">05 <small>/ 07</small></span>
                                <div>
                                    <span class="project-type">PDV e gestao</span>
                                    <h3>TECH<br>PDV</h3>
                                    <p>Vendas, caixa, estoque e pedidos reunidos em uma operacao simples e profissional.</p>
                                    <div class="showcase-tags"><span>PHP</span><span>Tailwind</span><span>PDV</span></div>
                                </div>
                                <button class="project-open" type="button">Explorar case <i class="fas fa-arrow-up-right-from-square"></i></button>
                            </div>
                            <div class="showcase-visual">
                                <div class="visual-glow"></div>
                                <div class="browser-frame">
                                    <div class="browser-bar"><i></i><i></i><i></i><span>techpdv.com.br / sistema</span></div>
                                    <img src="imgs/techpdv-thumb.webp" alt="Sistema de gestao TechPDV" loading="lazy" decoding="async">
                                </div>
                                <span class="floating-label label-top">GESTAO INTELIGENTE</span>
                                <span class="floating-label label-bottom"><b></b> PDV ONLINE</span>
                            </div>
                        </article>

                        <article class="showcase-slide agent-slide" data-project data-accent="blue"
                            data-title="Agente IA Recrutamento"
                            data-desc="Agente inteligente de recrutamento para empresas que atende candidatos pelo WhatsApp, coleta dados, responde duvidas, consulta a base de conhecimento com RAG e organiza a triagem inicial antes do contato humano."
                            data-img=""
                            data-tech="Node.js, Baileys.js, WhatsApp, Inteligencia Artificial, RAG"
                            data-link="">
                            <div class="showcase-copy">
                                <span class="project-index">06 <small>/ 07</small></span>
                                <div>
                                    <span class="project-type">Automacao conversacional</span>
                                    <h3>IA PARA<br>RECRUTAR</h3>
                                    <p>Triagem, perguntas e respostas e qualificacao de candidatos diretamente pelo WhatsApp.</p>
                                    <div class="showcase-tags"><span>Node.js</span><span>Baileys.js</span><span>RAG</span></div>
                                </div>
                                <button class="project-open" type="button">Ver como funciona <i class="fas fa-diagram-project"></i></button>
                            </div>
                            <div class="showcase-visual agent-visual">
                                <div class="visual-glow"></div>
                                <div class="agent-phone">
                                    <div class="agent-head">
                                        <span class="agent-avatar"><i class="fab fa-whatsapp"></i></span>
                                        <span><strong>Agente Recrutamento</strong><small>online agora</small></span>
                                        <i class="fas fa-ellipsis-vertical"></i>
                                    </div>
                                    <div class="agent-chat">
                                        <span class="chat-day">HOJE</span>
                                        <p class="chat-bubble bot">Ola! Vou iniciar sua candidatura. Qual area voce procura?</p>
                                        <p class="chat-bubble user">Desenvolvimento web.</p>
                                        <p class="chat-bubble bot">Perfeito. Encontrei oportunidades compativeis. Posso fazer algumas perguntas?</p>
                                        <span class="agent-typing"><i></i><i></i><i></i></span>
                                    </div>
                                    <div class="agent-input"><span>Digite uma mensagem</span><i class="fas fa-paper-plane"></i></div>
                                </div>
                                <div class="agent-modules">
                                    <span><i class="fas fa-brain"></i><b>IA</b><small>Respostas naturais</small></span>
                                    <span><i class="fas fa-database"></i><b>RAG</b><small>Base da empresa</small></span>
                                    <span><i class="fas fa-user-check"></i><b>TRIAGEM</b><small>Candidatos organizados</small></span>
                                </div>
                            </div>
                        </article>

                        <article class="showcase-slide agent-slide" data-project data-accent="pink"
                            data-title="Agente IA para Vendas"
                            data-desc="Atendente virtual para lojas de roupas que conversa pelo WhatsApp, entende o que o cliente procura, consulta informacoes de produtos com IA e RAG, recomenda pecas e conduz o atendimento comercial."
                            data-img=""
                            data-tech="Node.js, Baileys.js, WhatsApp, Inteligencia Artificial, RAG, Vendas"
                            data-link="">
                            <div class="showcase-copy">
                                <span class="project-index">07 <small>/ 07</small></span>
                                <div>
                                    <span class="project-type">Atendimento e vendas</span>
                                    <h3>VENDEDOR<br>COM IA</h3>
                                    <p>Um vendedor digital que atende, recomenda roupas e acompanha o cliente pelo WhatsApp.</p>
                                    <div class="showcase-tags"><span>WhatsApp</span><span>IA</span><span>Vendas</span></div>
                                </div>
                                <button class="project-open" type="button">Ver como funciona <i class="fas fa-diagram-project"></i></button>
                            </div>
                            <div class="showcase-visual agent-visual">
                                <div class="visual-glow"></div>
                                <div class="agent-phone sales-agent">
                                    <div class="agent-head">
                                        <span class="agent-avatar"><i class="fab fa-whatsapp"></i></span>
                                        <span><strong>Vendedora IA</strong><small>online agora</small></span>
                                        <i class="fas fa-ellipsis-vertical"></i>
                                    </div>
                                    <div class="agent-chat">
                                        <span class="chat-day">HOJE</span>
                                        <p class="chat-bubble user">Quero uma camisa preta casual.</p>
                                        <p class="chat-bubble bot">Separei 3 opcoes no seu estilo. Voce prefere modelagem slim ou oversized?</p>
                                        <p class="chat-bubble user">Oversized.</p>
                                        <p class="chat-bubble bot product-message"><i class="fas fa-shirt"></i><span><b>Oversized Premium</b><small>Disponivel em P, M e G</small></span></p>
                                    </div>
                                    <div class="agent-input"><span>Digite uma mensagem</span><i class="fas fa-paper-plane"></i></div>
                                </div>
                                <div class="agent-modules">
                                    <span><i class="fas fa-shirt"></i><b>CATALOGO</b><small>Busca inteligente</small></span>
                                    <span><i class="fas fa-comments-dollar"></i><b>VENDAS</b><small>Atendimento 24h</small></span>
                                    <span><i class="fas fa-wand-magic-sparkles"></i><b>IA</b><small>Recomendacoes</small></span>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>

                <div class="showcase-controls">
                    <div class="showcase-dots" role="tablist" aria-label="Selecionar projeto">
                        <button class="is-active" type="button" data-slide="0" aria-label="Ver ADLMRMOTORS" aria-selected="true"><span></span></button>
                        <button type="button" data-slide="1" aria-label="Ver Nutri AI" aria-selected="false"><span></span></button>
                        <button type="button" data-slide="2" aria-label="Ver GYMSTORE" aria-selected="false"><span></span></button>
                        <button type="button" data-slide="3" aria-label="Ver JK Store" aria-selected="false"><span></span></button>
                        <button type="button" data-slide="4" aria-label="Ver TechPDV" aria-selected="false"><span></span></button>
                        <button type="button" data-slide="5" aria-label="Ver agente de recrutamento" aria-selected="false"><span></span></button>
                        <button type="button" data-slide="6" aria-label="Ver agente de vendas" aria-selected="false"><span></span></button>
                    </div>
                    <div class="showcase-arrows">
                        <button type="button" data-direction="prev" aria-label="Projeto anterior"><i class="fas fa-arrow-left"></i></button>
                        <button type="button" data-direction="next" aria-label="Proximo projeto"><i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </section>

        <section class="portfolio-more container" aria-labelledby="moreProjectsTitle">
            <div class="more-heading">
                <span class="section-kicker">Outros projetos</span>
                <h2 id="moreProjectsTitle">Mais produtos, novas historias.</h2>
            </div>

            <div class="portfolio-bento">
            <article class="portfolio-card bento-goodstyle" data-project data-tilt
                data-title="GOODSTYLE"
                data-desc="Sistema para barbearia com agenda online, painel para barbeiros, controle de horarios e base de clientes."
                data-img="imgs/goodstyle-case.webp"
                data-tech="PHP, MySQL, JavaScript, UX"
                data-link="https://nabbasfono.com">
                <div class="card-img">
                    <img src="imgs/goodstyle-thumb.webp" alt="GOODSTYLE" loading="lazy" decoding="async">
                </div>
                <div class="card-info">
                    <span class="bento-number">06</span>
                    <h3>GOODSTYLE</h3>
                    <p>Agenda, painel e CRM para barbearia.</p>
                    <div class="card-tags"><span>Agenda</span><span>CRM</span><span>PHP</span></div>
                    <button class="project-open compact" type="button" aria-label="Explorar case GOODSTYLE"><i class="fas fa-arrow-up-right-from-square"></i></button>
                </div>
            </article>

            <article class="portfolio-card bento-fono" data-project data-tilt
                data-title="Clinica Fono"
                data-desc="Landing page institucional para fonoaudiologia, criada para transmitir autoridade, confianca e facilitar agendamentos."
                data-img="imgs/fono-case.webp"
                data-tech="HTML, CSS, JavaScript, SEO"
                data-link="https://nabbasfono.com">
                <div class="card-img">
                    <img src="imgs/fono-thumb.webp" alt="Clinica Fono" loading="lazy" decoding="async">
                </div>
                <div class="card-info">
                    <span class="bento-number">07</span>
                    <h3>Clinica Fono</h3>
                    <p>Site institucional com foco em autoridade local.</p>
                    <div class="card-tags"><span>Landing</span><span>SEO</span><span>Saude</span></div>
                    <button class="project-open compact" type="button" aria-label="Explorar case Clinica Fono"><i class="fas fa-arrow-up-right-from-square"></i></button>
                </div>
            </article>

            <article class="portfolio-card bento-finansa" data-project data-tilt
                data-title="Finansa"
                data-desc="Aplicativo desktop para organizacao financeira e leitura de padroes, pensado para controle e tomada de decisao."
                data-img="imgs/finansa-case.webp"
                data-tech="Desktop App, JavaScript, UI/UX, Financeiro"
                data-link="#">
                <div class="card-img">
                    <img src="imgs/finansa-thumb.webp" alt="Finansa" loading="lazy" decoding="async">
                </div>
                <div class="card-info">
                    <span class="bento-number">08</span>
                    <h3>Finansa</h3>
                    <p>Desktop app para gestao financeira.</p>
                    <div class="card-tags"><span>Desktop</span><span>Financeiro</span><span>App</span></div>
                    <button class="project-open compact" type="button" aria-label="Explorar case Finansa"><i class="fas fa-arrow-up-right-from-square"></i></button>
                </div>
            </article>

            <article class="portfolio-card bento-jkstore" data-project data-tilt
                data-title="JK Store"
                data-desc="E-commerce de moda masculina com catalogo, busca, categorias, carrinho e uma experiencia visual voltada para apresentar os produtos e facilitar a compra."
                data-img="imgs/jkstore-case.webp"
                data-tech="E-commerce, Loja virtual, UI/UX, Responsivo"
                data-link="https://jkstoreloja.com/">
                <div class="card-img">
                    <img src="imgs/jkstore-thumb.webp" alt="Pagina inicial da JK Store" loading="lazy" decoding="async">
                </div>
                <div class="card-info">
                    <span class="bento-number">09</span>
                    <h3>JK Store</h3>
                    <p>Loja virtual de moda com experiencia premium.</p>
                    <div class="card-tags"><span>E-commerce</span><span>Moda</span><span>Responsivo</span></div>
                    <button class="project-open compact" type="button" aria-label="Explorar case JK Store"><i class="fas fa-arrow-up-right-from-square"></i></button>
                </div>
            </article>

            <article class="portfolio-card bento-techpdv" data-project data-tilt
                data-title="TechPDV"
                data-desc="Sistema de ponto de venda e gestao para acompanhar vendas, caixa, estoque, produtos, categorias e pedidos em uma operacao simples e profissional."
                data-img="imgs/techpdv-case.webp"
                data-tech="PHP, Tailwind CSS, JavaScript, PDV, Gestao"
                data-link="https://techpdv.com.br">
                <div class="card-img">
                    <img src="imgs/techpdv-thumb.webp" alt="Sistema de gestao TechPDV" loading="lazy" decoding="async">
                </div>
                <div class="card-info">
                    <span class="bento-number">10</span>
                    <h3>TechPDV</h3>
                    <p>PDV completo para vendas, caixa e estoque.</p>
                    <div class="card-tags"><span>PHP</span><span>Tailwind</span><span>PDV</span></div>
                    <button class="project-open compact" type="button" aria-label="Explorar case TechPDV"><i class="fas fa-arrow-up-right-from-square"></i></button>
                </div>
            </article>

            <article id="case-grupos-telegram-vip" class="portfolio-card bento-telegramvip" data-project data-tilt
                data-title="Grupos Telegram VIP"
                data-desc="Portal de grupos e canais do Telegram criado para disputar buscas organicas com SEO tecnico, categorias indexaveis, busca interna, schema, canonical e estrutura preparada para escalar paginas. O sistema tambem conta com area administrativa para campanhas, funil de marketing, rastreamento da jornada do cliente, anuncios pagos, pagamentos e destaque de grupos no topo do site."
                data-img="imgs/grupos-telegramvip-case.webp"
                data-tech="PHP, MySQL, SEO, Pagamentos, Marketing, Tracking, Dashboard"
                data-link="https://grupostelegramvip.com"
                data-link-label="Ver site">
                <div class="card-img">
                    <img src="imgs/grupos-telegramvip-thumb.webp" alt="Pagina inicial do Grupos Telegram VIP" loading="lazy" decoding="async">
                </div>
                <div class="card-info">
                    <span class="bento-number">11</span>
                    <h3>Grupos Telegram VIP</h3>
                    <p>Diretorio SEO com anuncios, pagamentos e rastreamento no admin.</p>
                    <div class="card-tags"><span>SEO</span><span>Pagamentos</span><span>Tracking</span></div>
                    <button class="project-open compact" type="button" aria-label="Explorar case Grupos Telegram VIP"><i class="fas fa-arrow-up-right-from-square"></i></button>
                </div>
            </article>
            </div>
        </section>

        <div class="modal-overlay" id="projectModal">
            <div class="modal-content">
                <button class="modal-close" type="button" onclick="closeModal()" aria-label="Fechar modal">&times;</button>
                <div class="modal-left">
                    <img id="modalImg" alt="Projeto" loading="lazy" decoding="async">
                </div>
                <div class="modal-right">
                    <span class="section-kicker">Case</span>
                    <h2 id="modalTitle">Projeto</h2>
                    <p id="modalDesc">Descricao do projeto.</p>
                    <h3 style="font-family:'Orbitron',sans-serif;font-size:1rem;margin:24px 0 8px;color:var(--front-text);">Stack usada</h3>
                    <div class="tech-stack" id="modalTechs"></div>
                    <a href="#" id="modalLink" class="btn-live" target="_blank" rel="noopener">Acessar projeto <i class="fas fa-external-link-alt"></i></a>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>TECH-CODE &copy; <?php echo date('Y'); ?> | Todos os direitos reservados</p>
    </footer>

    <script src="js/front-ux.js"></script>
</body>
</html>
