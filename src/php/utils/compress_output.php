<?php
ob_start(function ($buffer) {
    // Only collapse multiple spaces outside attributes
    return preg_replace_callback(
        '/class="[^"]*"(*SKIP)(*F)|\s{2,}/',
        function ($m) {
            return ' ';
        },
        $buffer
    );
});
?>