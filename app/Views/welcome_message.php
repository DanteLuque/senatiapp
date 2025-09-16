<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Senati app</title>
</head>

<body>
    <form method="POST" action="<?= base_url('/enviar_sms') ?>">
        <label for="numero">Numero: </label>
        <input type="text" id="numero" name="numero">
        <label for="mensaje">Mensaje: </label>
        <input type="text" id="mensaje" name="mensaje">
        <button type="subtmit">Enviar</button>
    </form>
</body>

</html>