<?php

namespace MUCRM\http;

use MUCRM\engine\foundation\f_controller;

/**
 * Base de todos os handlers (controllers) do site e dos painéis.
 *
 * Define o layout padrão (_layouts.app); cada handler troca $layout para o do seu painel
 * (panels.admin._layouts.app, panels.subadm._layouts.app…).
 */
abstract class handler extends f_controller
{
    protected string $layout = '_layouts.app';
}
