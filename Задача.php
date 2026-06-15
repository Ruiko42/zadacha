<?php
function add(string $str) {
    $result = [];

    foreach (str_split($str) as $char) {
        if (empty($result) || $char !== end($result)) {
            $result[] = $char;
        }
    }   

    return $result;
}

print_r(add("DDAAFF2122"));       

?>