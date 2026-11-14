<?php

namespace MUCRM\engine\foundation;

use MUCRM\engine\inertia\{manager as inertia_manager, response as inertia_response};
use MUCRM\engine\template\view;

/**
 * Class FController
 *
 * Controlador base do framework MUCRM Game Framework.
 * Suporta encadeamento de títulos e renderização SSR automática.
 */
abstract class f_controller
{
    protected ?string $viewPath = null;

    /** @var array<string, mixed> */
    protected array $viewData = [];

    protected ?inertia_response $inertia_page = null;

    protected string $viewLayout = '_layouts.app';

    protected string $layout = '_layouts.app';

    protected function view(string $view, array $data = []): static
    {
        $this->viewPath   = $view;
        $this->viewData   = $data;
        $this->viewLayout = $this->resolve_handler_layout();

        return $this;
    }

    /** @param array<string, mixed> $props */
    protected function inertia(string $component, array $props = []): inertia_response
    {
        $this->viewPath = null;

        return $this->inertia_page = inertia_manager::instance()->render(
            $component,
            $props,
            $this->resolve_handler_layout()
        );
    }

    protected function resolve_handler_layout(): string
    {
        $reflection = new \ReflectionObject($this);

        if (!$reflection->hasProperty('layout')) {
            return $this->viewLayout;
        }

        $property = $reflection->getProperty('layout');

        if (!$property->isInitialized($this)) {
            return $this->viewLayout;
        }

        $layout = trim((string) $property->getValue($this));

        return $layout !== '' ? $layout : $this->viewLayout;
    }

    public function title(?string $title = null, ?string $description = null, ?string $image = null): static
    {
        unset($_SESSION['__page_title'], $_SESSION['__page_description'], $_SESSION['__page_image']);

        $_SESSION['__page_title']       = $title;
        $_SESSION['__page_description'] = $description;
        $_SESSION['__page_image']       = $image;

        return $this;
    }

    private bool $responseSent = false;

    public function send_response(): void
    {
        if ($this->responseSent || inertia_manager::already_sent()) {
            $this->responseSent = true;

            return;
        }

        if ($this->inertia_page !== null) {
            $this->responseSent = true;
            $this->inertia_page->send();

            return;
        }

        if ($this->viewPath === null || $this->viewPath === '') {
            return;
        }

        $this->responseSent = true;
        echo view::render($this->viewPath, $this->viewData, $this->viewLayout);
    }

    public function __destruct()
    {
        $this->send_response();
    }
}
