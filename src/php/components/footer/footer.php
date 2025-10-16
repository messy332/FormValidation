<div class="footer fixed bottom-0 left-0 w-full flex flex-col sm:flex-row justify-center sm:justify-between items-center bg-red-950 z-10 p-2">
    <p class="text-sm text-center text-white w-full"><?php echo "&copy;" . date(" Y") . " Prem Fitness Gym. All Rights Reserved."; ?></p>
</div>
<?php if (empty($disableAntiInspect)) : ?>
<script src="../../js/anti_inspect_simple.js?v=<?php echo time(); ?>"></script>
<?php endif; ?>