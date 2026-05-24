<?php
  # Задание 1: Переменные
  $pageTitle = "Мой сайт";
  $mainHeading = "Привет, мир!";
  $currentYear = date("Y");

  # Задание 2: Функция склонения времени
  function getTimeWithWords() {
      $hours = (int)date('G');     
      $minutes = (int)date('i');     

      # Склонение "час"
      if ($hours % 10 == 1 && $hours % 100 != 11) {
          $hoursWord = "час";
      } elseif (in_array($hours % 10, [2, 3, 4]) && !in_array($hours % 100, [12, 13, 14])) {
          $hoursWord = "часа";
      } else {
          $hoursWord = "часов";
      }

      # Склонение "минута"
      if ($minutes % 10 == 1 && $minutes % 100 != 11) {
          $minutesWord = "минута";
      } elseif (in_array($minutes % 10, [2, 3, 4]) && !in_array($minutes % 100, [12, 13, 14])) {
          $minutesWord = "минуты";
      } else {
          $minutesWord = "минут";
      }

      return "$hours $hoursWord $minutes $minutesWord";
  }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title><?php echo $pageTitle; ?></title>
</head>
<body>
  <h1><?php echo $mainHeading; ?></h1>
  <p>Текущее время: <?php echo getTimeWithWords(); ?></p>
  <footer>&copy; <?php echo $currentYear; ?></footer>
</body>
</html>