<?php

if (!isset($conn)) {
    return;
}

$placeholderFields = [];

$query = mysqli_query(
    $conn,
    "SELECT *
     FROM placeholder_fields
     ORDER BY urutan ASC, id ASC"
);

if ($query) {

    while ($row = mysqli_fetch_assoc($query)) {

        $placeholderFields[] = [
            'id'               => $row['id'] ?? '',
            'label_form'       => trim($row['label_form'] ?? ''),
            'nama_placeholder' => trim($row['nama_placeholder'] ?? ''),
            'tag_word'         => trim($row['tag_word'] ?? ''),
            'type_input'       => trim($row['type_input'] ?? 'text'),
            'wajib_diisi'      => (int)($row['wajib_diisi'] ?? 0),
            'bagian_form'      => trim($row['bagian_form'] ?? 'utama'),
            'select_option'    => trim($row['select_option'] ?? ''),
        ];
    }
}

function renderDynamicFields($fields, $bagian = 'utama')
{
    if (empty($fields) || !is_array($fields)) {
        return;
    }

    foreach ($fields as $field) {

        $fieldBagian = $field['bagian_form'] ?? 'utama';

        if ($fieldBagian !== $bagian) {
            continue;
        }

        $label      = htmlspecialchars($field['label_form'] ?? '');
        $name       = htmlspecialchars($field['nama_placeholder'] ?? '');
        $type       = strtolower(trim($field['type_input'] ?? 'text'));
        $requiredDB = (int)($field['wajib_diisi'] ?? 0);

        $required = '';

        if (
            $requiredDB === 1 &&
            $type !== 'email' &&
            $type !== 'tel' &&
            $bagian !== 'perumahan'
        ) {
            $required = 'required';
        }

        $requiredLabel = ($required !== '') ? ' *' : '';

        echo '<div class="form-group floating-group">';

        /*
        =========================
        SELECT
        =========================
        */
        if ($type === 'select') {

            $options = [];

            if (!empty($field['select_option'])) {

                $explodeOptions = explode(',', $field['select_option']);

                foreach ($explodeOptions as $opt) {

                    $cleanOption = trim($opt);

                    if ($cleanOption !== '') {
                        $options[] = $cleanOption;
                    }
                }
            }

            echo '<select
                    name="' . $name . '"
                    id="' . $name . '"
                    ' . $required . '
                >';

            echo '<option value=""></option>';

            foreach ($options as $option) {

                echo '<option value="' . htmlspecialchars($option) . '">
                        ' . htmlspecialchars($option) . '
                      </option>';
            }

            echo '</select>';

            echo '<label>'
                    . $label .
                    $requiredLabel .
                 '</label>';
        }

        /*
        =========================
        TEXTAREA
        =========================
        */
        elseif ($type === 'textarea') {

            echo '<textarea
                    name="' . $name . '"
                    id="' . $name . '"
                    placeholder=" "
                    ' . $required . '
                  ></textarea>';

            echo '<label>'
                    . $label .
                    $requiredLabel .
                 '</label>';
        }

        /*
        =========================
        INPUT NORMAL
        =========================
        */
        else {

            $allowedTypes = [
                'text',
                'number',
                'date',
                'email',
                'tel'
            ];

            if (!in_array($type, $allowedTypes)) {
                $type = 'text';
            }

            echo '<input
                    type="' . $type . '"
                    name="' . $name . '"
                    id="' . $name . '"
                    placeholder=" "
                    ' . $required . '
                  >';

            echo '<label>'
                    . $label .
                    $requiredLabel .
                 '</label>';
        }

        echo '</div>';
    }
}
?>