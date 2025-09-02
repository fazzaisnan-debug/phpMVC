<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP MVC | READ</title>
</head>
<body>

  <h2>Daftar Hadiah</h2>

  <table border="1" cellspacing="0" cellpadding="5">
    <tr>
      <th>ID</th>
      <th>Judul</th>
      <th>Deskripsi</th>
      <th>Tanggal</th>
    </tr>
    <?php foreach ($users as $user): ?>
      <tr>
        <td><?= $user['id'] ?></td>
        <td><?= $user['judul'] ?></td>
        <td><?= $user['deskripsi'] ?></td>
        <td><?= $user['tanggal'] ?></td>
      </tr>
    <?php endforeach; ?>
  </table>

</body>
</html>
