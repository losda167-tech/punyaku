<?php

$fieldsUtama = [];
$fieldsPasangan = [];
$fieldsPerumahan = [];

$queryPlaceholder = mysqli_query(
    $conn,
    "SELECT * FROM placeholder_fields ORDER BY urutan ASC, id ASC"
);

if ($queryPlaceholder) {

    while ($row = mysqli_fetch_assoc($queryPlaceholder)) {

        $bagianForm = isset($row['bagian_form'])
            ? trim((string)$row['bagian_form'])
            : '';

        if ($bagianForm === 'pasangan') {

            $fieldsPasangan[] = $row;

        } elseif ($bagianForm === 'perumahan') {

            $fieldsPerumahan[] = $row;

        } else {

            $fieldsUtama[] = $row;

        }
    }
}
?>