 
<div class="accordion" id="accordionExample">
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne1" aria-expanded="true" aria-controls="collapseOne1">
        If answer to question...
      </button>
    </h2>
    <div id="collapseOne1" class="accordion-collapse collapse show" data-bs-parent="#accordionExample1">
      <div class="accordion-body">
        <strong><?php echo $data['answer']; ?></strong> 
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo2" aria-expanded="false" aria-controls="collapseTwo2">
        Hide...
      </button>
    </h2>
    <div id="collapseTwo2" class="accordion-collapse collapse" data-bs-parent="#accordionExample2">
      <div class="accordion-body">
                                        <ul class="list-group">
                                            <?php 
                                                $temp2 = $data['result_data2']; 
                                                for ($x = 0; $x< count($temp2); $x++) 
                                                { 
                                                    echo $temp2[$x]['optgroup'];
                                                } 
                                            ?>                                
                                        </ul> 

                                            <input type="hidden" id="aid" name="aid" value="<?php echo $_REQUEST["aid"]; ?>" />
                                            Add: 
                                            <select class="form-control" id="qid" name="qid">
                                            <?php 
                                                $temp = $data['result_data']; 
                                                for ($x = 0; $x< count($temp); $x++) 
                                                { 
                                                    echo $temp[$x]['optgroup'];
                                                } 
                                            ?>
                                            </select>                                         
      </div>
    </div>
  </div>
</div>

                            <div id="loader_"></div>

                            

