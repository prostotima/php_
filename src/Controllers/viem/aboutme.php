<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title><?php echo $data['title']; ?></title>
    <link rel="stylesheet" href="/styles/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="/">На головну</a>
        </nav>
    </header>

    <main style="padding: 20px;">
        <h1>Привіт, я <?php echo $data['name']; ?></h1>
        <h3><?php echo $data['profession']; ?></h3>
        <p><?php echo $data['description']; ?></p>

        <h4>Мої інтереси:</h4>
        <ul>
            <?php foreach ($data['hobbies'] as $hobby): ?>
                <li><?php echo $hobby; ?></li>
            <?php endforeach; ?>
        </ul>
    </main>
</body>
</html>