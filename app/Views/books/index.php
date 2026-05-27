<!DOCTYPE html>
<html>
<head>
    <title>Manage Library Books</title>
</head>
<body>
    <h1>List of Books</h1>

    <a href="/books/create">Add Book</a>



    <?php if (session()->getFlashdata('success')): ?>
        <p style="color: green;">
            <?= session()->getFlashdata('success') ?>
        </p>
    <?php endif; ?>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Genre</th>
                <th>Publication Year</th>
            </tr>
        </thead>

        <tbody>
            <?php if (! empty($books)): ?>
                <?php foreach ($books as $book): ?>
                    <tr>
            
                        <td><?= esc($book['title']) ?></td>
                        <td><?= esc($book['author']) ?></td>
                        <td><?= esc($book['genre']) ?></td>
                        <td><?= esc($book['year']) ?></td>
                        <td>
    <a href="/books/edit/<?= $book['id'] ?>">Edit</a>
</td>
                    </tr>
                
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No books found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>