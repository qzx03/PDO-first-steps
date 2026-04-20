<?php
$errors = [];
$name = $email = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if (empty($name)) {
        $errors[] = "The name is required.";
    }
    if (empty($email)) {
        $errors[] = "The email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "The email is required.";
    }

    if (empty($errors)) {
        echo "<p style='color:green;'>Form sent successfully!</p>";
    }
}
?>
<form method="POST" action="">
    <label>Name :</label>
    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>"><br>

    <label>Email :</label>
    <input type="text" name="email" value="<?= htmlspecialchars($email) ?>"><br>

    <button type="submit">Envoyer</button>
</form>
