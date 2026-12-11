<?php
// Variável para armazenar a mensagem de sucesso ou erro na tela
$mensagem_status = "";

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta e limpa os dados para evitar injeção de código malicioso
    $nome = htmlspecialchars(trim($_POST['nome']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $assunto = htmlspecialchars(trim($_POST['assunto']));
    $conteudo = htmlspecialchars(trim($_POST['conteudo']));

    // === CONFIGURAÇÃO DE E-MAIL ===
    $para = "raul.m@aluno.ifsp.edu.br";
    $assunto_email = "[Capela Contato] " . $assunto;

    $corpo_email = "Você recebeu uma nova mensagem pelo portal da Capela.\n\n";
    $corpo_email .= "Nome: {$nome}\n";
    $corpo_email .= "E-mail: {$email}\n";
    $corpo_email .= "Assunto: {$assunto}\n\n";
    $corpo_email .= "Conteúdo da Mensagem:\n{$conteudo}\n";

    $headers = "From: no-reply@extencom.gru.br\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // Tenta enviar o e-mail
    if (@mail($para, $assunto_email, $corpo_email, $headers)) {
        $mensagem_status = "<div class='alert success'>Mensagem enviada com sucesso! Responderemos em breve.</div>";
    } else {
        $mensagem_status = "<div class='alert error'>Houve um erro ao tentar enviar sua mensagem. Tente novamente.</div>";
    }
}
?>
<?php
$pagina = 'contato';
$titulo = 'Contato';
$descricao = 'Fale com a CAPELA: envie sua demanda de consultoria, capacitação ou formação em tecnologia para a equipe do IFSP Câmpus Guarulhos.';
require __DIR__ . '/includes/header.php';
?>

<div class="container section-tight">
    <div class="contact-wrap">
        <div class="glass-panel">
            <span class="eyebrow">Contato</span>
            <h1 class="page-title">Fale Conosco</h1>
            <p class="lead contact-intro">Precisa de uma consultoria ou quer saber mais sobre nossos treinamentos? Envie uma mensagem para a nossa equipe.</p>

            <?php echo $mensagem_status; ?>

            <form action="contato.php" method="POST">
                <div class="form-group">
                    <label for="nome">Nome Completo</label>
                    <input type="text" id="nome" name="nome" required placeholder="Ex: Maria Silva" autocomplete="name">
                </div>

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" required placeholder="Ex: maria@exemplo.com" autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="assunto">Assunto</label>
                    <input type="text" id="assunto" name="assunto" required placeholder="Motivo do contato">
                </div>

                <div class="form-group">
                    <label for="conteudo">Conteúdo da Mensagem</label>
                    <textarea id="conteudo" name="conteudo" required placeholder="Como podemos ajudar você?"></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-submit">Enviar Mensagem</button>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
