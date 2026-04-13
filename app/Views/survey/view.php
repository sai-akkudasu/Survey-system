<!DOCTYPE html>
<html>
<head>
    <title><?= $survey['title'] ?></title>
</head>
<body>

<h2><?= $survey['title'] ?></h2>

<?php if (empty($questions)): ?>
    <p>No questions found</p>
<?php else: ?>

<form method="post" action="/survey/submit/<?= $survey['id'] ?>">

    <?php foreach ($questions as $q): ?>

        <p><b><?= $q['question_text'] ?></b></p>

        <?php if (!empty($q['options'])): ?>

            <?php foreach ($q['options'] as $opt): ?>

                <label>
                    <input type="radio" name="q_<?= $q['id'] ?>" value="<?= $opt['option_text'] ?>">
                    <?= $opt['option_text'] ?>
                </label><br>

            <?php endforeach; ?>

        <?php else: ?>
            <p style="color:red;">No options found</p>
        <?php endif; ?>

        <br>

    <?php endforeach; ?>

    <button type="submit">Submit</button>

</form>

<?php endif; ?>

</body>
</html>