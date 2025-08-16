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