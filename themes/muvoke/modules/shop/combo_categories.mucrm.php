<?php
/* Versão combo de categories (o Vue usa a mesma tela com a prop `combo`). */
echo module('shop:categories', ['category' => $category, 'combo' => true]);
