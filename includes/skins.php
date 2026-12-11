<?php
class TemplateEngine {
    public string $viewPath;
    private string $baseDir;

    public function __construct(string $view, string $prefix = '') {
        global $DATA;
        $this->viewPath = $view;
        $this->baseDir = ($prefix ?: ($DATA['root_path'] ?? '.')) . '/' . ($DATA['theme_path'] ?? 'themes') . '/' . ($DATA['theme_name'] ?? 'Meow') . '/html/';
    }

    public function mk(string $view): string {
        $this->viewPath = $view;
        return $this->make();
    }

    public function make(): string {
        $target = $this->baseDir . $this->viewPath . '.html';
        return is_file($target) ? $this->render(file_get_contents($target)) : '';
    }

    public function makeOut(): string|false {
        return (!empty($this->viewPath) && is_file($this->viewPath)) ? $this->render(file_get_contents($this->viewPath)) : false;
    }

    protected function render(string $raw): string {
        global $TMPL, $LNG;
        $raw = preg_replace_callback('/\{\$lng->(.+?)\}/i', fn($m) => $LNG[$m[1]] ?? '', $raw);
        return preg_replace_callback('/\{\$([a-zA-Z0-9_]+)\}/', fn($m) => $TMPL[$m[1]] ?? '', $raw);
    }
}

class skin extends TemplateEngine {}

class Skin2 extends TemplateEngine {
    public $appname;
    public function __construct(string $view) {
        parent::__construct($view, '..');
    }
}
