<?php
/**
 * Fonte única dos dados da equipe CAPELA.
 * Usado em index.php (cards), personas.php (perfis) e swot.php (análise individual).
 * Uso: $equipe = require __DIR__ . '/includes/dados_equipe.php';
 *
 * Campos: id (âncora em personas.php), nome (completo), curto, iniciais (avatar
 * de fallback), papel, foto (caminho relativo; se o arquivo não existir, aparecem as iniciais).
 */
return [
    [
        'id' => 'raul-melo',
        'nome' => 'Raul Melo Farias',
        'curto' => 'Raul Melo',
        'iniciais' => 'RM',
        'papel' => 'Scrum Master',
        'foto' => 'img/raul.png',
        'perfil' => 'Estudante de Engenharia da Computação com experiência no desenvolvimento de sistemas do zero, arquitetura de plataformas ITIL e e-commerces. Atua com infraestrutura, entrega de aplicações e nuvem.',
        'habilidades' => ['Java', 'Python', 'SQL Server', 'Laravel', 'WebGL', 'Azure', 'Robótica'],
        'responsabilidades' => ['Gestão ágil (Scrum)', 'Estruturação de roteiros técnicos', 'Consultoria de infraestrutura'],
        'ferramentas' => ['Azure', 'Git', 'Microcontroladores'],
    ],
    [
        'id' => 'arthur-vieira',
        'nome' => 'Arthur Vieira Xavier Pascoal',
        'curto' => 'Arthur Vieira',
        'iniciais' => 'AV',
        'papel' => 'Scrum Master suplente',
        'foto' => 'img/arthur.jpg',
        'perfil' => 'Focado em eletrônica e sistemas embarcados. Atua no desenvolvimento de circuitos e integração entre hardware e software.',
        'habilidades' => ['C/C++', 'Arduino', 'ESP32', 'Eletrônica Digital'],
        'responsabilidades' => ['Projetar circuitos eletrônicos', 'Programação de microcontroladores', 'Testes de hardware'],
        'ferramentas' => ['Tinkercad', 'Proteus', 'Osciloscópio'],
    ],
    [
        'id' => 'gabriel-santos',
        'nome' => 'Gabriel Vinícius Santos Rosa',
        'curto' => 'Gabriel Santos',
        'iniciais' => 'GS',
        'papel' => 'Analista de Dados',
        'foto' => 'img/gabriel.jpg',
        'perfil' => 'Especialista em diagnosticar e corrigir inconsistências em dados, com foco em eficiência e documentação de fluxos.',
        'habilidades' => ['SQL', 'Data Analytics', 'Documentação de Fluxos', 'Otimização'],
        'responsabilidades' => ['Garantir integridade dos dados', 'Análise de performance', 'Suporte técnico analítico'],
        'ferramentas' => ['Bancos de Dados', 'Ferramentas de ETL', 'Documentação Técnica'],
    ],
    [
        'id' => 'bryan-ferreira',
        'nome' => 'Bryan Ferreira Barboza',
        'curto' => 'Bryan Ferreira',
        'iniciais' => 'BF',
        'papel' => 'DevOps/Nuvem',
        'foto' => 'img/bryan.jpg',
        'perfil' => 'Responsável pela arquitetura de rede e deploy de aplicações em ambiente de nuvem, garantindo alta disponibilidade.',
        'habilidades' => ['Redes de Computadores', 'Cloud Computing', 'Azure', 'Infraestrutura'],
        'responsabilidades' => ['Gerenciar ambiente de hospedagem', 'Segurança de rede', 'Automação de deploy'],
        'ferramentas' => ['Azure', 'Docker', 'Sistemas Linux'],
    ],
    [
        'id' => 'jonathan-zorzim',
        'nome' => 'Jonathan Zorzim Rodrigues',
        'curto' => 'Jonathan Zorzim',
        'iniciais' => 'JZ',
        'papel' => 'Desenvolvedor Fullstack',
        'foto' => 'img/jonathan.jpg',
        'perfil' => 'Desenvolvedor versátil focado em criar aplicações funcionais e integradas, unindo frontend e backend.',
        'habilidades' => ['Desenvolvimento Web', 'PHP', 'JavaScript', 'MySQL'],
        'responsabilidades' => ['Desenvolver interfaces de usuário', 'Lógica de negócio', 'Integração de sistemas'],
        'ferramentas' => ['Git/GitHub', 'VS Code', 'Banco de Dados'],
    ],
];
