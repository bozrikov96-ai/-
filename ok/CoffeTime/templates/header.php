<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль клиента | CoffeTime</title>
    <?php if (isset($pageData) && !empty($pageData)): ?>
        <?php if (isset($pageData['css']) && !empty($pageData['css'])): ?>
            <?php foreach ($pageData['css'] as $css): ?>
                <link rel="stylesheet" href="<?= htmlspecialchars($css) ?>">
            <?php endforeach; ?>
        <?php endif; ?>
    <?php endif; ?>
</head>

<body>