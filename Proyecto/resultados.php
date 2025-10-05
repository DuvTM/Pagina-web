<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de Datos</title>
    <script src="https://kit.fontawesome.com/a71707a89a.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="dive2">
        <h1>Resultados</h1>
        <center>
            <img src="img/Like.jpg" alt="Terminado" width="400">
        </center>
        <center>
        <?php
        $Name = $_POST['Name'];
        $Age = $_POST['Age'];
        $City = $_POST['City'];
        $Brithday = $_POST['Brithday'];
        $Hobby = $_POST['Hobby'];

        echo '<p><b>Nombre:</b> '.$Name.' </p>';
        echo '<p><b>Edad:</b> '.$Age.' </p>';
        echo '<p><b>Ciudad:</b> '.$City.' </p>';
        echo '<p><b>Cumpleños:</b> '.$Brithday.' </p>';
        echo '<p><b>Pasatiempo:</b> '.$Hobby.' </p>';
        ?>
        </center>
        <h2>Bien hecho</h2>
        <div id="popUpOverlay"></div>
             <div id="popUpBox">
                 <div id="box">
                 <i class="fas fa-question-circle fa-5x"></i>
                 <h1>¿Volver a ingresar datos?</h1>
                 <div id="closeModal"></div>
                 </div>
             </div>
        </div>
        <center>
        <button onclick="Alert.render('You look very pretty today.')" class="btn"> Volver a ingresar</button>
        <script src="js/app.js"></script>
        </center>
    </div>
</body>
</html>