<?php

class Employee {
    public $name;
    public $salary;

    public function __construct(string $name, float $salary) {
        $this->name = $name;
        $this->salary = $salary;
    }

    public function getInfo() {
        return "сотрудник: {$this->name}, зарплата: {$this->salary} руб.";
    }

    public function __destruct() {
        echo "сотрудник {$this->name} уволен<br>";
    }
}

class Manager extends Employee {
    public $department;

    //конструктор принимает дополнительно department и вызывает родительский
    public function __construct(string $name, float $salary, string $department) {
        parent::__construct($name, $salary);
        $this->department = $department;
    }

    //переопределяем getInfo — добавляем информацию об отделе
    public function getInfo() {
        return "менеджер: {$this->name}, зарплата: {$this->salary} руб., отдел: {$this->department}";
    }

    //деструктор менеджера
    public function __destruct() {
        echo "Менеджер {$this->name} освобождён от должности<br>";
    }
}

//создаём массив из объектов разных классов
$staff = [
    new Employee("иван петров", 50000),
    new Manager("анна сидорова", 80000, "продажи"),
    new Employee("пётр кузнецов", 45000),
    new Manager("мария новак", 90000, "маркетинг")
];

//выводим информацию в цикле — демонстрация полиморфизма
foreach ($staff as $person) {
    echo $person->getInfo() . "<br>";
}
?>