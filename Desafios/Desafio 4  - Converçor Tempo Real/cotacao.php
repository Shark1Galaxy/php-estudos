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
        $real = $_GET['numberos'] ?? 0;
        $inicio = date('m-d-Y', strtotime("-7 days"));
        $fim = date("m-d-Y");

        $url = 'https://olinda.bcb.gov.br/olinda/servico/PTAX/versao/v1/odata/CotacaoDolarPeriodo(dataInicial=@dataInicial,dataFinalCotacao=@dataFinalCotacao)?@dataInicial=\''.$inicio.'\'&@dataFinalCotacao=\''.$fim.'\'&$top=1&$orderby=dataHoraCotacao%20desc&$format=json&$select=cotacaoCompra,dataHoraCotacao';

        $dados = json_decode(file_get_contents($url), true);

        $cotação = $dados["value"][0]["cotacaoCompra"];

        $dolar = $real / $cotação;
        echo "Seus " .numfmt_format_currency($padrao, $real, "BRL"). " equivalem a <strong> " . numfmt_format_currency($padrao, $dolar, "USD");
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