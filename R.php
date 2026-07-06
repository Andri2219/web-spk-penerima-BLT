<?php


// Ambil data nilai untuk tiap alternatif berdasarkan kriteria
$sql = "SELECT
    a.id_alternative,
    b.name,
    SUM(IF(a.id_criteria=1,a.value,0)) AS C1,
    SUM(IF(a.id_criteria=2,a.value,0)) AS C2,
    SUM(IF(a.id_criteria=3,a.value,0)) AS C3,
    SUM(IF(a.id_criteria=4,a.value,0)) AS C4,
    SUM(IF(a.id_criteria=5,a.value,0)) AS C5,
    SUM(IF(a.id_criteria=6,a.value,0)) AS C6,
    SUM(IF(a.id_criteria=7,a.value,0)) AS C7
FROM
    saw_evaluations a
    JOIN saw_alternatives b ON a.id_alternative = b.id_alternative
GROUP BY a.id_alternative
ORDER BY a.id_alternative";
$result = $db->query($sql);

$X = array();
for ($i = 1; $i <= 7; $i++) {
  $X[$i] = array();
}

while ($row = $result->fetch_object()) {
  for ($i = 1; $i <= 7; $i++) {
    array_push($X[$i], round($row->{"C$i"}, 2));
  }
}
$result->free();

// Normalisasi nilai
$sql = "SELECT
    a.id_alternative,
    SUM(IF(a.id_criteria=1, IF(c.attribute='benefit', a.value/" . max($X[1]) . ", " . min($X[1]) . "/a.value), 0)) AS C1,
    SUM(IF(a.id_criteria=2, IF(c.attribute='benefit', a.value/" . max($X[2]) . ", " . min($X[2]) . "/a.value), 0)) AS C2,
    SUM(IF(a.id_criteria=3, IF(c.attribute='benefit', a.value/" . max($X[3]) . ", " . min($X[3]) . "/a.value), 0)) AS C3,
    SUM(IF(a.id_criteria=4, IF(c.attribute='benefit', a.value/" . max($X[4]) . ", " . min($X[4]) . "/a.value), 0)) AS C4,
    SUM(IF(a.id_criteria=5, IF(c.attribute='benefit', a.value/" . max($X[5]) . ", " . min($X[5]) . "/a.value), 0)) AS C5,
    SUM(IF(a.id_criteria=6, IF(c.attribute='benefit', a.value/" . max($X[6]) . ", " . min($X[6]) . "/a.value), 0)) AS C6,
    SUM(IF(a.id_criteria=7, IF(c.attribute='benefit', a.value/" . max($X[7]) . ", " . min($X[7]) . "/a.value), 0)) AS C7
FROM
    saw_evaluations a
    JOIN saw_criterias c ON a.id_criteria = c.id_criteria
GROUP BY a.id_alternative
ORDER BY a.id_alternative";

$result = $db->query($sql);
$R = array();
while ($row = $result->fetch_object()) {
  $R[$row->id_alternative] = array(
    $row->C1,
    $row->C2,
    $row->C3,
    $row->C4,
    $row->C5,
    $row->C6,
    $row->C7
  );
}
