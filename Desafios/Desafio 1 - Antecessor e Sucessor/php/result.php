<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <style>
    body {
        background-image: linear-gradient(to right, blue, black);
        font-family: Arial, Helvetica, sans-serif;
    }

    main {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: white;
        max-width: 50%;
        text-align: center;
        padding: 50px;
        border-radius: 20px;
        font-size: 0.8em;
        line-height: 20px;
    }

    main button {
        border: 2px solid transparent;
        width: 15em;
        height: 2.5em;
        padding-left: 0.8em;
        outline: none;
        overflow: hidden;
        background-color: #F3F3F3;
        border-radius: 10px;
        transition: all 0.5s;
    }

    button:hover,
    button:focus {
        border: 2px solid #4A9DEC;
        background-color: #4A9DEC;
        color: white;
        cursor: pointer;
    }
    </style>
</head>

<body>
    <main>
        <?php
        $numero = $_GET['numberos'] ?? '';
            $numeroMais = $numero + 1;
            $numeroMenos = $numero - 1;
            echo "O número escolhido foi: <strong> $numero </strong><br>";
            echo "O Antecessor é: <strong> $numeroMenos<br></strong>";
            echo "O sucessor é: <strong> $numeroMais<br> </strong>";
        ?>
        <div id="buttons">
            <a href="../ex01.html">
                <button type="submit">
                    <-- Voltar</button>
            </a>
        </div>
    </main>
</body>

</html>