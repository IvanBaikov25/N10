<?php

require_once 'src/Student.php';
require_once 'src/Group.php';

use Ivan\N10\Student;
use Ivan\N10\Group;

function printStudentInfo(Student $student): void {
    echo "Имя: " . $student->getFirstName() . ", Фамилия: " . $student->getLastName() . ", Средний балл: " . number_format($student->getAverage(), 2) . "\n";
}

function printGroupInfo(Group $group): void {
    echo "Название группы: " . $group->getGroupName() . ", Количество студентов: " . $group->getStudentsCount() . ", Общий средний балл: " . number_format($group->getGroupAverage(), 2) . "\n";
}

// Пример использования
$student1 = new Student("Райан", "Гослинг");
$student1->addGrade(5);
$student1->addGrade(4);
$student1->addGrade(3);

$student2 = new Student("Метью", "Макконахи");
$student2->addGrade(4);
$student2->addGrade(5);
$student2->addGrade(5);

$student3 = new Student("Джим", "Керри");
$student3->addGrade(3);
$student3->addGrade(4);
$student3->addGrade(4);

$group = new Group("Группа 101");
$group->addStudent($student1);
$group->addStudent($student2);
$group->addStudent($student3);

// Вывод информации о каждом студенте
printStudentInfo($student1);
printStudentInfo($student2);
printStudentInfo($student3);

// Вывод информации о группе
printGroupInfo($group);

// Вывод лучшего студента
$bestStudent = $group->getBestStudent();
if ($bestStudent !== null) {
        echo "Лучший студент: " . $bestStudent->getFirstName() . " " . $bestStudent->getLastName() . ", Средний балл: " . number_format($bestStudent->getAverage(), 2) . "\n";
}
?>
