<?php 
    $temp = $data['result_data']; 
    $counter = 1;
?>



                               <?php for ($x = 0; $x< count($temp); $x++) { ?>

                                                        <span class="badge rounded-pill bg-info text-dark">if ANSWERS</span>   
                                                        <div id="br__answers_container<?php echo $temp[$x]['id']; ?>">
                                                            <?php echo $temp[$x]['ans']; ?>
                                                        </div>
                                                        <span class="badge rounded-pill bg-info text-dark">Then HIDE</span>
                                                        <select class="form-control" data-bs-toggle="tooltip" data-bs-placement="top" title="Select Category">
                                                            <option value="">Select Question to Hide</option>
                                                </select>

                                <?php $counter++; } ?>
