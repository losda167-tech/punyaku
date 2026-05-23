<?php

function folderSize($dir)
{
    $size = 0;

    if (!is_dir($dir)) {
        return 0;
    }

    foreach (
        new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir)
        ) as $file
    ) {

        if ($file->isFile()) {

            $size += $file->getSize();

        }

    }

    return $size;
}

?>