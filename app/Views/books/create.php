<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
</head>
<body>
    <h1>Add Book</h1>

    <a href="/books">Back to List 2</a>


    <?php if (isset($errors)): ?>
    <div style="color: red;">
        <?php foreach ($errors as $error): ?>
            <p><?= esc($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

    <form action="/books/store" method="post">
        <?= csrf_field() ?>

        <p>
            <label>Title</label><br>
            <input type="text" name="title" value="<?= old('title') ?>">
        </p>

        <p>
            <label>Author</label><br>
            <input type="text" name="author" value="<?= old('author') ?>">
        </p>

        <p>
            <label>Genre</label><br>
            <input type="text" name="genre" value="<?= old('genre') ?>">
        </p>

        <p>
            <label>Year</label><br>
            <input type="number" name="year" value="<?= old('year') ?>">
        </p>

        <button type="submit">Save</button>
    </form>
</body>
</html>