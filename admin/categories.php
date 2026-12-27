<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$errors = [];
$editId = (int)($_GET['edit'] ?? 0);
$form = ['id' => 0, 'name' => '', 'description' => ''];
if ($editId > 0) {
    $c = db_one("SELECT id, name, description FROM categories WHERE id = ?", 'i', [$editId]);
    if ($c) $form = $c;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $count = db_val("SELECT COUNT(*) FROM events WHERE category_id = ?", 'i', [$id]);
        if ($count > 0) {
            flash_set('error', 'This category has ' . (int)$count . ' event(s). Move or delete those events first.');
        } else {
            db_run("DELETE FROM categories WHERE id = ?", 'i', [$id]);
            flash_set('success', 'Category deleted successfully.');
        }
        redirect('admin/categories.php');
    }
    $form = ['id' => (int)($_POST['id'] ?? 0), 'name' => trim($_POST['name'] ?? ''), 'description' => trim($_POST['description'] ?? '')];
    if (strlen($form['name']) < 2 || strlen($form['name']) > 60) $errors[] = 'Category name must be 2 to 60 characters.';
    if (strlen($form['description']) > 255) $errors[] = 'Description must be 255 characters or fewer.';
    if (!$errors && db_one("SELECT id FROM categories WHERE name = ? AND id <> ?", 'si', [$form['name'], $form['id']])) $errors[] = 'A category with this name already exists.';
    if (!$errors) {
        if ($form['id'] > 0) {
            db_run("UPDATE categories SET name = ?, description = ? WHERE id = ?", 'ssi', [$form['name'], $form['description'], $form['id']]);
            flash_set('success', 'Category updated successfully.');
        } else {
            db_run("INSERT INTO categories (name, description) VALUES (?, ?)", 'ss', [$form['name'], $form['description']]);
            flash_set('success', 'Category added successfully.');
        }
        redirect('admin/categories.php');
    }
}
$cats = db_all("SELECT c.*, (SELECT COUNT(*) FROM events e WHERE e.category_id = c.id) AS total FROM categories c ORDER BY c.name");
$layout = 'admin';
$pageTitle = 'Categories';
require __DIR__ . '/../includes/header.php';
?>
<div class="welcome"><div><h1>Event Categories</h1><p>Add, edit and remove event categories.</p></div></div>
<div class="two-col wide-left">
<section class="box"><h2>All Categories</h2>
<div class="table-wrap"><table class="table"><thead><tr><th>Name</th><th>Description</th><th>Events</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($cats as $c): ?>
<tr><td><strong><?= e($c['name']) ?></strong></td><td><?= e($c['description']) ?></td><td><?= (int)$c['total'] ?></td>
<td class="actions"><a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>admin/categories.php?edit=<?= (int)$c['id'] ?>">Edit</a>
<form method="post" data-confirm="Delete this category?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn btn-danger btn-sm" type="submit">Delete</button></form></td></tr>
<?php endforeach; ?>
</tbody></table></div>
</section>
<section class="box"><h2><?= $form['id'] > 0 ? 'Edit Category' : 'Add Category' ?></h2>
<?php show_errors($errors); ?>
<form method="post" data-form="category" novalidate>
<?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)$form['id'] ?>">
<?php input_field('Category Name', 'name', 'text', $form['name'], 'maxlength="60"'); ?>
<div class="form-group"><label for="description">Description</label><textarea name="description" id="description" rows="3" maxlength="255"><?= e($form['description']) ?></textarea></div>
<div class="btn-group"><button class="btn btn-primary" type="submit"><?= $form['id'] > 0 ? 'Update' : 'Add' ?> Category</button><?php if ($form['id'] > 0): ?><a class="btn btn-outline" href="<?= BASE_URL ?>admin/categories.php">Cancel</a><?php endif; ?></div>
</form>
</section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
