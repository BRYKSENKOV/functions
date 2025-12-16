<?php
function mostFrequent($text) {
    $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
    if (empty($words)) {
        return null;
    }
    $count = array_count_values($words);
    arsort($count);
    return key($count);
}

echo mostFrequent('hello world hello');
?>