<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizador de Imagem</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <form method="POST" action="" class="form-imagem">
            <input 
                type="url" 
                name="url_imagem" 
                placeholder="adicione a url da sua imagem"
                value="<?php echo isset($_POST['url_imagem']) ? htmlspecialchars($_POST['url_imagem']) : ''; ?>"
                required
            >
            <button type="submit">enviar</button>
        </form>

        <div class="box-imagem">
            <?php
            if (isset($_POST['url_imagem']) && !empty($_POST['url_imagem'])) {
                $url = filter_var($_POST['url_imagem'], FILTER_SANITIZE_URL);
                echo '<img src="' . htmlspecialchars($url) . '" alt="Imagem enviada" onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'flex\';">';
                echo '<div class="placeholder" style="display:none;">Erro ao carregar imagem</div>';
            } else {
                echo '<div class="placeholder">Sua imagem ficará aqui</div>';
            }
            ?>
        </div>
    </div>
</body>
</html>