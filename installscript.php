<?php

    $conn = mysqli_connect($_POST["host"], $_POST["dbuser"], $_POST["dbpass"]);
    if(!$conn) {
        displayMsg("error", "Wrong passowrd for database");
        exit();
    } else {
        displayMsg("success", "Connected");
    }

    $sql = "CREATE DATABASE IF NOT EXISTS " . $_POST["dbtabel"] . " 
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;";

    $conn->query($sql);

    $conn->close();

    $conn = mysqli_connect($_POST["host"], $_POST["dbuser"], $_POST["dbpass"], $_POST["dbtabel"]);
    if(!$conn) {
        displayMsg("error", "Wrong passowrd for database");
        exit();
    } else {
        displayMsg("success", "Connected");
    }


    $sql = "CREATE TABLE IF NOT EXISTS Project (
        project_id INT AUTO_INCREMENT PRIMARY KEY,
        namn VARCHAR(100) NOT NULL,
        info VARCHAR(500),
        external_link VARCHAR(100),
        thumbnail VARCHAR(100)
    );";

    $conn->query($sql);
   
    $sql = "CREATE TABLE IF NOT EXISTS Images (
        image_id INT AUTO_INCREMENT PRIMARY KEY,
        project_id INT,
        url VARCHAR(100) NOT NULL,
        FOREIGN KEY (project_id) REFERENCES Project(project_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
    )";

     $conn->query($sql);

    $sql = "CREATE TABLE IF NOT EXISTS Categories (
    cat_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
)";

     $conn->query($sql);

    $sql = "CREATE TABLE IF NOT EXISTS Cat_Relations (
    cat_id INT,
    project_id INT
)";

     $conn->query($sql);

    $sql = "CREATE TABLE IF NOT EXISTS Info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Namn VARCHAR(100),
    Telefon VARCHAR(50),
    Email VARCHAR(50),
    Discord VARCHAR(50),
    About VARCHAR(500),
    Image VARCHAR(100),
    Welcome VARCHAR(500)
)";

     $conn->query($sql);

    $sql = "CREATE TABLE IF NOT EXISTS Users (
    username VARCHAR(100) PRIMARY KEY,
    password VARCHAR(200) NOT NULL,
    role VARCHAR(100)
)";
    
     $conn->query($sql);

    $env = [
        'DB_HOST' => $_POST["host"],
        'DB_PORT' => '3306',
        'DB_DATABASE' => $_POST["dbtabel"],
        'DB_USER' => $_POST["dbuser"],
        'DB_PASSWORD' => $_POST["dbpass"],
    ];
    $content = "";
    foreach ($env as $key => $value) {
        $content .= "{$key}={$value}\n";
    }
    $file = __DIR__ . '/.env';
    if (file_put_contents($file, $content)) {
        echo ".env file created successfully at {$file}";
    } else {
        echo "Error creating .env file.";
    }





    /**
     * Här vill jag att ni fortsätter, ni ska
     * 1. Skapa en databas.
     * 2. Skapa tabeller
     * 3. Lägga in eventuell dummy data som behövs direkt
     * 4. Skapa en användare i users-tabellen
     * 4. Skapa en .env som vi använder i fortsättningen.
     * https://www.w3schools.com/php/php_mysql_create_table.asp
     */
?>
