<!DOCTYPE html>
<html>
<head>
    <title>Surveys</title>
</head>
<body>

<h2>All Surveys</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Slug</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php foreach ($surveys as $s): ?>

<tr>
    <td><?= $s['id'] ?></td>
    <td><?= $s['title'] ?></td>
    <td><?= $s['slug'] ?></td>
    <td>
        <?= $s['is_active'] ? 'Active' : 'Inactive' ?>
    </td>
    <td>
        <a href="/survey/<?= $s['slug'] ?>">View</a> |
        <a href="/admin/toggle/<?= $s['id'] ?>">Toggle</a> |
        <a href="/admin/responses/<?= $s['id'] ?>">Responses</a> |
        <a href="/admin/download/<?= $s['id'] ?>">Download</a>
    </td>
</tr>

<?php endforeach; ?>

</table>

<br>
<a href="/admin">Back</a>

</body>
</html>