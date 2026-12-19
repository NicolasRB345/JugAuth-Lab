<?php

$controllers_files = scandir('./Controllers'); //escaneia tudo do diretório controllers

foreach($controllers_files as $file) {
    if ($file != '.' && $file != '..') {
        require_once './Controllers/' . $file;
    }
}

$models_files = scandir('./Models');

foreach($models_files as $file) {
    if ($file != '.' && $file != '..') {
        require_once './Models/' . $file;
    }
}