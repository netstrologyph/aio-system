<?php $temp = $data['result_data']; ?>
<?php 
for ($x = 0; $x< count($temp); $x++) 
{
	$price_rounding = $temp[$x]['price_rounding'];
	$price_uplifts_silver = $temp[$x]['price_uplifts_silver'];
	$price_uplifts_gold = $temp[$x]['price_uplifts_gold'];
	
	$menu_option1 = $temp[$x]['menu_option1'];
	$menu_option2 = $temp[$x]['menu_option2'];
	$menu_option3 = $temp[$x]['menu_option3'];

	$quote_accepted = $temp[$x]['quote_accepted'];
	$quote_issued = $temp[$x]['quote_issued'];
	$quote_rejected = $temp[$x]['quote_rejected'];
}
?>
                                                                  
								<div class="row justify-content-start">
									<div class="col-12"><br /><h3>Price Rounding</h3></div>                                
								</div>
                                                                  
								<div class="row justify-content-start">
									<div class="col-6">
                                        <div class="form-floating mb-3">
                                        	Do you want to end prices with a 9?
                                        </div>
                                    </div>                                
									<div class="col-6">
                                    	<input type="checkbox" class="form-check-input" id="price_rounding" name="price_rounding" value="1" <?php if($price_rounding) { echo "checked"; } ?>>
                                    </div>
								</div> 
                                                
								<div class="row justify-content-start">
									<div class="col-12"><br /><h3>Price Uplifts</h3></div>                                
								</div>
                                          
								<div class="row justify-content-start">
									<div class="col-6">
                                        <div class="form-floating mb-3">
                                        	How much more than <?php echo $menu_option1; ?> should <?php echo $menu_option2; ?> be?
                                        </div>
                                    </div>                                
									<div class="col-6">
                                    	<div class="form-floating mb-3">
                                            <input id="price_uplifts_silver" name="price_uplifts_silver" value="<?php echo $price_uplifts_silver; ?>" class="form-control" type="text" />
                                            <label for="floatingInput">%</label>
										</div>  
                                    </div>
								</div>
                                           
								<div class="row justify-content-start">
									<div class="col-6">
                                        <div class="form-floating mb-3">
                                        	How much more than <?php echo $menu_option1; ?> should <?php echo $menu_option3; ?> be?
                                        </div>
                                    </div>                                
									<div class="col-6">
                                    	<div class="form-floating mb-3">
                                            <input id="price_uplifts_gold" name="price_uplifts_gold" value="<?php echo $price_uplifts_gold; ?>" class="form-control" type="text" />
                                            <label for="floatingInput">%</label>
										</div>  
                                    </div>
								</div>    

								<div class="row justify-content-start">
									<div class="col-12"><br /><h3>API</h3></div>                                
								</div>
                                          
								<div class="row justify-content-start">
									<div class="col-6">
                                        <div class="form-floating mb-3">
                                        	Quote Issued
                                        </div>
                                    </div>                                
									<div class="col-6">
                                    	<div class="form-floating mb-3">
                                            <input id="quote_issued" name="quote_issued" value="<?php echo $quote_issued; ?>" class="form-control" type="text" />
										</div>  
                                    </div>
								</div>	

								<div class="row justify-content-start">
									<div class="col-6">
                                        <div class="form-floating mb-3">
                                        	Quote Accepted
                                        </div>
                                    </div>                                
									<div class="col-6">
                                    	<div class="form-floating mb-3">
                                            <input id="quote_accepted" name="quote_accepted" value="<?php echo $quote_accepted; ?>" class="form-control" type="text" />
										</div>  
                                    </div>
								</div>	

								<div class="row justify-content-start">
									<div class="col-6">
                                        <div class="form-floating mb-3">
                                        	Quote Rejected
                                        </div>
                                    </div>                                
									<div class="col-6">
                                            <input id="quote_rejected" name="quote_rejected" value="<?php echo $quote_rejected; ?>" class="form-control" type="text" />
										</div>  
                                    </div>
								</div>																							
