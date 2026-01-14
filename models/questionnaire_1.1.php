<?php
	class br__questionnaire
	{
		static protected $prefix = '';  
		static protected $database = '';
		static protected $url;
		static protected $path;
		static protected $tplPath;
		static protected $validTemplates = array( 'questionnaire', 'questionnaire.answers', 'questionnaire.answers.add', 'questionnaire.quote.report', 'questionnaire.quote.answers', 'questionnaire.dependants', 'questionnaire.edit.quote.answers','questionnaire.dependants.add-rule' );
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
		 
		 

		static public function br__questionnaire_quote_save()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$service_fee_total = 0;
			$res_temp = self::$database->query("SELECT * FROM questions WHERE customer_id='".self::$database->real_escape_string($_GET["customer_id"])."' AND content_type='PUBLIC' AND category_id='".$_REQUEST["category"]."'");
			//echo "SELECT * FROM questions WHERE customer_id='".self::$database->real_escape_string($_GET["customer_id"])."' AND content_type='PUBLIC' AND category_id='".$_REQUEST["category"]."'"; die();
			
			//START: validate required
			if($res_temp->num_rows > 0)
			{
				while ($r_temp = $res_temp->fetch_object())
				{
					$is_answered = 0;
					$ans_temp = self::$database->query("SELECT id, answer_content, answer_value FROM answers WHERE content_type = 'ACTIVE' AND question_id='".$r_temp->id."' ORDER BY id ASC");
					if($ans_temp->num_rows > 0)
					{
						$question_type = "";
						while ($r_ans = $ans_temp->fetch_object())
						{
							
							if($r_temp->type == "Checkboxes")
							{
								if(isset($_REQUEST["answer".$r_ans->id]))
								{
									$is_answered = 1;
								}
							}
							elseif($r_temp->type == "Inputboxes")
							{
								if(isset($_REQUEST["answer".$r_ans->id]))
								{
									$is_answered = 1;
								}
							}							
							elseif($r_temp->type == "Comment Box")
							{
								if(isset($_REQUEST["answer".$r_ans->id]))
								{
									$is_answered = 1;
								}							
							}
							else
							{
								if(isset($_REQUEST["answer_opt".$r_temp->id]))
								{
									$is_answered = 1;
								}
							}
						}
					}
					
					if($r_temp->required)
					{
						if($is_answered == 0)
						{
							$return_data["result"] = false; 
							$return_data["msg"] = 'Please complete all required questions!'; 
							return $return_data;
						}
					}
				}
			}			
			//ENDED: validate required
			$res = self::$database->query("SELECT * FROM questions WHERE customer_id='".self::$database->real_escape_string($_GET["customer_id"])."' AND content_type='PUBLIC' AND category_id='".$_REQUEST["category"]."'");
			
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$all_pick_answer = "";
					$ans = self::$database->query("SELECT id, answer_content, answer_value FROM answers WHERE content_type = 'ACTIVE' AND question_id='".$r->id."' ORDER BY id ASC");
					if($ans->num_rows > 0)
					{
						$question_type = "";
						$is_exist_value = false;
						self::$database->query("DELETE FROM quote_questionnaire WHERE questions_id='".$r->id."' AND quote_id='".self::$database->real_escape_string($_GET["quote_id"])."'");
						//self::$database->query("DELETE FROM quote_answers_report WHERE questions_id='".$r->id."' AND quote_id='".self::$database->real_escape_string($_GET["quote_id"])."'"); 
						self::$database->query("DELETE FROM quote_answers_report WHERE question_id='".$r->id."'"); //removes s 
						
						while ($r_ans = $ans->fetch_object())
						{
							//$is_exist = self::$database->query("SELECT id FROM quote_questionnaire WHERE questions_id='".$r->id."' AND quote_id='".self::$database->real_escape_string($_GET["quote_id"])."' LIMIT 1");
							//if($is_exist->num_rows > 0)
							//{
							//	$is_exist_value = true;
							//}
							
							if($r->type == "Checkboxes")
							{
								$question_type = "Checkboxes";
								if(isset($_REQUEST["answer".$r_ans->id]))
								{
									$all_pick_answer .= $r_ans->id.",";
									//if($is_exist_value)
									//{
										//do nothing
									//}
									//else
									//{
										
										$service_fee_total = $service_fee_total + $r_ans->answer_value;
										$qa = self::$database->query("INSERT INTO quote_answers_report(answer_id, quote_questionnaire_id, question_id, answer_content, answer_value) VALUES('".$r_ans->id."', '".self::$database->real_escape_string($_GET["quote_id"])."', '".$r->id."', '".$r_ans->answer_content."', '".$r_ans->answer_value."')");
									//}									
								}
							}							
							elseif($r->type == "Inputboxes")
							{
								$question_type = "Inputboxes";
								if(isset($_REQUEST["answer".$r_ans->id]) && $_REQUEST["answer_input".$r_ans->id] <> "")
								{
									$all_pick_answer .= $r_ans->id.",";
									//if($is_exist_value)
									//{
										//do nothing
									//}
									//else
									//{
										$minimum_ = $r->minimum;
										$answer_input_ = $_REQUEST["answer_input".$r_ans->id];
										
											$answer_value_ = $r_ans->answer_value;
											
											$temp_total = $answer_input_ * $answer_value_;
											if($temp_total < $minimum_) 
											{
												$service_fee_total = $service_fee_total + $minimum_;
											}
											else
											{
												$service_fee_total = $service_fee_total + $temp_total;
											}
											$qa = self::$database->query("INSERT INTO quote_answers_report(answer_id, quote_questionnaire_id, question_id, answer_content, answer_value, inputboxes_value) VALUES('".$r_ans->id."', '".self::$database->real_escape_string($_GET["quote_id"])."', '".$r->id."', '".$r_ans->answer_content."', '".$r_ans->answer_value."', '".$_REQUEST["answer_input".$r_ans->id]."')");
									//}									
								}
							}
							elseif($r->type == "Comment Box")
							{
								if(isset($_REQUEST["answer".$r_ans->id]))
								{
									//if($is_exist_value)
									//{
									//	$qq = self::$database->query("UPDATE quote_questionnaire SET answer_value='".$_REQUEST["answer".$r_ans->id]."' WHERE questions_id='".$r->id."' AND quote_id='".self::$database->real_escape_string($_GET["quote_id"])."'");
									//}
									//else
									//{
										$qq = self::$database->query("INSERT INTO quote_questionnaire(questions_id, quote_id, answer_value, questions_question_content, questions_type, questions_asc_order) VALUES('".$r->id."', '".self::$database->real_escape_string($_GET["quote_id"])."', '".$_REQUEST["answer".$r_ans->id]."', '".$r->question_content."', '".$r->type."', '".$r->asc_order."')");
										$qa = self::$database->query("INSERT INTO quote_answers_report(answer_id, quote_questionnaire_id, question_id, answer_content, answer_value) VALUES('".$r_ans->id."', '".self::$database->real_escape_string($_GET["quote_id"])."', '".$r->id."', '".$_REQUEST["answer".$r_ans->id]."', '".$r_ans->answer_value."')");
										$service_fee_total = $service_fee_total + $r_ans->answer_value;
									//}
								}							
							}
							else
							{
								
								if(isset($_REQUEST["answer_opt".$r->id]))
								{
									if($_REQUEST["answer_opt".$r->id] == $r_ans->id)
									{
										//if($is_exist_value)
										//{
										//	$qq = self::$database->query("UPDATE quote_questionnaire SET answer_value='".$_REQUEST["answer_opt".$r->id]."' WHERE questions_id='".$r->id."' AND quote_id='".self::$database->real_escape_string($_GET["quote_id"])."'");
										//}
										//else
										//{
											$qq = self::$database->query("INSERT INTO quote_questionnaire(questions_id, quote_id, answer_value, questions_question_content, questions_type, questions_asc_order) VALUES('".$r->id."', '".self::$database->real_escape_string($_GET["quote_id"])."', '".$_REQUEST["answer_opt".$r->id]."', '".$r->question_content."', '".$r->type."', '".$r->asc_order."')");	
											$qa = self::$database->query("INSERT INTO quote_answers_report(answer_id, quote_questionnaire_id, question_id, answer_content, answer_value) VALUES('".$_REQUEST["answer_opt".$r->id]."', '".self::$database->real_escape_string($_GET["quote_id"])."', '".$r->id."', '".$r_ans->answer_content."', '".$r_ans->answer_value."')");
											$service_fee_total = $service_fee_total + $r_ans->answer_value;
										//}
									}
								}
							}
						}
						if($question_type == "Checkboxes") 
						{
							$qq = self::$database->query("INSERT INTO quote_questionnaire(questions_id, quote_id, answer_value, questions_question_content, questions_type, questions_asc_order, minimum) VALUES('".$r->id."', '".self::$database->real_escape_string($_GET["quote_id"])."', '".$all_pick_answer."', '".$r->question_content."', '".$r->type."', '".$r->asc_order."', '".$r->minimum."')");
						}
						elseif($question_type == "Inputboxes") 
						{
								$qq = self::$database->query("INSERT INTO quote_questionnaire(questions_id, quote_id, answer_value, questions_question_content, questions_type, questions_asc_order, minimum) VALUES('".$r->id."', '".self::$database->real_escape_string($_GET["quote_id"])."', '".$all_pick_answer."', '".$r->question_content."', '".$r->type."', '".$r->asc_order."', '".$r->minimum."')");
						}		
					}
					$i++;
				}

				
				self::$database->query("UPDATE quote_details SET service_fee='".$service_fee_total."' WHERE id='".self::$database->real_escape_string($_GET["quote_id"])."'");
				
				$res_quote = self::$database->query("SELECT public_code, lead_id FROM quote_details WHERE id ='".self::$database->real_escape_string($_GET["quote_id"])."' LIMIT 1");
				if($res_quote->num_rows > 0)
				{
					$res_ = $res_quote->fetch_object();
					$public_code_ = $res_->public_code;
					$lead_id_ = $res_->lead_id;
				}
				
				
				
				//START: add menu options
				$res5 = self::$database->query("SELECT * FROM admin_questions WHERE customer_id='".self::$database->real_escape_string($_GET["customer_id"])."' AND content_type='PUBLIC' AND category_id='".$_REQUEST["category"]."'");
				//echo "SELECT * FROM admin_questions WHERE customer_id='".self::$database->real_escape_string($_GET["customer_id"])."' AND content_type='PUBLIC' AND category_id='".$_REQUEST["category"]."'"; die();
				if($res5->num_rows > 0)
				{
					while ($r5 = $res5->fetch_object())
					{
						$all_pick_answer = "";
						$ans5 = self::$database->query("SELECT id, answer_content, answer_value FROM admin_answers WHERE question_id='".$r5->id."' ORDER BY id ASC");
						if($ans5->num_rows > 0)
						{
							$question_type = "";
							$is_exist_value = false;
							while ($r_ans5 = $ans5->fetch_object())
							{
								$is_exist = self::$database->query("SELECT id FROM admin_quote_questionnaire WHERE questions_id='".$r5->id."' AND quote_id='".self::$database->real_escape_string($_GET["quote_id"])."' LIMIT 1");
								if($is_exist->num_rows > 0)
								{
									$is_exist_value = true;
								}
								
								if($r5->type == "Checkboxes")
								{
									$question_type = "Checkboxes";
									//if(isset($_REQUEST["answer".$r_ans->id]))
									//{
										$all_pick_answer .= $r_ans5->id.",";
										if($is_exist_value)
										{
											//do nothing
										}
										else
										{
											$qa = self::$database->query("INSERT INTO admin_quote_answers_report(answer_id, quote_questionnaire_id, question_id, answer_content, answer_value) VALUES('".$r_ans5->id."', '".self::$database->real_escape_string($_GET["quote_id"])."', '".$r5->id."', '".$r_ans5->answer_content."', '".$r_ans5->answer_value."')");
										}									
										
									//}
								}
								elseif($r5->type == "Inputboxes")
								{
									$question_type = "Inputboxes";
									//if(isset($_REQUEST["answer".$r_ans->id]))
									//{
										$all_pick_answer .= $r_ans5->id.",";
										if($is_exist_value)
										{
											//do nothing
										}
										else
										{
											$qa = self::$database->query("INSERT INTO admin_quote_answers_report(answer_id, quote_questionnaire_id, question_id, answer_content, answer_value) VALUES('".$r_ans5->id."', '".self::$database->real_escape_string($_GET["quote_id"])."', '".$r5->id."', '".$r_ans5->answer_content."', '".$r_ans5->answer_value."')");
										}									
										
									//}
								}								
							}
							if($question_type == "Checkboxes" || $question_type == "Inputboxes")
							{
								if($is_exist_value)
								{
									$qq = self::$database->query("UPDATE admin_quote_questionnaire SET answer_value='".$all_pick_answer."' WHERE questions_id='".$r5->id."' AND quote_id='".self::$database->real_escape_string($_GET["quote_id"])."'");
								}
								else
								{
									$qq = self::$database->query("INSERT INTO admin_quote_questionnaire(questions_id, quote_id, answer_value, questions_question_content, questions_type, questions_asc_order) VALUES('".$r5->id."', '".self::$database->real_escape_string($_GET["quote_id"])."', '".$all_pick_answer."', '".$r5->question_content."', '".$r5->type."', '".$r5->asc_order_list."')");
								}
							}
						}
					}				
				}				
				//ENDED: add menu options
				

			
				
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_REQUEST["quote_id"], 'PRICING', 'Updated the pricing quote ID#'.$_REQUEST["quote_id"].'.');
						############### save logs ###############
						#########################################

				if($_REQUEST["sub_action"]=="public")
				{
					#################################################################
					#################################################################
					################ send lead email confirmation ###################
					$res_lead = self::$database->query("SELECT email FROM lead_details WHERE id ='".$lead_id_."' LIMIT 1");
					if($res_lead->num_rows > 0)
					{
						$res_ = $res_lead->fetch_object();
						$email = $res_->email;				
					}

					if($email <> "")
					{
						$email_msg = "
						<p>Hi ".$_REQUEST["br__first_name"].",</p>
						<p>Your assessment has been sucessfully submitted. Please click the link below or copy and paste it on browser:</p>
						<p>
						<a href=\"".$_SESSION["portal_setup__site_url_setup"]."/?page=br__quote_page&action=register-confirm-email&c=".$public_code_."\">".$_SESSION["portal_setup__site_url_setup"]."/?page=br__quote_page&action=register-confirm-email&c=".$public_code_."</a>
						</p><br />
						<p>Thanks,<br />
						".$_SESSION["portal_setup__company_name"]."</p>";
						$subject = $_SESSION["portal_setup__company_name"]." - Email Confirmation";
						$headers  = 'MIME-Version: 1.0' . "\r\n";			
						$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";			
						$headers .= "From: ".$_SESSION["portal_setup__email__sender_default"]; 
						mail($email,$subject,$email_msg,$headers);
					}	
					############################# end ###############################
					#################################################################
					#################################################################	

					$return_data["redirect"] = '?page=br__quote_page&action=register-ty-page&id='.$_GET["quote_id"].'&c='.$public_code_;
				}
				else
				{
					$return_data["redirect"] = '?page=br__quote_page&action=info&id='.$_GET["quote_id"].'&c='.$public_code_; 
				}
				//$return_data["redirect"] = '?page=br__quote_page&action=info&id='.$_GET["quote_id"].'&c='.$public_code_; //'?page=br__admin_questionnaire&action=quote-questionnaire&quote_id='.$_GET["quote_id"].'&customer_id='.$_GET["customer_id"].'&c='.$public_code_;
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Successfully Saved!'; 
			}
			else
			{
				$return_data["result_data"] = $rdata;
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;			
		}	


		static public function br__admin_sort()
		{
			$ids = $_REQUEST['ids'];
			$arr = explode(',',$ids);
			for($i=1;$i<=count($arr);$i++)
			{
				if($arr[$i-1] <> "undefined") { self::$database->query("UPDATE questions SET asc_order_list = ".$i." WHERE id = ".$arr[$i-1]); }
			}
		}

		
		static public function br__dependants__add_rule_listing()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$template = 'questionnaire.dependants.add-rule';

			if($_REQUEST["ctype"] == "ADMIN") 
				$ctype_ = "ADMIN";
			else 
				$ctype_ = "PUBLIC";


											//get category options
											//$ctype_ = "PUBLIC";
											$return_data['category_options'] = "";
											$category_each_options = array();
											$dep2 = self::$database->query("SELECT id, question_content FROM questions_category WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='".$ctype_."' ORDER BY asc_order_list ASC");
											if($dep2->num_rows > 0)
											{
												$t = 0;
												while ($r_dep2 = $dep2->fetch_object())
												{
													$category_each_options[$t]["id"] = $r_dep2->id;
													$category_each_options[$t]["question_content"] = $r_dep2->question_content;

													if($_REQUEST["br__category_id_add_rule"] == $r_dep2->id)
														$return_data['category_options'] = $return_data['category_options']."<option value='".$r_dep2->id."' selected>".$r_dep2->question_content."</option>";
													else
														$return_data['category_options'] = $return_data['category_options']."<option value='".$r_dep2->id."'>".$r_dep2->question_content."</option>";

													$t++;
												}
											}
											//end


											//get questions
											$res2 = self::$database->query("SELECT id, question_content FROM questions WHERE content_type <> 'DELETED' AND category_id = '".$_REQUEST["br__category_id_add_rule"]."' AND content_type='$ctype_' AND customer_id='".$_SESSION["br__customer_id"]."'");			
											if($res2->num_rows > 0)
											{
												$t = 0;
												while ($r_dep2 = $res2->fetch_object())
												{
													if($_REQUEST["br__question_id_add_rule"] == $r_dep2->id)
														$return_data['question_options'] = $return_data['question_options']."<option value='".$r_dep2->id."' selected>".$r_dep2->question_content."</option>";
													else
														$return_data['question_options'] = $return_data['question_options']."<option value='".$r_dep2->id."'>".$r_dep2->question_content."</option>";
													$t++;
												}
											}
											//end


											//get answers
											$res3 = self::$database->query("SELECT id, answer_content FROM answers WHERE question_id = '".$_REQUEST["br__question_id_add_rule"]."'");			
											if($res3->num_rows > 0)
											{
												$t = 0;
												while ($r_dep3 = $res3->fetch_object())
												{
													if($_REQUEST["br__answer_id_add_rule"] == $r_dep3->id)
														$return_data['answers_options'] = $return_data['answers_options']."<option value='".$r_dep3->id."' selected>".$r_dep3->answer_content."</option>";
													else
														$return_data['answers_options'] = $return_data['answers_options']."<option value='".$r_dep3->id."'>".$r_dep3->answer_content."</option>";
													$t++;
												}
											}
											//end											


											//get questions hide
											$res4 = self::$database->query("SELECT id, question_content FROM questions WHERE content_type <> 'DELETED' AND category_id = '".$_REQUEST["br__category_id_add_rule"]."' AND content_type='$ctype_' AND customer_id='".$_SESSION["br__customer_id"]."'");			
											if($res4->num_rows > 0)
											{
												$t = 0;
												while ($r_dep4 = $res4->fetch_object())
												{
													if($_REQUEST["br__question_id_hide_add_rule"] == $r_dep4->id)
														$return_data['question_hide_options'] = $return_data['question_hide_options']."<option value='".$r_dep4->id."' selected>".$r_dep4->question_content."</option>";
													else
														$return_data['question_hide_options'] = $return_data['question_hide_options']."<option value='".$r_dep4->id."'>".$r_dep4->question_content."</option>";
													$t++;
												}
											}
											$res5 = self::$database->query("SELECT id, question_content FROM admin_questions WHERE content_type <> 'DELETED' AND category_id = '".$_REQUEST["br__category_id_add_rule"]."' AND content_type='$ctype_' AND customer_id='".$_SESSION["br__customer_id"]."'");			
											if($res5->num_rows > 0)
											{
												$t = 0;
												while ($r_dep5 = $res5->fetch_object())
												{
													if($_REQUEST["br__question_id_hide_add_rule"] == $r_dep5->id)
														$return_data['question_hide_options_menu_item'] = $return_data['question_hide_options_menu_item']."<option value='".$r_dep5->id."' selected>".$r_dep5->question_content."</option>";
													else
														$return_data['question_hide_options_menu_item'] = $return_data['question_hide_options_menu_item']."<option value='".$r_dep5->id."'>".$r_dep5->question_content."</option>";
													$t++;
												}
											}											
											//end


			$res = self::$database->query("SELECT * FROM questions WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type='$ctype_' AND category_id='".$_REQUEST['category']."' AND content_type <> 'DELETED'  ORDER BY asc_order_list ASC");

			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$num = $i + 1;
					$rdata[$i]['optgroup'] .= '<option value="'.$r->id.'">Q'.$numm.'# '.$r->question_content.'</option>';
					$i++;
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = self::renderTpl( $return_data, $template ) ;
				
				$res2 = self::$database->query("SELECT q.question_content, qd.id, qd.action, qd.question_id  FROM questions_dependant qd, questions q WHERE q.content_type <> 'DELETED' AND q.category_id <> '0' AND q.content_type='$ctype_' AND qd.question_id = q.id AND qd.answer_id = '".self::$database->real_escape_string($_REQUEST["aid"])."' AND q.customer_id='".$_SESSION["br__customer_id"]."'");
				if($res2->num_rows > 0)
				{
					$rdata2 = array();
					$i = 0;
					while ($r = $res2->fetch_object())
					{
						if($r->action == "DISABLED") $disabled_enabled_clr = "secondary";
						else $disabled_enabled_clr = "success";
						$rdata2[$i]['optgroup'] .= '
						<li class="list-group-item">
							<input class="form-check-input me-1" type="checkbox" name="delete_question_dependant'.$r->id.'" id="delete_question_dependant'.$r->id.'" value="1" aria-label="...">
							'.$r->question_content.' <small class="text-muted"><span class="badge bg-'.$disabled_enabled_clr.'">'.$r->action.'</span></small>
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
				$return_data["result_data"] = $rdata;
				$return_data["result"] = false; 
				$return_data["msg"] = self::renderTpl( $return_data, $template ) ;
			}
			return $return_data;			
		}

		static public function br__get_details_dependency()
		{
			$return_data = array();
			$rdata = array();
			$return_data["redirect"] = '';

			$res = self::$database->query("SELECT a.answer_content, a.question_id, a.id as answer_id, qd.question_id as hide, qd.id as selected_dependency_id, qd.type FROM questions_dependant qd, answers a WHERE qd.category_id = '".$_REQUEST['category']."' AND a.id=qd.answer_id AND qd.customer_id='".$_SESSION["br__customer_id"]."'");

			if($res->num_rows > 0)
			{
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['question_id'] = $r->question_id;
					$rdata[$i]['answer_id'] = $r->answer_id;
					$rdata[$i]['question_content'] = $r->question_content;
					$rdata[$i]['answer_content'] = $r->answer_content;
					$rdata[$i]['hide_content_id'] = $r->hide;
					$rdata[$i]['selected_dependency_id'] = $r->selected_dependency_id;
					$rdata[$i]['type'] = $r->type;

					$rdata[$i]['hide_content'] = "";
					if($r->type == "Questions")
					{
						$dep3 = self::$database->query("SELECT question_content FROM questions WHERE id='".$r->hide."' LIMIT 1");
						if($dep3->num_rows > 0)
						{
							while ($r_dep3 = $dep3->fetch_object())
							{
								$rdata[$i]['hide_content'] = $r_dep3->question_content;
							}
						}	
					}
					elseif($r->type == "Menu Item")
					{
						$dep4 = self::$database->query("SELECT question_content FROM admin_questions WHERE id='".$r->hide."' LIMIT 1");
						if($dep4->num_rows > 0)
						{
							while ($r_dep4 = $dep4->fetch_object())
							{
								$rdata[$i]['hide_content'] = $r_dep4->question_content;
							}
						}	
					}


					$dep4 = self::$database->query("SELECT c.id as category_id, q.question_content, c.question_content as question_content_cat FROM questions q, questions_category c WHERE q.category_id=c.id AND q.id='".$r->question_id."' LIMIT 1");
					if($dep4->num_rows > 0)
					{
						while ($r_dep4 = $dep4->fetch_object())
						{
							$rdata[$i]['question_content'] = $r_dep4->question_content;
							$rdata[$i]['question_content_cat'] = $r_dep4->question_content_cat;
							$rdata[$i]['category_id'] = $r_dep4->category_id;
						}
					}		
					$i++;
				}
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 
			}
			else
			{
				$return_data["result_data"] = $rdata;
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;				
		}	


		static public function br__reset_to_default()
		{
			$return_data = array();
			$return_data["redirect"] = ''; 

				########### save default questionnaire ##################################
				$ctype_ = "PUBLIC";
				$res = self::$database->query("UPDATE questions SET content_type='DELETED' WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_'");
				$res = self::$database->query("UPDATE questions_category SET content_type='DELETED' WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_'");
				$ctype_ = "ADMIN";
				

					$res2 = self::$database->query("SELECT * FROM questions WHERE content_type = '$ctype_' ORDER BY asc_order_list ASC");
					while ($r = $res2->fetch_object())
					{
						//save questions
						$set_ = "SET 
							customer_id = '".$_SESSION["br__customer_id"]."',
							question_content = '".$r->question_content."',
							type = '".$r->type."',
							asc_order = '".$r->asc_order."',
							content_type = 'PUBLIC',
							required = '".$r->required."',
							category_id = '".$r->category_id."'";

							$res = self::$database->query("INSERT INTO ".self::$prefix."questions ".$set_);
							$generated_question_id = self::$database->insert_id;
							self::$database->query("UPDATE ".self::$prefix."questions SET asc_order_list='".$generated_question_id."' WHERE id='".$generated_question_id."'");
						//end
								
						$ans = self::$database->query("SELECT id, answer_content, answer_value FROM answers WHERE content_type = 'ACTIVE' AND question_id='".$r->id."' ORDER BY id ASC");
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
									self::$database->query("INSERT INTO ".self::$prefix."answers ".$set_);
									$generated_answer_id = self::$database->insert_id;
								//end	
								
								
								//save dependency
								$dep = self::$database->query("SELECT id, question_id, answer_id, action FROM questions_dependant WHERE answer_id='".$r_ans->id."'");
								if($dep->num_rows > 0)
								{
									while ($r_dep = $dep->fetch_object())
									{
										//save answeres
										$set_ = "SET 
											question_id = '".$generated_question_id."',
											answer_id = '".$generated_answer_id."',
											action = '".$r_dep->action."'"; 
											self::$database->query("INSERT INTO ".self::$prefix."questions_dependant ".$set_);
										//end	
									}
								}								
								//end
							}
						}
					}


					$res3 = self::$database->query("SELECT * FROM questions_category WHERE content_type = '$ctype_' ORDER BY asc_order_list ASC");
					while ($r3 = $res3->fetch_object())
					{
						//save questions
						$set3_ = "SET 
							customer_id = '".$_SESSION["br__customer_id"]."',
							question_content = '".$r3->question_content."',
							content_type = 'PUBLIC'";

							$res = self::$database->query("INSERT INTO ".self::$prefix."questions_category ".$set3_);
							$generated_question_id3 = self::$database->insert_id;
							self::$database->query("UPDATE ".self::$prefix."questions_category SET asc_order_list='".$generated_question_id3."' WHERE id='".$generated_question_id3."'");
							self::$database->query("UPDATE ".self::$prefix."questions SET category_id='".$generated_question_id3."' WHERE customer_id='".$_SESSION["br__customer_id"]."' AND category_id='".$r3->id."'");
						//end
					}					

					$return_data["result_data"] = $rdata;
					$return_data["result"] = true; 
					$return_data["msg"] = 'Successfully resetted!'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save('', 'PRICING', 'Resetted to default.');
						############### save logs ###############
						#########################################

				return $return_data;				
		}
		
		
		static public function br__delete_selected_dependency()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if(isset($_REQUEST["id"]))
			{
				self::$database->query("DELETE FROM ".self::$prefix."questions_dependant WHERE id='".self::$database->real_escape_string($_REQUEST["id"])."' AND customer_id='".$_SESSION["br__customer_id"]."'");
				$return_data["result"] = true; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_REQUEST["id"], 'DEPENDENCY', 'Deleted ID#'.$_REQUEST["id"].'.');
						############### save logs ###############
						#########################################

				$return_data["msg"] = "
				<div class='alert alert-success' role='alert'>
				  Successfully deleted!
				</div>				
				"; 					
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

		static public function br__delete_selected_questionnaire()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if(isset($_REQUEST["id"]))
			{
				self::$database->query("UPDATE ".self::$prefix."questions SET content_type='DELETED' WHERE id='".self::$database->real_escape_string($_REQUEST["id"])."' AND customer_id='".$_SESSION["br__customer_id"]."'");
				$return_data["result"] = true; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_REQUEST["id"], 'PRICING', 'Deleted question ID#'.$_REQUEST["id"].'.');
						############### save logs ###############
						#########################################

				$return_data["msg"] = "
				<div class='alert alert-success' role='alert'>
				  Successfully deleted!
				</div>				
				"; 					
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
		
		static public function br__edit_quote_answers_delete()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT * FROM quote_questionnaire WHERE quote_id='".self::$database->real_escape_string($_REQUEST["quote_id"])."' ORDER BY questions_asc_order ASC");
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				$total_service_fee_deduct = 0;
				while ($r = $res->fetch_object())
				{
					if($_REQUEST["delete_question_".$r->id])
					{
						self::$database->query("DELETE FROM quote_questionnaire WHERE id='".$r->id."'");
					
							$lead_answer = $r->answer_value;
							$lead_answer_arr = explode(',', $lead_answer);
							self::$database->query("UPDATE quote_questionnaire SET questions_question_content='".$_REQUEST["edit_question_".$r->id]."' WHERE id='".$r->id."'");
							
							$ans = self::$database->query("SELECT * FROM quote_answers_report WHERE quote_questionnaire_id='".self::$database->real_escape_string($_REQUEST["quote_id"])."' AND question_id='".$r->questions_id."' ORDER BY id ASC");
							if($ans->num_rows > 0)
							while ($r_ans = $ans->fetch_object())
							{
								if($r->questions_type == "Checkboxes")
								{
									foreach($lead_answer_arr as $lead_answer_arr_)
									{
										if($lead_answer_arr_ == $r_ans->answer_id) 
										{ 
											$total_service_fee_deduct = $total_service_fee_deduct + $r_ans->answer_value;
										} 
									}
									
								}
								elseif($r->questions_type == "Comment Box")
								{
									$total_service_fee_deduct = $total_service_fee_deduct + $r_ans->answer_value;
								}
								else
								{
									if($lead_answer == $r_ans->answer_id) 
									{ 
										$total_service_fee_deduct = $total_service_fee_deduct + $r_ans->answer_value;
									}
								}
							}
							$i++;
					}	

							#########################################
							############### save logs ###############
							$log_ = new br__logs();
							$log_->br__set_db(self::$database);	
							$log_->br__save($_REQUEST["quote_id"], 'PRICING', 'Deleted pricing answer on quote ID#'.$_REQUEST["quote_id"].'.');
							############### save logs ###############
							#########################################							
				}
				self::$database->query("UPDATE quote_details SET service_fee='$total_service_fee_deduct' WHERE id='".self::$database->real_escape_string($_REQUEST["quote_id"])."' LIMIT 1");
				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Deleted!'; 
			}
			else
			{
				$return_data["result_data"] = $rdata;
				$return_data["result"] = false; 
				$return_data["msg"] = 'Error!';
			}
			return $return_data;			
		}
		
		static public function br__edit_quote_answers_save()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT * FROM quote_questionnaire WHERE quote_id='".self::$database->real_escape_string($_REQUEST["quote_id"])."' ORDER BY questions_asc_order ASC");
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				$total_service_fee = 0;
				
				self::$database->query("INSERT INTO ".self::$prefix."quote_activity SET customer_id = '".$_SESSION["br__customer_id"]."', quote_id='".self::$database->real_escape_string($_REQUEST["quote_id"])."', notes='Updated price options details.'");
				
				while ($r = $res->fetch_object())
				{
					$lead_answer = $r->answer_value;
					$lead_answer_arr = explode(',', $lead_answer);
					self::$database->query("UPDATE quote_questionnaire SET questions_question_content='".$_REQUEST["edit_question_".$r->id]."' WHERE id='".$r->id."'");
					
					$ans = self::$database->query("SELECT * FROM quote_answers_report WHERE quote_questionnaire_id='".self::$database->real_escape_string($_REQUEST["quote_id"])."' AND question_id='".$r->questions_id."' ORDER BY id ASC");
					if($ans->num_rows > 0)
					while ($r_ans = $ans->fetch_object())
					{
						if($r->questions_type == "Checkboxes")
						{
							foreach($lead_answer_arr as $lead_answer_arr_)
							{
								if($lead_answer_arr_ == $r_ans->answer_id) 
								{ 
									$total_service_fee = $total_service_fee + $_REQUEST["edit_answer_value_".$r_ans->id];
									self::$database->query("UPDATE quote_answers_report SET answer_content='".$_REQUEST["edit_answer_".$r_ans->id]."', answer_value='".$_REQUEST["edit_answer_value_".$r_ans->id]."' WHERE id='".$r_ans->id."'");
								} 
							}
							
						}
						elseif($r->questions_type == "Inputboxes")
						{
							foreach($lead_answer_arr as $lead_answer_arr_)
							{
								if($lead_answer_arr_ == $r_ans->answer_id) 
								{ 
									$edit_inputboxes_value_temp = $_REQUEST["edit_inputboxes_value_".$r_ans->id];
									$edit_answer_value_temp = $_REQUEST["edit_answer_value_".$r_ans->id];
									$total_service_fee_temp = $edit_inputboxes_value_temp * $edit_answer_value_temp;
									
									if($total_service_fee_temp < $r->minimum) $total_service_fee = $total_service_fee + $r->minimum;
									else $total_service_fee = $total_service_fee + $total_service_fee_temp;
										
									self::$database->query("UPDATE quote_answers_report SET answer_content='".$_REQUEST["edit_answer_".$r_ans->id]."', answer_value='".$_REQUEST["edit_answer_value_".$r_ans->id]."', inputboxes_value='".$_REQUEST["edit_inputboxes_value_".$r_ans->id]."' WHERE id='".$r_ans->id."'");
								} 
							}
							
						}						
						elseif($r->questions_type == "Comment Box")
						{
							$total_service_fee = $total_service_fee + $_REQUEST["edit_answer_value_".$r_ans->id];
							self::$database->query("UPDATE quote_answers_report SET answer_content='".$_REQUEST["edit_answer_".$r_ans->id]."', answer_value='".$_REQUEST["edit_answer_value_".$r_ans->id]."' WHERE id='".$r_ans->id."'");
						}
						else
						{
							if($lead_answer == $r_ans->answer_id) 
							{ 
								$total_service_fee = $total_service_fee + $_REQUEST["edit_answer_value_".$r_ans->id];
								self::$database->query("UPDATE quote_answers_report SET answer_content='".$_REQUEST["edit_answer_".$r_ans->id]."', answer_value='".$_REQUEST["edit_answer_value_".$r_ans->id]."' WHERE id='".$r_ans->id."'");
							}
						}
					}
					$i++;
				}
				self::$database->query("UPDATE quote_details SET service_fee='$total_service_fee' WHERE id='".self::$database->real_escape_string($_REQUEST["quote_id"])."' LIMIT 1");
				
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_REQUEST["quote_id"], 'PRICING', 'Edited the pricing quote ID#'.$_REQUEST["quote_id"].'.');
						############### save logs ###############
						#########################################

				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Saved!'; 
			}
			else
			{
				$return_data["result_data"] = $rdata;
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
				minimum = '".self::$database->real_escape_string($_REQUEST["br__minimum"])."',
				content_type = '$ctype_',
				category_id = '".self::$database->real_escape_string($_REQUEST["br__category_id"])."'";
			
			$return_data["result"] = false; 
			if($_REQUEST["br__question_content"] == "" && $_REQUEST["br__type"] <> "Comment Box")
				$return_data["msg"] = 'Question is Required!'; 
			elseif($_REQUEST["br__category_id"] == "" || $_REQUEST["br__category_id"] == "0")
				$return_data["msg"] = 'Pricing model is Required!'; 			
			elseif($_REQUEST["br__type"] == "")
				$return_data["msg"] = 'Answer type is Required!'; 
			elseif($_REQUEST["br__type"] == "Inputboxes" && $_REQUEST["br__minimum"] == "")
				$return_data["msg"] = 'Minimum value is Required!';
			else
			{
				$res = self::$database->query("INSERT INTO ".self::$prefix."questions ".$set_);
				$generated_question_id = self::$database->insert_id;
				self::$database->query("UPDATE ".self::$prefix."questions SET asc_order_list='".$generated_question_id."' WHERE id='".$generated_question_id."'");
				if($res)
				{
					for($i = 0 ; $i < count($_SESSION['answer_add__add_otpions']) ; $i++) 
					{
						if($_SESSION['answer_add__add_otpions'][$i])
						{
							$set_ = "SET 
								question_id = '".$generated_question_id."',
								answer_content = '".self::$database->real_escape_string($_REQUEST["br__answer_content_add".$i])."',
								answer_value = '".self::$database->real_escape_string($_REQUEST["br__answer_value_add".$i])."'"; 
							self::$database->query("INSERT INTO ".self::$prefix."answers ".$set_);
						}
					}
					$_SESSION['answer_add__add_otpions'] = array(); //reset
					
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($generated_question_id, 'PRICING', 'Added a new pricing ID#'.$generated_question_id.'.');
						############### save logs ###############
						#########################################

					$return_data["result"] = true; 
					$return_data["msg"] = 'Successfully Saved!'; 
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

					self::$database->query("INSERT INTO ".self::$prefix."answers ".$set_);

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_REQUEST["br__question_id"], 'PRICING', 'Added a new pricing answer on question ID#'.$_REQUEST["br__question_id"].'.');
						############### save logs ###############
						#########################################

				$return_data["result"] = true; 
				$return_data["msg"] = '<div class="alert alert-success" role="alert">Successfully Saved!</div>'; 				
			}
			return $return_data;
		}
		
		static public function br__answers_update()
		{
			$return_data = array();
			$return_data["redirect"] = '';
				
			$return_data["result"] = false; 
			$return_data["msg"] = '<div class="alert alert-success" role="alert">Was not Successfully Saved!</div>'; 
					
			$res = self::$database->query("SELECT id FROM answers WHERE content_type = 'ACTIVE' AND question_id='".self::$database->real_escape_string($_REQUEST["br__question_id"])."'");
			
			if($res->num_rows > 0)
			{
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$set_ = "SET 
						answer_content = '".self::$database->real_escape_string($_REQUEST["br__answer_content".$r->id])."',
						answer_value = '".self::$database->real_escape_string($_REQUEST["br__answer_value".$r->id])."'";

					self::$database->query("UPDATE ".self::$prefix."answers ".$set_." WHERE id='".$r->id."'");
					$i++;
				}

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_REQUEST["br__question_id"], 'PRICING', 'Updated the pricing answer on question ID#'.$_REQUEST["br__question_id"].'.');
						############### save logs ###############
						#########################################

				$return_data["result"] = true; 
				$return_data["msg"] = '<div class="alert alert-success" role="alert">Successfully Saved!</div>'; 				
			}
			return $return_data;
		}
		
		static public function br__get_answers_add()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$template = 'questionnaire.answers.add';
			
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
				<div class="row justify-content-start" style="border:thin;">
					<div class="col-sm-6"> 
						<input type="text" id="br__answer_value_add0" name="br__answer_value_add0" class="form-control" value="" placeholder="Value*" placeholder="Value*" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*"  />
					</div>
					<div class="col-sm-6">
						<input type="text" id="br__answer_content_add0" name="br__answer_content_add0" class="form-control" value="" placeholder="Answer (for customer only)" placeholder="Value*" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer (for customer only)"  />
					</div>
				</div>';				
			}
			else
			{
				if($_REQUEST["option_type"] == "Checkboxes") $option_type_ = "checkbox";
				if($_REQUEST["option_type"] == "Multiple Choice") $option_type_ = "radio";
				if($_REQUEST["option_type"] == "Inputboxes") $enter_answer = "Enter answer";
				else $enter_answer = "Enter answer*";				
				
				$add_new = ' 			
				<div class="row justify-content-start" style="border:thin;">
					<div class="col-sm-4">
							<input class="form-control" type="text" id="br__answer_value_add0" style="width:100%;" name="br__answer_value_add0" value="'.$_REQUEST["br__answer_value_add0"].'" placeholder="Value*" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
					</div>				
					<div class="col-sm-6">
							<input class="form-control" type="text" id="br__answer_content_add0" name="br__answer_content_add0" value="'.$_REQUEST["br__answer_content_add0"].'" placeholder="'.$enter_answer.'" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$enter_answer.'" />
					</div>
					<div class="col-sm-2">
						<div class="row justify-content-start"> 
							<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="+" onclick="javascript: answers_add__add_option(); "><i class="zmdi zmdi-plus-circle"></i></button></div>
							<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="-" onclick="javascript: answers_add__delete_option(0); "><i class="zmdi zmdi-delete"></i></button></div>
						</div>							
					</div>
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
			if($_REQUEST["option_type"] == "Inputboxes") $enter_answer = "Enter answer";
			else $enter_answer = "Enter answer*";	
				
			for($i = 0 ; $i < count($_SESSION['answer_add__add_otpions']) ; $i++) 
			{
				if($_SESSION['answer_add__add_otpions'][$i])
				{
					$return_data["msg"] .= '
					<div class="row justify-content-start">
						<div class="col-sm-4">
								<input type="text" id="br__answer_value_add'.$i.'" name="br__answer_value_add'.$i.'" class="form-control" value="'.$_REQUEST["br__answer_value_add".$i].'" placeholder="Value*" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
						</div>				
						<div class="col-sm-6">
								<input type="text" id="br__answer_content_add'.$i.'" name="br__answer_content_add'.$i.'" class="form-control" value="'.$_REQUEST["br__answer_content_add".$i].'" placeholder="'.$enter_answer.'" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$enter_answer.'" />
						</div>
						<div class="col-sm-2">
							<div class="row justify-content-start">
								<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="+" onclick="javascript: answers_add__add_option(); "><i class="zmdi zmdi-plus-circle"></i></button></div>
								<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="-" onclick="javascript: answers_add__delete_option('.$i.'); "><i class="zmdi zmdi-delete"></i></button></div>
							</div>								
						</div>								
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
			if($_REQUEST["option_type"] == "Inputboxes") $enter_answer = "Enter answer";
			else $enter_answer = "Enter answer*";
			
			for($i = 0 ; $i < count($_SESSION['answer_add__add_otpions']) ; $i++) 
			{
				if($_SESSION['answer_add__add_otpions'][$i])
				{
					$return_data["msg"] .= '
					<div class="row justify-content-start">
						<div class="col-sm-4">
								<input type="text" id="br__answer_value_add'.$i.'" style="width:100%;" name="br__answer_value_add'.$i.'" class="form-control" value="'.$_REQUEST["br__answer_value_add".$i].'" placeholder="Value*" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
						</div>				
						<div class="col-sm-6">
								<input type="text" id="br__answer_content_add'.$i.'" name="br__answer_content_add'.$i.'" class="form-control" value="'.$_REQUEST["br__answer_content_add".$i].'" placeholder="'.$enter_answer.'" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$enter_answer.'" />
						</div>
						<div class="col-sm-2">
							<div class="row justify-content-start">
								<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="+" onclick="javascript: answers_add__add_option(); "><i class="zmdi zmdi-plus-circle"></i></button></div>
								<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="-" onclick="javascript: answers_add__delete_option('.$i.'); "><i class="zmdi zmdi-delete"></i></button></div>
							</div>								
						</div>							
					</div>';					
				}
			}

				$return_data["msg"] .= '
				<div class="row justify-content-start">
					<div class="col-sm-4">
							<input type="text" id="br__answer_value_add'.$i.'" style="width:100%;" name="br__answer_value_add'.$i.'" class="form-control" value="'.$_REQUEST["br__answer_value_add".$i].'" placeholder="Value*" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
					</div>				
					<div class="col-sm-6">
							<input type="text" id="br__answer_content_add'.$i.'" name="br__answer_content_add'.$i.'" class="form-control" value="'.$_REQUEST["br__answer_content_add".$i].'" placeholder="'.$enter_answer.'" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$enter_answer.'" />
					</div>
					<div class="col-sm-2">
						<div class="row justify-content-start">
							<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="+" onclick="javascript: answers_add__add_option(); "><i class="zmdi zmdi-plus-circle"></i></button></div>
							<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="-" onclick="javascript: answers_add__delete_option('.$i.'); "><i class="zmdi zmdi-delete"></i></button></div>
						</div>							
					</div>
				</div>';
				
			$return_data["msg"] = '<p><span class="badge rounded-pill bg-info text-dark">ADD ANSWERS</span></p>'.$return_data["msg"];
			
			array_push($_SESSION['answer_add__add_otpions'],1);
			
			return $return_data;
		}		

		static public function br__get_answers()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$template = 'questionnaire.answers';
			$res = self::$database->query("SELECT * FROM answers WHERE content_type = 'ACTIVE' AND question_id='".self::$database->real_escape_string($_REQUEST["br__question_id"])."' ORDER BY asc_order ASC");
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
			
			$res = self::$database->query("INSERT INTO quote_questionnaire(questions_id, quote_id, answer_value, questions_question_content, questions_type, questions_asc_order) VALUES('0', '".self::$database->real_escape_string($_REQUEST["quote_id"])."', '".$_REQUEST["add_answer_value"]."', '".$_REQUEST["add_question"]."', 'Comment Box', '0')");
			$generated_question_id = self::$database->insert_id;

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($generated_question_id, 'QUOTE', 'Added a new pricing answer on question ID#'.$generated_question_id.' on quote ID#'.$_REQUEST["quote_id"].'.');
						############### save logs ###############
						#########################################

			if($generated_question_id > 0)
			{
				self::$database->query("INSERT INTO quote_answers_report(answer_id, quote_questionnaire_id, question_id, answer_content, answer_value) VALUES('0', '".self::$database->real_escape_string($_REQUEST["quote_id"])."', '".$generated_question_id."', '".$_REQUEST["add_answer"]."', '".$_REQUEST["add_answer_value"]."')");
				self::$database->query("UPDATE quote_questionnaire SET questions_id='".$generated_question_id."' WHERE id='$generated_question_id'");
			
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
			}
			else
			{
				$return_data["result_data"] = $rdata;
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
			$template = 'questionnaire.edit.quote.answers';
			
			$res = self::$database->query("SELECT * FROM quote_questionnaire WHERE quote_id='".self::$database->real_escape_string($_GET["quote_id"])."' ORDER BY questions_asc_order ASC");
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['question_content'] = $r->questions_question_content;

					$res5 = self::$database->query("SELECT question_content FROM questions WHERE id='".$r->questions_id."' LIMIT 1");
					if($res5->num_rows > 0)
					{
						while ($r5 = $res5->fetch_object())
						{

							$rdata[$i]['question_content_from'] = '
								<div class="alert alert-success" role="alert">
								  Questionnaire: '.$r5->question_content.'
								</div>							
							';
						}
					}
					else
					{
						$rdata[$i]['question_content_from'] = '
								<div class="alert alert-secondary" role="alert">
								  Questionnaire: Not found! It could be deleted or this question was added manually on the quote.
								</div>';
					}

					$rdata[$i]['type'] = $r->questions_type;
					$rdata[$i]['asc_order'] = $r->questions_asc_order;
					$rdata[$i]['ans'] = "";
					$lead_answer = $r->answer_value;
					$lead_answer_arr = explode(',', $lead_answer);

					$ans = self::$database->query("SELECT * FROM quote_answers_report WHERE quote_questionnaire_id='".self::$database->real_escape_string($_GET["quote_id"])."' AND question_id='".$r->questions_id."' ORDER BY id ASC");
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
											<label for="floatingInput">Answer*</label>
											<input type="text" class="form-control" id="edit_answer_'.$r_ans->id.'" name="edit_answer_'.$r_ans->id.'" value="'.$r_ans->answer_content.'" placeholder="Answer*" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer*" />
										</div>                                            
										<div class="form-floating mb-3">
											<label for="floatingInput">Value*</label>
											<input type="text" class="form-control" id="edit_answer_value_'.$r_ans->id.'" name="edit_answer_value_'.$r_ans->id.'" value="'.$r_ans->answer_value.'" placeholder="Enter price" data-bs-toggle="tooltip" data-bs-placement="top" title="Value" />
										</div>
									';
								} 
							}
							
						}						
						elseif($r->questions_type == "Inputboxes")
						{
							foreach($lead_answer_arr as $lead_answer_arr_)
							{
								if($lead_answer_arr_ == $r_ans->answer_id) 
								{ 
									$rdata[$i]['ans'] .= '
										<div class="form-floating mb-3">
											<label for="floatingInput">Answer</label>
											<input type="text" class="form-control" id="edit_answer_'.$r_ans->id.'" name="edit_answer_'.$r_ans->id.'" value="'.$r_ans->answer_content.'" placeholder="Enter answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer" />
										</div>                                            
										<div class="form-floating mb-3">
											<label for="floatingInput">Value*</label>
											<input type="text" class="form-control" id="edit_answer_value_'.$r_ans->id.'" name="edit_answer_value_'.$r_ans->id.'" value="'.$r_ans->answer_value.'" placeholder="Enter price" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter price" />
										</div>
										<div class="form-floating mb-3">
											<input type="text" class="form-control" id="edit_inputboxes_value_'.$r_ans->id.'" name="edit_inputboxes_value_'.$r_ans->id.'" value="'.$r_ans->inputboxes_value.'" placeholder="Input value*" data-bs-toggle="tooltip" data-bs-placement="top" title="Input value*" />
											<label for="floatingInput">Input Value*</label>
										</div>
									';
								} 
							}
							
						}
						elseif($r->questions_type == "Comment Box")
						{
									$rdata[$i]['ans'] .= '
										<div class="form-floating mb-3">
											<label for="floatingInput">Answer*</label>
											<input type="text" class="form-control" id="edit_answer_'.$r_ans->id.'" name="edit_answer_'.$r_ans->id.'" value="'.$r_ans->answer_content.'" placeholder="Enter answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer*" />
										</div>                                            
										<div class="form-floating mb-3">
											<label for="floatingInput">Value*</label>
											<input type="text" class="form-control" id="edit_answer_value_'.$r_ans->id.'" name="edit_answer_value_'.$r_ans->id.'" value="'.$r_ans->answer_value.'" placeholder="Enter price" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
										</div>
									';							
						}
						else
						{
							if($lead_answer == $r_ans->answer_id) 
							{ 
									$rdata[$i]['ans'] .= '
										<div class="form-floating mb-3">
											<input type="text" class="form-control" id="edit_answer_'.$r_ans->id.'" name="edit_answer_'.$r_ans->id.'" value="'.$r_ans->answer_content.'" placeholder="Answer*" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer*" />
											<label for="floatingInput">Answer*</label>
										</div>                                            
										<div class="form-floating mb-3">
											<label for="floatingInput">Value*</label>
											<input type="text" class="form-control" id="edit_answer_value_'.$r_ans->id.'" name="edit_answer_value_'.$r_ans->id.'" value="'.$r_ans->answer_value.'" placeholder="Enter price" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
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
			$template = 'questionnaire.quote.answers';
			
			$res_quote = self::$database->query("SELECT description_of_work FROM quote_details WHERE id ='".self::$database->real_escape_string($_GET["quote_id"])."' LIMIT 1");
			if($res_quote->num_rows > 0)
			{
				$res_ = $res_quote->fetch_object();
				$return_data['description_of_work'] = $res_->description_of_work;				
			}
			
			$res = self::$database->query("SELECT * FROM quote_questionnaire WHERE quote_id='".self::$database->real_escape_string($_GET["quote_id"])."' ORDER BY questions_asc_order ASC");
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

					$ans = self::$database->query("SELECT * FROM quote_answers_report WHERE quote_questionnaire_id='".self::$database->real_escape_string($_GET["quote_id"])."' AND question_id='".$r->questions_id."' ORDER BY id ASC");
					if($ans->num_rows > 0)
					while ($r_ans = $ans->fetch_object())
					{
						if($r->questions_type == "Checkboxes")
						{
							foreach($lead_answer_arr as $lead_answer_arr_)
							{
								if($lead_answer_arr_ == $r_ans->answer_id) 
								{ 
									$rdata[$i]['ans'] .= $r_ans->answer_content.'<br /><span class="badge bg-secondary">'.$r_ans->answer_value.'</span>';
								} 
							}
							
						}
						elseif($r->questions_type == "Comment Box")
						{
							$rdata[$i]['ans'] .= '<span class="badge bg-secondary">'.$r_ans->answer_value.'</span>';							
						}
						elseif($r->questions_type == "Inputboxes")
						{
							$rdata[$i]['ans'] .= '<span class="badge bg-secondary">'.$r_ans->inputboxes_value.'</span>';							
						}						
						else
						{
							if($lead_answer == $r_ans->answer_id) 
							{ 
								$rdata[$i]['ans'] .= $r_ans->answer_content.'<br /><span class="badge bg-secondary">'.$r_ans->answer_value.'</span>';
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
				$return_data["result_data"] = $rdata;
				$return_data["result"] = false; 
				$return_data["msg"] = self::renderTpl( $tplData, $template ) ;
			}
			return $return_data;			
		}		

		static public function br__questionnaire_lead_report()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT * FROM questions WHERE content_type <> 'DELETED' AND customer_id='".$_SESSION["br__customer_id"]."' ORDER BY asc_order_list ASC");
			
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
					$rdata[$i]['required'] = $r->required;
					
					$ans = self::$database->query("SELECT id FROM answers WHERE content_type = 'ACTIVE' AND question_id='".$r->id."'");
					$rdata[$i]['ans_counter'] = $ans->num_rows;
					
					$i++;
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 
			}
			else
			{
				$return_data["result_data"] = $rdata;
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;			
		}
		
		
		static public function br__dependants__listing()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$template = 'questionnaire.dependants';

			if($_REQUEST["ctype"] == "ADMIN") 
				$ctype_ = "ADMIN";
			else 
				$ctype_ = "PUBLIC";








/*
				$return_data["result_data"] = $rdata;
				$return_data["result_data2"] = $rdata2;
				$return_data["result"] = true; 
				$return_data["msg"] = "SELECT * FROM questions WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type='$ctype_' AND category_id='".$_REQUEST['category']."' AND content_type <> 'DELETED'  ORDER BY asc_order_list ASC";
				return $return_data;

*/

			$return_data["answer"] = "";	
			$res_ans = self::$database->query("SELECT answer_content FROM answers WHERE id='".$_REQUEST["aid"]."' LIMIT 1");

			if($res_ans->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r_ans = $res_ans->fetch_object())
				{
					$return_data["answer"] = $r_ans->answer_content;
				}	
			}


			$res = self::$database->query("SELECT * FROM questions WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type='$ctype_' AND category_id='".$_REQUEST['category']."' AND content_type <> 'DELETED'  ORDER BY asc_order_list ASC");

			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$num = $i + 1;
					$rdata[$i]['optgroup'] .= '<option value="'.$r->id.'">Q'.$numm.'# '.$r->question_content.'</option>';
					$i++;
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = self::renderTpl( $return_data, $template ) ;
				
				$res2 = self::$database->query("SELECT q.question_content, qd.id, qd.action, qd.question_id  FROM questions_dependant qd, questions q WHERE q.content_type <> 'DELETED' AND q.category_id <> '0' AND q.content_type='$ctype_' AND qd.question_id = q.id AND qd.answer_id = '".self::$database->real_escape_string($_REQUEST["aid"])."' AND q.customer_id='".$_SESSION["br__customer_id"]."'");
				if($res2->num_rows > 0)
				{
					$rdata2 = array();
					$i = 0;
					while ($r = $res2->fetch_object())
					{
						if($r->action == "DISABLED") $disabled_enabled_clr = "secondary";
						else $disabled_enabled_clr = "success";
						$rdata2[$i]['optgroup'] .= '
						<li class="list-group-item">
							<input class="form-check-input me-1" type="checkbox" name="delete_question_dependant'.$r->id.'" id="delete_question_dependant'.$r->id.'" value="1" aria-label="...">
							'.$r->question_content.' <small class="text-muted"><span class="badge bg-'.$disabled_enabled_clr.'">'.$r->action.'</span></small>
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
				$return_data["result_data"] = $rdata;
				$return_data["result"] = false; 
				$return_data["msg"] = self::renderTpl( $return_data, $template ) ;
			}
			return $return_data;			
		}
		
		static public function br__dependants__add_rules_new()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if(isset($_REQUEST["br__answer_id_add_rule"]) && (isset($_REQUEST["br__question_id_hide_add_rule"]) || isset($_REQUEST["br__question_id_hide_add_rule_menu_item"])))
			{
				/*
				$res2 = self::$database->query("SELECT id FROM questions_dependant WHERE question_id = '".self::$database->real_escape_string($_REQUEST["br__question_id_hide_add_rule"])."' AND answer_id = '".self::$database->real_escape_string($_REQUEST["br__answer_id_add_rule"])."' LIMIT 1");
				if($res2->num_rows > 0)
				{				
					$return_data["result"] = true; 
					$return_data["msg"] = '
					<div class="alert alert-warning" role="alert">
					  Already added!
					</div>					
					'; 
				}	
				else
				{
				*/
					if($_REQUEST["br__type_hide_add_rule"] == "Questions")
					{
						$question_id_to_save = $_REQUEST["br__question_id_hide_add_rule"];
					}
					else
					{
						$question_id_to_save = $_REQUEST["br__question_id_hide_add_rule_menu_item"];
					}
					$set_ = "SET 
					customer_id = '".$_SESSION["br__customer_id"]."',
					question_id = '".self::$database->real_escape_string($question_id_to_save)."',
					answer_id = '".self::$database->real_escape_string($_REQUEST["br__answer_id_add_rule"])."',
					action = 'DISABLED',
					type = '".self::$database->real_escape_string($_REQUEST["br__type_hide_add_rule"])."',
					category_id = '".self::$database->real_escape_string($_REQUEST["category_id"])."'";
					self::$database->query("INSERT INTO ".self::$prefix."questions_dependant ".$set_);

							#########################################
							############### save logs ###############
							$log_ = new br__logs();
							$log_->br__set_db(self::$database);	
							$log_->br__save($generated_question_id, 'PRICING', 'Added a new depentants on pricing ID#'.self::$database->insert_id.'.');
							############### save logs ###############
							#########################################

					$return_data["result_data"] = $rdata;
					$return_data["result"] = true; 
					$return_data["msg"] = '
					<div class="alert alert-success" role="alert">
					  Successfully saved! Click <a href="?page=br__questionnaire&action=dependency-report&ctype=&v=d-pricing-model&category='.$_REQUEST['br__category_id_add_rule'].'">here</a> to refresh the page.
					</div>					
					'; 					
				//}
			}
			else
			{
				$return_data["result_data"] = $rdata;
				$return_data["result"] = false; 
				$return_data["msg"] = ' 
					<div class="alert alert-warning" role="danger">
					  Fields are required!
					</div>					
					'; 

			}
			return $return_data;		
		}		
		static public function br__dependants__add_new()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if(isset($_REQUEST["aid"]) && isset($_REQUEST["qid"]))
			{
				$res2 = self::$database->query("SELECT id FROM questions_dependant WHERE question_id = '".self::$database->real_escape_string($_REQUEST["qid"])."' AND answer_id = '".self::$database->real_escape_string($_REQUEST["aid"])."' LIMIT 1");
				if($res2->num_rows > 0)
				{				
					$return_data["result"] = true; 
					$return_data["msg"] = 'Already added!'; 
				}	
				else
				{
					$set_ = "SET 
					customer_id = '".$_SESSION["br__customer_id"]."',
					question_id = '".self::$database->real_escape_string($_REQUEST["qid"])."',
					answer_id = '".self::$database->real_escape_string($_REQUEST["aid"])."',
					action = '".self::$database->real_escape_string($_REQUEST["dependants_add_new_action"])."'";
					self::$database->query("INSERT INTO ".self::$prefix."questions_dependant ".$set_);

							#########################################
							############### save logs ###############
							$log_ = new br__logs();
							$log_->br__set_db(self::$database);	
							$log_->br__save($generated_question_id, 'PRICING', 'Added a new depentants on pricing ID#'.self::$database->insert_id.'.');
							############### save logs ###############
							#########################################

					$return_data["result_data"] = $rdata;
					$return_data["result"] = true; 
					$return_data["msg"] = 'Successfully saved!'; 					
				}
			}
			else
			{
				$return_data["result_data"] = $rdata;
				$return_data["result"] = false; 
				$return_data["msg"] = 'Fields are required!'; 
			}
			return $return_data;		
		}	
							
		static public function br__dependants__delete()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if(isset($_REQUEST["aid"]))
			{
				$res2 = self::$database->query("SELECT qd.id FROM questions_dependant qd, questions q WHERE qd.question_id = q.id AND qd.answer_id = '".self::$database->real_escape_string($_REQUEST["aid"])."' AND q.content_type <> 'DELETED' AND customer_id='".$_SESSION["br__customer_id"]."'");
				if($res2->num_rows > 0)
				{
					$rdata2 = array();
					$i = 0;
					while ($r = $res2->fetch_object())
					{
							if(isset($_REQUEST["delete_question_dependant".$r->id]))
							{
								self::$database->query("DELETE FROM ".self::$prefix."questions_dependant WHERE id='".$r->id."'");
							}
					}

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_REQUEST["aid"], 'PRICING', 'Deleted pricing dependants.');
						############### save logs ###############
						#########################################

					$return_data["result_data"] = $rdata;
					$return_data["result"] = true; 
					$return_data["msg"] = 'Successfully deleted!'; 					
				}
			}
			else
			{
				$return_data["result_data"] = $rdata;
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
				$res2 = self::$database->query("SELECT question_id, action FROM questions_dependant WHERE type='Questions' AND answer_id = '".self::$database->real_escape_string($_REQUEST["aid"])."'");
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
							$data_to_show_hide .= $r->question_id;
							$data_to_show_hide_action .= $r->action;
						}
						else 
						{
							$data_to_show_hide .= ','.$r->question_id;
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
				$return_data["result_data"] = '';
				$return_data["result"] = false; 
				$return_data["msg"] = 'Missing answer ID!'; 
			}
			return $return_data;		
		}		
							
		static public function br__questionnaire_answers_update__move()
		{
			$return_data = array();
			$return_data["redirect"] = '?page=br__questionnaire&action=report&ctype='.$_REQUEST["ctype"];
			$service_fee_total = 0;
			$return_data["result_data"] = NULL;

			$res2 = self::$database->query("SELECT id, asc_order_list FROM questions WHERE content_type <> 'DELETED' AND asc_order_list='".self::$database->real_escape_string($_REQUEST["move_id"])."' OR asc_order_list='".self::$database->real_escape_string($_REQUEST["selected_id"])."'");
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
					$res = self::$database->query("UPDATE questions SET asc_order_list='".self::$database->real_escape_string($_REQUEST["selected_id"])."' WHERE id='".$move_id__qid."'");
					$res = self::$database->query("UPDATE questions SET asc_order_list='".self::$database->real_escape_string($_REQUEST["move_id"])."' WHERE id='".$selected_id__qid."'");
			}
			
			if($res)
			{
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save('', 'PRICING', 'Moved pricing questionnaire.');
						############### save logs ###############
						#########################################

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
	
		
		static public function br__questionnaire_quote_report()
		{
			$return_data = array();
			$rdata = array();
			$return_data["redirect"] = '';
			$return_data["description_of_work"] = '';
			
											//get category options
											$rdata[0]['category_options'] = "";
											$dep2 = self::$database->query("SELECT id, question_content FROM questions_category WHERE (customer_id='".$_SESSION["br__customer_id"]."' OR customer_id='".self::$database->real_escape_string($_REQUEST["cid"])."') AND content_type <> 'DELETED' ORDER BY asc_order_list ASC");
											if($dep2->num_rows > 0)
											{
												while ($r_dep2 = $dep2->fetch_object())
												{
													if($_REQUEST["category"] == $r_dep2->id)
														$rdata[0]['category_options'] = $rdata[0]['category_options']."<option value='".$r_dep2->id."' selected>".$r_dep2->question_content."</option>";
													else
														$rdata[0]['category_options'] = $rdata[0]['category_options']."<option value='".$r_dep2->id."'>".$r_dep2->question_content."</option>";
												}
											}
											//end

			$res_quote = self::$database->query("SELECT description_of_work FROM quote_details WHERE id ='".self::$database->real_escape_string($_GET["quote_id"])."' LIMIT 1");
			if($res_quote->num_rows > 0)
			{
				$res_ = $res_quote->fetch_object();
				$return_data['description_of_work'] = $res_->description_of_work;				
			}
			
			$category_query = "";
			//if($_REQUEST["category"] <> "" && $_REQUEST["category"] <> "Any")
			//{
				$category_query = " AND category_id='".$_REQUEST["category"]."' AND category_id <> '0'";
			//}

			$res = self::$database->query("SELECT * FROM questions WHERE (customer_id='".self::$database->real_escape_string($_GET["customer_id"])."' OR customer_id='".self::$database->real_escape_string($_GET["cid"])."') AND content_type='PUBLIC'".$category_query." ORDER BY asc_order_list ASC");
			if($res->num_rows > 0)
			{
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['customer_id'] = $r->customer_id;
					$rdata[$i]['question_content'] = $r->question_content;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['asc_order'] = $r->asc_order;
					$rdata[$i]['ans'] = "";
					$rdata[$i]['required'] = $r->required;
					
					$qq = self::$database->query("SELECT answer_value FROM quote_questionnaire WHERE questions_id='".$r->id."' AND quote_id='".self::$database->real_escape_string($_GET["quote_id"])."' LIMIT 1");
					$lead_answer_arr = array();
					if($qq->num_rows > 0)
					{
						while ($r_qq = $qq->fetch_object())
						{				
							$lead_answer = $r_qq->answer_value;
						}
						$lead_answer_arr = explode(',', $lead_answer);
					}

					$ans = self::$database->query("SELECT id, answer_content FROM answers WHERE content_type = 'ACTIVE' AND question_id='".$r->id."' ORDER BY id ASC");
					if($ans->num_rows > 0)
					while ($r_ans = $ans->fetch_object())
					{
						if($r->type == "Inputboxes")
						{
							$chk_status = ""; 
							foreach($lead_answer_arr as $lead_answer_arr_)
							{
								if($lead_answer_arr_ == $r_ans->id) 
								{ 
									$chk_status = " checked"; 
								} 
							}
							$rdata[$i]['ans'] .= ' 
							<div class="form-check">
							  <input class="form-check-input" type="checkbox" value="1" onclick="javascript: dependants_container__show_hide('.$r_ans->id.', '.$r->id.'); " id="answer'.$r_ans->id.'" style="display: none"; name="answer'.$r_ans->id.'" '.$chk_status.' checked>
							  <label class="form-check-label" for="flexCheckDefault" onclick="javascript: auto_check('.$r_ans->id.'); ">'.$r_ans->answer_content.'</label>
							  <input type="text" style="width:200px" id="answer_input'.$r_ans->id.'" name="answer_input'.$r_ans->id.'" class="form-control" value="'.$lead_answer.'" placeholder="Answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer" />
							</div>
							';							
						}						
						elseif($r->type == "Checkboxes")
						{
							$chk_status = ""; 
							foreach($lead_answer_arr as $lead_answer_arr_)
							{
								if($lead_answer_arr_ == $r_ans->id) 
								{ 
									$chk_status = " checked"; 
								} 
							}
							$rdata[$i]['ans'] .= '
							<div style="margin-left: 10px;">
							  <input class="form-check-input" type="checkbox" value="1" onclick="javascript: dependants_container__show_hide('.$r_ans->id.', '.$r->id.'); " id="answer'.$r_ans->id.'" name="answer'.$r_ans->id.'" '.$chk_status.'>
							  <label class="form-check-label" for="flexCheckDefault" onclick="javascript: auto_check('.$r_ans->id.'); ">'.$r_ans->answer_content.'</label>
							</div>
							';							
						}
						elseif($r->type == "Comment Box")
						{
							$rdata[$i]['ans'] .= '
							<div class="form-floating mb-3">
								<label for="floatingInput">Answer*</label>
                            	<input type="text" id="answer'.$r_ans->id.'" name="answer'.$r_ans->id.'" class="form-control" value="'.$lead_answer.'" placeholder="Enter answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer*" />
							</div>
							';							
						}
						else
						{

							if($lead_answer == $r_ans->id) { $chk_status = " checked"; } else { $chk_status = ""; }
							$rdata[$i]['ans'] .= '
							<div class="form-floating mb-3">
							  <input class="form-check-input" type="radio" value="'.$r_ans->id.'" onclick="javascript: dependants_container__show_hide('.$r_ans->id.', '.$r->id.'); " name="answer_opt'.$r->id.'" id="answer'.$r_ans->id.'" '.$chk_status.'>
							  <label class="form-check-label" for="flexRadioDefault1" onclick="javascript: auto_check('.$r_ans->id.'); ">
								'.$r_ans->answer_content.'
							  </label>
							</div>
							';
							/* unstopable
							if($lead_answer == $r_ans->id) { $chk_status = " checked"; } else { $chk_status = ""; }
							$rdata[$i]['ans'] .= '
							  <input type="radio" value="'.$r_ans->id.'" onclick="javascript: dependants_container__show_hide('.$r_ans->id.', '.$r->id.'); " name="answer_opt'.$r->id.'" id="answer'.$r_ans->id.'" '.$chk_status.'>
							  <!--
							  <label for="flexRadioDefault1" onclick="javascript: auto_check('.$r_ans->id.'); ">
								'.$r_ans->answer_content.'
							  </label>
							  -->
							';
							*/

						}
					}
					$i++;
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 
			}
			else
			{
				$return_data["result_data"] = $rdata;
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;			
		}		


		static public function br__get_dependency_details_update()
		{
			$return_data = array();
			$rdata = array();
			$return_data["redirect"] = '';
			
				$category_query = " AND category_id='".$_REQUEST['category']."'";

			if($_REQUEST["ctype"] == "ADMIN") 
			{
				$ctype_ = "ADMIN";
			}
			elseif($_REQUEST["ctype"] == "DELETED") 
			{
				$ctype_ = "DELETED";
			}			
			else 
			{
				$ctype_ = "PUBLIC";
			}
			
				$res = self::$database->query("SELECT * FROM questions WHERE customer_id='".$_SESSION["br__customer_id"]."' AND id ='".$_REQUEST["selected_question_id"]."' LIMIT 1");			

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
					$rdata[$i]['required'] = $r->required;
					$rdata[$i]['minimum'] = $r->minimum;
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

					$ans = self::$database->query("SELECT id, answer_content, answer_value FROM answers WHERE question_id='".$r->id."' AND content_type='ACTIVE' ORDER BY id ASC");
					if($ans->num_rows > 0)
					{
						$counter = 0;
						while ($r_ans = $ans->fetch_object())
						{

							$rdata[$i]['ans'] .= '<p><input class="form-check-input" type="checkbox">'.$r_ans->answer_content.'</p>';
							/*
							$note = "";
							if($r->type == "Checkboxes")
							{
								if($counter == 0) $note = '<p><span class="badge rounded-pill bg-info text-dark">ANSWERS</span></p>';
								$chk_status = ""; 
								$rdata[$i]['ans'] .= $note.'
								<input type="hidden" id="answer_id_'.$r->id.'" name="answer_id_'.$r->id.'" value="'.$r_ans->id.'" />
								<div class="row justify-content-start">
									<div class="col-sm-3">
												<div class="form-floating mb-3">
													<label for="floatingInput">Value*</label>
													<input type="text" id="br__answer_value_add'.$r_ans->id.'" name="br__answer_value_add'.$r_ans->id.'" class="form-control" value="'.$r_ans->answer_value.'" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
												</div>								
									</div>
									<div class="col-sm-6">
												<div class="form-floating mb-3">
													<label for="floatingInput">Answer*</label>
													<input type="text" id="br__answer_content_add'.$r_ans->id.'" name="br__answer_content_add'.$r_ans->id.'" class="form-control" value="'.$r_ans->answer_content.'" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer*" />
												</div>								
									</div>		
									<div class="col-sm-3">
										<div class="row justify-content-start">
											<div class="col-3"><button type="button" class="btn btn-outline-secondary btn_red" value="-" onclick="javascript: answers_update__save_all_changes(\'delete\', '.$r_ans->id.'); "><i class="zmdi zmdi-delete"></i></button></div>
											<div class="col-4"><button type="button" class="btn btn-outline-secondary btn_red" data-bs-toggle="modal" data-bs-target="#br__dependants_modal" onClick="javascript: dependants_container__listing('.$r_ans->id.','.$r->id.',\''.$_REQUEST['ctype'].'\',\''.$_REQUEST['category'].'\'); ">Hide</button></div>
										</div>											
									</div>
								</div>';
							}
							elseif($r->type == "Comment Box")
							{
								if($counter == 0) $note = '<p><span class="badge rounded-pill bg-info text-dark">ANSWER</span></p>';
								$rdata[$i]['ans'] .= $note.'
								<input type="hidden" id="answer_id_'.$r->id.'" name="answer_id_'.$r->id.'" value="'.$r_ans->id.'" />
								<div class="row justify-content-start">
									<div class="col-sm-4">
												<div class="form-floating mb-3">
													<label for="floatingInput">Value*</label>
													<input type="text" id="br__answer_value_add'.$r_ans->id.'" name="br__answer_value_add'.$r_ans->id.'" class="form-control" value="'.$r_ans->answer_value.'" placeholder="Enter price" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
												</div>								
									</div>
									<div class="col-sm-8">
												<div class="form-floating mb-3">
													<label for="floatingInput">Answer (for customer only)</label>
													<input type="text" id="br__answer_content_add'.$r_ans->id.'" name="br__answer_content_add'.$r_ans->id.'" class="form-control" value="'.$lead_answer.'" placeholder="Enter answer (for customer only)" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer (for customer only)"  />
												</div>								
									</div>	
								</div>';							
							}
							else
							{
								$answer_caption = "Enter Answer*";
								if($r->type == "Inputboxes") $answer_caption = "Enter Answer";
								
								if($counter == 0) $note = '<p><span class="badge rounded-pill bg-info text-dark">ANSWERS</span></p>';
								$rdata[$i]['ans'] .= $note.'
								<input type="hidden" id="answer_id_'.$r->id.'" name="answer_id_'.$r->id.'" value="'.$r_ans->id.'" />
								<div class="row justify-content-start">
									<div class="col-sm-3">
												<div class="form-floating mb-3">
													<label for="floatingInput">Value*</label>
													<input type="text" id="br__answer_value_add'.$r_ans->id.'" name="br__answer_value_add'.$r_ans->id.'" class="form-control" value="'.$r_ans->answer_value.'" placeholder="Enter price" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
												</div>								
									</div>
									<div class="col-sm-6">
												<div class="form-floating mb-3">
													<label for="floatingInput">'.$answer_caption.'</label>
													<input type="text" id="br__answer_content_add'.$r_ans->id.'" name="br__answer_content_add'.$r_ans->id.'" class="form-control" value="'.$r_ans->answer_content.'" placeholder="Enter answer" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$answer_caption.'" />
												</div>								
									</div>
									<div class="col-sm-3">
										<div class="row justify-content-start">
											<div class="col-3"><button type="button" class="btn btn-outline-secondary btn_red" value="-" onclick="javascript: answers_update__save_all_changes(\'delete\', '.$r_ans->id.'); "><i class="zmdi zmdi-delete"></i></button></div>
										</div>
										<div class="col-4"><button type="button" class="btn btn-outline-secondary btn_red" data-bs-toggle="modal" data-bs-target="#br__dependants_modal" onClick="javascript: dependants_container__listing('.$r_ans->id.','.$r->id.',\''.$_REQUEST['ctype'].'\',\''.$_REQUEST['category'].'\'); ">Hide</button></div>										
										<br clear="all" /><br clear="all" />
									</div>
								</div>';
							}
							*/
							$counter++;
						}


							

					}
					$i++;
				}
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 
			}
			else
			{
				$return_data["result_data"] = $rdata;
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;				
		}

		static public function br__get_details_update()
		{
			$return_data = array();
			$rdata = array();
			$return_data["redirect"] = '';
			
				$category_query = " AND category_id='".$_REQUEST['category']."'";

			if($_REQUEST["ctype"] == "ADMIN") 
			{
				$ctype_ = "ADMIN";
			}
			elseif($_REQUEST["ctype"] == "DELETED") 
			{
				$ctype_ = "DELETED";
			}			
			else 
			{
				$ctype_ = "PUBLIC";
			}
			
				$res = self::$database->query("SELECT * FROM questions WHERE customer_id='".$_SESSION["br__customer_id"]."' AND id ='".$_REQUEST["selected_question_id"]."' LIMIT 1");			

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
					$rdata[$i]['required'] = $r->required;
					$rdata[$i]['minimum'] = $r->minimum;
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

					$ans = self::$database->query("SELECT id, answer_content, answer_value FROM answers WHERE question_id='".$r->id."' AND content_type='ACTIVE' ORDER BY id ASC");
					if($ans->num_rows > 0)
					{
						$counter = 0;
						while ($r_ans = $ans->fetch_object())
						{


							$note = "";
							if($r->type == "Checkboxes")
							{
								if($counter == 0) $note = '<p><span class="badge rounded-pill bg-info text-dark">ANSWERS</span></p>';
								$chk_status = ""; 
								$rdata[$i]['ans'] .= $note.'
								<input type="hidden" id="answer_id_'.$r->id.'" name="answer_id_'.$r->id.'" value="'.$r_ans->id.'" />
								<div class="row justify-content-start">
									<div class="col-sm-3">
												<div class="form-floating mb-3">
													<label for="floatingInput">Value*</label>
													<input type="text" id="br__answer_value_add'.$r_ans->id.'" name="br__answer_value_add'.$r_ans->id.'" class="form-control" value="'.$r_ans->answer_value.'" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
												</div>								
									</div>
									<div class="col-sm-6">
												<div class="form-floating mb-3">
													<label for="floatingInput">Answer*</label>
													<input type="text" id="br__answer_content_add'.$r_ans->id.'" name="br__answer_content_add'.$r_ans->id.'" class="form-control" value="'.$r_ans->answer_content.'" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer*" />
												</div>								
									</div>		
									<div class="col-sm-3">
										<div class="row justify-content-start">
											<div class="col-3"><button type="button" class="btn btn-outline-secondary btn_red" value="-" onclick="javascript: answers_update__save_all_changes(\'delete\', '.$r_ans->id.'); "><i class="zmdi zmdi-delete"></i></button></div>
											<!--<div class="col-4"><button type="button" class="btn btn-outline-secondary btn_red" data-bs-toggle="modal" data-bs-target="#br__dependants_modal" onClick="javascript: dependants_container__listing('.$r_ans->id.','.$r->id.',\''.$_REQUEST['ctype'].'\',\''.$_REQUEST['category'].'\'); ">Rules</button></div>-->
										</div>											
									</div>
								</div>';
							}
							elseif($r->type == "Comment Box")
							{
								if($counter == 0) $note = '<p><span class="badge rounded-pill bg-info text-dark">ANSWER</span></p>';
								$rdata[$i]['ans'] .= $note.'
								<input type="hidden" id="answer_id_'.$r->id.'" name="answer_id_'.$r->id.'" value="'.$r_ans->id.'" />
								<div class="row justify-content-start">
									<div class="col-sm-4">
												<div class="form-floating mb-3">
													<label for="floatingInput">Value*</label>
													<input type="text" id="br__answer_value_add'.$r_ans->id.'" name="br__answer_value_add'.$r_ans->id.'" class="form-control" value="'.$r_ans->answer_value.'" placeholder="Enter price" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
												</div>								
									</div>
									<div class="col-sm-8">
												<div class="form-floating mb-3">
													<label for="floatingInput">Answer (for customer only)</label>
													<input type="text" id="br__answer_content_add'.$r_ans->id.'" name="br__answer_content_add'.$r_ans->id.'" class="form-control" value="'.$lead_answer.'" placeholder="Enter answer (for customer only)" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer (for customer only)"  />
												</div>								
									</div>	
								</div>';							
							}
							else
							{
								$answer_caption = "Enter Answer*";
								if($r->type == "Inputboxes") $answer_caption = "Enter Answer";
								
								if($counter == 0) $note = '<p><span class="badge rounded-pill bg-info text-dark">ANSWERS</span></p>';
								$rdata[$i]['ans'] .= $note.'
								<input type="hidden" id="answer_id_'.$r->id.'" name="answer_id_'.$r->id.'" value="'.$r_ans->id.'" />
								<div class="row justify-content-start">
									<div class="col-sm-3">
												<div class="form-floating mb-3">
													<label for="floatingInput">Value*</label>
													<input type="text" id="br__answer_value_add'.$r_ans->id.'" name="br__answer_value_add'.$r_ans->id.'" class="form-control" value="'.$r_ans->answer_value.'" placeholder="Enter price" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
												</div>								
									</div>
									<div class="col-sm-6">
												<div class="form-floating mb-3">
													<label for="floatingInput">'.$answer_caption.'</label>
													<input type="text" id="br__answer_content_add'.$r_ans->id.'" name="br__answer_content_add'.$r_ans->id.'" class="form-control" value="'.$r_ans->answer_content.'" placeholder="Enter answer" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$answer_caption.'" />
												</div>								
									</div>
									<div class="col-sm-3">
										<div class="row justify-content-start">
											<div class="col-3"><button type="button" class="btn btn-outline-secondary btn_red" value="-" onclick="javascript: answers_update__save_all_changes(\'delete\', '.$r_ans->id.'); "><i class="zmdi zmdi-delete"></i></button></div>
										</div>
										<!--<div class="col-4"><button type="button" class="btn btn-outline-secondary btn_red" data-bs-toggle="modal" data-bs-target="#br__dependants_modal" onClick="javascript: dependants_container__listing('.$r_ans->id.','.$r->id.',\''.$_REQUEST['ctype'].'\',\''.$_REQUEST['category'].'\'); ">Rules</button></div>-->		
										<br clear="all" /><br clear="all" />
									</div>
								</div>';
							}
							$counter++;
						}


							$note = '<p><span class="badge rounded-pill bg-info text-dark">ADD NEW ANSWER</span></p>';
							if($r->type == "Checkboxes")
							{
								$chk_status = ""; 
								$rdata[$i]['ans'] .= $note.'
								<div class="row justify-content-start">
									<div class="col-sm-3">
										<div class="form-floating mb-3">
											<label for="floatingInput">Value*</label>
											<input type="text" id="br__answer_value_add_new" name="br__answer_value_add_new" class="form-control" value="" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
										</div>								
									</div>
									<div class="col-sm-6">
										<div class="form-floating mb-3">
											<label for="floatingInput">Answer*</label>
											<input type="text" id="br__answer_content_add_new" name="br__answer_content_add_new" class="form-control" value="" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer*" />
										</div>								
									</div>		
								</div>';
							}
							elseif($r->type == "Comment Box")
							{
								$rdata[$i]['ans'] .= $note.'
								<div class="row justify-content-start">
									<div class="col-sm-3">
										<div class="form-floating mb-3">
											<label for="floatingInput">Value*</label>
											<input type="text" id="br__answer_value_add_new" name="br__answer_value_add_new" class="form-control" value="" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
										</div>								
									</div>
									<div class="col-sm-6">
										<div class="form-floating mb-3">
											<label for="floatingInput">Answer (for customer only)</label>
											<input type="text" id="br__answer_content_add_new" name="br__answer_content_add_new" class="form-control" value="" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer (for customer only)"  />
										</div>								
									</div>	
								</div>
								';							
							}
							else
							{
								$answer_caption = "Enter Answer*";
								if($r->type == "Inputboxes") $answer_caption = "Enter Answer";

								$rdata[$i]['ans'] .= $note.'
								<div class="row justify-content-start">
									<div class="col-sm-3">
										<div class="form-floating mb-3">
											<label for="floatingInput">Value*</label>
											<input type="text" id="br__answer_value_add_new" name="br__answer_value_add_new" class="form-control" value="" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
										</div>								
									</div>
									<div class="col-sm-6">
										<div class="form-floating mb-3">
											<label for="floatingInput">'.$answer_caption.'</label>
												<input type="text" id="br__answer_content_add_new" name="br__answer_content_add_new" class="form-control" value="" placeholder="" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$answer_caption.'" />
										</div>								
									</div>
								</div>';
							}

					}
					$i++;
				}
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 
			}
			else
			{
				$return_data["result_data"] = $rdata;
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;				
		}




		static public function br__get_details()
		{
			$return_data = array();
			$rdata = array();
			$return_data["redirect"] = '';
			
				$category_query = " AND category_id='".$_REQUEST['category']."'";

			if($_REQUEST["ctype"] == "ADMIN") 
			{
				$ctype_ = "ADMIN";
				$res = self::$database->query("SELECT * FROM questions WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_'".$category_query." ORDER BY asc_order_list ASC");
			}
			elseif($_REQUEST["ctype"] == "DELETED") 
			{
				$ctype_ = "DELETED";
				$res = self::$database->query("SELECT * FROM questions WHERE content_type ='$ctype_'".$category_query." ORDER BY asc_order_list ASC");
			}			
			else 
			{
				$ctype_ = "PUBLIC";
				$res = self::$database->query("SELECT * FROM questions WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_'".$category_query." ORDER BY asc_order_list ASC");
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
					$rdata[$i]['required'] = $r->required;
					$rdata[$i]['minimum'] = $r->minimum;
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

					$ans = self::$database->query("SELECT id, answer_content, answer_value FROM answers WHERE question_id='".$r->id."' ORDER BY id ASC");
					if($ans->num_rows > 0)
					{
						$counter = 0;
						while ($r_ans = $ans->fetch_object())
						{


							$note = "";
							if($r->type == "Checkboxes")
							{
								if($counter == 0) $note = '<p><span class="badge rounded-pill bg-info text-dark">ANSWERS</span></p>';
								$chk_status = ""; 
								$rdata[$i]['ans'] .= $note.'
								<input type="hidden" id="answer_id_'.$r->id.$counter.'" name="answer_id_'.$r->id.$counter.'" value="'.$r_ans->id.'" />
								<div class="row justify-content-start">
									<div class="col-sm-3">
												<div class="form-floating mb-3">
													<label for="floatingInput">Value*</label>
													<input type="text" id="br__answer_value_add'.$r->id.$counter.'" name="br__answer_value_add'.$r->id.$counter.'" class="form-control" value="'.$r_ans->answer_value.'" placeholder="Enter price" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
												</div>								
									</div>
									<div class="col-sm-6">
												<div class="form-floating mb-3">
													<label for="floatingInput">Answer*</label>
													<input type="text" id="br__answer_content_add'.$r->id.$counter.'" name="br__answer_content_add'.$r->id.$counter.'" class="form-control" value="'.$r_ans->answer_content.'" placeholder="Enter answer" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer*" />
												</div>								
									</div>		
									<div class="col-sm-3">
										<div class="row justify-content-start">
											<div class="col-3"><button type="button" class="btn btn-outline-secondary btn_red" value="+" onclick="javascript: answers_update__add_option('.$r->id.',0,\''.$r->type.'\'); "><i class="zmdi zmdi-plus-circle"></i></button></div>
											<div class="col-3"><button type="button" class="btn btn-outline-secondary btn_red" value="-" onclick="javascript: answers_update__delete_option('.$r->id.','.$i.',\''.$r->type.'\'); "><i class="zmdi zmdi-delete"></i></button></div>
											<!--<div class="col-4"><button type="button" class="btn btn-outline-secondary btn_red" data-bs-toggle="modal" data-bs-target="#br__dependants_modal" onClick="javascript: dependants_container__listing('.$r_ans->id.','.$r->id.',\''.$_REQUEST['ctype'].'\',\''.$_REQUEST['category'].'\'); ">Rules</button></div>-->
											<br clear="all" /><br clear="all" />
										</div>											
									</div>
								</div>';
							}
							elseif($r->type == "Comment Box")
							{
								if($counter == 0) $note = '<p><span class="badge rounded-pill bg-info text-dark">ANSWER</span></p>';
								$rdata[$i]['ans'] .= $note.'
								<input type="hidden" id="answer_id_'.$r->id.$counter.'" name="answer_id_'.$r->id.$counter.'" value="'.$r_ans->id.'" />
								<div class="row justify-content-start">
									<div class="col-sm-4">
												<div class="form-floating mb-3">
													<label for="floatingInput">Value*</label>
													<input type="text" id="br__answer_value_add'.$r->id.$counter.'" name="br__answer_value_add'.$r->id.$counter.'" class="form-control" value="'.$r_ans->answer_value.'" placeholder="Enter price" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
												</div>								
									</div>
									<div class="col-sm-8">
												<div class="form-floating mb-3">
													<label for="floatingInput">Answer (for customer only)</label>
													<input type="text" id="br__answer_content_add'.$r->id.$counter.'" name="br__answer_content_add'.$r->id.$counter.'" class="form-control" value="'.$lead_answer.'" placeholder="Enter answer (for customer only)" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer (for customer only)"  />
												</div>								
									</div>	
								</div>';							
							}
							else
							{
								$answer_caption = "Enter Answer*";
								if($r->type == "Inputboxes") $answer_caption = "Enter Answer";
								
								if($counter == 0) $note = '<p><span class="badge rounded-pill bg-info text-dark">ANSWERS</span></p>';
								$rdata[$i]['ans'] .= $note.'
								<input type="hidden" id="answer_id_'.$r->id.$counter.'" name="answer_id_'.$r->id.$counter.'" value="'.$r_ans->id.'" />
								<div class="row justify-content-start">
									<div class="col-sm-3">
												<div class="form-floating mb-3">
													<label for="floatingInput">Value*</label>
													<input type="text" id="br__answer_value_add'.$r->id.$counter.'" name="br__answer_value_add'.$r->id.$counter.'" class="form-control" value="'.$r_ans->answer_value.'" placeholder="Enter price" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
												</div>								
									</div>
									<div class="col-sm-6">
												<div class="form-floating mb-3">
													<label for="floatingInput">'.$answer_caption.'</label>
													<input type="text" id="br__answer_content_add'.$r->id.$counter.'" name="br__answer_content_add'.$r->id.$counter.'" class="form-control" value="'.$r_ans->answer_content.'" placeholder="Enter answer" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$answer_caption.'" />
												</div>								
									</div>
									<div class="col-sm-3">
										<div class="row justify-content-start">
											<div class="col-3"><button type="button" class="btn btn-outline-secondary btn_red" value="+" onclick="javascript: answers_update__add_option('.$r->id.',0,\''.$r->type.'\'); "><i class="zmdi zmdi-plus-circle"></i></button></div>
											<div class="col-3"><button type="button" class="btn btn-outline-secondary btn_red" value="-" onclick="javascript: answers_update__delete_option('.$r->id.','.$i.',\''.$r->type.'\'); "><i class="zmdi zmdi-delete"></i></button></div>
											<!--<div class="col-4"><button type="button" class="btn btn-outline-secondary btn_red" data-bs-toggle="modal" data-bs-target="#br__dependants_modal" onClick="javascript: dependants_container__listing('.$r_ans->id.','.$r->id.',\''.$_REQUEST['ctype'].'\',\''.$_REQUEST['category'].'\'); ">Rules</button></div>-->
										</div>
										<br clear="all" /><br clear="all" />
									</div>
								</div>';
							}
							
							array_push($_SESSION['answer_update__add_options'.$r->id],1);
							$counter++;
						}
					}
					$i++;
				}
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 
			}
			else
			{
				$return_data["result_data"] = $rdata;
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
			if($_REQUEST["option_type"] == "Inputboxes") $enter_answer = "Enter answer";
			else $enter_answer = "Enter answer*";

			for($i = 0 ; $i < count($_SESSION['answer_update__add_options'.$_REQUEST["selected_question_id"]]) ; $i++) 
			{
				if($_SESSION['answer_update__add_options'.$_REQUEST["selected_question_id"]][$i])
				{ 
					$return_data["msg"] .= '
					<input type="hidden" id="answer_id_'.$_REQUEST["selected_question_id"].$i.'" name="answer_id_'.$_REQUEST["selected_question_id"].$i.'" value="'.$_REQUEST["answer_id_".$_REQUEST["selected_question_id"].$i].'" />
					<div class="row justify-content-start">
						<div class="col-sm-4">
							<div class="form-floating mb-3"> 
								<label for="floatingInput">Value*</label>
								<input type="text" id="br__answer_value_add'.$_REQUEST["selected_question_id"].$i.'" name="br__answer_value_add'.$_REQUEST["selected_question_id"].$i.'" class="form-control" value="'.$_REQUEST["br__answer_value_add".$_REQUEST["selected_question_id"].$i].'" placeholder="Enter price" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
							</div>								
						</div>				
						<div class="col-sm-6">
							<div class="form-floating mb-3">
								<label for="floatingInput">'.$enter_answer.'</label>
								<input type="text" id="br__answer_content_add'.$_REQUEST["selected_question_id"].$i.'" name="br__answer_content_add'.$_REQUEST["selected_question_id"].$i.'" class="form-control" value="'.$_REQUEST["br__answer_content_add".$_REQUEST["selected_question_id"].$i].'" placeholder="'.$enter_answer.'" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$enter_answer.'" />
							</div>						
						</div>
						<div class="col-sm-2">
							<div class="row justify-content-start">
								<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="+" onclick="javascript: answers_update__add_option('.$_REQUEST["selected_question_id"].','.$i.',\''.$_REQUEST["option_type"].'\'); "><i class="zmdi zmdi-plus-circle"></i></button></div>
								<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="-" onclick="javascript: answers_update__delete_option('.$_REQUEST["selected_question_id"].','.$i.',\''.$_REQUEST["option_type"].'\'); "><i class="zmdi zmdi-delete"></i></button></div>
							</div>								
						</div>
					</div>';					
				}
			}

				$return_data["msg"] .= '
				<input type="hidden" id="answer_id_'.$_REQUEST["selected_question_id"].$i.'" name="answer_id_'.$_REQUEST["selected_question_id"].$i.'" value="0" />
				<div class="row justify-content-start">
					<div class="col-sm-4">
						<div class="form-floating mb-3">
							<label for="floatingInput">Value*</label>
							<input type="text" id="br__answer_value_add'.$_REQUEST["selected_question_id"].$i.'" name="br__answer_value_add'.$_REQUEST["selected_question_id"].$i.'" class="form-control" value="'.$_REQUEST["br__answer_value_add".$_REQUEST["selected_question_id"].$i].'" placeholder="Enter price*" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
						</div>								
					</div>				
					<div class="col-sm-6">
						<div class="form-floating mb-3">
							<label for="floatingInput">'.$enter_answer.'</label>
							<input type="text" id="br__answer_content_add'.$_REQUEST["selected_question_id"].$i.'" name="br__answer_content_add'.$_REQUEST["selected_question_id"].$i.'" class="form-control" value="'.$_REQUEST["br__answer_content_add".$_REQUEST["selected_question_id"].$i].'" placeholder="'.$enter_answer.'" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$enter_answer.'" />
						</div>						
					</div>
					<div class="col-sm-2">
						<div class="row justify-content-start">
							<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="+" onclick="javascript: answers_update__add_option('.$_REQUEST["selected_question_id"].','.$i.',\''.$_REQUEST["option_type"].'\'); "><i class="zmdi zmdi-plus-circle"></i></button></div>
							<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="-" onclick="javascript: answers_update__delete_option('.$_REQUEST["selected_question_id"].','.$i.',\''.$_REQUEST["option_type"].'\'); "><i class="zmdi zmdi-delete"></i></button></div>
						</div>							
					</div>							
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

			$res = self::$database->query("SELECT id FROM questions WHERE customer_id='".$_SESSION["br__customer_id"]."' AND id='".$_REQUEST["br__question_id"]."' LIMIT 1");
			if($res->num_rows > 0)
			{

				if($_REQUEST["a"] == "delete")
				{
					self::$database->query("UPDATE ".self::$prefix."answers SET content_type='DELETED' WHERE id='".$_REQUEST['aid']."'");
					$return_data["msg"] = 'Deleted successfully!'; 
				}
				else
				{				
					$return_data["msg"] = 'You changes has been successfully saved!'; 
					$rdata = array();
					$i = 0;
					while ($r = $res->fetch_object())
					{

							$res_ans = self::$database->query("SELECT id FROM ".self::$prefix."answers WHERE content_type='ACTIVE' AND question_id='".$r->id."'");
							if($res_ans->num_rows > 0)
							{
								while ($r_ans = $res_ans->fetch_object())
								{	
									self::$database->query("UPDATE ".self::$prefix."answers SET answer_content='".$_REQUEST["br__answer_content_add".$r_ans->id]."', answer_value='".$_REQUEST["br__answer_value_add".$r_ans->id]."' WHERE id='".$r_ans->id."'");
								}	
							}
									
							self::$database->query("UPDATE ".self::$prefix."questions SET question_content='".self::$database->real_escape_string($_REQUEST["br__question_content"])."', type='".self::$database->real_escape_string($_REQUEST["br__type"])."', asc_order='".self::$database->real_escape_string($_REQUEST["br__asc_order"])."', required='".self::$database->real_escape_string($_REQUEST["br__required"])."', minimum='".self::$database->real_escape_string($min_value)."', category_id='".self::$database->real_escape_string($_REQUEST["category"])."' WHERE id='".$r->id."'");

							if($_REQUEST["br__answer_content_add_new"] <> "" && $_REQUEST["br__answer_value_add_new"] <> "")
							{
								self::$database->query("INSERT INTO ".self::$prefix."answers SET content_type='ACTIVE', question_id='".$r->id."', answer_content='".$_REQUEST["br__answer_content_add_new"]."', answer_value='".$_REQUEST["br__answer_value_add_new"]."'");
							}
							$i++;
					}
				

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save('', 'PRICING', 'Updated pricing questionnaire answers.');
						############### save logs ###############
						#########################################
				}

				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
			}
			else
			{
				$return_data["result_data"] = $rdata;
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
					<div class="col-sm-4">
						<div class="form-floating mb-3">
							<input type="text" id="br__answer_value_add'.$_REQUEST["selected_question_id"].'0" name="br__answer_value_add'.$_REQUEST["selected_question_id"].'0" class="form-control" value="" placeholder="Value*" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
							<label for="floatingInput">Value*</label>
						</div>
					</div>
					<div class="col-sm-8">
						<div class="form-floating mb-3">
							<input type="text" id="br__answer_content_add'.$_REQUEST["selected_question_id"].'0" name="br__answer_content_add'.$_REQUEST["selected_question_id"].'0" class="form-control" value="" placeholder="Answer (for customer only)" data-bs-toggle="tooltip" data-bs-placement="top" title="Answer (for customer only)" />
							<label for="floatingInput">Answer (for customer only)</label>
						</div>								
					</div>
				</div>';				
			}
			else
			{
				if($_REQUEST["option_type"] == "Checkboxes") $option_type_ = "checkbox";
				if($_REQUEST["option_type"] == "Multiple Choice") $option_type_ = "radio";
				if($_REQUEST["option_type"] == "Inputboxes") $enter_answer = "Enter answer";
				else $enter_answer = "Enter answer*";
				
				$add_new = '
				<input type="hidden" id="answer_id_'.$_REQUEST["selected_question_id"].'0" value="0" />
				<div class="row justify-content-start">
					<div class="col-sm-4">
						<div class="form-floating mb-3">
							<label for="floatingInput">Value*</label>
							<input type="text" id="br__answer_value_add'.$_REQUEST["selected_question_id"].'0" name="br__answer_value_add'.$_REQUEST["selected_question_id"].'0" class="form-control" value="" placeholder="Enter price*" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
						</div>								
					</div>
					<div class="col-sm-5">
						<div class="form-floating mb-3">
							<label for="floatingInput">'.$enter_answer.'</label>
							<input type="text" id="br__answer_content_add'.$_REQUEST["selected_question_id"].'0" name="br__answer_content_add'.$_REQUEST["selected_question_id"].'0" class="form-control" value="" placeholder="'.$enter_answer.'" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$enter_answer.'" />
						</div>
					</div>
					<div class="col-sm-2">
						<div class="row justify-content-start">
							<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="+" onclick="javascript: answers_update__add_option('.$_REQUEST["selected_question_id"].',0,\''.$_REQUEST["option_type"].'\'); "><i class="zmdi zmdi-plus-circle"></i></button></div>
							<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="-" onclick="javascript: answers_update__delete_option('.$_REQUEST["selected_question_id"].',0,\''.$_REQUEST["option_type"].'\'); "><i class="zmdi zmdi-delete"></i></button></div>
						</div>							
					</div>							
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

			self::$database->query("DELETE FROM ".self::$prefix."questions_dependant WHERE question_id='".self::$database->real_escape_string($_REQUEST["selected_question_id"])."' AND answer_id='".self::$database->real_escape_string($_REQUEST["delete_id"])."'");
			
			$_SESSION['answer_update__add_options'.$_REQUEST["selected_question_id"]][$_REQUEST["delete_id"]] = 0;
			
			if($_REQUEST["option_type"] == "Checkboxes") $option_type_ = "checkbox";
			if($_REQUEST["option_type"] == "Multiple Choice") $option_type_ = "radio";
			if($_REQUEST["option_type"] == "Inputboxes") $enter_answer = "Enter answer";
			else $enter_answer = "Enter answer*";
				
			for($i = 0 ; $i < count($_SESSION['answer_update__add_options'.$_REQUEST["selected_question_id"]]) ; $i++) 
			{
				if($_SESSION['answer_update__add_options'.$_REQUEST["selected_question_id"]][$i])
				{
					$return_data["msg"] .= '
					<input type="hidden" id="answer_id_'.$_REQUEST["selected_question_id"].$i.'" name="answer_id_'.$_REQUEST["selected_question_id"].$i.'" value="'.$_REQUEST["answer_id_".$_REQUEST["selected_question_id"].$i].'" />
					<div class="row justify-content-start">
						<div class="col-4">
							<div class="form-floating mb-3">
								<label for="floatingInput">Value*</label>
								<input type="text" id="br__answer_value_add'.$_REQUEST["selected_question_id"].$i.'" name="br__answer_value_add'.$_REQUEST["selected_question_id"].$i.'" class="form-control" value="'.$_REQUEST["br__answer_value_add".$_REQUEST["selected_question_id"].$i].'" placeholder="Enter price" data-bs-toggle="tooltip" data-bs-placement="top" title="Value*" />
							</div>								
						</div>				
						<div class="col-6">
							<div class="form-floating mb-3">
								<label for="floatingInput">'.$enter_answer.'</label>
								<input type="text" id="br__answer_content_add'.$_REQUEST["selected_question_id"].$i.'" name="br__answer_content_add'.$_REQUEST["selected_question_id"].$i.'" class="form-control" value="'.$_REQUEST["br__answer_content_add".$_REQUEST["selected_question_id"].$i].'" placeholder="'.$enter_answer.'" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$enter_answer.'" />
							</div>						
						</div>
						<div class="col-2">
							<div class="row justify-content-start">
								<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="+" onclick="javascript: answers_update__add_option('.$_REQUEST["selected_question_id"].','.$i.',\''.$_REQUEST["option_type"].'\'); "><i class="zmdi zmdi-plus-circle"></i></button></div>
								<div class="col-5"><button type="button" class="btn btn-outline-secondary btn_red" value="-" onclick="javascript: answers_update__delete_option('.$_REQUEST["selected_question_id"].','.$i.',\''.$_REQUEST["option_type"].'\'); "><i class="zmdi zmdi-delete"></i></button></div>
							</div>								
						</div>								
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
