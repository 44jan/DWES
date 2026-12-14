<?php
$titulo = "Ada Lovelace";

$quien = array(
    "Augusta Ada King, condesa de Lovelace, nacio en Londres el 10 de diciembre de 1815 y murio el 27 de noviembre de 1852, con solo 36 anos.",
    "Era hija del poeta Lord Byron y de Annabella Milbanke. Sus padres se separaron cuando era un bebe y nunca conocio a su padre.",
    "Su madre le dio una educacion centrada en las matematicas y la ciencia. En 1835 se caso con William King, que en 1838 fue nombrado conde de Lovelace.",
    "Es conocida por su trabajo sobre la Maquina Analitica de Charles Babbage y se la considera la primera programadora de la historia."
);

$companeros = array(
    array("Charles Babbage", "Matematico e inventor, considerado el padre del ordenador. Ada lo conocio en 1833 y fueron amigos toda la vida."),
    array("Mary Somerville", "Cientifica y tutora de Ada. Fue quien la presento a Babbage."),
    array("Luigi Menabrea", "Ingeniero militar italiano cuyo articulo sobre la maquina de Babbage tradujo Ada."),
    array("Charles Wheatstone", "Amigo de Babbage que sugirio que Ada tradujera el articulo de Menabrea.")
);

$trabajo = array(
    "Ada trabajo con Babbage en su Maquina Analitica, una maquina mecanica de proposito general que nunca llego a construirse.",
    "Entre 1842 y 1843 tradujo del frances al ingles el articulo de Menabrea sobre la maquina y le anadio siete notas (de la A a la G), mas largas que el propio articulo.",
    "En la Nota G describio paso a paso como la maquina podria calcular los numeros de Bernoulli."
);

$invento = array(
    "Ada no construyo una maquina, pero escribio lo que se considera el primer algoritmo pensado para ser ejecutado por un ordenador: el programa de la Nota G.",
    "Ademas vio que la maquina podia trabajar con simbolos y no solo con numeros, por ejemplo para componer musica. Esa idea es la base de los ordenadores actuales.",
    "Hoy es importante porque sin programas los ordenadores no sirven de nada. Un lenguaje de programacion se llama Ada en su honor y cada segundo martes de octubre se celebra el Dia de Ada Lovelace."
);

$nota = "Hay historiadores que matizan que Babbage ya habia escrito programas antes y que tambien tuvo parte en las notas, pero la Nota G se atribuye a Ada.";

$fuentes = array(
    array("Encyclopaedia Britannica - Ada Lovelace", "https://www.britannica.com/print/article/349551"),
    array("Wikipedia - Note G", "https://www.Wikipedia.com/wiki/Note_G"),
    array("Wikipedia - Ada Lovelace", "https://wikipedia.com/wiki/Ada_lovelace"),
    array("National Portrait Gallery - Ada Lovelace", "https://www.npg.org.uk/collections/search/portrait/mw304536")
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $titulo; ?></title>
<style>
body { font-family: Georgia, serif; max-width: 800px; margin: 0 auto; padding: 16px; line-height: 1.5; }
img { max-width: 100%; height: auto; }
</style>
</head>
<body>
<h1><?php echo $titulo; ?></h1>

<h2>1. Quien era</h2>
<img src="img/ada.svg" alt="Ilustracion de Ada Lovelace">
<?php foreach ($quien as $p) { echo "<p>" . $p . "</p>"; } ?>

<h2>2. Con quien trabajaba</h2>
<ul>
<?php foreach ($companeros as $c) { echo "<li><strong>" . $c[0] . ":</strong> " . $c[1] . "</li>"; } ?>
</ul>

<h2>3. En que trabajaban</h2>
<img src="img/maquina.svg" alt="Esquema de la Maquina Analitica">
<?php foreach ($trabajo as $p) { echo "<p>" . $p . "</p>"; } ?>

<h2>4. Que invento y por que es importante para nosotros</h2>
<img src="img/notag.svg" alt="Tabla ilustrativa de la Nota G">
<?php foreach ($invento as $p) { echo "<p>" . $p . "</p>"; } ?>
<p><?php echo $nota; ?></p>

<h2>Fuentes</h2>
<ul>
<?php foreach ($fuentes as $f) { echo "<li><a href=\"" . $f[1] . "\">" . $f[0] . "</a></li>"; } ?>
</ul>
</body>
</html>
