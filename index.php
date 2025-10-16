<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Converter MD para PDF</title>
    <link rel="stylesheet" href="assets/lib/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <section class="container">
        <h1 class="mt-4 text-center">Converter MD para PDF</h1>
        <hr>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="input-group">
                <div class="mb-3">
                    <label for="mdFile" class="form-label">Envie um arquivo em formato .md (markdown)</label>
                    <input class="form-control" type="file" accept=".md" name="file" id="mdFile">
                </div>
            </div>
            <?php 
                if(isset($convertFile)){
                    echo $error != '' ? $error : '';
                }
            ?>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Enviar</button>
            </div>
        </form>
    </section>
    <script src="assets/lib/bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
</body>

</html>

<?php

require_once 'ConvertFile.php';

$error = "";

if (isset($_FILES['file'])) {

    $convertFile = new ConvertFile($_FILES['file']);

    if ($convertFile->validate() == ""){
        error_reporting(error_reporting() ^ E_DEPRECATED);
        $convertFile->ConvertFile();
    }else{
        $error = $convertFile->validate();
    }
}else{
    $error = "Nenhum arquivo envidado.";
}


?>