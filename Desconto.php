<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Desconto Feito</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body style="background-color:#111111;" class="w3-display-container fundo">
<!--Configuração para o plano de fundo-->
    <style>
    .fundo {
      background-image: url("https://i.ibb.co/YBSyR4rs/Madeira-e-Cia-Ltda.jpg");
      background-position: center;
      background-repeat: no-repeat;
      background-size: cover;
    }
  </style>
<!--Codigo Php Post/Get-->
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $valorCompra = $_POST["valor"];
    $formaPagamento = $_POST["pag"];

    // if e else certos
    if ($formaPagamento == "cartaoCredito") {
        $desconto = 0; // Sem desconto no Credito
        $mensagem = "Olá $nome, sua compra de R$ $valorCompra foi realizada com cartão de crédito. Não há desconto.";
    } elseif ($formaPagamento == "boleto") {
        $desconto = $valorCompra * 0.08; // 8% de desconto no boleto
        $mensagem = "Olá $nome, sua compra de R$ $valorCompra foi realizada com boleto. Seu desconto é de R$ $desconto.";
    } elseif ($formaPagamento == "deposito") {
        $desconto = $valorCompra * 0.10; // 10% de desconto no deposito
        $mensagem = "Olá $nome, sua compra de R$ $valorCompra foi realizada com depósito. Seu desconto é de R$ $desconto.";
    } else { //caso não tenha a forma de pagamento
        $mensagem = "Forma de pagamento inválida.";
    }

    $valorTotal = $valorCompra - $desconto;

   
}
?>
<!--Parte de configuração html para aparecer os dados de uma maneira organizada e bonita-->
<div class="w3-display-container" style="height:100vh;">
  <div class="w3-display-middle w3-card w3-white w3-padding w3-round-large" style="max-width:500px; width:100%;">

    <h2 class="w3-center">📋 Compra Efetuada</h2>
    <hr>

    <p><strong>Nome:</strong> <?= $nome ?></p>
    <p><strong>Valor da compra:</strong> <?= $valorCompra ?></p>
    <p><strong>Forma de pagamento:</strong> <?= $formaPagamento?></p>
    <p><strong>VALOR TOTAL A SER PAGO:</strong> <?php
     echo $valorTotal ?></p>

    

<!--Mensagem personalizada-->
    <hr>
    <p class="w3-center w3-text-green">
        <?php 
        echo $mensagem
        ?>
        
    </p>

    <a href="desconto.html" class="w3-button w3-black w3-round-large w3-block">Voltar</a>

  </div>
</div>
</body>
</html>

<!-- Bom, eu olhei essa atividade no fichario e logo veio na minha cabeça que era somente mudar os numeros para decimais de 
 maneira correta, mas me deparei com o problema de aparecer os dados na tela de maneira correta, e nessa parte foi um pouco 
 dificil, mas nada que um momennto para pensar não resolva, e então consegui resolver essa atividade, sem duvidas e com reaproveitamento
 do codigo da semana passada, então fiquei basicamente, so com a parte que eu gosto, back-end.

 Gostei bastante desse tipo de atividade de consertar algo e implementar no meu proprio site web
  -->