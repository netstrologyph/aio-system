<?php $temp = $data['result_data']; ?>
<?php for ($x = 0; $x< count($temp); $x++) { ?>
<input type="hidden" id="cid" name="cid" value="<?php echo $temp[$x]['id']; ?>" />
<h6 class="card-title">Are you sure you want to delete this quote?</h6>
<p><span class="badge bg-secondary">Description</span> <?php echo $temp[$x]['description_of_work']; ?></p>
<?php } ?>
