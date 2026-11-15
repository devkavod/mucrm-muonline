<?php
/*
 * Home (pages/Home.vue). Os dados vêm de plug()/module()/config(), não de props do Inertia:
 * módulo slider (modal + carrossel), post (notícias), hall_fame (rankings), castle_siege, top_class e market.
 * $top_class é entregue pelo home_handler.
 */
?>
<?= module('slider.modal') ?>

<?= view('_components.web.home.hero') ?>

<?= view('_components.web.home.news') ?>

<?= view('_components.web.home.rankings') ?>

<?= view('_components.web.home.events') ?>

<?= view('_components.web.home.castle') ?>

<?= view('_components.web.home.top-class', ['top' => $top_class ?? null]) ?>

<?= view('_components.web.home.market') ?>
