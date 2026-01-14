<?php
	class br__admin_questionnaire 
	{
		static protected $prefix = '';
		static protected $database = '';
		static protected $url;
		static protected $path;
		static protected $tplPath;
		static protected $validTemplates = array( 'admin.questionnaire', 'admin.questionnaire.answers', 'admin.questionnaire.answers.add', 'admin.questionnaire.quote.report', 'admin.questionnaire.quote.answers', 'admin.questionnaire.dependants', 'admin.questionnaire.edit.quote.answers' );
		static protected $defaultTemplate = 'questionnaire';
		private static $instance;

		static public function init($p) 
		{
			self::$url     = '/basic-registration/';
			self::$path    = $p;
			self::$tplPath = 'views';
		}
		
		static public function br__set_db($db)
		{
			self::$database = $db;
		}
		 
		static public function br__admin_sort()
		{
			$ids = $_REQUEST['ids'];
			$arr = explode(',',$ids);
			for($i=1;$i<=count($arr);$i++)
			{
				if($arr[$i-1] <> "undefined") { self::$database->query("UPDATE admin_questions SET asc_order_list = ".$i." WHERE id = ".$arr[$i-1]); }
			}
		}

		static public function br__reset_to_default()
		{
			$return_data = array();
			$return_data["redirect"] = ''; 

				########### save default questionnaire ##################################
				$ctype_ = "PUBLIC";
				$res = self::$database->query("DELETE FROM admin_questions WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_'");
				$ctype_ = "ADMIN";
				
					$res2 = self::$database->query("SELECT * FROM admin_questions WHERE content_type = '$ctype_' ORDER BY asc_order_list ASC");
					while ($r = $res2->fetch_object())
					{
						//save questions
						$set_ = "SET 
							customer_id = '".$_SESSION["br__customer_id"]."',
							question_content = '".$r->question_content."',
							type = '".$r->type."',
							asc_order = '".$r->asc_order."',
							content_type = 'PUBLIC'";

							$res = self::$database->query("INSERT INTO ".self::$prefix."admin_questions ".$set_);
							$generated_question_id = self::$database->insert_id;
							self::$database->query("UPDATE ".self::$prefix."admin_questions SET asc_order_list='".$generated_question_id."' WHERE id='".$generated_question_id."'");
						//end
								
						$ans = self::$database->query("SELECT id, answer_content, answer_value FROM admin_answers WHERE question_id='".$r->id."' ORDER BY id ASC");
						if($ans->num_rows > 0)
						{
							$counter = 0;
							while ($r_ans = $ans->fetch_object())
							{
								//save answeres
								$set_ = "SET 
									question_id = '".$generated_question_id."',
									answer_content = '".$r_ans->answer_content."',
									answer_value = '".$r_ans->answer_value."'"; 
									self::$database->query("INSERT INTO ".self::$prefix."admin_answers ".$set_);
								//end
							}
						}
					}

					$return_data["result_data"] = $rdata;
					$return_data["result"] = true; 
					$return_data["msg"] = 'Successfully resetted!'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save('', 'MENU OPTION', 'Resetted to default.');
						############### save logs ###############
						#########################################

				return $return_data;				
		}
		
		static public function br__edit_quote_questionnaire_option_answers__add_new()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$res = self::$database->query("INSERT INTO admin_quote_questionnaire(questions_id, quote_id, answer_value, questions_question_content, questions_type, questions_asc_order) VALUES('0', '".self::$database->real_escape_string($_REQUEST["quote_id"])."', '".$_REQUEST["add_answer_value"]."', '".$_REQUEST["add_question"]."', 'Checkboxes', '0')");
			$generated_question_id = self::$database->insert_id;

			if($generated_question_id > 0)
			{
				self::$database->query("INSERT INTO admin_quote_answers_report(answer_id, quote_questionnaire_id, question_id, answer_content, answer_value) VALUES('0', '".self::$database->real_escape_string($_REQUEST["quote_id"])."', '".$generated_question_id."', 'Bronze', '".$_REQUEST["add_answer_value_1"]."')");
				$generated_answers_id_1 = self::$database->insert_id;
				self::$database->query("UPDATE admin_quote_answers_report SET answer_id='".$generated_answers_id_1."' WHERE id='".$generated_answers_id_1."'");
				
				self::$database->query("INSERT INTO admin_quote_answers_report(answer_id, quote_questionnaire_id, question_id, answer_content, answer_value) VALUES('0', '".self::$database->real_escape_string($_REQUEST["quote_id"])."', '".$generated_question_id."', 'Silver', '".$_REQUEST["add_answer_value_2"]."')");
				$generated_answers_id_2 = self::$database->insert_id;
				self::$database->query("UPDATE admin_quote_answers_report SET answer_id='".$generated_answers_id_2."' WHERE id='".$generated_answers_id_2."'");
				
				self::$database->query("INSERT INTO admin_quote_answers_report(answer_id, quote_questionnaire_id, question_id, answer_content, answer_value) VALUES('0', '".self::$database->real_escape_string($_REQUEST["quote_id"])."', '".$generated_question_id."', 'Gold', '".$_REQUEST["add_answer_value_3"]."')");
				$generated_answers_id_3 = self::$database->insert_id;
				self::$database->query("UPDATE admin_quote_answers_report SET answer_id='".$generated_answers_id_3."' WHERE id='".$generated_answers_id_3."'");
				
				$generated_answers_id = $generated_answers_id_1.",".$generated_answers_id_2.",".$generated_answers_id_3;
				
				self::$database->query("UPDATE admin_quote_questionnaire SET questions_id='".$generated_question_id."', answer_value='".$generated_answers_id."' WHERE id='$generated_question_id'");

				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Saved!'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($generated_question_id, 'MENU OPTION', 'Added a new quote option to quote #'.$_REQUEST["quote_id"]);
						############### save logs ###############
						#########################################				
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Error!';
			}
			return $return_data;		
		}

		static public function br__edit_quote_answers_save()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT * FROM admin_quote_questionnaire WHERE quote_id='".self::$database->real_escape_string($_REQUEST["quote_id"])."' ORDER BY questions_asc_order ASC");
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				$total_service_fee = 0;
				
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_REQUEST["quote_id"], 'QUOTE', 'Updated quote menu option details Quote ID#'.$_REQUEST["quote_id"]);
						############### save logs ###############
						#########################################
				
				while ($r = $res->fetch_object())
				{
					$lead_answer = $r->answer_value;
					$lead_answer_arr = explode(',', $lead_answer);
					self::$database->query("UPDATE admin_quote_questionnaire SET questions_question_content='".$_REQUEST["edit_question_".$r->id]."' WHERE id='".$r->id."'");
					
					$ans = self::$database->query("SELECT * FROM admin_quote_answers_report WHERE quote_questionnaire_id='".self::$database->real_escape_string($_REQUEST["quote_id"])."' AND question_id='".$r->questions_id."' ORDER BY id ASC");
					if($ans->num_rows > 0)
					while ($r_ans = $ans->fetch_object())
					{
							foreach($lead_answer_arr as $lead_answer_arr_)
							{
								//if($lead_answer_arr_ == $r_ans->answer_id) 
								//{ 
									if($_REQUEST["edit_answer_value_".$r_ans->id]) $ans_ = 1;
									else $ans_ = 0;
									self::$database->query("UPDATE admin_quote_answers_report SET answer_value='".$ans_."' WHERE id='".$r_ans->id."'");
								//} 
							}
					}
					$i++;
				}

				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Saved!'; 
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Error!';
			}
			die();
			return $return_data;			
		}
		
		static public function br__edit_quote_admin_answers()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$return_data["description_of_work"] = '';
			$template = 'admin.questionnaire.edit.quote.answers';
			
			$res = self::$database->query("SELECT * FROM admin_quote_questionnaire WHERE quote_id='".self::$database->real_escape_string($_GET["quote_id"])."' ORDER BY questions_asc_order ASC");
			if($res->num_rows > 0)
			{
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_REQUEST["quote_id"], 'QUOTE', 'Updated quote ID#'.$_GET["quote_id"].' menu option answers.');
						############### save logs ###############
						#########################################

				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['question_content'] = $r->questions_question_content;
					$rdata[$i]['type'] = $r->questions_type;
					$rdata[$i]['asc_order'] = $r->questions_asc_order;
					$rdata[$i]['ans'] = "";
					$lead_answer = $r->answer_value;
					$lead_answer_arr = explode(',', $lead_answer);

					$ans = self::$database->query("SELECT * FROM admin_quote_answers_report WHERE quote_questionnaire_id='".self::$database->real_escape_string($_GET["quote_id"])."' AND question_id='".$r->questions_id."' ORDER BY id ASC");
					if($ans->num_rows > 0)
					while ($r_ans = $ans->fetch_object())
					{
							foreach($lead_answer_arr as $lead_answer_arr_)
							{
								if($lead_answer_arr_ == $r_ans->answer_id) 
								{ 
									$check_ = "";
									if($r_ans->answer_value <> 0) $check_ = " checked";
									$rdata[$i]['ans'] .= '
										<div class="form-floating mb-3">
                                        	<input type="checkbox" id="edit_answer_value_'.$r_ans->id.'" name="edit_answer_value_'.$r_ans->id.'"'.$check_.'> '.$r_ans->answer_content.'
										</div>
									';
								} 
							}
					}
					$i++;
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 

				$tplData = $return_data;
				$return_data["msg"] = self::renderTpl( $tplData, $template ) ;
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = self::renderTpl( $tplData, $template ) ;
			}
			return $return_data;			
		}
		
		static public function br__edit_quote_answers_delete()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT * FROM admin_quote_questionnaire WHERE quote_id='".self::$database->real_escape_string($_REQUEST["quote_id"])."' ORDER BY questions_asc_order ASC");
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				$total_service_fee_deduct = 0;
				while ($r = $res->fetch_object())
				{
					if($_REQUEST["delete_question_".$r->id])
					{
						self::$database->query("DELETE FROM admin_quote_questionnaire WHERE id='".$r->id."'");
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($r->id, 'QUOTE', 'Deleted quote ID#'.$_REQUEST["quote_id"].' menu option answers.');
						############### save logs ###############
						#########################################						
					}		
				}
				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Deleted!'; 
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Error!';
			}
			return $return_data;			
		}
		
		static public function br__save() 
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			if($_REQUEST["ctype"] == "ADMIN") 
				$ctype_ = "ADMIN";
			else 
				$ctype_ = "PUBLIC";			
						
			$set_ = "SET 
				customer_id = '".$_SESSION["br__customer_id"]."',
				question_content = '".self::$database->real_escape_string($_REQUEST["br__question_content"])."',
				type = '".self::$database->real_escape_string($_REQUEST["br__type"])."',
				asc_order = '".self::$database->real_escape_string($_REQUEST["br__asc_order"])."',
				content_type = '$ctype_',
				category_id = '".self::$database->real_escape_string($_REQUEST["br__category_id"])."'";
			
			$return_data["result"] = false; 
			if($_REQUEST["br__question_content"] == "" && $_REQUEST["br__type"] <> "Comment Box")
				$return_data["msg"] = 'Question is Required!'; 
			elseif($_REQUEST["br__type"] == "")
				$return_data["msg"] = 'Answer type is Required!'; 
			elseif($_REQUEST["br__category_id"] == "" || $_REQUEST["br__category_id"] == "0")
				$return_data["msg"] = 'Pricing model is Required!'; 				
			else
			{
				$res = self::$database->query("INSERT INTO ".self::$prefix."admin_questions ".$set_);
				$generated_question_id = self::$database->insert_id;
				self::$database->query("UPDATE ".self::$prefix."admin_questions SET asc_order_list='".$generated_question_id."' WHERE id='".$generated_question_id."'");
				if($res)
				{
					for($i = 0 ; $i < 3 ; $i++) 
					{
							$set_ = "SET 
								question_id = '".$generated_question_id."',
								answer_content = '".self::$database->real_escape_string($_REQUEST["br__answer_content_add".$i])."',
								answer_value = '".self::$database->real_escape_string($_REQUEST["br__answer_value_add".$i])."'"; 
							self::$database->query("INSERT INTO ".self::$prefix."admin_answers ".$set_);
					}
					$_SESSION['answer_add__add_otpions'] = array(); //reset
					
					$return_data["result"] = true; 
					$return_data["msg"] = 'Successfully Saved!'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save(self::$database->insert_id, 'MENU OPTION', 'Added menu option #'.self::$database->insert_id.'.');
						############### save logs ###############
						#########################################					
				}
				else
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Was not Successfully Saved!'; 
				}				
			}
			return $return_data;
		}

		static public function br__answers_add_save()
		{
			$return_data = array();
			$return_data["redirect"] = '';
				
			$return_data["result"] = false; 
			$return_data["msg"] = '<div class="alert alert-success" role="alert">Was not Successfully Saved!</div>'; 
					
			if(isset($_REQUEST["br__question_id"]))
			{
					$set_ = "SET 
						question_id = '".self::$database->real_escape_string($_REQUEST["br__question_id"])."',
						answer_content = '".self::$database->real_escape_string($_REQUEST["br__answer_content_add"])."',
						answer_value = '".self::$database->real_escape_string($_REQUEST["br__answer_value_add"])."'";

					self::$database->query("INSERT INTO ".self::$prefix."admin_answers ".$set_);

				$return_data["result"] = true; 
				$return_data["msg"] = '<div class="alert alert-success" role="alert">Successfully Saved!</div>'; 		

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save(self::$database->insert_id, 'MENU OPTION', 'Added menu option choices on option #'.$_REQUEST["br__question_id"].'.');
						############### save logs ###############
						#########################################						
			}
			return $return_data;
		}
		
		static public function br__answers_update()
		{
			$return_data = array();
			$return_data["redirect"] = '';
				
			$return_data["result"] = false; 
			$return_data["msg"] = '<div class="alert alert-success" role="alert">Was not Successfully Saved!</div>'; 
					
			$res = self::$database->query("SELECT id FROM admin_answers WHERE question_id='".self::$database->real_escape_string($_REQUEST["br__question_id"])."'");
			
			if($res->num_rows > 0)
			{
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$set_ = "SET 
						answer_content = '".self::$database->real_escape_string($_REQUEST["br__answer_content".$r->id])."',
						answer_value = '".self::$database->real_escape_string($_REQUEST["br__answer_value".$r->id])."'";

					self::$database->query("UPDATE ".self::$prefix."admin_answers ".$set_." WHERE id='".$r->id."'");
					$i++;
				}
				$return_data["result"] = true; 
				$return_data["msg"] = '<div class="alert alert-success" role="alert">Successfully Saved!</div>'; 				
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save('', 'MENU OPTION', 'Updated menu option choices on option #'.$_REQUEST["br__question_id"].'.');
						############### save logs ###############
						#########################################				
			}
			return $return_data;
		}
		
		static public function br__get_answers_add()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$template = 'admin.questionnaire.answers.add';
			
			$return_data["result"] = false; 
			$return_data["msg"] = self::renderTpl( $tplData, $template ) ;
			
			return $return_data;			
		}
		
		static public function br__answers_add__add_option_new()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$return_data["result"] = true; 
			
			$_SESSION['answer_add__add_otpions'] = array();
			
			if($_REQUEST["option_type"] == "Comment Box") 
			{
				$add_new = '
				<div class="row justify-content-start">
					<div class="col-4">
						<div class="form-floating mb-3">
							<input type="text" id="br__answer_value_add0" name="br__answer_value_add0" class="form-control" value="" data-bs-toggle="tooltip" data-bs-placement="top" title="Value"  />
							<label for="floatingInput">Value</label>
						</div>
					</div>
					<div class="col-8">
						<div class="form-floating mb-3">
							<input type="text" id="br__answer_content_add0" name="br__answer_content_add0" class="form-control" value="" data-bs-toggle="tooltip" data-bs-placement="top" title="Date Expire" placeholder="Answer"  />
							<label for="floatingInput">Answer (for customer only)</label>
						</div>								
					</div>
				</div>';				
			}
			else
			{
				if($_REQUEST["option_type"] == "Checkboxes") $option_type_ = "checkbox";
				if($_REQUEST["option_type"] == "Multiple Choice") $option_type_ = "radio";
				$add_new = '
				<div class="row justify-content-start">
					<div class="col-1"><input class="form-check-input" type="'.$option_type_.'" value="" disabled="disabled"></div>
					<div class="col-3">
						<div class="form-floating mb-3">
							<input type="text" id="br__answer_value_add0" name="br__answer_value_add0" class="form-control" value="'.$_REQUEST["br__answer_value_add0"].'" placeholder="Value" data-bs-toggle="tooltip" data-bs-placement="top" title="Value" />
							<label for="floatingInput">Value</label>
						</div>								
					</div>				
					<div class="col-6">
						<div class="form-floating mb-3">
							<input type="text" id="br__answer_content_add0" name="br__answer_content_add0" class="form-control" value="'.$_REQUEST["br__answer_content_add0"].'" placeholder="Enter answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter answer" />
							<label for="floatingInput">Enter answer</label>
						</div>						
					</div>
					<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="+" onclick="javascript: answers_add__add_option(); "></div>
					<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="-" onclick="javascript: answers_add__delete_option(0); "></div>
				</div>';
			}
			$add_new = '<p><span class="badge rounded-pill bg-info text-dark">ADD ANSWERS</span></p>'.$add_new;
			
			array_push($_SESSION['answer_add__add_otpions'],1);
			$return_data["msg"] = $add_new;
			
			return $return_data;
		}
		
		static public function br__answers_add__delete_option()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$return_data["result"] = true; 
			
			$_SESSION['answer_add__add_otpions'][$_REQUEST["delete_id"]] = 0;
			
			if($_REQUEST["option_type"] == "Checkboxes") $option_type_ = "checkbox";
			if($_REQUEST["option_type"] == "Multiple Choice") $option_type_ = "radio";
					
			for($i = 0 ; $i < count($_SESSION['answer_add__add_otpions']) ; $i++) 
			{
				if($_SESSION['answer_add__add_otpions'][$i])
				{
					$return_data["msg"] .= '
					<div class="row justify-content-start">
						<div class="col-1"><input class="form-check-input" type="'.$option_type_.'" value="" disabled="disabled"></div>
						<div class="col-3">
							<div class="form-floating mb-3">
								<input type="text" id="br__answer_value_add'.$i.'" name="br__answer_value_add'.$i.'" class="form-control" value="'.$_REQUEST["br__answer_value_add".$i].'" placeholder="Value" data-bs-toggle="tooltip" data-bs-placement="top" title="Value" />
								<label for="floatingInput">Value</label>
							</div>								
						</div>				
						<div class="col-6">
							<div class="form-floating mb-3">
								<input type="text" id="br__answer_content_add'.$i.'" name="br__answer_content_add'.$i.'" class="form-control" value="'.$_REQUEST["br__answer_content_add".$i].'" placeholder="Enter answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter answer" />
								<label for="floatingInput">Enter answer</label>
							</div>						
						</div>
						<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="+" onclick="javascript: answers_add__add_option(); "></div>
						<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="-" onclick="javascript: answers_add__delete_option('.$i.'); "></div>
					</div>';					
				}
			}
			$return_data["msg"] = '<p><span class="badge rounded-pill bg-info text-dark">ADD ANSWERS</span></p>'.$return_data["msg"];
			return $return_data;
		}		
		
		static public function br__answers_add__add_option()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$return_data["result"] = true; 

			if($_REQUEST["option_type"] == "Checkboxes") $option_type_ = "checkbox";
			if($_REQUEST["option_type"] == "Multiple Choice") $option_type_ = "radio";
			
			for($i = 0 ; $i < count($_SESSION['answer_add__add_otpions']) ; $i++) 
			{
				if($_SESSION['answer_add__add_otpions'][$i])
				{
					$return_data["msg"] .= '
					<div class="row justify-content-start">
						<div class="col-1"><input class="form-check-input" type="'.$option_type_.'" value="" disabled="disabled"></div>
						<div class="col-3">
							<div class="form-floating mb-3">
								<input type="text" id="br__answer_value_add'.$i.'" name="br__answer_value_add'.$i.'" class="form-control" value="'.$_REQUEST["br__answer_value_add".$i].'" placeholder="Answer value" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer value" />
								<label for="floatingInput">Value</label>
							</div>								
						</div>				
						<div class="col-6">
							<div class="form-floating mb-3">
								<input type="text" id="br__answer_content_add'.$i.'" name="br__answer_content_add'.$i.'" class="form-control" value="'.$_REQUEST["br__answer_content_add".$i].'" placeholder="Enter answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter answer" />
								<label for="floatingInput">Enter answer</label>
							</div>						
						</div>
						<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="+" onclick="javascript: answers_add__add_option(); "></div>
						<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="-" onclick="javascript: answers_add__delete_option('.$i.'); "></div>
					</div>';					
				}
			}

				$return_data["msg"] .= '
				<div class="row justify-content-start">
					<div class="col-1"><input class="form-check-input" type="'.$option_type_.'" value="" disabled="disabled"></div>
					<div class="col-3">
						<div class="form-floating mb-3">
							<input type="text" id="br__answer_value_add'.$i.'" name="br__answer_value_add'.$i.'" class="form-control" value="'.$_REQUEST["br__answer_value_add".$i].'" placeholder="Answer value" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer value" />
							<label for="floatingInput">Value</label>
						</div>								
					</div>				
					<div class="col-6">
						<div class="form-floating mb-3">
							<input type="text" id="br__answer_content_add'.$i.'" name="br__answer_content_add'.$i.'" class="form-control" value="'.$_REQUEST["br__answer_content_add".$i].'" placeholder="Enter answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter answer" />
							<label for="floatingInput">Enter answer</label>
						</div>						
					</div>
					<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="+" onclick="javascript: answers_add__add_option(); "></div>
					<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="-" onclick="javascript: answers_add__delete_option('.$i.'); "></div>
				</div>';
				
			$return_data["msg"] = '<p><span class="badge rounded-pill bg-info text-dark">ADD ANSWERS</span></p>'.$return_data["msg"];
			
			array_push($_SESSION['answer_add__add_otpions'],1);
			
			return $return_data;
		}		

		static public function br__get_answers()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$template = 'admin.questionnaire.answers';
			$res = self::$database->query("SELECT * FROM admin_answers WHERE question_id='".self::$database->real_escape_string($_REQUEST["br__question_id"])."' ORDER BY asc_order ASC");
			$rdata = array();
			if($res->num_rows > 0)
			{
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['question_id'] = $r->question_id;
					$rdata[$i]['answer_content'] = $r->answer_content;
					$rdata[$i]['answer_value'] = $r->answer_value;
					$rdata[$i]['answer_value_description'] = $r->answer_value_description;
					$rdata[$i]['asc_order'] = $r->asc_order;
					$i++;
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				
				//$return_data  = $profile->br__get_answers();
				$tplData = $return_data;
				$return_data["msg"] = self::renderTpl( $tplData, $template ) ;
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = self::renderTpl( $tplData, $template ) ;
			}
			return $return_data;			
		}
		
		
		static public function br__edit_quote_answers__add_new()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$res = self::$database->query("INSERT INTO admin_quote_questionnaire(questions_id, quote_id, answer_value, questions_question_content, questions_type, questions_asc_order) VALUES('0', '".self::$database->real_escape_string($_REQUEST["quote_id"])."', '".$_REQUEST["add_answer_value"]."', '".$_REQUEST["add_question"]."', 'Comment Box', '0')");
			$generated_question_id = self::$database->insert_id;

			if($generated_question_id > 0)
			{
				self::$database->query("INSERT INTO admin_quote_answers_report(answer_id, quote_questionnaire_id, question_id, answer_content, answer_value) VALUES('0', '".self::$database->real_escape_string($_REQUEST["quote_id"])."', '".$generated_question_id."', '".$_REQUEST["add_answer"]."', '".$_REQUEST["add_answer_value"]."')");
				self::$database->query("UPDATE admin_quote_questionnaire SET questions_id='".$generated_question_id."' WHERE id='$generated_question_id'");
			
				$res_quote_sf = self::$database->query("SELECT service_fee FROM quote_details WHERE id ='".self::$database->real_escape_string($_REQUEST["quote_id"])."' LIMIT 1");
				if($res_quote_sf->num_rows > 0)
				{
					$res_ = $res_quote_sf->fetch_object();
					$service_fee_ = $res_->service_fee;
					$service_fee_ = $service_fee_ + $_REQUEST["add_answer_value"];
					self::$database->query("UPDATE quote_details SET service_fee='$service_fee_' WHERE id='".self::$database->real_escape_string($_REQUEST["quote_id"])."' LIMIT 1");					
				}			
				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Saved!'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_REQUEST["quote_id"], 'QUOTE', 'Quote added menu option on quote #'.$_REQUEST["quote_id"].'.');
						############### save logs ###############
						#########################################				
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Error!';
			}
			return $return_data;			
		}	
		
		static public function br__edit_quote_answers()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$return_data["description_of_work"] = '';
			$template = 'admin.questionnaire.edit.quote.answers';
			
			$res = self::$database->query("SELECT * FROM admin_quote_questionnaire WHERE quote_id='".self::$database->real_escape_string($_GET["quote_id"])."' ORDER BY questions_asc_order ASC");
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['question_content'] = $r->questions_question_content;
					$rdata[$i]['type'] = $r->questions_type;
					$rdata[$i]['asc_order'] = $r->questions_asc_order;
					$rdata[$i]['ans'] = "";
					$lead_answer = $r->answer_value;
					$lead_answer_arr = explode(',', $lead_answer);

					$ans = self::$database->query("SELECT * FROM admin_quote_answers_report WHERE quote_questionnaire_id='".self::$database->real_escape_string($_GET["quote_id"])."' AND question_id='".$r->questions_id."' ORDER BY id ASC");
					if($ans->num_rows > 0)
					while ($r_ans = $ans->fetch_object())
					{
						if($r->questions_type == "Checkboxes")
						{
							foreach($lead_answer_arr as $lead_answer_arr_)
							{
								if($lead_answer_arr_ == $r_ans->answer_id) 
								{ 
									$rdata[$i]['ans'] .= '
										<div class="form-floating mb-3">
											<input type="text" class="form-control" id="edit_answer_'.$r_ans->id.'" name="edit_answer_'.$r_ans->id.'" value="'.$r_ans->answer_content.'" placeholder="Answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer" />
											<label for="floatingInput">Answer</label>
										</div>                                            
										<div class="form-floating mb-3">
											<input type="text" class="form-control" id="edit_answer_value_'.$r_ans->id.'" name="edit_answer_value_'.$r_ans->id.'" value="'.$r_ans->answer_value.'" placeholder="Answer value" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer value" />
											<label for="floatingInput">Answer Value</label>
										</div>
									';
								} 
							}
							
						}
						elseif($r->questions_type == "Comment Box")
						{
									$rdata[$i]['ans'] .= '
										<div class="form-floating mb-3">
											<input type="text" class="form-control" id="edit_answer_'.$r_ans->id.'" name="edit_answer_'.$r_ans->id.'" value="'.$r_ans->answer_content.'" placeholder="Answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer" />
											<label for="floatingInput">Answer</label>
										</div>                                            
										<div class="form-floating mb-3">
											<input type="text" class="form-control" id="edit_answer_value_'.$r_ans->id.'" name="edit_answer_value_'.$r_ans->id.'" value="'.$r_ans->answer_value.'" placeholder="Answer value" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer value" />
											<label for="floatingInput">Answer Value</label>
										</div>
									';							
						}
						else
						{
							if($lead_answer == $r_ans->answer_id) 
							{ 
									$rdata[$i]['ans'] .= '
										<div class="form-floating mb-3">
											<input type="text" class="form-control" id="edit_answer_'.$r_ans->id.'" name="edit_answer_'.$r_ans->id.'" value="'.$r_ans->answer_content.'" placeholder="Answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer" />
											<label for="floatingInput">Answer</label>
										</div>                                            
										<div class="form-floating mb-3">
											<input type="text" class="form-control" id="edit_answer_value_'.$r_ans->id.'" name="edit_answer_value_'.$r_ans->id.'" value="'.$r_ans->answer_value.'" placeholder="Answer value" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer value" />
											<label for="floatingInput">Answer Value</label>
										</div>
									';								
							}
						}
					}
					$i++;
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 

				$tplData = $return_data;
				$return_data["msg"] = self::renderTpl( $tplData, $template ) ;
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = self::renderTpl( $tplData, $template ) ;
			}
			return $return_data;			
		}	
		
		static public function br__get_quote_answers()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$return_data["description_of_work"] = '';
			$template = 'admin.questionnaire.quote.answers';
			
			$res_quote = self::$database->query("SELECT description_of_work FROM quote_details WHERE id ='".self::$database->real_escape_string($_GET["quote_id"])."' LIMIT 1");
			if($res_quote->num_rows > 0)
			{
				$res_ = $res_quote->fetch_object();
				$return_data['description_of_work'] = $res_->description_of_work;				
			}
			
			$res = self::$database->query("SELECT * FROM admin_quote_questionnaire WHERE quote_id='".self::$database->real_escape_string($_GET["quote_id"])."' ORDER BY questions_asc_order ASC");
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['question_content'] = $r->questions_question_content;
					$rdata[$i]['type'] = $r->questions_type;
					$rdata[$i]['asc_order'] = $r->questions_asc_order;
					$rdata[$i]['ans'] = "";
					$lead_answer = $r->answer_value;
					$lead_answer_arr = explode(',', $lead_answer);

					$ans = self::$database->query("SELECT * FROM admin_quote_answers_report WHERE quote_questionnaire_id='".self::$database->real_escape_string($_GET["quote_id"])."' AND question_id='".$r->questions_id."' ORDER BY id ASC");
					if($ans->num_rows > 0)
					while ($r_ans = $ans->fetch_object())
					{
						if($r->questions_type == "Checkboxes")
						{
							foreach($lead_answer_arr as $lead_answer_arr_)
							{
								if($lead_answer_arr_ == $r_ans->answer_id) 
								{ 
									$rdata[$i]['ans'] .= '
									  <font color="#007BFF">&#10132;</font>&nbsp;&nbsp;
									  '.$r_ans->answer_content.'&nbsp;(Value: '.$r_ans->answer_value.')<br />
									';
								} 
							}
							
						}
						elseif($r->questions_type == "Comment Box")
						{
							$rdata[$i]['ans'] .= '
                            	<font color="#007BFF">&#10132;</font>&nbsp;&nbsp;'.$lead_answer.'&nbsp;(Value: '.$r_ans->answer_value.')<br />
							';							
						}
						else
						{
							if($lead_answer == $r_ans->answer_id) 
							{ 
								$rdata[$i]['ans'] .= '
									<font color="#007BFF">&#10132;</font>&nbsp;&nbsp;'.$r_ans->answer_content.'&nbsp;(Value: '.$r_ans->answer_value.')<br />
								';
							}
						}
					}
					$i++;
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 

				$tplData = $return_data;
				$return_data["msg"] = self::renderTpl( $tplData, $template ) ;
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = self::renderTpl( $tplData, $template ) ;
			}
			return $return_data;			
		}		

		static public function br__questionnaire_lead_report()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT * FROM admin_questions WHERE customer_id='".$_SESSION["br__customer_id"]."' ORDER BY asc_order_list ASC");
			
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['customer_id'] = $r->customer_id;
					$rdata[$i]['question_content'] = $r->question_content;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['asc_order'] = $r->asc_order;
					
					$ans = self::$database->query("SELECT id FROM admin_answers WHERE question_id='".$r->id."'");
					$rdata[$i]['ans_counter'] = $ans->num_rows;
					
					$i++;
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;			
		}
		
		
		static public function br__dependants__listing()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$template = 'admin.questionnaire.dependants';
			
			$res = self::$database->query("SELECT * FROM questions WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type='PUBLIC' AND category_id='".$_REQUEST['category']."' ORDER BY asc_order_list ASC");
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$num = $i + 1;
					$rdata[$i]['optgroup'] .= '<optgroup label="Q'.$num.'# '.$r->question_content.'">';
					$ans_ = self::$database->query("SELECT id, answer_content FROM answers WHERE content_type='ACTIVE' AND question_id='".$r->id."'");
					if($ans_->num_rows > 0)
					{
						while ($r_ = $ans_->fetch_object())
						{
							$rdata[$i]['optgroup'] .= '<option value="'.$r_->id.'">'.$r_->answer_content.'</option>';
						}
					}
					$rdata[$i]['optgroup'] .= '</optgroup>';
					$i++;
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = self::renderTpl( $return_data, $template ) ;
				
				$res2 = self::$database->query("SELECT q.answer_content, qd.id, qd.action, qd.answer_id, q.question_id FROM admin_questions_dependant qd, answers q WHERE q.content_type='ACTIVE' AND qd.question_id = q.id AND qd.answer_id = '".self::$database->real_escape_string($_GET["aid"])."'");
				if($res2->num_rows > 0)
				{
					$rdata2 = array();
					$i = 0;
					while ($r = $res2->fetch_object())
					{
						$ans_ = self::$database->query("SELECT id, question_content FROM questions WHERE content_type <> 'DELETED' AND id='".$r->question_id."' LIMIT 1");
						if($ans_->num_rows > 0)
						{
							while ($r_ = $ans_->fetch_object())
							{
								$question_details = $r_->question_content;
							}
						}						
						
						if($r->action == "DISABLED") $disabled_enabled_clr = "secondary";
						else $disabled_enabled_clr = "success";
						$rdata2[$i]['optgroup'] .= '
						<li class="list-group-item">
							<input class="form-check-input me-1" type="checkbox" name="delete_question_dependant'.$r->id.'" id="delete_question_dependant'.$r->id.'" value="1" aria-label="...">
							'.$question_details.' <strong>&#8594;</strong> '.$r->answer_content.' <small class="text-muted"><span class="badge bg-'.$disabled_enabled_clr.'">'.$r->action.'</span></small>
						</li>';
						$i++;
					}				
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result_data2"] = $rdata2;
				$return_data["result"] = true; 
				$return_data["msg"] = self::renderTpl( $return_data, $template ) ;
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = self::renderTpl( $return_data, $template ) ;
			}
			return $return_data;			
		}	
		
		static public function br__dependants__add_new()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if(isset($_REQUEST["aid"]) && isset($_REQUEST["qid"]))
			{
				$res2 = self::$database->query("SELECT id FROM admin_questions_dependant WHERE question_id = '".self::$database->real_escape_string($_REQUEST["qid"])."' AND answer_id = '".self::$database->real_escape_string($_REQUEST["aid"])."' LIMIT 1");
				if($res2->num_rows > 0)
				{				
					$return_data["result"] = true; 
					$return_data["msg"] = 'Already added!'; 
				}	
				else
				{				
					$set_ = "SET 
					question_id = '".self::$database->real_escape_string($_REQUEST["qid"])."',
					answer_id = '".self::$database->real_escape_string($_REQUEST["aid"])."',
					action = '".self::$database->real_escape_string($_REQUEST["dependants_add_new_action"])."'";
					self::$database->query("INSERT INTO ".self::$prefix."admin_questions_dependant ".$set_);

							#########################################
							############### save logs ###############
							$log_ = new br__logs();
							$log_->br__set_db(self::$database);	
							$log_->br__save($_REQUEST["qid"], 'MENU OPTION', 'Added menu option dependant on option ID#'.$_REQUEST["qid"].'.');
							############### save logs ###############
							#########################################

					$return_data["result_data"] = $rdata;
					$return_data["result"] = true; 
					$return_data["msg"] = 'Successfully saved!'; 
				}	
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Fields are required!'; 
			}
			return $return_data;		
		}	
							
		static public function br__delete_selected_admin_questionnaire()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if(isset($_REQUEST["id"]))
			{
				self::$database->query("DELETE FROM ".self::$prefix."admin_questions WHERE id='".self::$database->real_escape_string($_REQUEST["id"])."' AND customer_id='".$_SESSION["br__customer_id"]."'");
				$return_data["result"] = true; 
				$return_data["msg"] = "
				<div class='alert alert-success' role='alert'>
				  Successfully deleted!
				</div>				
				"; 		

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_REQUEST["id"], 'MENU OPTION', 'Deleted menu option ID#'.$_REQUEST["id"].'.');
						############### save logs ###############
						#########################################							
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = "
				<div class='alert alert-warning' role='alert'>
				  Missing ID!
				</div>				
				"; 					
			}
			return $return_data;		
		}

		static public function br__dependants__delete()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if(isset($_REQUEST["aid"]))
			{
				$res2 = self::$database->query("SELECT id FROM admin_questions_dependant WHERE answer_id = '".self::$database->real_escape_string($_REQUEST["aid"])."'");
				if($res2->num_rows > 0)
				{
					while ($r = $res2->fetch_object())
					{
							if(isset($_REQUEST["delete_question_dependant".$r->id]))
							{
								self::$database->query("DELETE FROM ".self::$prefix."admin_questions_dependant WHERE id='".$r->id."'");
								
								#########################################
								############### save logs ###############
								$log_ = new br__logs();
								$log_->br__set_db(self::$database);	
								$log_->br__save($r->id, 'MENU OPTION', 'Deleted menu option dependants ID#'.$r->id.'.');
								############### save logs ###############
								#########################################									
							}
					}
					$return_data["result"] = true; 
					$return_data["msg"] = 'Successfully deleted!'; 					
				}
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Missing answer ID!'; 
			}
			return $return_data;		
		}
		
		static public function br__dependants__show_hide()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if(isset($_REQUEST["aid"]))
			{
				$res2 = self::$database->query("SELECT question_id, action, answer_id FROM admin_questions_dependant WHERE answer_id = '".self::$database->real_escape_string($_REQUEST["aid"])."'");
				if($res2->num_rows > 0)
				{
					$rdata2 = array();
					$i = 0;
					$data_to_show_hide = "";
					$data_to_show_hide_action = "";
					while ($r = $res2->fetch_object())
					{
						if($i == 0) 
						{
							$data_to_show_hide .= $r->answer_id;
							$data_to_show_hide_action .= $r->action;
						}
						else 
						{
							$data_to_show_hide .= ','.$r->answer_id;
							$data_to_show_hide_action .= ','.$r->action;
						}
						$i++;
					}
					$return_data["result_data"] = '';
					$return_data["result"] = true; 
					$return_data["qids"] = $data_to_show_hide;
					$return_data["ctions"] = $data_to_show_hide_action;
					$return_data["redirect"] = $return_data["ctions"];
					$return_data["msg"] = $return_data["qids"]; 
				}
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Missing question ID!'; 
			}
			return $return_data;		
		}		
							
		static public function br__questionnaire_answers_update__move()
		{
			$return_data = array();
			$return_data["redirect"] = '?page=br__admin_questionnaire&action=report&ctype='.$_REQUEST["ctype"];
			$service_fee_total = 0;
			$return_data["result_data"] = NULL;

			$res2 = self::$database->query("SELECT id, asc_order_list FROM admin_questions WHERE asc_order_list='".self::$database->real_escape_string($_REQUEST["move_id"])."' OR asc_order_list='".self::$database->real_escape_string($_REQUEST["selected_id"])."'");
			if($res2->num_rows > 0)
			{
					while ($r2 = $res2->fetch_object())
					{
						if($_REQUEST["move_id"] == $r2->asc_order_list)
						{
							$move_id__qid = $r2->id;
						} elseif($_REQUEST["selected_id"] == $r2->asc_order_list)
						{
							$selected_id__qid = $r2->id;
						}
					}
					$res = self::$database->query("UPDATE admin_questions SET asc_order_list='".self::$database->real_escape_string($_REQUEST["selected_id"])."' WHERE id='".$move_id__qid."'");
					$res = self::$database->query("UPDATE admin_questions SET asc_order_list='".self::$database->real_escape_string($_REQUEST["move_id"])."' WHERE id='".$selected_id__qid."'");

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save('', 'MENU OPTION', 'Moved menu options.');
						############### save logs ###############
						#########################################						
			}
			
			if($res)
			{
				$return_data["result"] = true; 
				$return_data["msg"] = '<div class="d-inline p-2 bg-success text-white">&#10004;</div>'; 
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = '<div class="d-inline p-2 bg-danger text-white">&#10006;</div>'; 
			}
			return $return_data;
		}
		
		static public function br__questionnaire_quote_save()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$service_fee_total = 0;
			$res = self::$database->query("SELECT * FROM admin_questions WHERE customer_id='".self::$database->real_escape_string($_GET["customer_id"])."'");

			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$all_pick_answer = "";
					$ans = self::$database->query("SELECT id, answer_content, answer_value FROM admin_answers WHERE question_id='".$r->id."' ORDER BY id ASC");
					if($ans->num_rows > 0)
					{
						$question_type = "";
						$is_exist_value = false;
						while ($r_ans = $ans->fetch_object())
						{
							$is_exist = self::$database->query("SELECT id FROM admin_quote_questionnaire WHERE questions_id='".$r->id."' AND quote_id='".self::$database->real_escape_string($_GET["quote_id"])."' LIMIT 1");
							if($is_exist->num_rows > 0)
							{
								$is_exist_value = true;
							}
							
							if($r->type == "Checkboxes")
							{
								$question_type = "Checkboxes";
								//if(isset($_REQUEST["answer".$r_ans->id]))
								//{
									$all_pick_answer .= $r_ans->id.",";
									if($is_exist_value)
									{
										//do nothing
									}
									else
									{
										$qa = self::$database->query("INSERT INTO admin_quote_answers_report(answer_id, quote_questionnaire_id, question_id, answer_content, answer_value) VALUES('".$r_ans->id."', '".self::$database->real_escape_string($_GET["quote_id"])."', '".$r->id."', '".$r_ans->answer_content."', '".$r_ans->answer_value."')");
									}									
									
								//}
							}
						}
						if($question_type == "Checkboxes")
						{
							if($is_exist_value)
							{
								$qq = self::$database->query("UPDATE admin_quote_questionnaire SET answer_value='".$all_pick_answer."' WHERE questions_id='".$r->id."' AND quote_id='".self::$database->real_escape_string($_GET["quote_id"])."'");
							}
							else
							{
								$qq = self::$database->query("INSERT INTO admin_quote_questionnaire(questions_id, quote_id, answer_value, questions_question_content, questions_type, questions_asc_order) VALUES('".$r->id."', '".self::$database->real_escape_string($_GET["quote_id"])."', '".$all_pick_answer."', '".$r->question_content."', '".$r->type."', '".$r->asc_order."')");
							}
						}
					}
					$i++;
				}				
				
				$res_quote = self::$database->query("SELECT public_code FROM quote_details WHERE id ='".self::$database->real_escape_string($_GET["quote_id"])."' LIMIT 1");
				if($res_quote->num_rows > 0)
				{
					$res_ = $res_quote->fetch_object();
					$public_code_ = $res_->public_code;				
				}
				
				$return_data["redirect"] = '?page=br__quote_page&action=info&id='.$_GET["quote_id"].'&c='.$public_code_;
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Successfully Saved!'; 
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;			
		}		
		
		static public function br__questionnaire_quote_report()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$return_data["description_of_work"] = '';


			$res_quote = self::$database->query("SELECT description_of_work FROM quote_details WHERE id ='".self::$database->real_escape_string($_GET["quote_id"])."' LIMIT 1");
			if($res_quote->num_rows > 0)
			{
				$res_ = $res_quote->fetch_object();
				$return_data['description_of_work'] = $res_->description_of_work;				
			}
			
			$res = self::$database->query("SELECT * FROM admin_questions WHERE customer_id='".self::$database->real_escape_string($_GET["customer_id"])."' ORDER BY asc_order_list ASC");
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['customer_id'] = $r->customer_id;
					$rdata[$i]['question_content'] = $r->question_content;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['asc_order'] = $r->asc_order;
					$rdata[$i]['ans'] = "";
					
					$ans = self::$database->query("SELECT id, answer_content, answer_value FROM admin_answers WHERE question_id='".$r->id."' ORDER BY id ASC");
					if($ans->num_rows > 0)
					while ($r_ans = $ans->fetch_object())
					{
							$chk_status = ""; 

							if($r_ans->answer_value == 1) { $chk_status = " checked"; }
							$rdata[$i]['ans'] .= '
							<div class="form-check">
							  <input class="form-check-input" type="checkbox" value="1" onclick="javascript: dependants_container__show_hide('.$r->id.'); " id="answer'.$r_ans->id.'" name="answer'.$r_ans->id.'" '.$chk_status.'>
							  <label class="form-check-label" for="flexCheckDefault">'.$r_ans->answer_content.'</label>
							</div>
							';							
					}
					$i++;
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;			
		}		

		static public function br__get_details()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$rdata = array();
			$rdata2 = array();



			$category_query = " AND category_id='".$_REQUEST["category"]."'";
			if($_REQUEST["ctype"] == "ADMIN") 
			{
				$ctype_ = "ADMIN";
				$res = self::$database->query("SELECT * FROM admin_questions WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_'".$category_query." ORDER BY asc_order_list ASC");
			}
			else 
			{	
				$ctype_ = "PUBLIC";
				$res = self::$database->query("SELECT * FROM admin_questions WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_'".$category_query." ORDER BY asc_order_list ASC");


				########### save default questionnaire ##################################
				/*
				if($res->num_rows == 0)
				{

					$ctype_ = "ADMIN";
					$res2 = self::$database->query("SELECT * FROM admin_questions WHERE content_type = '$ctype_' ORDER BY asc_order_list ASC");
					while ($r = $res2->fetch_object())
					{
						//save questions
						$set_ = "SET 
							customer_id = '".$_SESSION["br__customer_id"]."',
							question_content = '".$r->question_content."',
							type = '".$r->type."',
							asc_order = '".$r->asc_order."',
							content_type = 'PUBLIC'";

							$res = self::$database->query("INSERT INTO ".self::$prefix."admin_questions ".$set_);
							$generated_question_id = self::$database->insert_id;
							self::$database->query("UPDATE ".self::$prefix."admin_questions SET asc_order_list='".$generated_question_id."' WHERE id='".$generated_question_id."'");
						//end
								
						$ans = self::$database->query("SELECT id, answer_content, answer_value FROM admin_answers WHERE question_id='".$r->id."' ORDER BY id ASC");
						if($ans->num_rows > 0)
						{
							$counter = 0;
							while ($r_ans = $ans->fetch_object())
							{
								//save answeres
								$set_ = "SET 
									question_id = '".$generated_question_id."',
									answer_content = '".$r_ans->answer_content."',
									answer_value = '".$r_ans->answer_value."'"; 
									self::$database->query("INSERT INTO ".self::$prefix."admin_answers ".$set_);
								//end
							}
						}
					}
					$ctype_ = "PUBLIC";
					$res = self::$database->query("SELECT * FROM admin_questions WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_' ORDER BY asc_order_list ASC");
				}
				*/
				########### end ##################################	
			}



											//get category options
											$rdata[0]['category_options'] = "";
											$category_each_options = array();
											$dep2 = self::$database->query("SELECT id, question_content FROM questions_category WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='".$ctype_."' ORDER BY asc_order_list ASC");
											if($dep2->num_rows > 0)
											{
												$t = 0;
												while ($r_dep2 = $dep2->fetch_object())
												{
													$category_each_options[$t]["id"] = $r_dep2->id;
													$category_each_options[$t]["question_content"] = $r_dep2->question_content;

													if($_REQUEST["category"] == $r_dep2->id)
														$rdata[0]['category_options'] = $rdata[0]['category_options']."<option value='".$r_dep2->id."' selected>".$r_dep2->question_content."</option>";
													else
														$rdata[0]['category_options'] = $rdata[0]['category_options']."<option value='".$r_dep2->id."'>".$r_dep2->question_content."</option>";

													$t++;
												}
											}
											//end


			if($res->num_rows > 0)
			{
				$res2 = self::$database->query("SELECT menu_option1, menu_option2, menu_option3 FROM admin WHERE customer_id='".$_SESSION["br__customer_id"]."' LIMIT 1");
				if($res2->num_rows > 0)
				{
					$x = 0;
					while ($r2 = $res2->fetch_object())
					{
						$rdata2[$x]['menu_option1'] = $r2->menu_option1;
						$rdata2[$x]['menu_option2'] = $r2->menu_option2;
						$rdata2[$x]['menu_option3'] = $r2->menu_option3;
						
						$menu_option_arr[0] = $r2->menu_option1;
						$menu_option_arr[1] = $r2->menu_option2;
						$menu_option_arr[2] = $r2->menu_option3;
					}
				}
				

				$i = 0;
				while ($r = $res->fetch_object())
				{
					$_SESSION['answer_update__add_options'.$r->id] = array();
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['asc_order_list'] = $r->asc_order_list;
					$rdata[$i]['customer_id'] = $r->customer_id;
					$rdata[$i]['question_content'] = $r->question_content;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['asc_order'] = $r->asc_order;
					$rdata[$i]['ans'] = "";

							$category_each_options_selected = "";
							for($v=0; $v<count($category_each_options); $v++)
							{
								if($category_each_options[$v]["id"] == $r->category_id)
									$category_each_options_selected .= "<option value='".$category_each_options[$v]["id"]."' selected>".$category_each_options[$v]["question_content"]."</option>";
								else
									$category_each_options_selected .= "<option value='".$category_each_options[$v]["id"]."'>".$category_each_options[$v]["question_content"]."</option>";
							}
							$rdata[$i]['category_id'] = $category_each_options_selected;

					$ans = self::$database->query("SELECT id, answer_content, answer_value FROM admin_answers WHERE question_id='".$r->id."' ORDER BY id ASC");
					if($ans->num_rows > 0)
					{
						$counter = 0;
						while ($r_ans = $ans->fetch_object())
						{
								$note = "";
								$chk_status = ""; 
								$is_selected = "";
								if($r_ans->answer_value == 1) { $is_selected = " checked"; }
								$rdata[$i]['ans'] .= $note.'
									<div class="col-sm-4">
										<input type="hidden" id="answer_id_'.$r->id.$counter.'" name="answer_id_'.$r->id.$counter.'" value="'.$r_ans->id.'" />
										<input type="hidden" id="br__answer_content_add'.$r->id.$counter.'" name="br__answer_content_add'.$r->id.$counter.'" value="'.$r_ans->answer_content.'" />
										<input class="form-check-input" id="br__answer_value_add'.$r->id.$counter.'" name="br__answer_value_add'.$r->id.$counter.'" type="checkbox" value="1"'.$is_selected.'> '.$menu_option_arr[$counter].'&nbsp;&nbsp;
									</div>';
								
							array_push($_SESSION['answer_update__add_options'.$r->id],1);
							$counter++;
						}
						$rdata[$i]['ans'] = '
						<p><span class="badge rounded-pill bg-info text-dark">OPTIONS</span></p>
						<div class="row justify-content-start" style="padding: 30px;">
							'.$rdata[$i]['ans'].'
						</div>';
					}
					$i++;
				}
				
				$return_data["result_data"] = $rdata;
				$return_data["result_options"] = $rdata2;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 
			}
			else
			{
					$res2 = self::$database->query("SELECT menu_option1, menu_option2, menu_option3 FROM admin WHERE customer_id='".$_SESSION["br__customer_id"]."' LIMIT 1");
					if($res2->num_rows > 0)
					{
						$x = 0;
						while ($r2 = $res2->fetch_object())
						{
							$rdata2[$x]['menu_option1'] = $r2->menu_option1;
							$rdata2[$x]['menu_option2'] = $r2->menu_option2;
							$rdata2[$x]['menu_option3'] = $r2->menu_option3;
							
							$menu_option_arr[0] = $r2->menu_option1;
							$menu_option_arr[1] = $r2->menu_option2;
							$menu_option_arr[2] = $r2->menu_option3;
						}
						$return_data["result_data"] = $rdata;
						$return_data["result_options"] = $rdata2;						
					}
					
				$return_data["result_data"] = $rdata;
				$return_data["result_options"] = $rdata2;
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;				
		}		
		
		static public function br__answers_update__add_option() 
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$return_data["result"] = true; 

			if($_REQUEST["option_type"] == "Checkboxes") $option_type_ = "checkbox"; 
			if($_REQUEST["option_type"] == "Multiple Choice") $option_type_ = "radio";
			
			for($i = 0 ; $i < count($_SESSION['answer_update__add_options'.$_REQUEST["selected_question_id"]]) ; $i++) 
			{
				if($_SESSION['answer_update__add_options'.$_REQUEST["selected_question_id"]][$i])
				{
					$return_data["msg"] .= '
					<input type="hidden" id="answer_id_'.$_REQUEST["selected_question_id"].$i.'" name="answer_id_'.$_REQUEST["selected_question_id"].$i.'" value="1" />
					<div class="row justify-content-start">
						<div class="col-1"><input class="form-check-input" type="'.$option_type_.'" value="" disabled="disabled"></div>
						<div class="col-3">
							<div class="form-floating mb-3">
								<input type="text" id="br__answer_value_add'.$_REQUEST["selected_question_id"].$i.'" name="br__answer_value_add'.$_REQUEST["selected_question_id"].$i.'" class="form-control" value="'.$_REQUEST["br__answer_value_add".$_REQUEST["selected_question_id"].$i].'" placeholder="Value" data-bs-toggle="tooltip" data-bs-placement="top" title="Value" />
								<label for="floatingInput">Value</label>
							</div>								
						</div>				
						<div class="col-6">
							<div class="form-floating mb-3">
								<input type="text" id="br__answer_content_add'.$_REQUEST["selected_question_id"].$i.'" name="br__answer_content_add'.$_REQUEST["selected_question_id"].$i.'" class="form-control" value="'.$_REQUEST["br__answer_content_add".$_REQUEST["selected_question_id"].$i].'" placeholder="Enter answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter answer" />
								<label for="floatingInput">Enter answer</label>
							</div>						
						</div>
						<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="+" onclick="javascript: answers_update__add_option('.$_REQUEST["selected_question_id"].','.$i.',\''.$_REQUEST["option_type"].'\'); "></div>
						<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="-" onclick="javascript: answers_update__delete_option('.$_REQUEST["selected_question_id"].','.$i.',\''.$_REQUEST["option_type"].'\'); "></div>
					</div>';					
				}
			}

				$return_data["msg"] .= '
				<input type="hidden" id="answer_id_'.$_REQUEST["selected_question_id"].$i.'" name="answer_id_'.$_REQUEST["selected_question_id"].$i.'" value="0" />
				<div class="row justify-content-start">
					<div class="col-1"><input class="form-check-input" type="'.$option_type_.'" value="" disabled="disabled"></div>
					<div class="col-3">
						<div class="form-floating mb-3">
							<input type="text" id="br__answer_value_add'.$_REQUEST["selected_question_id"].$i.'" name="br__answer_value_add'.$_REQUEST["selected_question_id"].$i.'" class="form-control" value="'.$_REQUEST["br__answer_value_add".$_REQUEST["selected_question_id"].$i].'" placeholder="Value" data-bs-toggle="tooltip" data-bs-placement="top" title="Value" />
							<label for="floatingInput">Value</label>
						</div>								
					</div>				
					<div class="col-6">
						<div class="form-floating mb-3">
							<input type="text" id="br__answer_content_add'.$_REQUEST["selected_question_id"].$i.'" name="br__answer_content_add'.$_REQUEST["selected_question_id"].$i.'" class="form-control" value="'.$_REQUEST["br__answer_content_add".$_REQUEST["selected_question_id"].$i].'" placeholder="Enter answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter answer" />
							<label for="floatingInput">Enter answer</label>
						</div>						
					</div>
					<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="+" onclick="javascript: answers_update__add_option('.$_REQUEST["selected_question_id"].','.$i.',\''.$_REQUEST["option_type"].'\'); "></div>
					<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="-" onclick="javascript: answers_update__delete_option('.$_REQUEST["selected_question_id"].','.$i.',\''.$_REQUEST["option_type"].'\'); "></div>
				</div>';
				
			$return_data["msg"] = '<p><span class="badge rounded-pill bg-info text-dark">ADD ANSWERS</span></p>'.$return_data["msg"];
			
			array_push($_SESSION['answer_update__add_options'.$_REQUEST["selected_question_id"]],1);
			
			return $return_data;
		}	
		
		static public function br__answers_update__save_all_changes()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if($_REQUEST["ctype"] == "ADMIN") $ctype_ = "ADMIN"; else $ctype_ = "PUBLIC";
			$res = self::$database->query("SELECT id FROM admin_questions WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type='$ctype_' AND category_id='".self::$database->real_escape_string($_REQUEST["category"])."' ORDER BY asc_order_list ASC");
			
			//$res = self::$database->query("SELECT id FROM admin_questions WHERE customer_id='".$_SESSION["br__customer_id"]."' ORDER BY asc_order_list ASC");
			if($res->num_rows > 0)
			{
					$rdata = array();
					$i = 0;
					while ($r = $res->fetch_object())
					{
						if($_REQUEST["a"] == "delete")
						{
							if(isset($_REQUEST["br__delete".$r->id]))
							{
								self::$database->query("DELETE FROM ".self::$prefix."admin_questions WHERE id='".$r->id."'");
								self::$database->query("DELETE FROM ".self::$prefix."admin_answers WHERE question_id='".$r->id."'");
							}
						}
						else
						{						
							self::$database->query("UPDATE ".self::$prefix."admin_questions SET question_content='".self::$database->real_escape_string($_REQUEST["br__question_content".$r->id])."', type='".self::$database->real_escape_string($_REQUEST["br__type".$r->id])."', asc_order='".self::$database->real_escape_string($_REQUEST["br__asc_order".$r->id])."', category_id='".self::$database->real_escape_string($_REQUEST["br__category_id".$r->id])."' WHERE id='".$r->id."'");
							self::$database->query("DELETE FROM ".self::$prefix."admin_answers WHERE question_id='".$r->id."'");
							
									for($y = 0 ; $y < count($_SESSION['answer_update__add_options'.$r->id]); $y++) 
									{
										if($_SESSION['answer_update__add_options'.$r->id][$y])
										{
											$set_ = "SET 
												question_id = '".$r->id."',
												answer_content = '".self::$database->real_escape_string($_REQUEST["br__answer_content_add".$r->id.$y])."',
												answer_value = '".self::$database->real_escape_string($_REQUEST["br__answer_value_add".$r->id.$y])."'";
												self::$database->query("INSERT INTO ".self::$prefix."admin_answers ".$set_);
										}
									}
						}
						$i++;
					}

				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'You changes has been successfully saved!'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save('', 'MENU OPTION', 'Updated menu options.');
						############### save logs ###############
						#########################################				
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;	
		}			
		
		static public function br__answers_update__add_option_new()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$return_data["result"] = true; 
			
			$_SESSION['answer_update__add_options'.$_REQUEST["selected_question_id"]] = array();
			
			if($_REQUEST["option_type"] == "Comment Box") 
			{
				$add_new = '
				<input type="hidden" id="answer_id_'.$_REQUEST["selected_question_id"].'0" value="0" />
				<div class="row justify-content-start">
					<div class="col-4">
						<div class="form-floating mb-3">
							<input type="text" id="br__answer_value_add'.$_REQUEST["selected_question_id"].'0" name="br__answer_value_add'.$_REQUEST["selected_question_id"].'0" class="form-control" value="" placeholder="Value" data-bs-toggle="tooltip" data-bs-placement="top" title="Value" />
							<label for="floatingInput">Value</label>
						</div>
					</div>
					<div class="col-8">
						<div class="form-floating mb-3">
							<input type="text" id="br__answer_content_add'.$_REQUEST["selected_question_id"].'0" name="br__answer_content_add'.$_REQUEST["selected_question_id"].'0" class="form-control" value="" placeholder="Answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer"  />
							<label for="floatingInput">Answer (for customer only)</label>
						</div>								
					</div>
				</div>';				
			}
			else
			{
				if($_REQUEST["option_type"] == "Checkboxes") $option_type_ = "checkbox";
				if($_REQUEST["option_type"] == "Multiple Choice") $option_type_ = "radio";
				$add_new = '
				<input type="hidden" id="answer_id_'.$_REQUEST["selected_question_id"].'0" value="0" />
				<div class="row justify-content-start">
					<div class="col-1"><input class="form-check-input" type="'.$option_type_.'" value="" disabled="disabled"></div>
					<div class="col-3">
						<div class="form-floating mb-3">
							<input type="text" id="br__answer_value_add'.$_REQUEST["selected_question_id"].'0" name="br__answer_value_add'.$_REQUEST["selected_question_id"].'0" class="form-control" value="" placeholder="Value" data-bs-toggle="tooltip" data-bs-placement="top" title="Value" />
							<label for="floatingInput">Value</label>
						</div>								
					</div>
					<div class="col-5">
						<div class="form-floating mb-3">
							<input type="text" id="br__answer_content_add'.$_REQUEST["selected_question_id"].'0" name="br__answer_content_add'.$_REQUEST["selected_question_id"].'0" class="form-control" value="" placeholder="Enter answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter answer" />
							<label for="floatingInput">Enter answer</label>
						</div>
					</div>
					<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="+" onclick="javascript: answers_update__add_option('.$_REQUEST["selected_question_id"].',0,\''.$_REQUEST["option_type"].'\'); "></div>
					<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="-" onclick="javascript: answers_update__delete_option('.$_REQUEST["selected_question_id"].',0,\''.$_REQUEST["option_type"].'\'); "></div>
				</div>';
			}
			$add_new = '<p><span class="badge rounded-pill bg-info text-dark">ADD ANSWERS</span></p>'.$add_new;
			
			array_push($_SESSION['answer_update__add_options'.$_REQUEST["selected_question_id"]],1);
			$return_data["msg"] = $add_new;
			
			return $return_data;
		}		
		
		static public function br__answers_update__delete_option()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$return_data["result"] = true; 

			$_SESSION['answer_update__add_options'.$_REQUEST["selected_question_id"]][$_REQUEST["delete_id"]] = 0;
			
			if($_REQUEST["option_type"] == "Checkboxes") $option_type_ = "checkbox";
			if($_REQUEST["option_type"] == "Multiple Choice") $option_type_ = "radio";
			
			for($i = 0 ; $i < count($_SESSION['answer_update__add_options'.$_REQUEST["selected_question_id"]]) ; $i++) 
			{
				if($_SESSION['answer_update__add_options'.$_REQUEST["selected_question_id"]][$i])
				{
					$return_data["msg"] .= '
					<input type="hidden" id="answer_id_'.$_REQUEST["selected_question_id"].$i.'" name="answer_id_'.$_REQUEST["selected_question_id"].$i.'" value="0" />
					<div class="row justify-content-start">
						<div class="col-1"><input class="form-check-input" type="'.$option_type_.'" value="" disabled="disabled"></div>
						<div class="col-3">
							<div class="form-floating mb-3">
								<input type="text" id="br__answer_value_add'.$_REQUEST["selected_question_id"].$i.'" name="br__answer_value_add'.$_REQUEST["selected_question_id"].$i.'" class="form-control" value="'.$_REQUEST["br__answer_value_add".$_REQUEST["selected_question_id"].$i].'" placeholder="Value" data-bs-toggle="tooltip" data-bs-placement="top" title="Value" />
								<label for="floatingInput">Value</label>
							</div>								
						</div>				
						<div class="col-6">
							<div class="form-floating mb-3">
								<input type="text" id="br__answer_content_add'.$_REQUEST["selected_question_id"].$i.'" name="br__answer_content_add'.$_REQUEST["selected_question_id"].$i.'" class="form-control" value="'.$_REQUEST["br__answer_content_add".$_REQUEST["selected_question_id"].$i].'" placeholder="Enter answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter answer" />
								<label for="floatingInput">Enter answer</label>
							</div>						
						</div>
						<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="+" onclick="javascript: answers_update__add_option('.$_REQUEST["selected_question_id"].','.$i.',\''.$_REQUEST["option_type"].'\'); "></div>
						<div class="col-1"><input type="button" class="btn btn-outline-secondary" value="-" onclick="javascript: answers_update__delete_option('.$_REQUEST["selected_question_id"].','.$i.',\''.$_REQUEST["option_type"].'\'); "></div>
					</div>';					
				}
			}
			$return_data["msg"] = '<p><span class="badge rounded-pill bg-info text-dark">ADD ANSWERS</span></p>'.$return_data["msg"];
						
			return $return_data;
		}
		
		public static function smartquote( $value, $valType = "" ) 
		{
			if ( empty( $value ) && ! is_numeric( $value ) ) 
				return "NULL";
			elseif ( empty( $value ) && is_numeric( $value ) ) 
				return 0;
			else 
			{
				if ( get_magic_quotes_gpc() ) 
				{
					$value = stripslashes( $value );
				}
				if ( ! is_numeric( $value ) ) 
				{
					if ( ( empty( $valType ) ) || ( $valType == 'MYSQL_STRING' ) )  
					{
						$value = "'" . self::$database->real_escape_string( trim( htmlspecialchars_decode( $value, ENT_QUOTES ) ) ) . "'";
					}
				} 
				else 
				{
					if ( $valType == 'MYSQL_STRING' ) 
					{
						$value = "'" . self::$database->real_escape_string( trim( htmlspecialchars_decode( $value, ENT_QUOTES ) ) ) . "'";
					}
				}

				return $value;
			}
		}
		
		static public function renderTpl( $data, $templateFile ) 
		{
			
			if ( ! in_array( $templateFile, self::$validTemplates ) ) 
				$templateFile = self::$defaultTemplate;
			if ( is_array( $data ) ) 
				extract( $data );

			ob_start();
			require self::$tplPath . '/' . $templateFile . '.php';

			return ob_get_clean();
		}


		public static function passBack( $response, $responseMsg, $redirect = null ) 
		{
			header( "HTTP/1.1 200 OK" );
			header( 'Content-Type: application/json; charset=utf-8' );
			header( 'Cache-Control: no-cache, must-revalidate' );
			header( 'Expires: Mon, 26 Jul 1997 05:00:00 GMT' );

			$return = json_encode(
				array(
					'response'         => $response,
					'response_message' => $responseMsg,
					'redirect'         => $redirect
				)
			);
			echo $return;
			die();
		}		
	}
