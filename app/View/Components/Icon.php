<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Icon extends Component
{
    private static array $cache = [];

    public function __construct(public string $name) {}

    public function paths(): string
    {
        return self::$cache[$this->name] ??= $this->load();
    }

    private function load(): string
    {
        $file = resource_path("icons/{$this->name}.svg");

        if (! is_file($file)) {
            return '';
        }

        preg_match('/<svg[^>]*>(.*)<\/svg>/s', file_get_contents($file), $match);

        return trim($match[1] ?? '');
    }

    public function render(): string
    {
        return <<<'BLADE'
            <svg {{ $attributes->class(['size-5 shrink-0'])->merge(['aria-hidden' => 'true']) }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $paths() !!}</svg>
            BLADE;
    }
}
