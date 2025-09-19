<?php
include 'dados.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAVÍNIA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <br>
<div class="column">
        <h1>
        MEU SITE É SOBRE VOCÊ!
    </h1>
    <br><br>

    <div class="divfoto">
        <img src="<?= $dados['foto'] ?>" class="foto" alt="FOTO">
    <div class="info">
        <h2 class="nome"><?= $dados['nome'] ?></h2>
        <p class="descricao">
            <?= $dados['nome'] ,$dados['descricao'] ?> 
        </p>
        
    </div>
    </div>

    <br><br>

    <div class="dados">
        <h2>HOOBIES</h2>
        <p><?= $dados['hobbies']?></p>
    </div>

    <br><br>

    <div class="dados">
        <h2>SONHOS</h2>
        <p><?= $dados['sonhos']?></p>
    </div>

    <br><br>

    <div class="dados">
        <h2>TALENTOS</h2>
        <p><?= $dados['talentos']?></p>
    </div>

    <br><br>

    <div class="dados">
        <h2>INSPIRAÇÕES</h2>
        <p><?= $dados['inspiracoes']?></p>
    </div>

    <br><br>

    <div class="dados">
        <h2>MUDANÇAS NO MUNDO</h2>
        <p><?= $dados['mudancas']?></p>
    </div>

    <br><br>

    <div class="dados">
        <h2>CONQUISTAS E DESAFIOS</h2>
        <p><?= $dados['desafio']?></p>
    </div>

    <br><br>

</div>

    <h1 class="h22">GALERIA DE FOTOS</h1>

    <section class="carrossel">
        <img id="ImagemPrincipal" src= <?= $dados['foto1'] ?>>
            <div class="imagens">
            <img src=<?= $dados['foto1'] ?>>
            <img src=<?= $dados['foto2'] ?>>
            <img src=<?= $dados['foto3'] ?>>
            <img src=<?= $dados['foto4'] ?>>
            <img src=<?= $dados['foto5'] ?>>
            </div>
    </section>
    <script src="./carrossel.js"></script>
    
</body>
</html>