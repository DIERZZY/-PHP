<?php

class Cart {
    public $items;

    //конструктор принимает массив товаров [name => price]
    public function __construct($items = []) {
        $this->items = $items;
    }

    //добавляет товар, проверяет отрицательную цену
    public function addItem(string $name, float $price) {
        if ($price < 0) {
            throw new InvalidArgumentException("нельзя добавить товар с отрицательной ценой");
        }
        $this->items[$name] = $price;
        echo "добавлен товар: $name — $price руб.<br>";
    }

    //удаляет товар, если он есть
    public function removeItem(string $name) {
        if (isset($this->items[$name])) {
            unset($this->items[$name]);
            echo "удалён товар: $name<br>";
        } else {
            echo "товар $name не найден в корзине<br>";
        }
    }

    //возвращает сумму корзины
    public function getTotal(): float {
        $sum = 0;
        foreach ($this->items as $price) {
            $sum += $price;
        }
        return $sum;
    }

    //деструктор выводит итог
    public function __destruct() {
        $count = count($this->items);
        $sum = $this->getTotal();
        echo "Корзина закрыта. Товаров: $count, сумма: $sum руб.<br>";
    }
}

//демонстрация работы
try {
    $cart = new Cart(["хлеб" => 50.0, "молоко" => 80.0]);

    $cart->addItem("сыр", 200.0);
    $cart->addItem("яблоки", 120.0);

    $cart->removeItem("хлеб");

    echo "сумма корзины: " . $cart->getTotal() . " руб.<br>";

    //попытка добавить товар с отрицательной ценой
    $cart->addItem("тесто", -30.0);
} catch (InvalidArgumentException $e) {
    echo "ошибка: " . $e->getMessage() . "<br>";
}
?>