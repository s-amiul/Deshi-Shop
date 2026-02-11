<?php
include 'auth.php';
include '../config/db.php';

$res = mysqli_query($conn,"SELECT * FROM sliders");

?>

<?php while($s=mysqli_fetch_assoc($res)){ ?>
<tr>
  <td>
    <img src="../assets/images/sliders/<?php echo $s['image']; ?>" width="120">
  </td>
  <td><?php echo $s['title']; ?></td>
  <td>
    <?php echo $s['active'] ? 'Active' : 'Hidden'; ?>
  </td>
</tr>
<?php } ?>
</table>
