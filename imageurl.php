<?php

require_once('imageurl.class.php');

if (isset($_GET['custom-label']))
    $url = new ImageURL($_GET['custom-label']);
else
    $url = new ImageURL('HC-I9500-OWL-PATTGRN');

?>
Family:<br>
<img src='<?php echo $url->FamilyURL; ?>'><br><br>

Variation:<br>
<img src='<?php echo $url->VariationURL; ?>'><br><br>

Main Images:<br>
<?php

foreach ($url->MainImages as $main_image)
{
    ?>
    <img src='<?php echo $main_image; ?>'>
    <?php
}