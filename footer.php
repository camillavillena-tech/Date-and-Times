<?php 

$js = new DateTime('now', new DateTimeZone("Asia/Tokyo"));
$hk = new DateTime('now', new DateTimeZone("Asia/Hong_Kong"));
$kr = new DateTime('now', new DateTimeZone("Asia/Seoul"));
?>

</main>

<footer>
    <div class="timezone">
        <p>Japan Time: <?= $js->format("g:i A"); ?> </p>
        <p>Hong Kong Time: <?= $hk->format("g:i A"); ?> </p>
        <p>Korea Time: <?= $kr->format("g:i A"); ?> </p>
    </div>
    <p>&copy; 2026 Camilla Villena. All Rights Reserved.</p>
</footer>