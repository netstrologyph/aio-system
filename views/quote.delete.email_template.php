<?php $temp = $data['result_data']; ?>
<?php for ($x = 0; $x< count($temp); $x++) { ?>
<input type="hidden" id="id" name="id" value="<?php echo $temp[$x]['id']; ?>" />
<h5 class="card-title">Are you sure you want to delete this template?</h5><br />
<p><strong>Subject:</strong> <?php echo $temp[$x]['subject']; ?></p>
<p><strong>Content:</strong> <br /><?php echo $temp[$x]['content']; ?></p>
<?php } ?>
