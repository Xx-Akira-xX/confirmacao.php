<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 3</title>
</head>
<body>

    <form name="form" method="POST" action="confimacao.php">

    <h1>Exercício 3</h1>

    <p>
        <h2>Digite seu nome</h2>
        <input type="text" name="nome">
    </p>
    <p>
        <h2>Você é aluno ou professor?</h2>
        <select name="ap">
            <option value="Aluno(a)">Aluno(a)</option>
            <option value="Professor(a)">Professor(a)</option>
        </select>
    </p>
    <p>
        <h2>Digite sua senha</h2>
        <input type="text" name="senha">
    </p>
    <p>
        <input type="submit" value="Enviar" name="Enviar">
    </p>

    </form>

    <?php

        if(isset($_REQUEST['Enviar'])){
            $ap = $_REQUEST['ap'];
            $nome = $_REQUEST['nome'];
            $senha = $_REQUEST['senha'];

            if(($senha == "student")&&($ap == "Aluno(a)")){
                echo "<p>Olá <b>$ap, seja bem-vindo como aluno.</b>";
            } else if(($senha == "teacher")&&($ap == "Professor(a)")){
                echo "<p>Olá <b>$ap, seja bem-vindo como aluno.</b>";
            } else{
                echo "<p><b>Senha incorreta!</b>";
            }
        }
    ?>
</body>
</html>