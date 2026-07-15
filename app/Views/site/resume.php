<?php
if(!function_exists('escCurriculo')){
function escCurriculo($value){
    return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');
}
}
$projetos = [
    [
        'titulo'=>'ADLMRMOTORS',
        'subtitulo'=>'CRM automotivo completo',
        'desc'=>'Sistema CRM completo para operacao de loja de veiculos, feito em PHP com arquitetura MVC e Bootstrap. Centraliza estoque, vendas, compras, clientes, vendedores, oficina, reservas, comissoes, financeiro, auditoria, movimentacoes e dashboards com indicadores em tempo real. O objetivo foi criar uma base operacional robusta para controlar o ciclo inteiro do veiculo: entrada, custo, status, venda, entrega e resultado.',
        'img'=>'imgs/adlmrmotors-case.webp',
        'thumb'=>'imgs/adlmrmotors-thumb.webp',
        'tech'=>'PHP MVC, MySQL, Bootstrap, JavaScript, CRM, Dashboard',
        'tags'=>['CRM','PHP MVC','Bootstrap'],
        'link'=>'https://adlmrmotors.com'
    ],
    [
        'titulo'=>'PRIVASECRET',
        'subtitulo'=>'Acesso exclusivo e area privada',
        'desc'=>'Projeto de acesso exclusivo com identidade visual propria, pensado para controle de entrada, privacidade, jornada simples e uma camada visual premium. O foco foi transformar uma marca forte em uma experiencia digital direta, segura e facil de operar.',
        'img'=>'imgs/priva-secret-case.webp',
        'thumb'=>'imgs/priva-secret-thumb.webp',
        'tech'=>'PHP, MySQL, JavaScript, UI/UX, Controle de Acesso',
        'tags'=>['Acesso','Privado','UI/UX'],
        'link'=>'#'
    ],
    [
        'titulo'=>'Agente IA Vendedor',
        'subtitulo'=>'Loja de roupas com dados reais',
        'desc'=>'Agente de atendimento para loja de roupas que consulta endpoints do sistema para responder com preco, estoque e imagem do produto. Usa RAG para explicar colecoes, tamanhos, politicas e contexto da marca sem inventar informacao.',
        'img'=>'imgs/ai-vendedor-thumb.webp',
        'thumb'=>'imgs/ai-vendedor-thumb.webp',
        'tech'=>'Node.js, Baileys.js, OpenAI API, RAG, WhatsApp, E-commerce',
        'tags'=>['IA','RAG','WhatsApp'],
        'link'=>'https://github.com/gutemberg348',
        'link_label'=>'Ver no GitHub'
    ],
    [
        'titulo'=>'Agente IA Recrutamento',
        'subtitulo'=>'Triagem inteligente pelo WhatsApp',
        'desc'=>'Agente de recrutamento para empresas que atende candidatos pelo WhatsApp, conduz perguntas humanizadas, consulta a base da empresa com RAG, organiza respostas e envia um resumo estruturado para o time responsavel pela selecao.',
        'img'=>'imgs/ai-entrevista-thumb.webp',
        'thumb'=>'imgs/ai-entrevista-thumb.webp',
        'tech'=>'Node.js, Baileys.js, OpenAI API, RAG, WhatsApp, Automacao',
        'tags'=>['IA','RH','WhatsApp'],
        'link'=>'https://github.com/gutemberg348',
        'link_label'=>'Ver no GitHub'
    ],
    [
        'titulo'=>'Nutri AI',
        'subtitulo'=>'IA para nutricao e acompanhamento',
        'desc'=>'Aplicativo web inteligente para nutricao, com IA para gerar dietas personalizadas, acompanhar medidas e acelerar o trabalho de profissionais.',
        'img'=>'imgs/nutri-ai-case.webp',
        'thumb'=>'imgs/nutri-ai-thumb.webp',
        'tech'=>'Python, OpenAI API, React, Node.js',
        'tags'=>['IA','Web App','Dashboard'],
        'link'=>'https://appnutri-ai.com/cadastro.php'
    ],
    [
        'titulo'=>'GYMSTORE',
        'subtitulo'=>'E-commerce, PDV e CRM',
        'desc'=>'E-commerce de moda fitness com foco em conversao, operacao de loja, integracao com venda fisica e CRM para relacionamento.',
        'img'=>'imgs/gymstore-case.webp',
        'thumb'=>'imgs/gymstore-banner.webp',
        'tech'=>'Next.js, PostgreSQL, Stripe API, UI/UX Premium',
        'tags'=>['E-commerce','PDV','CRM'],
        'link'=>'https://gymstoreloja.com'
    ],
    [
        'titulo'=>'GOODSTYLE',
        'subtitulo'=>'Agenda e sistema para barbearia',
        'desc'=>'Sistema para barbearia com agenda online, painel para barbeiros, controle de horarios e base de clientes.',
        'img'=>'imgs/goodstyle-case.webp',
        'thumb'=>'imgs/goodstyle-thumb.webp',
        'tech'=>'PHP, MySQL, JavaScript, UX',
        'tags'=>['Agenda','CRM','PHP'],
        'link'=>'https://nabbasfono.com'
    ],
    [
        'titulo'=>'Clinica Fono',
        'subtitulo'=>'Landing page de autoridade',
        'desc'=>'Landing page institucional para fonoaudiologia, criada para transmitir autoridade, confianca e facilitar agendamentos.',
        'img'=>'imgs/fono-case.webp',
        'thumb'=>'imgs/fono-thumb.webp',
        'tech'=>'HTML, CSS, JavaScript, SEO',
        'tags'=>['Landing','SEO','Saude'],
        'link'=>'https://nabbasfono.com'
    ],
    [
        'titulo'=>'Finansa',
        'subtitulo'=>'Desktop app financeiro',
        'desc'=>'Aplicativo desktop para organizacao financeira e leitura de padroes, pensado para controle e tomada de decisao.',
        'img'=>'imgs/finansa-case.webp',
        'thumb'=>'imgs/finansa-thumb.webp',
        'tech'=>'Desktop App, JavaScript, UI/UX, Financeiro',
        'tags'=>['Desktop','Financeiro','App'],
        'link'=>'#'
    ],
    [
        'titulo'=>'JK Store',
        'subtitulo'=>'E-commerce de moda masculina',
        'desc'=>'E-commerce de moda masculina com catalogo, busca, categorias, carrinho e uma experiencia visual voltada para apresentar os produtos e facilitar a compra.',
        'img'=>'imgs/jkstore-case.webp',
        'thumb'=>'imgs/jkstore-thumb.webp',
        'tech'=>'E-commerce, Loja virtual, UI/UX, Responsivo',
        'tags'=>['E-commerce','Moda','Responsivo'],
        'link'=>'https://jkstoreloja.com/'
    ],
    [
        'titulo'=>'TechPDV',
        'subtitulo'=>'PDV completo para vendas e estoque',
        'desc'=>'Sistema de ponto de venda e gestao para acompanhar vendas, caixa, estoque, produtos, categorias e pedidos em uma operacao simples e profissional.',
        'img'=>'imgs/techpdv-case.webp',
        'thumb'=>'imgs/techpdv-thumb.webp',
        'tech'=>'PHP, Tailwind CSS, JavaScript, PDV, Gestao',
        'tags'=>['PHP','Tailwind','PDV'],
        'link'=>'https://techpdv.com.br'
    ],
    [
        'titulo'=>'Grupos Telegram VIP',
        'subtitulo'=>'Portal SEO com anuncios e tracking',
        'desc'=>'Portal de grupos e canais do Telegram criado para disputar buscas organicas com SEO tecnico, categorias indexaveis, busca interna, schema, canonical e estrutura preparada para escalar paginas. No administrador, o projeto conecta campanhas, funil de marketing, tracking da jornada do cliente, anuncios pagos, pagamentos e destaque de grupos no topo do site.',
        'img'=>'imgs/grupos-telegramvip-case.webp',
        'thumb'=>'imgs/grupos-telegramvip-thumb.webp',
        'tech'=>'PHP, MySQL, SEO, Pagamentos, Marketing, Tracking, Dashboard',
        'tags'=>['SEO','Pagamentos','Tracking'],
        'link'=>'https://grupostelegramvip.com',
        'link_label'=>'Ver site'
    ]
];

