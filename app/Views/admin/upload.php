<!DOCTYPE html>
<html>
<head>
    <title>Upload Survey</title>
</head>
<body>

<h2>Upload Survey CSV</h2>

<form method="post" enctype="multipart/form-data" action="/admin/upload">

    <label>Survey Title</label><br>
    <input type="text" name="title" required><br><br>

    <label>CSV File</label><br>
    <input type="file" name="csv_file" required><br><br>

    <button type="submit">Upload</button>

</form>

<br>
<a href="/admin">Back</a>

</body>
</html>