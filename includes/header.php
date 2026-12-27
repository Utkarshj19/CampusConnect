<?php
$layout = $layout ?? 'public';
$pageTitle = $pageTitle ?? 'CampusConnect';
$extra = ['auth' => 'auth.css', 'student' => 'student.css', 'admin' => 'admin.css'][$layout] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | CampusConnect</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
<?php if ($extra): ?><link rel="stylesheet" href="<?= BASE_URL ?>assets/css/<?= $extra ?>"><?php endif; ?>
</head>
<body class="layout-<?= e($layout) ?>">
<?php
if ($layout === 'public') {
    include __DIR__ . '/navbar.php';
    echo '<div class="container flash-wrap">';
    include __DIR__ . '/flash-message.php';
    echo '</div>';
} elseif ($layout === 'student' || $layout === 'admin') {
    echo '<div class="panel">';
    include __DIR__ . '/' . $layout . '-sidebar.php';
    echo '<main class="panel-main">';
    include __DIR__ . '/flash-message.php';
}
