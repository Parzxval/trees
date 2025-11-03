<?php
$title = "Best Trees Sorted";

include 'includes/besttrees_top.php';

sort($rows);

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