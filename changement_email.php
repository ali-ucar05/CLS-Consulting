<?php
require_once('db_connection.php');
session_start();

if(!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit();
}

$message = '';

if(!empty($_POST['new_email']) && !empty($_POST['password'])) {
    
    $stmt = $dbh->prepare("SELECT password FROM users WHERE login = ?");
    $stmt->execute([$_SESSION['login']]);
    $user = $stmt->fetch();
    
    
    if($user) {
        
        if($_POST['password'] === $user['password']) {
            $update = $dbh->prepare("UPDATE users SET email = ? WHERE login = ?");
            if($update->execute([$_POST['new_email'], $_SESSION['login']])) {
                $message = '<p class="success">Email changé avec succès!</p>';
            }
        }
        
        
        else {
            $message = '<p class="error">Mot de passe incorrect</p>';
        }
    } else {
        $message = '<p class="error">Utilisateur non trouvé</p>';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Changer email</title>
    <link rel="stylesheet" href="CSS/changement_email.css">
</head>
<body>
    <div class="container">
        <h2>Changer mon email</h2>
        <?php echo $message; ?>
        <form method="post">
            <input type="text" name="new_email" placeholder="Nouvel email" required>
            <input type="password" name="password" placeholder="Mot de passe actuel" required>
            <button type="submit">Changer</button>
        </form>
        <a href="moncompte.php" class="back-link">Retour</a>
    </div>
</body>
</html>