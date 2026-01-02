<?php
// Script d'installation de la base de données
$host = 'localhost';
$user = 'root';
$pass = '';

echo "<h1>Installation de la base de données</h1>";

try {
    // 1. Connexion au serveur MySQL sans choisir de base de données
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Connexion au serveur MySQL réussie.<br>";
    
    // 2. Création de la base de données
    $pdo->exec("CREATE DATABASE IF NOT EXISTS site_web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✅ Base de données 'site_web' créée ou vérifiée.<br>";
    
    // 3. Sélection de la base
    $pdo->exec("USE site_web");
    
    // 4. Création des tables
    
    // Utilisateurs
    $pdo->exec("CREATE TABLE IF NOT EXISTS utilisateurs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(50) NOT NULL,
        prenom VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        mot_de_passe VARCHAR(255) NOT NULL,
        role ENUM('admin', 'membre') DEFAULT 'membre',
        date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✅ Table 'utilisateurs' créée.<br>";
    
    // Catégories
    $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(50) NOT NULL,
        description TEXT
    )");
    echo "✅ Table 'categories' créée.<br>";

    // Articles
    $pdo->exec("CREATE TABLE IF NOT EXISTS articles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(255) NOT NULL,
        contenu TEXT NOT NULL,
        auteur_id INT NOT NULL,
        categorie_id INT,
        date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (auteur_id) REFERENCES utilisateurs(id),
        FOREIGN KEY (categorie_id) REFERENCES categories(id)
    )");
    echo "✅ Table 'articles' créée.<br>";
    
    // Commentaires
    $pdo->exec("CREATE TABLE IF NOT EXISTS commentaires (
        id INT AUTO_INCREMENT PRIMARY KEY,
        contenu TEXT NOT NULL,
        article_id INT NOT NULL,
        auteur_id INT NOT NULL,
        date_commentaire DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (article_id) REFERENCES articles(id),
        FOREIGN KEY (auteur_id) REFERENCES utilisateurs(id)
    )");
    echo "✅ Table 'commentaires' créée.<br>";
    
    echo "<br><strong>🎉 Installation terminée avec succès !</strong><br>";
    echo "<a href='index.php' style='background:#3498db; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Aller sur le site</a>";
    
} catch(PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage() . "<br>";
    echo "<br><strong>Solutions possibles :</strong><br>";
    echo "1. Vérifiez que XAMPP est lancé et que le module MySQL est vert.<br>";
    echo "2. Vérifiez que vous n'avez pas mis de mot de passe sur le compte 'root' de MySQL.";
}
?>
