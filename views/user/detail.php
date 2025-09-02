<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Belajar Mandiri</title>
</head>
<body>
    <h2>Target Belajar Mandiri</h2>
    <?php if ($user): ?>
        <table border="1" cellspacing="0" cellpadding="5">
            <tr><th>ID</th><td><?= $user['id'] ?></td></tr>
            <tr><th>Judul</th><td><?= $user['judul'] ?></td></tr>
            <tr><th>Deskripsi</th><td><?= $user['deskripsi'] ?></td></tr>
            <tr><th>Tanggal Belajar</th><td><?= $user['tanggal'] ?></td></tr>
        </table>
    <?php else: ?>
        <p>Data tidak ditemukan.</p>
    <?php endif; ?>
</body>
</html>
