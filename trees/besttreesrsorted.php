<?php
$title = "Best Trees Reverse Sorted";

include 'includes/besttrees_top.php';

rsort($rows);

foreach ($rows as $row) {
    echo $row;
}


?>
</tbody>
</table>
<a href="besttreesrsorted.php" class="btn btn-primary">Reverse Sort</a>
<?php
include 'includes/besttrees_bottom.php';


?>