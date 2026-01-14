<?php 
	$temp = $data['result_data']; 
	$description_of_work_ = $data['description_of_work']; 
	$counter = 1;

	for ($x = 0; $x< count($temp); $x++) { 
?>
    <div class="d-flex text-muted pt-3">
        <div class="alert alert-info" role="alert" style="width:100%">
                <div class="row" style="width:100%">
                    <div class="col-sm-10">      
                        <?php echo $temp[$x]['notes']; ?>
                    </div>
                    <div class="col-sm-2">      
                        <?php echo $temp[$x]['date']; ?>
                    </div>
                </div>
        </div>      
    </div>                            
<?php $counter++; } ?>
                        
