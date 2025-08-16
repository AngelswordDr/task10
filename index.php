<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Task 10</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php
    require_once __DIR__ . '/php/functions.php'
  ?>
  <div class="section">
    <h1 class="section-title">Система анализа персональных данных</h1>
    
    <div class="section">
      <h2 class="section-title">Функция: getPartsFromFullname</h2>
      <?php foreach ($example_persons_array as $key => $value): ?>
        <div class="person-card">
          <p><strong>Ключ:</strong> <?= $key ?></p>
          <?php $partsFromFullnameArray = getPartsFromFullname($value['fullname']); ?>
          <p><strong>Фамилия:</strong> <?= $partsFromFullnameArray[0] ?></p>
          <p><strong>Имя:</strong> <?= $partsFromFullnameArray[1] ?></p>
          <p><strong>Отчество:</strong> <?= $partsFromFullnameArray[2] ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="divider"></div>

    <div class="section">
      <h2 class="section-title">Функция: getFullnameFromParts</h2>
      <?php foreach ($example_persons_array as $key => $value): ?>
        <div class="person-card">
          <p><strong>Ключ:</strong> <?= $key ?></p>
          <?php 
            $fullnameFromPartsArray = getPartsFromFullname($value['fullname']);
            $fullName = getFullnameFromParts($fullnameFromPartsArray[0], $fullnameFromPartsArray[1], $fullnameFromPartsArray[2]);
          ?>
          <p><?= $fullName ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="divider"></div>

    <div class="section">
      <h2 class="section-title">Функция: getShortName</h2>
      <?php foreach ($example_persons_array as $key => $value): ?>
        <div class="person-card">
          <?php 
            $partsFromFullnameArray = getPartsFromFullname($value['fullname']);
            echo getShortName($partsFromFullnameArray) . ".";
          ?>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="divider"></div>

    <div class="section">
      <h2 class="section-title">Функция: getGenderFromName</h2>
      <?php foreach ($example_persons_array as $key => $value): ?>
        <div class="person-card">
          <?php 
            $partsFromFullnameArray = getPartsFromFullname($value['fullname']);
            $gender = getGenderFromName($value['fullname']);
          ?>
          <p><strong>Фамилия:</strong> <?= $partsFromFullnameArray[0] ?></p>
          <p><strong>Имя:</strong> <?= $partsFromFullnameArray[1] ?></p>
          <p><strong>Отчество:</strong> <?= $partsFromFullnameArray[2] ?></p>
          <p class="<?= 
            $gender == 1 ? 'gender-male' : 
            ($gender == -1 ? 'gender-female' : 'gender-undefined') 
          ?>">
            <strong>Пол:</strong> 
            <?= 
              $gender == 1 ? 'мужской' : 
              ($gender == -1 ? 'женский' : 'неопределенный пол') 
            ?>
          </p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="divider"></div>

    <div class="section">
      <h2 class="section-title">Функция: getGenderDescription</h2>
      <?php
        $genderArray = [];
        foreach ($example_persons_array as $key => $value) {
          $gender = getGenderFromName($value['fullname']);
          if ($gender == 0) {
            $genderArray[] = 'не определен';
          }
          if ($gender == 1) {
            $genderArray[] = 'мужчина';
          }
          if ($gender == -1) {
            $genderArray[] = 'женщина';
          }
        }
      ?>
      <h3>Гендерный состав аудитории:</h3>
      <div class="gender-stats">
        <div class="gender-stat male">
          <p>Мужчины</p>
          <p class="gender-stat-value"><?= round(array_count_values($genderArray)['мужчина']/count($genderArray) * 100, 1) ?>%</p>
        </div>
        <div class="gender-stat female">
          <p>Женщины</p>
          <p class="gender-stat-value"><?= round(array_count_values($genderArray)['женщина']/count($genderArray) * 100, 1) ?>%</p>
        </div>
        <div class="gender-stat undefined">
          <p>Не определено</p>
          <p class="gender-stat-value"><?= round(array_count_values($genderArray)['не определен']/count($genderArray) * 100, 1) ?>%</p>
        </div>
      </div>
    </div>

    <div class="divider"></div>

    <div class="section">
      <h2 class="section-title">Функция: getPerfectPartner</h2>
      <?php
        do {
          $randPerson = $example_persons_array[mt_rand(0, count($example_persons_array) - 1)];
          $randPersonGender = getGenderFromName($randPerson['fullname']);
        } while ($randPersonGender == 0);
        $randPersonArray = getPartsFromFullname($randPerson['fullname']);
      ?>
      <div class="perfect-match">
        <?php 
          getPerfectPartner($randPersonArray[0], $randPersonArray[1], $randPersonArray[2], $example_persons_array);
        ?>
      </div>
    </div>
  </div>
</body>
</html>