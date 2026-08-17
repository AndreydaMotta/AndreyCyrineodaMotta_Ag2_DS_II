<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmação do Cadastro</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        .cadastro {
            max-width: 600px;
        }

        h1 {
            margin-bottom: 25px;
        }

        p {
            margin: 10px 0;
        }

        .mensagem {
            margin-top: 25px;
            padding: 15px;
            border: 1px solid #ccc;
        }

        .botao {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            text-decoration: none;
            border: 1px solid #333;
        }
    </style>
</head>

<body>

<?php

$nome = $_POST["nome"];
$idade = $_POST["idade"];
$profissao = $_POST["profissao"];
$salario = $_POST["salario"];
$experiencia = $_POST["experiencia"];

?>

<div class="cadastro">

    <h1>Cadastro realizado com sucesso!</h1>

    <p><strong>Nome completo:</strong> <?php echo $nome; ?></p>
    <p><strong>Idade:</strong> <?php echo $idade; ?></p>
    <p><strong>Profissão:</strong> <?php echo $profissao; ?></p>
    <p><strong>Salário pretendido:</strong> <?php echo $salario; ?></p>
    <p><strong>Experiência anterior:</strong> <?php echo $experiencia; ?></p>

    <div class="mensagem">
        <strong>Mensagem:</strong>

        <p>
            Olá, <?php echo $nome; ?>!
            Sua profissão de <?php echo $profissao; ?> foi registrada.
            Sua experiência informada foi:
            <?php echo $experiencia; ?>
        </p>
    </div>

    <a class="botao" href="cadastro.html">Voltar para o cadastro</a>

</div>

</body>
</html>