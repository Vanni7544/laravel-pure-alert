<?php

namespace Vanni\LaravelPureAlert\Services;

use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;

class AlertService
{
    public const SESSION_KEY = 'alert';

    private const TYPES = ['success','warning','danger','info'];

    public function __construct(
        protected Redirector $redirector,
    ) {}

    public function flash(string $type, string $title, string $message): void
    {
        if (! in_array($type, self::TYPES, true)) {
            throw new \InvalidArgumentException("Invalid alert type [$type]");
        }

        session()->flash(self::SESSION_KEY, compact('type','title','message'));
    }

    public function success(string $title, string $message): void
    {
        $this->flash('success', $title, $message);
    }

    public function warning(string $title, string $message): void
    {
        $this->flash('warning', $title, $message);
    }

    public function danger(string $title, string $message): void
    {
        $this->flash('danger', $title, $message);
    }

    public function info(string $title, string $message): void
    {
        $this->flash('info', $title, $message);
    }

    public function redirectRoute(
        string $type,
        string $title,
        string $message,
        string $route,
        array $params = []
    ): RedirectResponse {
        $this->flash($type, $title, $message);

        return $this->redirector->route($route, $params);
    }

    public function redirectBack(
        string $type,
        string $title,
        string $message
    ): RedirectResponse {
        $this->flash($type, $title, $message);

        return $this->redirector->back();
    }
}
