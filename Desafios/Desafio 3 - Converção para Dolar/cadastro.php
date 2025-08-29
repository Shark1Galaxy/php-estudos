<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de Moead 2.0</title>
    <style>
    body {
        font-family: Arial, Helvetica, sans-serif;
        background-image: linear-gradient(to right, blue, black);
    }

    main {
        flex-direction: column;
        background-color: white;
        padding: 20px;
        max-width: 80%;
        margin: auto;
        box-shadow: 2px 2px 2px black;
        border-radius: 15px;
        font-size: 0.7em;
        text-align: center;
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
        <h1>Conversor de Moead 1.0</h1>
        <?php 
        $numero = $_GET['numberos'] ?? 0;
        $final = $numero / 5.43;
        //JEITO SIMPLES
        //echo "Seus R\$ ".number_format($numero, 2, ",", "."). " equivalem a <strong> US\$" . number_format($final, 2, ".", ",");

        //Formatação de moedas com internacionalização
        //Biblieotca chamado intil (Internallization php)
        $padrao = numfmt_create("pt_BR",NumberFormatter::CURRENCY); 
        echo "Seus " .numfmt_format_currency($padrao, $numero, "BRL"). " equivalem a <strong> " . numfmt_format_currency($padrao, $final, "USD");
        ?>
        <a href="./index.html" style="text-decoration: none;">
            <div id="container-buttons">
                <button type="submit" value="Calcular" id="button">
                    Voltar
                </button>
        </a>
        </div>
</body>

</html>