<?php
/**
 * Fonte única dos dados da equipe CAPELA.
 * Usado em index.php (cards), personas.php (perfis) e swot.php (análise individual).
 * Uso: $equipe = require __DIR__ . '/includes/dados_equipe.php';
 *
 * Campos:
 *   id            âncora (personas.php#id e swot.php#integrante-id)
 *   nome, curto   nome completo e nome curto
 *   iniciais      avatar de reserva quando a foto não existe
 *   papel         papel na equipe
 *   foto          caminho relativo; se o arquivo não existir, aparecem as iniciais
 *   perfil, habilidades, responsabilidades, ferramentas, competencias
 *   swot          forcas, fraquezas, oportunidades, ameacas
 *   soft_skills   competência => [nota de 0 a 10, [ações para melhorar ou manter]],
 *                 sempre as mesmas 10 competências, na ordem do formulário
 *                 (a média é calculada em swot.php, não guardada aqui)
 *
 * Fonte: autoavaliação de cada integrante na análise SWOT da startup (curricularização
 * da extensão, 2026). Textos resumidos sem mudar o sentido.
 */

$ameacasComuns = [
    'Conflito de tempo entre o trabalho, a universidade e a startup.',
    'Limitações de infraestrutura ou de orçamento nas instituições atendidas pela extensão.',
    'Atualização rápida das plataformas de nuvem e ferramentas, exigindo revisar os materiais de formação com frequência.',
];

