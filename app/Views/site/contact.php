<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato | Tech-Code</title>
    <meta name="description" content="Fale com a Tech-Code pelo WhatsApp.">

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
                    <li><a href="ceo.php">CEO</a></li>
                    <li><a class="is-active" href="contato.php">Contato</a></li>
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
            <li><a href="ceo.php">CEO</a></li>
            <li><a class="is-active" href="contato.php">Contato</a></li>
        </ul>
    </nav>

    <main>
        <section class="hero-cinematic">
            <div class="container">
                <div class="contact-panel" style="max-width:760px;text-align:center;margin-top:40px;">
                    <span class="section-kicker" style="justify-content:center;">Contato</span>
                    <h1 style="font-family:'Orbitron',sans-serif;font-size:clamp(2.4rem,6vw,4.8rem);line-height:1;margin:18px 0;">Abrindo WhatsApp.</h1>
                    <p style="color:var(--front-muted);font-size:1.18rem;line-height:1.7;">Voce sera redirecionado para iniciar uma conversa com a Tech-Code.</p>
                    <div class="cta-row" style="justify-content:center;">
                        <a class="btn-neo" href="<?php echo $whatsappUrl; ?>">Abrir agora <i class="fab fa-whatsapp"></i></a>
                        <a class="btn-ghost" href="index.php">Voltar para home</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>TECH-CODE &copy; <?php echo date('Y'); ?> | Todos os direitos reservados</p>
    </footer>

    <script>
        setTimeout(function(){
            location.href = "<?php echo $whatsappUrl; ?>";
        }, 900);
    </script>
    <script src="js/front-ux.js"></script>
</body>
</html>
