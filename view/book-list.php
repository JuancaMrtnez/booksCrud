<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Books List</title>
</head>
<body>
<h1>Books List</h1>
<div>
    <a href="index.php?action=create">Add New Book</a> | 
    <a href="index.php?action=pdf" target="_blank">Generate PDF</a>
</div>
<br/>
<table border="1" width="100%">
    <thead>
        <tr>
            <th>ISBN</th>
            <th>Title</th>
            <th>Author</th>
            <th>Publisher</th>
            <th>Pages</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($books as $row): ?>
            <tr>
                <td><?php echo htmlentities($row['isbn']); ?></td>
                <td><?php echo htmlentities($row['title']); ?></td>
                <td><?php echo htmlentities($row['author']); ?></td>
                <td><?php echo htmlentities($row['publisher']); ?></td>
                <td><?php echo htmlentities($row['pages']); ?></td>
                <td>
                    <a href="index.php?action=edit&id=<?php echo $row['id']; ?>">Edit</a>
                    <a href="index.php?action=delete&id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>