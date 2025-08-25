<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem Vindo</title>
    <link rel="stylesheet" href="../styles/mediaquerries.css">
    <style>

    </style>
</head>

<body>
    <main>
        <div id="container">
            <h1>Acesso Concluído com Sucesso</h1>
            <p>Prezado(a)
            <?php 
            $primeiroNome = $_GET['primeironome'] ?? '';
            $sobrenome = $_GET['segundonome'] ?? '';
            echo "$primeiroNome $sobrenome"; 
            ?>, </p>
            <p>Seu acesso foi autenticado com sucesso. Seja bem-vindo(a) à nossa plataforma. Estamos felizes em tê-lo(a)
                conosco e esperamos que sua experiência seja a mais produtiva e agradável possível.</p>
            <p>Se precisar de ajuda, não hesite em nós contatar.</p>
        </div>
        <div id="buttom">
            <a href="../index.html" target="_self" rel=preview>
                <button>
                    Voltar
                </button>
            </a>
        </div>
    </main>
</body>

</html>