return [
    [
        'id' => 'raul-melo',
        'nome' => 'Raul Melo Farias',
        'curto' => 'Raul Melo',
        'iniciais' => 'RM',
        'papel' => 'Scrum Master',
        'foto' => 'img/raul.png',
        'perfil' => 'Estudante de Engenharia da Computação com experiência no desenvolvimento de sistemas do zero, incluindo a arquitetura de plataformas de chamados baseadas em ITIL e a construção de e-commerces. Atua com infraestrutura, entrega de aplicações e computação em nuvem no ambiente corporativo. Na CAPELA, lidera as práticas ágeis e ajuda a estruturar tecnicamente as consultorias e capacitações.',
        'habilidades' => ['Java', 'Python', 'SQL Server / SQL', 'C/C++', 'WebGL', 'Elétrica, eletrônica e robótica', 'Git', 'Dados e Microsoft Azure (teórico)', 'Comunicação corporativa', 'Inglês fluente'],
        'responsabilidades' => [
            'Garantir a aplicação do Scrum e coordenar as entregas do time',
            'Estruturar os roteiros técnicos das capacitações',
            'Prestar consultoria integrando desenvolvimento de software e infraestrutura',
        ],
        'ferramentas' => ['Azure', 'Git', 'Ferramentas de gestão ágil', 'Microcontroladores'],
        'competencias' => ['Java, Python, SQL Server, Laravel e WebGL', 'Dados e Microsoft Azure', 'Elétrica, eletrônica, robótica e microcontroladores', 'Scrum e Git', 'Arquitetura de chamados (ITIL)', 'Comunicação corporativa e inglês'],
        'swot' => [
            'forcas' => [
                'Conhecimento técnico multidisciplinar (software, hardware, robótica e nuvem).',
                'Integra soluções de software com microcontroladores e eletrônica.',
                'Experiência de mercado com infraestrutura e atendimento corporativo B2B.',
                'Inglês fluente, que facilita o uso de documentação avançada.',
                'Liderança natural e domínio de metodologias ágeis.',
            ],
            'fraquezas' => [
                'Adaptar a linguagem técnica para públicos leigos nas formações e consultorias.',
                'Curva de aprendizado em design de interfaces (UX/UI) e identidade visual dos materiais.',
                'Dificuldade em delegar tarefas de infraestrutura e arquitetura, pelo costume de desenvolver sistemas complexos de ponta a ponta sozinho.',
            ],
            'oportunidades' => [
                'Aplicar práticas corporativas de gestão e nuvem (Azure) num projeto acadêmico de extensão.',
                'Aprimorar a didática pelo pilar de ensino e consultoria da CAPELA.',
                'Networking e portfólio liderando uma startup universitária com impacto real.',
            ],
            'ameacas' => $ameacasComuns,
        ],
        'soft_skills' => [
            'Boa comunicação' => [8, ['Praticar a tradução de jargões técnicos de engenharia e nuvem para uma linguagem leiga.', 'Manter a escuta ativa nas reuniões com os parceiros da startup.']],
            'Dinamismo' => [10, ['Usar as ferramentas do Scrum para adaptar as entregas a mudanças de escopo.', 'Manter-se atualizado com novas tecnologias para propor soluções rápidas.']],
            'Flexibilidade' => [7, ['Exercitar a paciência e a empatia com os diferentes ritmos de aprendizado da equipe e dos parceiros.']],
            'Mão na massa' => [10, ['Continuar desenvolvendo provas de conceito que integram software e microcontroladores.', 'Ajudar a equipe no código ou na infraestrutura quando houver bloqueios nas sprints.']],
            'Relacionamento interpessoal' => [9, ['Promover ritos ágeis, como retrospectivas, para manter um ambiente colaborativo e de confiança.', 'Buscar feedback constante dos colegas sobre a atuação como Scrum Master.']],
            'Orientação a resultados' => [9, ['Definir metas claras (OKRs) para as capacitações e consultorias da CAPELA.', 'Acompanhar a satisfação (NPS) após as entregas.']],
            'Perfil multidisciplinar' => [10, ['Continuar unindo desenvolvimento web com eletrônica e robótica.', 'Compartilhar conhecimentos de arquitetura e governança de TI com o time.']],
            'Senso de dono / empreendedorismo' => [6, ['Tratar os desafios da CAPELA como um negócio real, buscando sustentabilidade e impacto.', 'Identificar gargalos nos processos educacionais da comunidade para propor consultorias.']],
            'Visão de negócio' => [7, ['Estudar precificação, custos e viabilidade de projetos de tecnologia para pequenas empresas.', 'Analisar o impacto social e financeiro das soluções antes de sugeri-las.']],
            'Aprendizado contínuo' => [10, ['Manter a rotina de estudos práticos em nuvem e governança de dados.', 'Aproveitar a extensão para aprender novas abordagens pedagógicas para o ensino de tecnologia.']],
        ],
    ],
    [
        'id' => 'arthur-vieira',
        'nome' => 'Arthur Vieira Xavier Pascoal',
        'curto' => 'Arthur Vieira',
        'iniciais' => 'AV',
        'papel' => 'Scrum Master suplente · Analista',
        'foto' => 'img/arthur.jpg',
        'perfil' => 'Estudante de Engenharia da Computação, com formação técnica em Informática e inglês avançado. Tem experiência nas áreas comercial e financeira, com foco em análise, organização e comunicação, e interesse em tecnologia aplicada a negócios. Na CAPELA, é o Scrum Master suplente e apoia a gestão do projeto.',
        'habilidades' => ['Java', 'Python', 'SQL Server / SQL', 'Elétrica e eletrônica', 'Comunicação corporativa', 'Inglês avançado', 'Pacote Office'],
        'responsabilidades' => [
            'Apoiar a gestão do projeto e o alinhamento de expectativas',
            'Fazer a ponte entre as áreas técnicas e não técnicas',
            'Organizar, acompanhar e reportar o status do projeto',
            'Contribuir para a maturidade ágil da equipe',
        ],
        'ferramentas' => ['Notion', 'Excel', 'Power BI', 'Java, Python e SQL'],
        'competencias' => ['Java, Python e SQL Server', 'Mercado financeiro e comercial', 'Elétrica, eletrônica, robótica e microcontroladores', 'Scrum', 'Comunicação corporativa e inglês', 'Adaptabilidade a situações e grupos'],
        'swot' => [
            'forcas' => [
                'Conhecimento técnico multidisciplinar (software, hardware e robótica).',
                'Inglês fluente, que facilita o uso de documentação avançada.',
                'Experiência prática nos mercados financeiro e comercial.',
                'Integra soluções de software com microcontroladores e eletrônica.',
            ],
            'fraquezas' => [
                'Dificuldade em ter autonomia para tomar a iniciativa de executar tarefas.',
                'Falta de confiança para expor as próprias habilidades.',
                'Tendência a buscar atividades feitas em grupo.',
            ],
            'oportunidades' => [
                'Ganhar autonomia nos projetos, elevando a qualidade do grupo.',
                'Ampliar as hard skills ao longo da startup.',
                'Networking e portfólio numa startup universitária com impacto real.',
            ],
            'ameacas' => $ameacasComuns,
        ],
        'soft_skills' => [
            'Boa comunicação' => [10, ['Manter a comunicação clara e assertiva.']],
            'Dinamismo' => [7, ['Ficar mais atento aos assuntos da própria área.', 'Manter-se atualizado com novas tecnologias para propor soluções rápidas.']],
            'Flexibilidade' => [9, ['Manter a capacidade de se adaptar a diferentes cenários e grupos.']],
            'Mão na massa' => [7, ['Participar mais das tarefas do grupo como um todo.', 'Ajudar a equipe no código ou na infraestrutura quando houver bloqueios nas sprints.']],
            'Relacionamento interpessoal' => [10, ['Buscar feedback constante dos colegas sobre a participação no grupo.']],
            'Orientação a resultados' => [9, ['Ajudar o Scrum Master a definir metas claras (OKRs) para as capacitações e consultorias.', 'Acompanhar a satisfação (NPS) após as entregas.']],
            'Perfil multidisciplinar' => [10, ['Compartilhar conhecimentos de arquitetura e governança de TI com o time.']],
            'Senso de dono / empreendedorismo' => [5, ['Tratar os desafios da CAPELA como um negócio real, buscando sustentabilidade e impacto.', 'Identificar gargalos nos processos educacionais da comunidade para propor consultorias.']],
            'Visão de negócio' => [6, ['Estudar precificação, custos e viabilidade de projetos de tecnologia para pequenas empresas.', 'Analisar o impacto social e financeiro das soluções antes de sugeri-las.']],
            'Aprendizado contínuo' => [10, ['Manter a rotina de estudos práticos em nuvem e governança de dados.', 'Aproveitar a extensão para aprender novas abordagens pedagógicas para o ensino de tecnologia.']],
        ],
    ],
    [
        'id' => 'gabriel-santos',
        'nome' => 'Gabriel Vinícius Santos Rosa',
        'curto' => 'Gabriel Santos',
        'iniciais' => 'GS',
        'papel' => 'Engenheiro de Dados',
        'foto' => 'img/gabriel.jpg',
        'perfil' => 'Estudante de Engenharia da Computação com foco em soluções orientadas a dados e integração de sistemas. Tem experiência na construção de aplicações web e na automação da coleta e do tratamento de dados por meio de APIs. Na CAPELA, garante que os dados sejam coletados, organizados e disponibilizados de forma eficiente e segura.',
        'habilidades' => ['Manipulação e tratamento de dados', 'MySQL / SQL', 'Backend (PHP, Laravel)', 'Dashboards com Chart.js', 'Automação de processos', 'Git', 'Estruturas de dados'],
        'responsabilidades' => [
            'Desenvolver integrações com APIs externas para coleta de dados',
            'Garantir a consistência e a organização das informações no banco de dados',
            'Automatizar a entrada e a atualização de dados',
            'Preparar os dados para visualização em dashboards',
            'Monitorar falhas na coleta e no processamento de dados',
            'Garantir, com o time, que os dados atendam às necessidades do sistema',
        ],
        'ferramentas' => ['PHP / Laravel', 'MySQL', 'APIs REST', 'JavaScript / Chart.js', 'Git / GitHub', 'Bootstrap', 'Azure (conceitos)'],
        'competencias' => ['Banco de dados (MySQL)', 'Visualização de dados (Chart.js)', 'Automação da coleta de dados', 'Trabalho em ambiente ágil', 'Qualidade e consistência dos dados', 'Backend (PHP/Laravel)'],
        'swot' => [
            'forcas' => [
                'Diagnostica e corrige inconsistências nos dados rapidamente.',
                'Facilidade em documentar fluxos de dados e integrações.',
                'Boa noção de performance no processamento de dados.',
                'Trabalha com dados em tempo real ou quase real.',
                'Organização na criação de estruturas de armazenamento escaláveis.',
                'Proatividade para identificar automações e melhorias.',
            ],
            'fraquezas' => [
                'Conhecimento ainda inicial em Big Data (Spark, Hadoop).',
                'Pouca experiência com orquestração de pipelines (Airflow).',
                'Otimização de consultas para grandes volumes pode melhorar.',
            ],
            'oportunidades' => [
                'Aprofundar conhecimentos em nuvem (Azure).',
                'Participar de projetos reais com dados e automação.',
                'Networking e portfólio numa startup universitária com impacto real.',
            ],
            'ameacas' => [
                'Alta competitividade na área de tecnologia.',
                'Necessidade constante de atualização técnica.',
                'Complexidade crescente dos sistemas e do volume de dados.',
            ],
        ],
        'soft_skills' => [
            'Boa comunicação' => [8, ['Traduzir dados e integrações técnicas em linguagem clara para o time e os parceiros.', 'Garantir o alinhamento entre as áreas técnicas e de negócio.']],
            'Dinamismo' => [8, ['Resolver rapidamente problemas em integrações e fluxos de dados.', 'Adaptar as soluções às mudanças do projeto.']],
            'Flexibilidade' => [8, ['Adaptar-se a diferentes tecnologias, APIs e necessidades do sistema.']],
            'Mão na massa' => [10, ['Implementar integrações, manipular dados e resolver problemas técnicos diretamente.', 'Atuar tanto no backend quanto em dados e automação.']],
            'Relacionamento interpessoal' => [8, ['Colaborar com desenvolvedores e parceiros para entender as necessidades de dados.', 'Buscar feedback constante para melhoria contínua.']],
            'Orientação a resultados' => [9, ['Garantir que os dados estejam corretos, atualizados e úteis.', 'Focar em soluções que tragam valor real ao projeto.']],
            'Perfil multidisciplinar' => [9, ['Atuar com backend, dados, APIs e visualização.', 'Integrar conhecimentos de diferentes áreas da tecnologia.']],
            'Senso de dono / empreendedorismo' => [8, ['Assumir a responsabilidade pelos dados e integrações do sistema.', 'Buscar melhorias contínuas de eficiência e qualidade.']],
            'Visão de negócio' => [8, ['Entender como os dados impactam o sistema e as decisões do usuário.', 'Evoluir na análise estratégica dos dados.']],
            'Aprendizado contínuo' => [10, ['Buscar novos conhecimentos em dados, APIs e nuvem.', 'Aplicar os aprendizados diretamente no projeto.']],
        ],
    ],
    [
        'id' => 'bryan-ferreira',
        'nome' => 'Bryan Ferreira Barboza',
        'curto' => 'Bryan Ferreira',
        'iniciais' => 'BF',
        'papel' => 'DevOps',
        'foto' => 'img/bryan.jpg',
        'perfil' => 'Estudante de Engenharia da Computação com experiência no desenvolvimento de sistemas do zero, incluindo APIs e modificações para jogos. Atua com infraestrutura, entrega de aplicações e computação em nuvem no ambiente corporativo. Na CAPELA, ajuda o time a definir critérios de pronto que incluam testes de performance e segurança.',
        'habilidades' => ['JavaScript', 'Java', 'Python', 'SQL Server / SQL', 'C/C++', 'WebGL', 'Elétrica, eletrônica e robótica', 'Git', 'Dados, Azure e Databricks (teórico)', 'Comunicação corporativa', 'Inglês fluente'],
        'responsabilidades' => [
            'Configurar as ferramentas que testam e levam o código automaticamente até o servidor de produção',
            'Automatizar o deploy para que o time entregue novas funcionalidades ao fim de cada sprint',
            'Ajudar o time a definir critérios de pronto com testes de performance e segurança',
        ],
        'ferramentas' => ['Azure', 'Databricks', 'Git', 'Ferramentas de gestão ágil', 'Microcontroladores'],
        'competencias' => ['JavaScript, Java, Python, SQL, Node.js, Laravel e WebGL', 'Dados, Microsoft Azure e Cisco Networking', 'Elétrica, eletrônica, robótica e microcontroladores', 'Scrum, Git e GitHub', 'Comunicação corporativa e inglês'],
        'swot' => [
            'forcas' => [
                'Conhecimento técnico multidisciplinar (software, hardware, robótica e nuvem).',
                'Integra soluções de software com microcontroladores e eletrônica.',
                'Experiência de mercado com infraestrutura de redes e nuvem.',
                'Inglês fluente, inclusive para documentação avançada e comunicação com estrangeiros.',
                'Domínio de metodologias ágeis.',
                'Estágios anteriores trouxeram visão de processos.',
            ],
            'fraquezas' => [
                'Adaptar a linguagem técnica para públicos leigos nas formações e consultorias.',
                'Dificuldade de aprendizado no desenvolvimento de interfaces (UX/UI).',
                'Dificuldade em manter sistemas prontos, pelo costume de desenvolver sistemas inteiros.',
            ],
            'oportunidades' => [
                'Aplicar práticas corporativas de gestão, nuvem e DevOps (Azure e Databricks) num projeto de extensão.',
                'Alta demanda por profissionais que entendem o ciclo de vida da aplicação (SDLC).',
                'Networking e portfólio numa startup universitária com impacto real.',
            ],
            'ameacas' => [
                'Conflito de tempo entre o trabalho, a universidade e a startup.',
                'Cortes ou reestruturações repentinas de infraestrutura ou orçamento nas instituições atendidas.',
                'Mudanças rápidas nas ferramentas, que tornam o conhecimento atual obsoleto.',
            ],
        ],
        'soft_skills' => [
            'Boa comunicação' => [7, ['Explicar arquiteturas complexas (como pipelines de dados e CI/CD) em linguagem de negócios, focada no valor das entregas.', 'Manter a escuta ativa no levantamento de requisitos, para resolver o problema certo.']],
            'Dinamismo' => [9, ['Usar frameworks ágeis para adaptar pipelines e fluxos de entrega a mudanças de escopo.', 'Manter-se atualizado em ferramentas de automação (como GitHub Actions) para deploys mais rápidos.']],
            'Flexibilidade' => [8, ['Adaptar-se aos diferentes níveis de maturidade tecnológica durante a implantação de sistemas e integrações.']],
            'Mão na massa' => [10, ['Ajudar a equipe a resolver gargalos em produção ou homologação.', 'Continuar desenvolvendo provas de conceito de arquiteturas de dados e automações em nuvem.']],
            'Relacionamento interpessoal' => [9, ['Promover a colaboração entre desenvolvimento, dados e operações (cultura DevOps).', 'Buscar feedback sobre a qualidade, a clareza e a segurança das entregas e documentações.']],
            'Orientação a resultados' => [9, ['Definir métricas técnicas de sucesso, como tempo de deploy, disponibilidade e qualidade dos dados.', 'Monitorar a estabilidade das aplicações em produção.']],
            'Perfil multidisciplinar' => [10, ['Continuar unindo engenharia elétrica, ciclo de vida do software e arquitetura em nuvem.', 'Compartilhar conhecimentos de arquitetura e governança de TI, evitando silos de informação.']],
            'Senso de dono / empreendedorismo' => [8, ['Tratar os desafios da CAPELA como um negócio real, buscando sustentabilidade e impacto.', 'Buscar escalabilidade e menor custo de manutenção a longo prazo nos projetos.']],
            'Visão de negócio' => [7, ['Estudar os custos de serviços em nuvem e otimizar os gastos das aplicações.', 'Analisar como a velocidade e a qualidade das entregas afetam a satisfação de quem usa e os resultados da startup.']],
            'Aprendizado contínuo' => [10, ['Manter a rotina de estudos práticos em nuvem e governança de dados.', 'Aproveitar a extensão para aprender novas abordagens pedagógicas e ferramentas emergentes de dados.']],
        ],
    ],
    [
        'id' => 'jonathan-zorzim',
        'nome' => 'Jonathan Zorzim Rodrigues',
        'curto' => 'Jonathan Zorzim',
        'iniciais' => 'JZ',
        'papel' => 'Designer',
        'foto' => 'img/jonathan.jpg',
        'perfil' => 'Estudante de Engenharia da Computação, com interesse em hardware e desenvolvimento de software, dedicado ao aprendizado contínuo e à aplicação prática do conhecimento. Na CAPELA, cuida para que o site e os materiais comuniquem com clareza a missão e os conteúdos da startup.',
        'habilidades' => ['Java', 'SQL Server / SQL', 'C/C++', 'WebGL', 'Elétrica, eletrônica e robótica'],
        'responsabilidades' => [
            'Garantir que a aplicação transmita de forma clara, objetiva e intuitiva a missão, os valores e os conteúdos educativos da CAPELA',
            'Tornar a comunicação eficiente e envolvente para diferentes públicos',
        ],
        'ferramentas' => ['Git', 'Ferramentas de gestão ágil', 'Microcontroladores'],
        'competencias' => ['Java, C/C++, SQL Server, Laravel e WebGL', 'Elétrica, eletrônica, robótica e microcontroladores'],
        'swot' => [
            'forcas' => [
                'Conhecimento técnico multidisciplinar (software, hardware, robótica e nuvem).',
                'Visão ampla e direta sobre os objetivos propostos.',
                'Integra soluções de software com microcontroladores e eletrônica.',
            ],
            'fraquezas' => [
                'Adaptar a linguagem técnica para públicos leigos nas formações e consultorias.',
                'Manter-se atualizado com novas tecnologias.',
                'Curva de aprendizado em design de interfaces (UX/UI) e identidade visual dos materiais.',
            ],
            'oportunidades' => [
                'Aplicar práticas corporativas de gestão e nuvem (Azure) num projeto acadêmico de extensão.',
                'Aprimorar a didática pelo pilar de ensino e consultoria da CAPELA.',
                'Networking e portfólio numa startup universitária com impacto real.',
            ],
            'ameacas' => $ameacasComuns,
        ],
        'soft_skills' => [
            'Boa comunicação' => [8, ['Praticar a tradução de jargões técnicos de engenharia e nuvem para uma linguagem leiga.']],
            'Dinamismo' => [6, ['Manter-se atualizado com novas tecnologias para propor soluções rápidas.']],
            'Flexibilidade' => [9, ['Exercitar a paciência e a empatia com os diferentes ritmos de aprendizado da equipe e dos parceiros.']],
            'Mão na massa' => [8, ['Continuar desenvolvendo provas de conceito que integram software e microcontroladores.', 'Ajudar a equipe no código ou na infraestrutura quando houver bloqueios nas sprints.']],
            'Relacionamento interpessoal' => [7, ['Buscar feedback constante dos colegas sobre a participação no grupo.']],
            'Orientação a resultados' => [8, ['Ajudar o Scrum Master a definir metas claras (OKRs) para as capacitações e consultorias.', 'Acompanhar a satisfação (NPS) após as entregas.']],
            'Perfil multidisciplinar' => [9, ['Continuar unindo desenvolvimento web com eletrônica e robótica.', 'Compartilhar conhecimentos de arquitetura e governança de TI com o time.']],
            'Senso de dono / empreendedorismo' => [7, ['Tratar os desafios da CAPELA como um negócio real, buscando sustentabilidade e impacto.', 'Identificar gargalos nos processos educacionais da comunidade para propor consultorias.']],
            'Visão de negócio' => [8, ['Estudar precificação, custos e viabilidade de projetos de tecnologia para pequenas empresas.', 'Analisar o impacto social e financeiro das soluções antes de sugeri-las.']],
            'Aprendizado contínuo' => [10, ['Aproveitar a extensão para aprender novas abordagens pedagógicas para o ensino de tecnologia.']],
        ],
    ],
];
