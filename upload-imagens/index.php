<!DOCTYPE html>
<head>
    <html lang = "pt-br">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/estilo.css">
    <title>Formulario de Cadastro</title>
</head>
<body>
    <section>
        <a href="produtos.php" class = "sombra">Ver todos os Produtos</a>

    <form action="" method = "post" enctype = "multipart/form-data">
            <h1>ENVIO DE IMAGENS</h1>
            
            <label for="nome">Nome do Produto</label>       
            <input type="text" name = "nome" class = "sombra">

            <label for="des">Descrição</label>
            <textarea name = "desc" class = "sombra"></textarea>

            <div class="file-input-wrapper sombra">
                <label for="foto" class="file-btn">Escolher arquivos</label>
                <input id="foto" type="file" name="foto[]" multiple>
            </div>

            <input type="submit" id = "botao">

        </form>
    </section>
</body>

<?php

if(isset($_POST['nome']) && !empty($_POST['nome'])){
    $nome      = addslashes($_POST['nome']);
    $descricao = addslashes( $_POST['desc']);
    $imagens      = array();

    if( isset($_FILES['fotos']) ){
        $tipo = ""

        for( $i = 0; $i < count($_FILES['files']['name']); $i++ ){
            $tipo = substr($_FILES['foto']['type'][$i], 6);
            echo $tipo; "<br>";
        }
    }
}
?>

</html>