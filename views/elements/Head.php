<?php

class Head {
    private string $title;

    public function __construct(string $title = 'My Website')
    {
        $this->title = $title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title; // Присваиваем новое значение
    }

    public function render(): void
    {
        printf(
            '<meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>%s</title>
            <meta name="keywords" content="Кофе">
            <meta name="description" content="Вкусный кофе">
            <link rel="shortcut icon" href="/assets/java.svg" type="image/x-icon">
            <link rel="stylesheet" href="/assets/style.css">',
            htmlspecialchars($this->title, ENT_QUOTES, 'UTF-8')
        );
    }
}
