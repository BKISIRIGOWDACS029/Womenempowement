<?php
// ---------------------------
// process-contact.php
// ---------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // CLEAN INPUT
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    // VALIDATION
    $errors = [];

    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid email is required.";
    }
    if (empty($message)) {
        $errors[] = "Message cannot be empty.";
    }

    // If validation fails, show error
    if (!empty($errors)) {
        echo "<h2>Error</h2><ul>";
        foreach ($errors as $e) {
            echo "<li>$e</li>";
        }
        echo "</ul><a href='index.html'>Go Back</a>";
        exit();
    }

    // SAVE TO DATABASE
    saveToDatabase($name, $email, $message);

    // SUCCESS PAGE
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Message Sent</title>
        <style>
            body { font-family: Arial; text-align: center; padding: 40px; }
            .success { color: green; font-size: 24px; }
            .btn {
                padding: 10px 20px;
                background: #8A2BE2;
                color: white;
                border-radius: 5px;
                text-decoration: none;
                margin-top: 20px;
                display: inline-block;
            }
        </style>
    </head>
    <body>
        <div class='success'>Thank you, $name! Your message has been successfully submitted.</div>
        <p>We will contact you at: <b>$email</b></p>
        <a href='index.html' class='btn'>Back to Website</a>
    </body>
    </html>
    ";
}



// ----------------------------------
// DATABASE FUNCTION
// ----------------------------------

function saveToDatabase($name, $email, $message) {

    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "contact_db";   // <-- Make sure DB name matches

    try {
        // CONNECT
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // INSERT
        $sql = "INSERT INTO contact_messages (name, email, message)
                VALUES (:name, :email, :message)";

        $stmt = $conn->prepare($sql);

        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":message", $message);

        $stmt->execute();

    } catch (PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
        echo "Something went wrong. Please try again later.";
        exit();
    }
}
?>