$configProjetos = [
    'ADLMRMOTORS'=>['accent'=>'green','tipo'=>'Sistema completo','display'=>'ADLMR<br>MOTORS','browser'=>'adlmrmotors.com / dashboard','resumo'=>'CRM automotivo que conecta estoque, vendas, financeiro, oficina e indicadores em uma unica operacao.'],
    'Nutri AI'=>['accent'=>'violet','tipo'=>'IA aplicada','display'=>'NUTRI<br>AI','browser'=>'nutri.ai / analise','resumo'=>'Inteligencia artificial transformada em ferramenta pratica para nutricionistas e pacientes.'],
    'GYMSTORE'=>['accent'=>'gold','tipo'=>'Comercio conectado','display'=>'GYM<br>STORE','browser'=>'gymstoreloja.com / produtos','resumo'=>'E-commerce, PDV e relacionamento com clientes unidos em uma experiencia de compra unica.'],
    'JK Store'=>['accent'=>'silver','tipo'=>'Moda e e-commerce','display'=>'JK<br>STORE','browser'=>'jkstoreloja.com / inicio','resumo'=>'Loja virtual de moda masculina com busca, catalogo e uma experiencia visual premium.'],
    'TechPDV'=>['accent'=>'orange','tipo'=>'PDV e gestao','display'=>'TECH<br>PDV','browser'=>'techpdv.com.br / sistema','resumo'=>'Vendas, caixa, estoque e pedidos reunidos em uma operacao simples e profissional.'],
    'Agente IA Recrutamento'=>['accent'=>'blue','tipo'=>'Automacao conversacional','display'=>'IA PARA<br>RECRUTAR','browser'=>'github.com/gutemberg348','resumo'=>'Triagem, perguntas e qualificacao de candidatos diretamente pelo WhatsApp com IA e RAG.'],
    'Agente IA Vendedor'=>['accent'=>'pink','tipo'=>'Atendimento e vendas','display'=>'VENDEDOR<br>COM IA','browser'=>'github.com/gutemberg348','resumo'=>'Atendimento que consulta produtos, recomenda roupas e conduz a conversa comercial pelo WhatsApp.']
];

