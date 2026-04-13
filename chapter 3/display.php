<?php
session_start();
require 'connection.php';

try {
    $sql = "SELECT * FROM myTABLE";
    $stmt = $pdo->query($sql);

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error : " . $e->getMessage();
}

echo "<table border='1'>
<tr><th>ID</th><th>Name</th><th>Email</th></tr>";
foreach ($users as $user) {
    echo "<tr><td>{$user['id']}</td><td>{$user['name']}</td><td>{$user['email']}</td></tr>";
}
echo "</table>";
?>
<br><br>
<fieldset><legend>Insert</legend>
<form action="insert.php" method="POST">
<label for="name">Name: </label>
<input type="text" name="name" id="name"><br><br>
<label for="email">Email: </label>
<input type="text" name="email" id="email"><br><br>  
<input type="submit" name="submit" value="Insert">
</form>
</fieldset>
<br>

<fieldset><legend>Update</legend>
<form action="update.php" method="POST">
<label for="id">ID</label>
<select name="id" id="id">
    <?php
    foreach($users as $user){
        echo "<option value='{$user['id']}'>{$user['id']}</option>";
    }
    ?>
</select><br><br>
<label for="toupdate">Update: </label>
<select name="toupdate" id="toupdate">
    <option value="name">Name</option>
    <option value="email">Email</option>
</select><br><br>
<label for="updateto">Update to: </label>
<input type="text" name="updateto" id="updateto">
<input type="submit" name="submit" value="Update">
</form>
</fieldset><br>
<fieldset><legend>Delete</legend>
<form action="delete.php" method="POST">
    <label for="todelete">Delete: </label>
    <select name="todelete" id="todelete">
        <?php
    foreach($users as $user){
        echo "<option value='{$user['id']}'>{$user['id']}</option>";
    }
    ?>
    </select>
    <input type="submit" name="submit" value="Delete">
</form>
</fieldset>

<?php
if(isset($_SESSION['result'])){
    echo $_SESSION['result'];
    unset($_SESSION['result']);
}
?>