<!DOCTYPE html>
<html>
<head>
    <title>Responses</title>
</head>
<body>

<h2>Survey Responses</h2>

<?php if (empty($responses)): ?>
    <p>No responses yet.</p>
<?php else: ?>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Survey ID</th>
    <th>Answers (JSON)</th>
    <th>Submitted At</th>
</tr>

<?php foreach ($responses as $r): ?>

<tr>
    <td><?= $r['id'] ?></td>
    <td><?= $r['survey_id'] ?></td>
    <td><pre><?= $r['answers'] ?></pre></td>
    <td><?= $r['submitted_at'] ?></td>
</tr>

<?php endforeach; ?>

</table>

<?php endif; ?>

<br>
<a href="/admin/surveys">Back</a>

</body>
</html>