<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de numero aleatório</title>
    <style>
    body {
        font-family: Arial, Helvetica, sans-serif;
        background-image: linear-gradient(to right, blue, black);
    }

    main {
        display: flex;
        flex-direction: column;
        background-color: white;
        padding: 20px;
        max-width: 80%;
        margin: auto;
        box-shadow: 2px 2px 2px black;
        border-radius: 15px;
        font-size: 0.7em;
    }

    button {
        display: block;
        margin: auto;
        border: 2px solid transparent;
        width: 15em;
        height: 2.5em;
        padding-left: 0.8em;
        outline: none;
        overflow: hidden;
        background-color: #F3F3F3;
        border-radius: 10px;
        transition: all 0.5s;
        margin-top: 10px;
        background-color: #4A9DEC;
    }

    button:hover,
    button:focus {
        border: 2px solid #4A9DEC;
        background-color: #8d8d8dff;
        cursor: pointer;
    }
    </style>
</head>

<body>
    <main>
        <form action="./index.php" method="get">
            <h1>Trabalhando com números aleatórios</h1>
            <p>Gerando um números aleatório entre 0 e 100...</p>
            <?php
                $numero = random_int(1,100);
                echo "O valor geradoré <strong>$numero</strong>";
                ?>
            <div id="button">
                <button type="submit">Gerar</button>
            </div>
        </form>
    </main>
</body>

</html>