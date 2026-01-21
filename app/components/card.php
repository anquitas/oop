<?php 


// VARIABLES ---
$maxWidth = $cardMaxWidth ?? '400px'; 
?>


<!-- HTML TEMPLATE -->
<div class="card border-0 shadow-sm mx-auto" style="width: 100%; max-width: <?= $maxWidth ?>;">
    <div class="card-body p-4">
        <?php if (isset($cardTitle)): ?>
            <h4 class="text-center mb-4"><?= $cardTitle ?></h4>
        <?php endif; ?>
        
        <?= $cardBody ?>
    </div>
</div>