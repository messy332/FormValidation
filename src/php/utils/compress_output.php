<?php
// Start output buffering and process everything before sending to browser
ob_start(function ($buffer) {
    
    // Replace multiple spaces (2 or more) with a single space,
    // BUT skip over anything inside class="..."
    $pattern = '/class="[^"]*"(*SKIP)(*F)|\s{2,}/';
    
    // Do the replacement
    $result = preg_replace($pattern, ' ', $buffer);
    
    return $result;
});
?>
