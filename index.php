<!DOCTYPE html>
<html>
<head>
    <title>Submit Form to n8n</title>
</head>
<body>
    <h2>Send Info to n8n</h2>
    <form action="send.php" method="post">
        ID: <input type="text" name="id"><br><br>
        Nom: <input type="text" name="nom"><br><br>
        Prénom: <input type="text" name="prenom"><br><br>
        Email: <input type="email" name="email"><br><br>
        phone:   <input type="number" name="phone" id=""><br><br>
        <input type="submit" value="Envoyer">
    </form>
</body>
</html>
