<?php 
	$temp = $data['result_data']; 
	$description_of_work_ = $data['description_of_work']; 
	$counter = 1;
?>
<div class="alert alert-info" role="alert">
  <?php echo $description_of_work_; ?>
</div>

<?php for ($x = 0; $x< count($temp); $x++) { ?>
    <div class="d-flex text-muted pt-3">
        <div class="alert alert-secondary" role="alert" style="width:100%">
                <div class="row" style="width:100%">
                    <div class="col-sm-7">      
                        <?php echo $temp[$x]['question_content']; ?>
                    </div>
                    <div class="col-sm-5">      
                        <?php echo $temp[$x]['ans']; ?>
                    </div>
                </div>
        </div>      
    </div>                           
<?php $counter++; } ?>
                        
