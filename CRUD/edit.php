<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Post</title>
</head>
<body>
    <h1>Edit Post</h1>

    <?php if (isset($_GET['invalid'])): ?>
        <h3 style="color: red;">Please complete the form</h3>
    <?php endif; ?>

    <?php

    include_once 'db.php';
    $id = $_GET['id'] ?? null;

    if (!$id) {
        header('Location: .');
        exit;
    }

    $result = $mysqli->query("SELECT * FROM post WHERE id = $id");
    $post = $result->fetch_object();

    if (!$post) {
        echo "<h3>Post not found.</h3>";
        exit;
    }
    ?>

    <form action="edit_process.php" method="post">
        <input type="hidden" name="id" value="<?php echo $post->id; ?>">

        <label>
            Title:
            <input type="text" name="title" value="<?php echo htmlspecialchars($post->title); ?>" autofocus>
        </label>
        <br><br>

        <label>
            Content:
            <textarea name="content" cols="30" rows="10"><?php echo htmlspecialchars($post->content); ?></textarea>
        </label>
        <br><br>

        <input type="submit" value="Update">
    </form>
</body>
</html>
