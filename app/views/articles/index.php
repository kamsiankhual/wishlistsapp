<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p><?php echo $datas['greeting']; ?></p>
    <ul>
        <?php foreach($datas['articles'] as $idx=>$article): ?>
            <!-- <li><?php echo "<pre>".print_r($article,true)."</pre>"; ?></li> -->
            <li><?php echo $article['content'] ?></li>
        <?php endforeach; ?>
    </ul>

    <h1><?php echo $datas['articleone']['title'];?></h1>
</body>
</html>