```php
<?php

if (isset($_POST['add_placeholder'])) {

    /* =========================================
       AMBIL DATA
    ========================================= */

    $label_form = trim(
        $_POST['label_form'] ?? ''
    );

    $nama_placeholder = trim(
        $_POST['nama_placeholder'] ?? ''
    );

    $tag_word = trim(
        $_POST['tag_word'] ?? ''
    );

    $type_input = trim(
        $_POST['type_input'] ?? 'text'
    );

    $bagian_form = trim(
        $_POST['bagian_form'] ?? 'utama'
    );

    $select_option = trim(
        $_POST['select_option'] ?? ''
    );

    $wajib_diisi =
    isset($_POST['wajib_diisi'])
    ? 1
    : 0;

    /* =========================================
       VALIDASI
    ========================================= */

    if (
        empty($label_form) ||
        empty($nama_placeholder)
    ) {

        header(
            "Location: placeholder_manager.php?error=1"
        );

        exit;
    }

    /* =========================================
       BERSIHKAN NAMA KOLOM DATABASE
    ========================================= */

    $nama_placeholder = strtolower(
        $nama_placeholder
    );

    $nama_placeholder = preg_replace(
        '/[^a-z0-9_]/',
        '_',
        $nama_placeholder
    );

    /* =========================================
       ESCAPE
    ========================================= */

    $label_form =
    mysqli_real_escape_string(
        $conn,
        $label_form
    );

    $nama_placeholder =
    mysqli_real_escape_string(
        $conn,
        $nama_placeholder
    );

    $tag_word =
    mysqli_real_escape_string(
        $conn,
        $tag_word
    );

    $type_input =
    mysqli_real_escape_string(
        $conn,
        $type_input
    );

    $bagian_form =
    mysqli_real_escape_string(
        $conn,
        $bagian_form
    );

    $select_option =
    mysqli_real_escape_string(
        $conn,
        $select_option
    );

    /* =========================================
       AUTO CREATE COLUMN
       placeholder_fields
    ========================================= */

    $requiredColumns = [

        'label_form',
        'nama_placeholder',
        'tag_word',
        'type_input',
        'wajib_diisi',
        'bagian_form',
        'select_option'

    ];

    foreach ($requiredColumns as $column) {

        $cekKolomPlaceholder = mysqli_query(

            $conn,

            "
            SHOW COLUMNS
            FROM placeholder_fields
            LIKE '$column'
            "

        );

        if (
            mysqli_num_rows(
                $cekKolomPlaceholder
            ) == 0
        ) {

            mysqli_query(

                $conn,

                "
                ALTER TABLE placeholder_fields
                ADD `$column` LONGTEXT NULL
                "

            );

        }

    }

    /* =========================================
       CEK DUPLIKAT PLACEHOLDER
    ========================================= */

    $cekPlaceholder = mysqli_query(
        $conn,
        "
        SELECT id
        FROM placeholder_fields
        WHERE nama_placeholder='$nama_placeholder'
        LIMIT 1
        "
    );

    if (
        mysqli_num_rows(
            $cekPlaceholder
        ) > 0
    ) {

        header(
            "Location: placeholder_manager.php?duplicate=1"
        );

        exit;
    }

    /* =========================================
       SIMPAN PLACEHOLDER
    ========================================= */

    mysqli_query(
        $conn,
        "
        INSERT INTO placeholder_fields (

            label_form,
            nama_placeholder,
            tag_word,
            type_input,
            wajib_diisi,
            bagian_form,
            select_option

        ) VALUES (

            '$label_form',
            '$nama_placeholder',
            '$tag_word',
            '$type_input',
            '$wajib_diisi',
            '$bagian_form',
            '$select_option'

        )
        "
    );

    /* =========================================
       AUTO TAMBAH KOLOM KE DATABASE
    ========================================= */

    $cekKolomPenduduk = mysqli_query(
        $conn,
        "
        SHOW COLUMNS
        FROM penduduk
        LIKE '$nama_placeholder'
        "
    );

    if (
        mysqli_num_rows(
            $cekKolomPenduduk
        ) == 0
    ) {

        mysqli_query(
            $conn,
            "
            ALTER TABLE penduduk
            ADD `$nama_placeholder`
            LONGTEXT NULL
            "
        );

    }

    /* =========================================
       REDIRECT
    ========================================= */

    header(
        "Location: placeholder_manager.php?success=1"
    );

    exit;
}
?>
```
