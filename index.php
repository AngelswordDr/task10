<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Task 10</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    $example_persons_array = [
      [
          'fullname' => 'Иванов Иван Иванович',
          'job' => 'tester',
      ],
      [
          'fullname' => 'Степанова Наталья Степановна',
          'job' => 'frontend-developer',
      ],
      [
          'fullname' => 'Пащенко Владимир Александрович',
          'job' => 'analyst',
      ],
      [
          'fullname' => 'Громов Александр Иванович',
          'job' => 'fullstack-developer',
      ],
      [
          'fullname' => 'Славин Семён Сергеевич',
          'job' => 'analyst',
      ],
      [
          'fullname' => 'Цой Владимир Антонович',
          'job' => 'frontend-developer',
      ],
      [
          'fullname' => 'Быстрая Юлия Сергеевна',
          'job' => 'PR-manager',
      ],
      [
          'fullname' => 'Шматко Антонина Сергеевна',
          'job' => 'HR-manager',
      ],
      [
          'fullname' => 'аль-Хорезми Мухаммад ибн-Муса',
          'job' => 'analyst',
      ],
      [
          'fullname' => 'Бардо Жаклин Фёдоровна',
          'job' => 'android-developer',
      ],
      [
          'fullname' => 'Шварцнегер Арнольд Густавович',
          'job' => 'babysitter',
      ],
    ];
    function getFullnameFromParts($surname, $name, $patronomyc) {
      return "$surname"." "."$name"." "."$patronomyc";
    };
    function getPartsFromFullname ($fullName) {
      $values = explode(" ", $fullName);
      return $values;
    };
    function getShortName($fullName) {
      $shortSurname = mb_strtoupper(mb_substr($fullName[0], 0, 1));
      return "$fullName[1]"." "."$shortSurname";
    };
    function getGenderFromName($fullName) {
      $values = explode(' ', $fullName);
      $gender = 0;
      $itemLenght = mb_strlen($values[0]);
      if (mb_substr($values[0], ($itemLenght - 2), 2) == "ва") {
        $gender -= 1;
      }
      if (mb_substr($values[0], ($itemLenght - 1), 1) == "в") {
        $gender += 1;
      }
      $itemLenght = mb_strlen($values[1]);
      if (mb_substr($values[1], ($itemLenght - 1), 1) == "а") {
        $gender -= 1;
      }
      if (mb_substr($values[1], ($itemLenght - 1), 1) == "й" || mb_substr($values[1], ($itemLenght - 1), 1) == "н") {
        $gender += 1;
      }
      $itemLenght = mb_strlen($values[2]);
      if (mb_substr($values[2], ($itemLenght - 3), 3) == "вна") {
        $gender -= 1;
      }
      if (mb_substr($values[2], ($itemLenght - 2), 2) == "ич") {
        $gender += 1;
      }
      return $gender <=> 0;
    };
    function getGenderDescription ($genderArray) {
      $maleCount = 0;
      $femaleCount = 0;
      $nonGenderCount = 0;
      foreach ($genderArray as $key => $value) {
        if ($value == "мужчина") {
          $maleCount += 1;
        }
        if ($value == "женщина") {
          $femaleCount += 1;
        }
        if ($value == "не определен") {
          $nonGenderCount += 1;
        }
      }
      $maleProcent = round($maleCount/count($genderArray), 3) * 100;
      $femaleProcent = round($femaleCount/count($genderArray), 3) * 100;
      $nonGenderProcent = round($nonGenderCount/count($genderArray), 3) * 100;
      echo "Мужчины"." - "."$maleProcent"."%"."<br>"."Женщины"." - "."$femaleProcent"."%"."<br>"."Не удалось определить"." - "."$nonGenderProcent"."%"."<br>";
    };
    function getPerfectPartner ($surname, $name, $patronomyc, $personsArray) {
      $newSurname = mb_convert_case($surname, MB_CASE_TITLE_SIMPLE);
      $newName = mb_convert_case($name, MB_CASE_TITLE_SIMPLE);
      $newPatronomyc = mb_convert_case($patronomyc, MB_CASE_TITLE_SIMPLE);
      $firstPerson = getFullnameFromParts($newSurname, $newName, $newPatronomyc);
      $firstPersonGender = getGenderFromName($firstPerson);
      do {
        $secondPersonGender = 0;
        $secondPerson = $personsArray[mt_rand(0, count($personsArray) - 1)];
        $secondPersonGender = getGenderFromName($secondPerson['fullname']);
      }
      while ($secondPersonGender * $firstPersonGender > 0 || $secondPersonGender == 0);
      $randScore = mt_rand(5000, 10000) / 100;
      $firstPersonValues = getPartsFromFullname($firstPerson);
      $secondPersonValues = getPartsFromFullname($secondPerson['fullname']);
      echo getShortName($firstPersonValues)."."." + ".getShortName($secondPersonValues)."."." =<br>"."Идеально на"." "."$randScore"."%";
    };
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