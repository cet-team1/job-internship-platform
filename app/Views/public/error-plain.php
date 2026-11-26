<?php
/**
 * The error page for when the shared layout can't be used. Both languages,
 * and nothing that needs the configuration or the session.
 */
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape(Lang::get('common.error_500.title', [], 'en')) ?></title>
</head>
<body>
    <h1><?= escape(Lang::get('common.error_500.title', [], 'en')) ?></h1>
    <p><?= escape(Lang::get('common.error_500.message', [], 'en')) ?></p>
    <hr>
    <div lang="ar" dir="rtl">
        <h1><?= escape(Lang::get('common.error_500.title', [], 'ar')) ?></h1>
        <p><?= escape(Lang::get('common.error_500.message', [], 'ar')) ?></p>
    </div>
</body>
</html>
