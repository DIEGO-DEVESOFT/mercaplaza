<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merca Plaza</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="assets/styles.css">
    <link rel="icon" href="data:;base64,iVBORw0KGgo=">
</head>
<body>
    <header>
        <nav class="nav-extended">
            <div class="nav-wrapper container">
                <a class="brand-logo" style="font-weight: 700;">MERCA<span class="orange-text">PLAZA</span></a>
            </div>
            <div class="nav-content container">
                <ul class="tabs tabs-transparent">
                    <li class="tab">
                        <a target="_self" href="?c=Landing" class="<?php echo $_GET['c'] == 'Landing' ? 'active' : ''; ?>">
                            Portal
                        </a>
                    </li>
                    <li class="tab">
                        <a target="_self" href="?c=Login" class="<?php echo $_GET['c'] == 'Login' ? 'active' : ''; ?>">
                            Iniciar Sesión
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
</body>
</html>