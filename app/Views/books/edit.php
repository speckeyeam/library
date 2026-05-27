<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
</head>
<body>
    <h1>Edit Book</h1>

    <a href="/books">Back to List</a>

    <?php if (session()->getFlashdata('errors')): ?>
        <div style="color: red;">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <p><?= esc($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="/books/update/<?= $book['id'] ?>" method="post">
        <?= csrf_field() ?>

        <p>
            <label>Title</label><br>
            <input
                type="text"
                name="title"
                value="<?= old('title', $book['title']) ?>"
            >
        </p>

        <p>
            <label>Author</label><br>
            <input
                type="text"
                name="author"
                value="<?= old('author', $book['author']) ?>"
            >
        </p>

        <p>
            <label>Genre</label><br>
            <input
                type="text"
                name="genre"
                value="<?= old('genre', $book['genre']) ?>"
            >
        </p>

        <p>
            <label>Year</label><br>
            <input
                type="number"
                name="year"
                value="<?= old('year', $book['year']) ?>"
            >
        </p>

        <button type="submit">Update</button>


        

    </form>
<br>
    <form action="/books/delete/<?= $book['id'] ?>" method="post">
        <button type="submit">Delete</button>
        </form>
</body>
</html>