$ordemDestaques = ['ADLMRMOTORS','Nutri AI','GYMSTORE','JK Store','TechPDV','Agente IA Recrutamento','Agente IA Vendedor'];
$projetosPorTitulo = [];
foreach($projetos as $projeto){
    $projetosPorTitulo[$projeto['titulo']] = $projeto;
}
$projetosDestaque = [];
foreach($ordemDestaques as $tituloDestaque){
    if(isset($projetosPorTitulo[$tituloDestaque])){
        $projetoDestaque = $projetosPorTitulo[$tituloDestaque];
        $projetoDestaque['visual'] = $configProjetos[$tituloDestaque];
        $projetosDestaque[] = $projetoDestaque;
    }
}
$projetosSecundarios = array_values(array_filter($projetos,function($projeto) use ($ordemDestaques){
    return !in_array($projeto['titulo'],$ordemDestaques,true);
}));
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guto Dev | Full Stack Developer</title>
    <meta name="description" content="Curriculo tecnico de Guto Dev, desenvolvedor full stack focado em produto web, backend, interfaces, automacao e IA aplicada.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>style/theme.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>style/front-ux.css">
</head>
<body>
    <div class="bg-grid"></div>

    <header class="site-header">
        <div class="container nav-shell">
            <a class="brand-mark" href="#inicio-dev">
                <strong>GUTO DEV</strong>
                <span>Full Stack</span>
            </a>

            <nav class="desktop">
                <ul>
                    <li><a class="is-active" href="#inicio-dev">Inicio</a></li>
                    <li><a href="#sobre-dev">Sobre</a></li>
                    <li><a href="#stack-dev">Stack</a></li>
                    <li><a href="#projetos-dev">Projetos</a></li>
                    <li><a href="#experiencia-dev">Experiencia</a></li>
                    <li><a href="#contato-dev">Contato</a></li>
                </ul>
            </nav>

            <button id="menu-btn" class="menu-btn" type="button" aria-label="Abrir menu" aria-expanded="false"><span></span></button>
        </div>
    </header>

    <div class="overlay-menu"></div>
    <nav class="mobile">
        <ul>
            <li><a class="is-active" href="#inicio-dev">Inicio</a></li>
            <li><a href="#sobre-dev">Sobre</a></li>
            <li><a href="#stack-dev">Stack</a></li>
            <li><a href="#projetos-dev">Projetos</a></li>
            <li><a href="#experiencia-dev">Experiencia</a></li>
            <li><a href="#contato-dev">Contato</a></li>
        </ul>
    </nav>

    <main>
        <section id="inicio-dev" class="hero-cinematic resume-hero">
            <div id="globe-canvas-container"></div>
            <div class="container hero-grid">
                <div class="hero-copy">
                    <span class="section-kicker">Curriculo tecnico</span>
                    <h1>Full stack developer que constroi <span>produto utilizavel.</span></h1>
                    <p>Eu junto interface, backend, banco, automacao e IA aplicada para tirar ideias do rascunho e levar para sistemas que alguem consegue usar, testar, vender e evoluir. Aqui a vitrine e o processo: fluxo claro, regra consistente, dado confiavel e acabamento visual.</p>

                    <div class="hero-actions">
                        <a class="btn-neo" href="#projetos-dev">Ver projetos <i class="fas fa-layer-group"></i></a>
                        <a class="btn-ghost" href="<?php echo escCurriculo($whatsappUrl); ?>">Conversar <i class="fab fa-whatsapp"></i></a>
                    </div>

                    <div class="hero-metrics">
                        <div class="metric-pill">
                            <strong>4+</strong>
                            <span>anos criando sistemas</span>
                        </div>
                        <div class="metric-pill">
                            <strong>Full</strong>
                            <span>front, backend e banco</span>
                        </div>
                        <div class="metric-pill">
                            <strong>IA</strong>
                            <span>RAG, agentes e automacao</span>
                        </div>
                    </div>
                </div>

                <div class="resume-console" data-tilt>
                    <div class="console-top">
                        <span></span><span></span><span></span>
                        <strong>dev-profile.json</strong>
                    </div>
