<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KJNOX - Productos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand marca" href="index.html">KJNOX</a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.html">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="productos.html">Productos</a></li>
                    <li class="nav-item"><a class="nav-link" href="nosotros.html">Nosotros</a></li>
                    <li class="nav-item"><a class="nav-link" href="ventas.html">Ventas</a></li>
                    <li class="nav-item"><a class="nav-link" href="contacto.html">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container seccion">
        <h1>Catálogo de productos</h1>
        <p>Conoce las fragancias y presentaciones de nuestra lista.</p>

        <input type="text" id="buscarProducto" class="form-control buscador"
            placeholder="Buscar un producto...">

        <p id="contadorProductos"></p>

        <div class="row g-4" id="listaProductos">

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image1.webp" alt="Odyssey Homme">
                    <h3>Odyssey Homme</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Homme">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image2.webp" alt="Odyssey Homme White Edition">
                    <h3>Odyssey Homme White Edition</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Homme White Edition">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image3.webp" alt="Odyssey Femme">
                    <h3>Odyssey Femme</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Femme">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image4.webp" alt="Odyssey Femme White Edition">
                    <h3>Odyssey Femme White Edition</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Femme White Edition">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image5.webp" alt="Odyssey Mandarin Sky">
                    <h3>Odyssey Mandarin Sky</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Mandarin Sky">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image6.webp" alt="Odyssey Mandarin Sky Elixir">
                    <h3>Odyssey Mandarin Sky Elixir</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Mandarin Sky Elixir">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image7.webp" alt="Odyssey Mandarin Sky Vintage Edition">
                    <h3>Odyssey Mandarin Sky Vintage Edition</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Mandarin Sky Vintage Edition">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image8.webp" alt="Odyssey Mega Man">
                    <h3>Odyssey Mega Man</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Mega Man">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image9.webp" alt="Odyssey Aqua">
                    <h3>Odyssey Aqua</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Aqua">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image10.webp" alt="Odyssey Aqua Edition">
                    <h3>Odyssey Aqua Edition</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Aqua Edition">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image11.webp" alt="Odyssey Aoud">
                    <h3>Odyssey Aoud</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Aoud">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image12.webp" alt="Odyssey Tyrant">
                    <h3>Odyssey Tyrant</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Tyrant">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image13.webp" alt="Odyssey Tyrant Special Edition">
                    <h3>Odyssey Tyrant Special Edition</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Tyrant Special Edition">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image14.webp" alt="Odyssey Wild One">
                    <h3>Odyssey Wild One</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Wild One">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image15.webp" alt="Odyssey Wild One Gold Edition">
                    <h3>Odyssey Wild One Gold Edition</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Wild One Gold Edition">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image16.webp" alt="Odyssey Spectra">
                    <h3>Odyssey Spectra</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Spectra">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image17.webp" alt="Odyssey Spectra Blue Edition">
                    <h3>Odyssey Spectra Blue Edition</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Spectra Blue Edition">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image18.webp" alt="Odyssey Spectra Rainbow Edition">
                    <h3>Odyssey Spectra Rainbow Edition</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Spectra Rainbow Edition">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image19.webp" alt="Odyssey Limoni Fresh">
                    <h3>Odyssey Limoni Fresh</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Limoni Fresh">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image20.webp" alt="Odyssey Limoni Fresh Edition">
                    <h3>Odyssey Limoni Fresh Edition</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Limoni Fresh Edition">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image21.webp" alt="Odyssey Candee">
                    <h3>Odyssey Candee</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Candee">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image22.webp" alt="Odyssey Candee Special Edition">
                    <h3>Odyssey Candee Special Edition</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Candee Special Edition">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image23.webp" alt="Odyssey Dubai Chocolat">
                    <h3>Odyssey Dubai Chocolat</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Dubai Chocolat">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image24.webp" alt="Odyssey Artisto">
                    <h3>Odyssey Artisto</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Artisto">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image25.webp" alt="Odyssey BA HA MAS">
                    <h3>Odyssey BA HA MAS</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey BA HA MAS">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image26.webp" alt="Odyssey Eau de Montagne">
                    <h3>Odyssey Eau de Montagne</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Eau de Montagne">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image27.webp" alt="Odyssey Go Mango">
                    <h3>Odyssey Go Mango</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Go Mango">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image28.webp" alt="Odyssey Black Forest">
                    <h3>Odyssey Black Forest</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Black Forest">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image29.webp" alt="Odyssey Marshmallow">
                    <h3>Odyssey Marshmallow</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Marshmallow">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image30.webp" alt="Odyssey Revolution">
                    <h3>Odyssey Revolution</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Revolution">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image31.webp" alt="Odyssey Toffee Coffee">
                    <h3>Odyssey Toffee Coffee</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Toffee Coffee">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image32.webp" alt="Odyssey Soda Pop">
                    <h3>Odyssey Soda Pop</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Soda Pop">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image33.webp" alt="Odyssey Pink Pop">
                    <h3>Odyssey Pink Pop</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Pink Pop">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image34.webp" alt="Odyssey Li'chi Lush">
                    <h3>Odyssey Li'chi Lush</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Li'chi Lush">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image35.webp" alt="Odyssey French Kiss">
                    <h3>Odyssey French Kiss</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey French Kiss">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image36.webp" alt="Odyssey Nexus">
                    <h3>Odyssey Nexus</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Nexus">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image37.webp" alt="Odyssey Bloody Hot">
                    <h3>Odyssey Bloody Hot</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Bloody Hot">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image38.jpg" alt="Odyssey Jalapeach-O">
                    <h3>Odyssey Jalapeach-O</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Jalapeach-O">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image39.webp" alt="Odyssey Ring My Bell">
                    <h3>Odyssey Ring My Bell</h3>
                    <p>Fragancia Armaf Odyssey.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Ring My Bell">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image40.webp" alt="Odyssey Discovery Set">
                    <h3>Odyssey Discovery Set</h3>
                    <p>Set de fragancias.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Discovery Set">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image41.webp" alt="Odyssey Spectra 4 PCS Gift Set">
                    <h3>Odyssey Spectra 4 PCS Gift Set</h3>
                    <p>Set de regalo.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Spectra 4 PCS Gift Set">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image42.webp" alt="Odyssey Tyrant 4 PCS Gift Set">
                    <h3>Odyssey Tyrant 4 PCS Gift Set</h3>
                    <p>Set de regalo.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Tyrant 4 PCS Gift Set">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image43.webp" alt="Odyssey Candee 4 PCS Gift Set">
                    <h3>Odyssey Candee 4 PCS Gift Set</h3>
                    <p>Set de regalo.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Candee 4 PCS Gift Set">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image44.webp" alt="Odyssey Aqua Gift Set">
                    <h3>Odyssey Aqua Gift Set</h3>
                    <p>Set de regalo.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Aqua Gift Set">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image45.webp" alt="Odyssey Mega Gift Set">
                    <h3>Odyssey Mega Gift Set</h3>
                    <p>Set de regalo.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Mega Gift Set">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image46.webp" alt="Odyssey Homme White Edition Gift Set">
                    <h3>Odyssey Homme White Edition Gift Set</h3>
                    <p>Set de regalo.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Homme White Edition Gift Set">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image47.webp" alt="Odyssey Toffee Coffee Body Spray">
                    <h3>Odyssey Toffee Coffee Body Spray</h3>
                    <p>Body spray.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Toffee Coffee Body Spray">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image48.webp" alt="Odyssey Spectra Blu Body Spray">
                    <h3>Odyssey Spectra Blu Body Spray</h3>
                    <p>Body spray.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Spectra Blu Body Spray">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image49.webp" alt="Odyssey Revolution Body Spray">
                    <h3>Odyssey Revolution Body Spray</h3>
                    <p>Body spray.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Revolution Body Spray">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image50.webp" alt="Odyssey Marshmallow Body Spray">
                    <h3>Odyssey Marshmallow Body Spray</h3>
                    <p>Body spray.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Marshmallow Body Spray">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image51.webp" alt="Odyssey Go Mango Body Spray">
                    <h3>Odyssey Go Mango Body Spray</h3>
                    <p>Body spray.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Go Mango Body Spray">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image52.webp" alt="Odyssey Eau de Montagne Body Spray">
                    <h3>Odyssey Eau de Montagne Body Spray</h3>
                    <p>Body spray.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Eau de Montagne Body Spray">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image53.webp" alt="Odyssey Black Forest Body Spray">
                    <h3>Odyssey Black Forest Body Spray</h3>
                    <p>Body spray.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Black Forest Body Spray">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image54.webp" alt="Odyssey Dubai Chocolat Body Spray">
                    <h3>Odyssey Dubai Chocolat Body Spray</h3>
                    <p>Body spray.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Dubai Chocolat Body Spray">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image55.webp" alt="Odyssey Homme Body Mist">
                    <h3>Odyssey Homme Body Mist</h3>
                    <p>Body mist.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Homme Body Mist">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image56.webp" alt="Odyssey Homme White Edition Body Mist">
                    <h3>Odyssey Homme White Edition Body Mist</h3>
                    <p>Body mist.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Homme White Edition Body Mist">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image57.webp" alt="Odyssey Mandarin Sky Body Mist">
                    <h3>Odyssey Mandarin Sky Body Mist</h3>
                    <p>Body mist.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Mandarin Sky Body Mist">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image58.webp" alt="Odyssey Mandarin Sky Elixir Body Mist">
                    <h3>Odyssey Mandarin Sky Elixir Body Mist</h3>
                    <p>Body mist.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Mandarin Sky Elixir Body Mist">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image59.webp" alt="Odyssey Aqua Body Mist">
                    <h3>Odyssey Aqua Body Mist</h3>
                    <p>Body mist.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Aqua Body Mist">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image60.webp" alt="Odyssey Aoud Body Mist">
                    <h3>Odyssey Aoud Body Mist</h3>
                    <p>Body mist.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Aoud Body Mist">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image61.webp" alt="Odyssey Candee Body Mist">
                    <h3>Odyssey Candee Body Mist</h3>
                    <p>Body mist.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Candee Body Mist">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image62.webp" alt="Odyssey Limoni Body Mist">
                    <h3>Odyssey Limoni Body Mist</h3>
                    <p>Body mist.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Limoni Body Mist">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image63.webp" alt="Odyssey Mega Body Spray">
                    <h3>Odyssey Mega Body Spray</h3>
                    <p>Body spray.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Mega Body Spray">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image64.webp" alt="Odyssey Tyrant Body Mist">
                    <h3>Odyssey Tyrant Body Mist</h3>
                    <p>Body mist.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Tyrant Body Mist">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image65.webp" alt="Odyssey Wild One Body Mist">
                    <h3>Odyssey Wild One Body Mist</h3>
                    <p>Body mist.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Wild One Body Mist">Elegir producto</button>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="producto">
                    <img src="img/image65.webp" alt="Odyssey Kevin Jair Rodea">
                    <h3>Kevin Jair Rodea</h3>
                    <p>Body mist.</p>
                    <button class="boton seleccionar-producto" data-producto="Odyssey Kevin Jair Rodea">Elegir producto</button>
                </div>

        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="JavaScript/funtion.js"></script>
</body>
</html>