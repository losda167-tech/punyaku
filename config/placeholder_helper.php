<?php

/* =========================================
   CEGAH FUNCTION DOUBLE
========================================= */

if (!function_exists('getFieldsByBagian')) {

    /* =========================================
       AMBIL FIELD BERDASARKAN BAGIAN
    ========================================= */

    function getFieldsByBagian($conn, $bagian)
    {
        $fields = [];

        if (!$conn) {
            return $fields;
        }

        $stmt = mysqli_prepare(

            $conn,

            "
            SELECT *
            FROM placeholder_fields
            WHERE bagian_form = ?
            ORDER BY urutan ASC, id ASC
            "

        );

        if (!$stmt) {
            return $fields;
        }

        mysqli_stmt_bind_param(
            $stmt,
            "s",
            $bagian
        );

        mysqli_stmt_execute($stmt);

        $result =
        mysqli_stmt_get_result($stmt);

        if ($result) {

            while (

                $row =
                mysqli_fetch_assoc($result)

            ) {

                $fields[] = $row;

            }

        }

        mysqli_stmt_close($stmt);

        return $fields;
    }
}

/* =========================================
   CEGAH FUNCTION DOUBLE
========================================= */

if (!function_exists('renderPlaceholderByBagian')) {

    /* =========================================
       RENDER FIELD DINAMIS
    ========================================= */

    function renderPlaceholderByBagian(
        $conn,
        $bagian,
        $data = []
    )
    {

        $fields =
        getFieldsByBagian(
            $conn,
            $bagian
        );

        if (empty($fields)) {
            return;
        }

        foreach ($fields as $field) {

            /* =========================
               AMBIL DATA FIELD
            ========================= */

            $label = htmlspecialchars(

                $field['label_form']
                ?? ''

            );

            $name = htmlspecialchars(

                $field['nama_placeholder']
                ?? ''

            );

            $type = htmlspecialchars(

                $field['type_input']
                ?? 'text'

            );

            $required =

                isset($field['wajib_diisi'])
                &&
                $field['wajib_diisi'] == 1

                ? 'required'
                : '';

            /* =========================
               VALUE LAMA
            ========================= */

            $value = '';

            if (

                isset($data[$name])

            ) {

                $value = $data[$name];

            }

            $value = htmlspecialchars(
                (string)$value,
                ENT_QUOTES,
                'UTF-8'
            );

            echo '
            <div class="form-group floating-group">
            ';

            /* =========================
               TEXTAREA
            ========================= */

            if ($type === 'textarea') {

                echo '

                    <textarea
                        name="' . $name . '"
                        id="' . $name . '"
                        placeholder=" "
                        ' . $required . '>' .

                        $value .

                    '</textarea>

                    <label>
                        ' . $label . '
                    </label>

                ';
            }

            /* =========================
               SELECT
            ========================= */

            elseif ($type === 'select') {

                echo '

                    <select
                        name="' . $name . '"
                        id="' . $name . '"
                        ' . $required . '>

                        <option value="">
                            Pilih
                        </option>

                ';

                $options = [];

                if (

                    !empty(
                        $field['select_option']
                    )

                ) {

                    $options = explode(

                        ',',

                        $field['select_option']

                    );
                }

                foreach ($options as $option) {

                    $option = trim($option);

                    if ($option === '') {
                        continue;
                    }

                    $selected = '';

                    if ($value == $option) {

                        $selected = 'selected';

                    }

                    echo '

                        <option
                            value="' . htmlspecialchars($option) . '"
                            ' . $selected . '>

                            ' . htmlspecialchars($option) . '

                        </option>

                    ';
                }

                echo '

                    </select>

                    <label>
                        ' . $label . '
                    </label>

                ';
            }

            /* =========================
               INPUT NORMAL
            ========================= */

            else {

                echo '

                    <input
                        type="' . $type . '"
                        name="' . $name . '"
                        id="' . $name . '"
                        value="' . $value . '"
                        placeholder=" "
                        ' . $required . '>

                    <label>
                        ' . $label . '
                    </label>

                ';
            }

            echo '
            </div>
            ';
        }
    }
}

?>