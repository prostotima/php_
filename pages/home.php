<?php
$student = new Student("Іван Петренко", "ivan@student.com", "IPZ-22");
$teacher = new Teacher("Марія Василівна", "maria@teacher.com", "Програмування на PHP");
?>

<h1>Ласкаво просимо!</h1>
<p>Це демонстрація роботи PHP класів у структурі роутера.</p>

<hr>

<div class="user-card">
    <h3>Користувач 1</h3>
    <p><strong>Ім’я:</strong> <?php echo $student->getName(); ?></p>
    <p><strong>Email:</strong> <?php echo $student->getEmail(); ?></p>
    <p><strong>Роль:</strong> <?php echo $student->getRole(); ?></p>
    <p><strong>Група:</strong> <?php echo $student->getGroup(); ?></p>
</div>

<hr>

<div class="user-card">
    <h3>Користувач 2</h3>
    <p><strong>Ім’я:</strong> <?php echo $teacher->getName(); ?></p>
    <p><strong>Email:</strong> <?php echo $teacher->getEmail(); ?></p>
    <p><strong>Роль:</strong> <?php echo $teacher->getRole(); ?></p>
    <p><strong>Предмет:</strong> <?php echo $teacher->getSubject(); ?></p>
</div>