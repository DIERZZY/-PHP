<?php

class User {
    public $login;
    public $password;
    public $email;

    //конструктор принимает три значения и инициализирует свойства
    public function __construct($login, $password, $email) {
        $this->login = $login;
        $this->password = $password;
        $this->email = $email;
    }

    //деструктор выводит сообщение об удалении
    public function __destruct() {
        echo "Пользователь {$this->login} удалён из системы<br>";
    }

    //метод выводит все данные пользователя
    public function showInfo() {
        echo "Логин: {$this->login}<br>";
        echo "Пароль: {$this->password}<br>";
        echo "Email: {$this->email}<br><br>";
    }
}

//создаём два объекта
$user1 = new User("ivan_petrov", "****", "ivan@example.com");
$user2 = new User("anna_sidorova", "12345", "anna@example.com");

//демонстрируем работу класса
$user1->showInfo();
$user2->showInfo();

//демонстрируем вызов деструктора через unset()
unset($user1);

//в конце скрипта деструктор user2 вызовется автоматически
?>