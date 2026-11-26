<?php

declare(strict_types=1);

require_once __DIR__ . '/../support.php';

interface MenuReader
{
    public function itemNames(): array;
}

interface MenuWriter
{
    public function addItem(string $name): void;
}

final class InMemoryMenu implements MenuReader, MenuWriter
{
    public function __construct(private array $items)
    {
    }

    public function itemNames(): array
    {
        return $this->items;
    }

    public function addItem(string $name): void
    {
        $this->items[] = $name;
    }
}

final class MenuDisplay
{
    public function render(MenuReader $menu): string
    {
        return implode(', ', $menu->itemNames());
    }
}

final class MenuEditor
{
    public function __construct(private MenuWriter $menu)
    {
    }

    public function add(string $name): void
    {
        $this->menu->addItem($name);
    }
}

$menu = new InMemoryMenu(['Tajine', 'Thé']);
$display = new MenuDisplay();

$beforeEdit = $display->render($menu);
(new MenuEditor($menu))->add('Dessert');
$afterEdit = $display->render($menu);

echo 'Menu avant : ' . $beforeEdit . PHP_EOL;
echo 'Menu après : ' . $afterEdit . PHP_EOL;
expectSame('Tajine, Thé', $beforeEdit, 'la lecture du menu');
expectSame('Tajine, Thé, Dessert', $afterEdit, 'la modification du menu');
