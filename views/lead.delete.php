<?php $temp = $data['result_data']; ?>
<?php for ($x = 0; $x< count($temp); $x++) { ?>
<input type="hidden" id="cid" name="cid" value="<?php echo $temp[$x]['id']; ?>" />
<h6 class="card-title">Are you sure you want to delete this lead?</h6>
<h6><span class="badge bg-secondary">Name</span> <?php echo $temp[$x]['first_name']." ".$temp[$x]['last_name']; ?></h6>
<?php } ?>


