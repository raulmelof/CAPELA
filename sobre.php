<?php
$pagina = 'sobre';
$titulo = 'Quem Somos';
$descricao = 'A história da CAPELA, startup acadêmica de Engenharia da Computação do IFSP Câmpus Guarulhos, e como apoiamos nossos demandantes.';
require __DIR__ . '/includes/header.php';
?>

<div class="container container-narrow stack section-tight">
    <section class="glass-panel prose" aria-labelledby="titulo-historia">
        <span class="eyebrow">Quem somos</span>
        <h1 class="page-title" id="titulo-historia">Nossa História</h1>
        <p>A Capela nasceu no ambiente acadêmico como parte do projeto de curricularização de extensão do IFSP Campus Guarulhos. Formada por estudantes de Engenharia da Computação, nossa equipe se uniu com o propósito de transformar o conhecimento técnico adquirido em sala de aula em soluções reais e acessíveis para a comunidade.</p>
        <p>Com uma base sólida que abrange desenvolvimento de software, infraestrutura em nuvem, análise de dados e sistemas embarcados, atuamos como uma ponte entre a academia e o mercado. Nosso compromisso é democratizar o acesso à tecnologia e apoiar o crescimento de organizações e indivíduos através da excelência técnica e da colaboração.</p>
        <p>Nossa principal parceria começou em 1º de outubro de 2025, quando a equipe conduziu uma formação de 8 horas para 10 professores durante a Expotech, com p5.js e Google Colab. Dessa experiência nasceu o projeto com a <a href="demandante.php">Unidade Regional de Ensino Guarulhos Sul</a>: em 2026 e 2027, a CAPELA conduz uma formação continuada para professores de Tecnologia e Inovação e de Programação da rede estadual, com guias de apoio e, a partir de 2027, videoaulas e plantões de dúvidas. <a class="link-arrow" href="acoes.php">Conheça as ações →</a></p>
    </section>

    <section class="glass-panel" aria-labelledby="titulo-ajuda">
        <h2 class="panel-title" id="titulo-ajuda">Como Podemos Ajudar</h2>
        <p class="text-muted panel-intro">Nossas ações de extensão são desenhadas para atender às necessidades reais dos demandantes, aplicando metodologias ágeis e práticas modernas de engenharia.</p>

        <div class="service-block" id="consultoria">
            <h3><span aria-hidden="true">🤝</span> Consultoria</h3>
            <p>Oferecemos orientação estratégica para empresas e indivíduos que precisam modernizar sua infraestrutura tecnológica. Analisamos gargalos operacionais, avaliamos arquiteturas de rede e sistemas, e propomos soluções otimizadas e sustentáveis que garantam eficiência e segurança para o seu negócio.</p>
        </div>

        <div class="service-block" id="capacitacao">
            <h3><span aria-hidden="true">📚</span> Capacitação</h3>
            <p>O pilar educacional da Capela foca na transferência de conhecimento. Desenvolvemos roteiros técnicos e aplicamos treinamentos especializados para nivelar equipes ou indivíduos em novas tecnologias, linguagens de programação e boas práticas do ecossistema corporativo.</p>
        </div>

        <div class="service-block" id="prestacao-servico">
            <h3><span aria-hidden="true">⚙️</span> Prestação de Serviço</h3>
            <p>Atuamos com a execução direta para resolver demandas específicas. Isso inclui desde a configuração de ambientes em nuvem e diagnósticos de processamento de dados, até a manutenção e estruturação de redes de computadores de pequeno e médio porte.</p>
        </div>

        <div class="service-block" id="projetos-engenharia">
            <h3><span aria-hidden="true">🏗️</span> Projetos de Engenharia</h3>
            <p>Desenhamos e desenvolvemos soluções de ponta a ponta. Nossa equipe projeta sistemas complexos que integram software de alta performance com hardware (microcontroladores e eletrônica), entregando produtos funcionais, arquitetados do zero e adaptados à realidade do cliente.</p>
        </div>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
