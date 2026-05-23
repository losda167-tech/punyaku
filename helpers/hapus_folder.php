<?php

function hapusFolder($folder)
{
    if (!is_dir($folder)) {
        return false;
    }

    $files = array_diff(
        scandir($folder),
        array('.', '..')
    );

    foreach ($files as $file) {

        $path = $folder . '/' . $file;

        if (is_dir($path)) {

            hapusFolder($path);

        } else {

            unlink($path);

        }

    }

    return rmdir($folder);
}

?>