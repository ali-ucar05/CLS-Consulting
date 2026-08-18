<?php
require_once('db_connection.php');

session_start();

if($_SESSION['access_level'] != 1) {
    header('Location: accueil.php');
    exit;
}


if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    if(isset($_POST['delete_contacts']) && !empty($_POST['contacts_to_delete'])) {
        $deleted = 0;
        foreach($_POST['contacts_to_delete'] as $contact_id) {
            try {
                $stmt = $dbh->prepare("DELETE FROM contact WHERE id = ?");
                $stmt->execute([$contact_id]);
                $deleted++;
                
                $log = date('Y-m-d H:i:s').' | Contact ID '.$contact_id.' supprimé'."\n";
                file_put_contents('logcontact.txt', $log, FILE_APPEND);
            } catch (PDOException $e) {
                $log_error = date('Y-m-d H:i:s').' | Erreur suppression Contact ID '.$contact_id.': '.$e->getMessage()."\n";
                file_put_contents('logcontact.txt', $log_error, FILE_APPEND);
            }
        }
        $_SESSION['confirmation'] = $deleted.' contact(s) supprimé(s) avec succès!';
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }
    
    elseif(isset($_POST['priority'])) {
        foreach($_POST['priority'] as $id => $category) {
            if(!empty($category)) {
                $stmt = $dbh->prepare("UPDATE contact SET priority_category = ? WHERE id = ?");
                $stmt->execute([$category, $id]);
            }
        }
        $_SESSION['confirmation'] = 'Les catégories ont été mises à jour!';
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }
}


$confirmation = isset($_SESSION['confirmation']) 
    ? '<p class="success-message">'.$_SESSION['confirmation'].'</p>' 
    : '';
unset($_SESSION['confirmation']);

$categories = [
    'Important Urgent',
    'Non Important Urgent', 
    'Important Non Urgent',
    'Non Important Non Urgent'
];

$contactsByCategory = [];
foreach ($categories as $category) {
    $stmt = $dbh->prepare("SELECT * FROM contact WHERE priority_category = ? ORDER BY nom, prenom");
    $stmt->execute([$category]);
    $contactsByCategory[$category] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$html = <<<EOT
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacts par catégorie</title>
    <link rel="stylesheet" href="CSS/categoriesGreen.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="header">
        <a href="accueiladminv2.php" class="logo">CLS</a>
        <a href="mescontact.php?contact" class="back-link">Retour aux contacts</a>
    </div>
    
    <h1>Contacts classés par catégorie</h1>
    {$confirmation}
    
    <form method="post" id="categoryForm">
EOT;

foreach ($contactsByCategory as $category => $contacts) {
    if(!empty($contacts)) {
        $html .= <<<EOT
        <div class="category-section">
            <div class="category-title">{$category}</div>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Service</th>
                        <th>Description</th>
                        <th>Nouvelle Catégorie</th>
                        <th>Commentaires</th>
                        <th>Supprimer</th>
                    </tr>
                </thead>
                <tbody>
EOT;

        foreach ($contacts as $contact) {
            $html .= <<<EOT
                    <tr>
                        <td>{$contact['nom']}</td>
                        <td>{$contact['prenom']}</td>
                        <td>{$contact['email']}</td>
                        <td>{$contact['telephone']}</td>
                        <td>{$contact['service']}</td>
                        <td>{$contact['description']}</td>
                        <td>
                            <select name="priority[{$contact['id']}]" class="category-select">
                                <option value="">-- Ne pas changer --</option>
                                <option value="Important Urgent">Important Urgent</option>
                                <option value="Non Important Urgent">Non Important Urgent</option>
                                <option value="Important Non Urgent">Important Non Urgent</option>
                                <option value="Non Important Non Urgent">Non Important Non Urgent</option>
                            </select>
                        </td>
                        <td>
                            <textarea class="comment-box" 
                                      data-contact-id="{$contact['id']}" 
                                      placeholder="Notes..."></textarea>
                        </td>
                        <td class="delete-cell">
                            <input type="checkbox" name="contacts_to_delete[]" value="{$contact['id']}">
                    </tr>
EOT;
        }

        $html .= <<<EOT
                </tbody>
            </table>
        </div>
EOT;
    }
}

$html .= <<<EOT
        <div class="form-footer">
            
            <button type="submit" name="save_categories" class="save-btn">Enregistrer les modifications</button>
            <button type="submit" name="delete_contacts" class="delete-btn">Supprimer les sélections</button>
            
        </div>
    </form>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Fonction pour sauvegarder/récupérer les commentaires
        const handleComments = () => {
            document.querySelectorAll('.comment-box').forEach(textarea => {
                const contactId = textarea.dataset.contactId;
                
                // Récupérer le commentaire sauvegardé
                const savedComment = localStorage.getItem('comment_'+contactId);
                if(savedComment) {
                    textarea.value = savedComment;
                }
                
                // Sauvegarder lors de la modification
                textarea.addEventListener('input', function() {
                    localStorage.setItem('comment_'+this.dataset.contactId, this.value);
                });
            });
        };
        
        // Gestion initiale
        handleComments();
        
        // Réappliquer après soumission du formulaire
        document.getElementById('categoryForm').addEventListener('submit', function() {
            setTimeout(() => {
                handleComments(); // Recharge les commentaires après soumission
            }, 100);
        });
    });
    </script>
</body>
</html>
EOT;

echo $html;