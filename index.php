<?php
   $foods = [
     'John' => 'John`s favourite food is pizza'. '<br>',
     'Alice' => 'Alice`s favourite food is sushi'. '<br>',
     'Bob' =>  'Bob`s favourie food is tacos'
   ];
?>

<?php foreach ($foods as $food): ?>
     <?= $food ?>
    <?php endforeach?>