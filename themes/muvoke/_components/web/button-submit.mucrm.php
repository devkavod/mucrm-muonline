<?php
/* Params: title, class (extra), full (bool, padrão true). */
$title = $title ?? 'Enviar';
$class = $class ?? '';
$full  = $full ?? true;
?>
<button type="submit" class="btn-primary <?= $full ? 'w-full' : '' ?> py-3.5 <?= e($class) ?>"><?= e($title) ?></button>
