<?php

function dd(...$data) {
    echo '<pre>';
    var_dump(...$data);
    '</pre>';
    die;
}