<pre><code>{
  "nome": "Guto Dev",
  "papel": "Full Stack Developer",
  "stack": ["PHP", "MySQL", "JS", "React", "Node"],
  "especialidade": "produto web + automacao + IA",
  "criterio": "interface clara, regra consistente, dado confiavel"
}</code></pre>
                    <div class="console-status">
                        <span><i class="fas fa-circle-check"></i> produto ponta a ponta</span>
                        <span><i class="fas fa-bolt"></i> execucao rapida com criterio</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="portfolio-ticker" role="region" aria-label="Competencias tecnicas de Guto Dev">
            <div class="ticker-track" aria-hidden="true">
                <span>PHP e MySQL</span><i></i><span>JavaScript</span><i></i><span>Node.js e APIs</span><i></i><span>React e Next.js</span><i></i><span>Inteligência artificial</span><i></i><span>RAG e agentes</span><i></i><span>UI/UX premium</span><i></i><span>Produto ponta a ponta</span><i></i>
                <span>PHP e MySQL</span><i></i><span>JavaScript</span><i></i><span>Node.js e APIs</span><i></i><span>React e Next.js</span><i></i><span>Inteligência artificial</span><i></i><span>RAG e agentes</span><i></i><span>UI/UX premium</span><i></i><span>Produto ponta a ponta</span><i></i>
            </div>
        </div>

        <section id="sobre-dev">
            <div class="container split-section">
                <div>
                    <span class="section-kicker">Sobre mim</span>
                    <h2>Eu penso como produto e implemento como dev.</h2>
                    <p style="color:var(--front-muted);line-height:1.75;font-size:1.12rem;">Meu trabalho fica no ponto onde design, regra de negocio e codigo se encontram. Eu gosto de entender o fluxo inteiro, porque uma boa tela perde valor se o dado chega errado, e um backend forte perde forca se a experiencia confunde o usuario.</p>
                    <p style="color:var(--front-muted);line-height:1.75;font-size:1.12rem;">Construo paineis, CRMs, apps web, automacoes e agentes de IA com uma pegada pratica: prototipo, valido, conecto APIs, modelo dados e deixo uma base que continua evoluindo depois do primeiro deploy.</p>
                </div>

                <div class="control-panel" data-tilt>
                    <div class="panel-row">
                        <i class="fas fa-pen-ruler"></i>
                        <div>
                            <strong>Criterio visual</strong>
                            <span>Interface clara, responsiva e com hierarquia de produto.</span>
                        </div>
                        <em>01</em>
                    </div>
                    <div class="panel-row">
                        <i class="fas fa-code"></i>
                        <div>
                            <strong>Regra e dados</strong>
                            <span>CRUD, auth, banco, validacao, APIs e integracoes.</span>
                        </div>
                        <em>02</em>
                    </div>
                    <div class="panel-row">
                        <i class="fas fa-chart-line"></i>
                        <div>
                            <strong>IA com utilidade</strong>
                            <span>Agentes, RAG e automacoes ligados ao fluxo real.</span>
                        </div>
                        <em>03</em>
                    </div>
                </div>
            </div>
        </section>

        <section id="stack-dev">
            <div class="container">
                <div class="section-title">
                    <span class="section-kicker">Stack principal</span>
                    <h2>Ferramentas que uso para construir com autonomia.</h2>
                    <p>A stack muda conforme o problema, mas minha base cobre interface, backend, banco, integracoes, automacao, IA aplicada e a parte chata que faz o sistema parar de ser demo.</p>
                </div>

                <div class="resume-stack-grid">
                    <article class="service-card" data-tilt>
                        <i class="fab fa-php"></i>
                        <h3>PHP e MySQL</h3>
                        <p>Sistemas, paineis, CRUDs, autenticacao, CRM, relatorios e estrutura de dados.</p>
                    </article>
                    <article class="service-card" data-tilt>
                        <i class="fab fa-js"></i>
                        <h3>JavaScript</h3>
                        <p>Interacoes, dashboards, modais, estados de tela, validacoes e experiencias dinamicas.</p>
                    </article>
                    <article class="service-card" data-tilt>
                        <i class="fab fa-react"></i>
                        <h3>React / Next.js</h3>
                        <p>Produtos modernos, interfaces reativas, componentes reutilizaveis e front-end de produto.</p>
                    </article>
                    <article class="service-card" data-tilt>
                        <i class="fab fa-node-js"></i>
                        <h3>Node.js e APIs</h3>
                        <p>Endpoints, webhooks, automacoes e comunicacao entre servicos internos e externos.</p>
                    </article>
                    <article class="service-card" data-tilt>
                        <i class="fas fa-wand-magic-sparkles"></i>
                        <h3>UI/UX Premium</h3>
                        <p>Layouts com presenca, hierarquia, responsividade e decisao visual sem poluir a tela.</p>
                    </article>
                    <article class="service-card" data-tilt>
                        <i class="fas fa-robot"></i>
                        <h3>IA aplicada</h3>
                        <p>Agentes, RAG, prompts, integracoes e fluxos inteligentes conectados ao negocio.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="projetos-dev" class="project-showcase resume-projects" aria-labelledby="resumeProjectsTitle">
            <div class="container showcase-heading">
                <div>
                    <span class="section-kicker">Projetos selecionados</span>
                    <h2 id="resumeProjectsTitle">Cases que mostram como eu <span>resolvo problemas.</span></h2>
                </div>
                <p>Arraste, use as setas ou navegue pelos indicadores para conhecer os projetos principais.</p>
            </div>

            <div class="showcase-shell container">
                <div class="showcase-viewport" tabindex="0" aria-label="Projetos principais do curriculo">
                    <div class="showcase-track">
                        <?php foreach($projetosDestaque as $indice=>$projeto){
                            $linkLabel = isset($projeto['link_label']) ? $projeto['link_label'] : 'Acessar projeto';
                            $botaoGithub = stripos($linkLabel,'GitHub') !== false;
                        ?>
                        <article class="showcase-slide <?php echo $indice === 0 ? 'is-active' : ''; ?>" data-project
                            data-accent="<?php echo escCurriculo($projeto['visual']['accent']); ?>"
                            data-title="<?php echo escCurriculo($projeto['titulo']); ?>"
                            data-desc="<?php echo escCurriculo($projeto['desc']); ?>"
                            data-img="<?php echo $baseUrl.escCurriculo($projeto['img']); ?>"
                            data-tech="<?php echo escCurriculo($projeto['tech']); ?>"
                            data-link="<?php echo escCurriculo($projeto['link']); ?>"
                            data-link-label="<?php echo escCurriculo($linkLabel); ?>">
                            <div class="showcase-copy">
                                <span class="project-index"><?php echo str_pad((string)($indice + 1),2,'0',STR_PAD_LEFT); ?> <small>/ <?php echo str_pad((string)count($projetosDestaque),2,'0',STR_PAD_LEFT); ?></small></span>
                                <div>
                                    <span class="project-type"><?php echo escCurriculo($projeto['visual']['tipo']); ?></span>
                                    <h3><?php echo $projeto['visual']['display']; ?></h3>
                                    <p><?php echo escCurriculo($projeto['visual']['resumo']); ?></p>
                                    <div class="showcase-tags">
                                        <?php foreach($projeto['tags'] as $tag){ ?><span><?php echo escCurriculo($tag); ?></span><?php } ?>
                                    </div>
                                </div>
                                <?php if($botaoGithub){ ?>
                                <a class="project-link" href="<?php echo escCurriculo($projeto['link']); ?>" target="_blank" rel="noopener">
                                    Ver no GitHub <i class="fab fa-github"></i>
                                </a>
                                <?php }else{ ?>
                                <button class="project-open" type="button">Explorar case <i class="fas fa-arrow-up-right-from-square"></i></button>
                                <?php } ?>
                            </div>
                            <div class="showcase-visual">
                                <div class="visual-glow"></div>
                                <div class="browser-frame">
                                    <div class="browser-bar"><i></i><i></i><i></i><span><?php echo escCurriculo($projeto['visual']['browser']); ?></span></div>
                                    <img src="<?php echo $baseUrl.escCurriculo($projeto['thumb']); ?>"
                                        alt="<?php echo escCurriculo($projeto['titulo']); ?>"
                                        <?php echo $indice === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?> decoding="async">
                                </div>
                                <span class="floating-label label-top"><?php echo $botaoGithub ? 'CODIGO NO GITHUB' : 'PROJETO REAL'; ?></span>
                                <span class="floating-label label-bottom"><b></b> <?php echo escCurriculo($projeto['visual']['tipo']); ?></span>
                            </div>
                        </article>
                        <?php } ?>
                    </div>
                </div>

                <div class="showcase-controls">
                    <div class="showcase-dots" role="tablist" aria-label="Selecionar projeto">
                        <?php foreach($projetosDestaque as $indice=>$projeto){ ?>
                        <button class="<?php echo $indice === 0 ? 'is-active' : ''; ?>" type="button" data-slide="<?php echo $indice; ?>"
                            aria-label="Ver <?php echo escCurriculo($projeto['titulo']); ?>" aria-selected="<?php echo $indice === 0 ? 'true' : 'false'; ?>"><span></span></button>
                        <?php } ?>
                    </div>
                    <div class="showcase-arrows">
                        <button type="button" data-direction="prev" aria-label="Projeto anterior"><i class="fas fa-arrow-left"></i></button>
                        <button type="button" data-direction="next" aria-label="Proximo projeto"><i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </section>

        <section class="portfolio-more container resume-more" aria-labelledby="resumeMoreTitle">
            <div class="more-heading">
                <span class="section-kicker">Mais entregas</span>
                <h2 id="resumeMoreTitle">Outros produtos que completam o repertorio.</h2>
            </div>

            <div class="portfolio-bento resume-project-bento">
                <?php foreach($projetosSecundarios as $indice=>$projeto){
                    $linkLabel = isset($projeto['link_label']) ? $projeto['link_label'] : 'Acessar projeto';
                ?>
                <article class="portfolio-card resume-bento-card resume-bento-<?php echo $indice; ?> <?php echo $projeto['titulo'] === 'Grupos Telegram VIP' ? 'is-wide-case' : ''; ?>" data-project data-tilt
                    data-title="<?php echo escCurriculo($projeto['titulo']); ?>"
                    data-desc="<?php echo escCurriculo($projeto['desc']); ?>"
                    data-img="<?php echo $baseUrl.escCurriculo($projeto['img']); ?>"
                    data-tech="<?php echo escCurriculo($projeto['tech']); ?>"
                    data-link="<?php echo escCurriculo($projeto['link']); ?>"
                    data-link-label="<?php echo escCurriculo($linkLabel); ?>">
                    <div class="card-img">
                        <img src="<?php echo $baseUrl.escCurriculo($projeto['thumb']); ?>" alt="<?php echo escCurriculo($projeto['titulo']); ?>" loading="lazy" decoding="async">
                    </div>
                    <div class="card-info">
                        <span class="bento-number"><?php echo str_pad((string)(count($projetosDestaque) + $indice + 1),2,'0',STR_PAD_LEFT); ?></span>
                        <h3><?php echo escCurriculo($projeto['titulo']); ?></h3>
                        <p><?php echo escCurriculo($projeto['subtitulo']); ?></p>
                        <div class="card-tags">
                            <?php foreach($projeto['tags'] as $tag){ ?><span><?php echo escCurriculo($tag); ?></span><?php } ?>
                        </div>
                        <button class="project-open compact" type="button" aria-label="Explorar case <?php echo escCurriculo($projeto['titulo']); ?>"><i class="fas fa-arrow-up-right-from-square"></i></button>
                    </div>
                </article>
                <?php } ?>
            </div>
        </section>

        <section id="experiencia-dev">
            <div class="container">
                <div class="resume-timeline">
                    <div>
                        <span class="section-kicker">Experiencia</span>
                        <h2>Como eu saio da ideia para o sistema funcionando.</h2>
                    </div>
                    <div class="timeline-list">
                        <div class="timeline-item">
                            <strong>01. Entendo o problema</strong>
                            <span>Mapeio usuario, objetivo, regra de negocio, dados disponiveis e o que precisa acontecer na pratica.</span>
                        </div>
                        <div class="timeline-item">
                            <strong>02. Desenho o fluxo</strong>
                            <span>Transformo ideia solta em telas, estados, acoes, mensagens, permissoes e caminho simples para o usuario.</span>
                        </div>
                        <div class="timeline-item">
                            <strong>03. Implemento ponta a ponta</strong>
                            <span>Construo front, backend, banco, painel, validacoes, integracoes e automacoes quando necessario.</span>
                        </div>
                        <div class="timeline-item">
                            <strong>04. Melhoro depois do deploy</strong>
                            <span>Ajusto com feedback real, removo atritos e deixo a base pronta para manutencao e novas features.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="contato-dev">
            <div class="container">
                <div class="contact-panel resume-cta">
                    <span class="section-kicker" style="justify-content:center;">Contato tecnico</span>
                    <h2>Quando o desafio envolver produto web, sistema ou IA aplicada, eu entro bem.</h2>
                    <p>Se o contexto pede alguem que entenda a ideia, organize o fluxo e implemente com autonomia, esse portfolio ja mostra bastante do meu jeito de trabalhar.</p>
                    <div class="cta-row" style="justify-content:center;">
                        <a class="btn-neo" href="<?php echo escCurriculo($whatsappUrl); ?>">Chamar no WhatsApp <i class="fab fa-whatsapp"></i></a>
                        <a class="btn-ghost" href="#projetos-dev">Rever cases</a>
                    </div>
                </div>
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
        <p>GUTO DEV &copy; <?php echo date('Y'); ?> | Full Stack Developer Portfolio</p>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="<?php echo $baseUrl; ?>js/front-ux.js"></script>
</body>
</html>
