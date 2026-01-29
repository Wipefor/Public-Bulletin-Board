<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Public Bulletin Board</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
</head>
<body>

<div class="container">

    <h2>Public Bulletin Board</h2>

    <h4> Hello, user! Pick a category and post your Ad with all needful information </h4>

    <h3>Select category</h3>
    <form action="bord.php" method="GET" class="add-form">
        <div class="categories">
            <span class="categories-title">Category:</span>
            <button type="submit" name="category" value="Jobs">Jobs</button>
            <button type="submit" name="category" value="Services">Services</button>
            <button type="submit" name="category" value="Buy-Sell">Buy-Sell</button>
            <button type="submit" name="category" value="Real-Estate">Real-Estate</button>
            <button type="submit" name="category" value="Misc">Misc</button>
        </div>

    </form>
</div>
</body>
</html>