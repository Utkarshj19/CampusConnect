<?php
if (!empty($_SESSION['flash'])) {
    echo '<div class="alert alert-' . e($_SESSION['flash']['type']) . '">' . e($_SESSION['flash']['msg']) . '</div>';
    unset($_SESSION['flash']);
}
