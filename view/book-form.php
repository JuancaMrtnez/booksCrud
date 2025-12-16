<!DOCTYPE HTML>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>
        <?php echo htmlentities($title); ?>
    </title>
</head>
<body>
<h3>Add New Book</h3>
<?php
if ($errors) {
    echo '<ul class="errors">';
    foreach ($errors as $field => $error) {
        echo '<li>' . htmlentities($error) . '</li>';
    }
    echo '</ul>';
}
?>

<form method="post" action="">
    <label>ISBN: </label><br>
    <input type="text" name="isbn" value="<?php echo htmlentities($isbn); ?>">
    <br>
    <label>Title: </label><br>
    <input type="text" name="title" value="<?php echo htmlentities($title_book); ?>">
    <br>
    <label>Author: </label><br>
    <input type="text" name="author" value="<?php echo htmlentities($author); ?>">
    <br>
    <label>Publisher: </label><br>
    <input type="text" name="publisher" value="<?php echo htmlentities($publisher); ?>">
    <br>
    <label>Pages: </label><br>
    <input type="number" name="pages" value="<?php echo htmlentities($pages); ?>">
    <br>

    <input type="hidden" name="form-submitted" value="1">
    <input type="submit" value="Submit">
    <button type="button" onclick="location.href='index.php'">Cancel</button>
</form>
</body>
</html>