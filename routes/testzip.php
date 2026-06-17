<?php

echo "PHP Version: " . PHP_VERSION . "<br>";

if (class_exists('ZipArchive')) {
    echo "ZIP AKTIF";
} else {
    echo "ZIP TIDAK AKTIF";
}