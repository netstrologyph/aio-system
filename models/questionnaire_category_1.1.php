<?php
	class br__questionnaire
	{
		static protected $prefix = '';  
		static protected $database = '';
		static protected $url;
		static protected $path;
		static protected $tplPath;  
		static protected $validTemplates = array( 'pricing.model');
		static protected $defaultTemplate = 'pricing.model';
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

		static public function br__edit_model()
		{
			$return_data = array();
			$return_data["redirect"] = '';
	
			if($_REQUEST["method"]=="save")		
			{
				self::$database->query("UPDATE questions_category SET question_content='".$_REQUEST["br__edit_form_text"]."' WHERE customer_id='".$_SESSION["br__customer_id"]."' AND id='".$_REQUEST["category_id"]."'");
			}

			$res = self::$database->query("SELECT question_content FROM questions_category WHERE customer_id='".$_SESSION["br__customer_id"]."' AND id='".$_REQUEST["category_id"]."' LIMIT 1");

			$rdata = array();
			if($res->num_rows > 0)
			{
				while ($r = $res->fetch_object())
				{
					$question_content = $r->question_content;
				}
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = $question_content; 
			}
			else
			{
				$return_data["result_data"] = $rdata;
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;				
		}	

		static public function br__set_primary()
		{
			$return_data = array();
			$return_data["redirect"] = ''; 
			$ctype_ = "ADMIN";

					//$res3 = self::$database->query("UPDATE questions_category SET type=0 WHERE content_type = '$ctype_' AND type=1");
					$res3 = self::$database->query("UPDATE questions_category SET type=0 WHERE customer_id='".$_SESSION["br__customer_id"]."'");
					$res3 = self::$database->query("UPDATE questions_category SET type=1 WHERE id='".$_REQUEST['category_id']."'");
					$return_data["result_data"] = '';
					$return_data["result"] = true; 
					$return_data["msg"] = '<div class="alert alert-success" role="alert">Successfully set as primary!</div>'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save('', 'PRICING', 'Set to primary.');
						############### save logs ###############
						#########################################

				return $return_data;				
		}

		static public function br__copy_default_pricing()
		{
			$return_data = array();
			$return_data["redirect"] = ''; 

				########### save default questionnaire ##################################
				//$ctype_ = "PUBLIC";
				//$res = self::$database->query("UPDATE questions SET content_type='DELETED' WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_'");
				//$res = self::$database->query("UPDATE questions_category SET content_type='DELETED' WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_'");
				$ctype_ = "ADMIN";
				


					############ save default pricing ####################
					$res5 = self::$database->query("SELECT question_content FROM questions_category WHERE id='".$_REQUEST['category_id']."' AND content_type = '$ctype_'");
					while ($r5 = $res5->fetch_object())
					{
						$res6 = self::$database->query("SELECT question_content FROM questions_category WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type = 'PUBLIC' AND question_content='".$r5->question_content."'");
						while ($r6 = $res6->fetch_object())
						{
							$return_data["result_data"] = $rdata;
							$return_data["result"] = false; 
							$return_data["msg"] = '<div class="alert alert-warning" role="alert">Pricing model is already exist on your list!</div>'; 
							return $return_data;						
						}						
					}				

					$res2 = self::$database->query("SELECT * FROM questions WHERE category_id='".$_REQUEST['category_id']."' AND content_type = '$ctype_' ORDER BY asc_order_list ASC");
					while ($r = $res2->fetch_object())
					{
						//save questions
						$set_ = "SET 
							id_reference = '".$r->id."',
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
					}			

					$res2_b = self::$database->query("SELECT * FROM questions WHERE content_type = 'PUBLIC' AND customer_id = '".$_SESSION["br__customer_id"]."' AND category_id='".$_REQUEST['category_id']."' ORDER BY asc_order_list ASC");
					while ($r = $res2_b->fetch_object())
					{										
						$ans = self::$database->query("SELECT id, answer_content, answer_value FROM answers WHERE question_id='".$r->id_reference."' ORDER BY id ASC");
						if($ans->num_rows > 0)
						{
							$counter = 0;
							while ($r_ans = $ans->fetch_object())
							{
								//save answeres
								$set_ = "SET 
									question_id = '".$r->id."',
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
										$ques = self::$database->query("SELECT id FROM questions WHERE id_reference='".$r_dep->question_id."' LIMIT 1");
										if($ques->num_rows > 0)
										{
											while ($r_ques = $ques->fetch_object())
											{
												$ques_result_id = $r_ques->id;
											}
										}

										//save answeres
										$set_ = "SET 
											customer_id = '".$_SESSION["br__customer_id"]."',
											question_id = '".$ques_result_id."',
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
					################### end save default pricing ##########################


						########### save default menu option ##################################
							$category_query = " AND category_id='".$_REQUEST["category_id"]."'";
							$res2 = self::$database->query("SELECT * FROM admin_questions WHERE content_type = '$ctype_'".$category_query." ORDER BY asc_order_list ASC");
							while ($r = $res2->fetch_object())
							{
								//save questions
								$set_ = "SET 
									customer_id = '".$_SESSION["br__customer_id"]."',
									question_content = '".$r->question_content."',
									type = '".$r->type."',
									asc_order = '".$r->asc_order."',
									content_type = 'PUBLIC',
									category_id = '".$r->category_id."'";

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
						########### end ##################################


					$res3 = self::$database->query("SELECT * FROM questions_category WHERE id='".$_REQUEST['category_id']."' AND content_type = '$ctype_' ORDER BY asc_order_list ASC");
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
							self::$database->query("UPDATE ".self::$prefix."admin_questions SET category_id='".$generated_question_id3."' WHERE customer_id='".$_SESSION["br__customer_id"]."' AND category_id='".$r3->id."'");
						//end
					}					

					$return_data["result_data"] = $rdata;
					$return_data["result"] = true; 
					$return_data["msg"] = '<div class="alert alert-success" role="alert">Successfully Copied!</div>'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save('', 'PRICING', 'Copied to default.');
						############### save logs ###############
						#########################################

				return $return_data;				
		}

		static public function br__admin_sort()
		{
			$ids = $_REQUEST['ids'];
			$arr = explode(',',$ids);
			for($i=1;$i<=count($arr);$i++)
			{
				if($arr[$i-1] <> "undefined") { self::$database->query("UPDATE questions_category SET asc_order_list = ".$i." WHERE id = ".$arr[$i-1]); }
			}
		}

		static public function br__reset_to_default()
		{
			$return_data = array();
			$return_data["redirect"] = ''; 
			

				########### save default questionnaire ##################################
				$ctype_ = "PUBLIC";
				$res = self::$database->query("DELETE FROM questions_category WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_'");
				$ctype_ = "ADMIN";
				
					$res2 = self::$database->query("SELECT * FROM questions_category WHERE content_type = '$ctype_' ORDER BY asc_order_list ASC");
					while ($r = $res2->fetch_object())
					{
						//save questions
						$set_ = "SET 
							customer_id = '".$_SESSION["br__customer_id"]."',
							question_content = '".$r->question_content."',
							content_type = 'PUBLIC''";
								
							$res = self::$database->query("INSERT INTO ".self::$prefix."questions ".$set_);
							$generated_question_id = self::$database->insert_id;
							self::$database->query("UPDATE ".self::$prefix."questions_category SET asc_order_list='".$generated_question_id."' WHERE id='".$generated_question_id."'");
						//end

					}

					$return_data["result_data"] = $rdata;
					$return_data["result"] = true; 
					$return_data["msg"] = 'Successfully resetted!'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save('', 'PRICING', 'Pricing category Resetted to default.');
						############### save logs ###############
						#########################################

				return $return_data;				
		}
		
		
		static public function br__delete_selected_questionnaire()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if(isset($_REQUEST["id"]))
			{
				self::$database->query("UPDATE ".self::$prefix."questions_category SET content_type='DELETED' WHERE id='".self::$database->real_escape_string($_REQUEST["id"])."' AND customer_id='".$_SESSION["br__customer_id"]."'");
				$return_data["result"] = true; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_REQUEST["id"], 'PRICING', 'Pricing Category Deleted ID#'.$_REQUEST["id"].'.');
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
				content_type = '$ctype_'";
			
			$return_data["result"] = false; 
			if($_REQUEST["br__question_content"] == "")
				$return_data["msg"] = 'Question is Required!'; 
			else
			{
				$res = self::$database->query("INSERT INTO ".self::$prefix."questions_category ".$set_);
				$generated_question_id = self::$database->insert_id;
				self::$database->query("UPDATE ".self::$prefix."questions_category SET asc_order_list='".$generated_question_id."' WHERE id='".$generated_question_id."'");
				if($res)
				{

					$_SESSION['answer_add__add_otpions'] = array(); //reset
					
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($generated_question_id, 'PRICING', 'Added a new pricing category ID#'.$generated_question_id.'.');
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

	
							
		static public function br__questionnaire_answers_update__move()
		{
			$return_data = array();
			$return_data["redirect"] = '?page=br__questionnaire&action=report&ctype='.$_REQUEST["ctype"];
			$service_fee_total = 0;
			$return_data["result_data"] = NULL;

			$res2 = self::$database->query("SELECT id, asc_order_list FROM questions_category WHERE asc_order_list='".self::$database->real_escape_string($_REQUEST["move_id"])."' OR asc_order_list='".self::$database->real_escape_string($_REQUEST["selected_id"])."'");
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
					$res = self::$database->query("UPDATE questions_category SET asc_order_list='".self::$database->real_escape_string($_REQUEST["selected_id"])."' WHERE id='".$move_id__qid."'");
					$res = self::$database->query("UPDATE questions_category SET asc_order_list='".self::$database->real_escape_string($_REQUEST["move_id"])."' WHERE id='".$selected_id__qid."'");
			}
			
			if($res)
			{
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save('', 'PRICING', 'Moved pricing category questionnaire.');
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
	
			

		static public function br__get_details()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			if(@$_REQUEST["ctype"] == "ADMIN") 
			{
				$ctype_ = "ADMIN";
				$res = self::$database->query("SELECT * FROM questions_category WHERE content_type ='$ctype_' ORDER BY asc_order_list ASC");
				//$res = self::$database->query("SELECT * FROM questions_category WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_' ORDER BY asc_order_list ASC");
			}
			elseif(@$_REQUEST["ctype"] == "DELETED") 
			{
				$ctype_ = "DELETED";
				$res = self::$database->query("SELECT * FROM questions_category WHERE content_type ='$ctype_' ORDER BY asc_order_list ASC");
			}			
			else 
			{
				$ctype_ = "PUBLIC";
				$res = self::$database->query("SELECT * FROM questions_category WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_' ORDER BY asc_order_list ASC");
				
				########### save default questionnaire ##################################
				if($res->num_rows <= 0)
				{

					//check filter
					$res_set = self::$database->query("SELECT id, default_questionnaire FROM users_details WHERE id='".$_SESSION["br__customer_id"]."' LIMIT 1");
					if($res_set->num_rows > 0)
					{
						$res_set_row = $res_set->fetch_object();
						$res_set_row_result = $res_set_row->default_questionnaire;
					}
					//end
					
					if($res_set_row_result == "PENDING")
					{
						$ctype_ = "ADMIN";
						$res2 = self::$database->query("SELECT * FROM questions_category WHERE content_type = '$ctype_' ORDER BY asc_order_list ASC");
						while ($r = $res2->fetch_object())
						{
							//save questions
									$set_ = "SET 
										customer_id = '".$_SESSION["br__customer_id"]."',
										question_content = '".$r->question_content."',
										content_type = 'PUBLIC'";
											
										$res = self::$database->query("INSERT INTO ".self::$prefix."questions_category ".$set_);
										$generated_question_id = self::$database->insert_id;
										self::$database->query("UPDATE ".self::$prefix."questions_category SET asc_order_list='".$generated_question_id."' WHERE id='".$generated_question_id."'");
							//end
						}
						self::$database->query("UPDATE users_details SET default_questionnaire='EXECUTED' WHERE id='".$_SESSION["br__customer_id"]."'");
					}
					$ctype_ = "PUBLIC";
					$res = self::$database->query("SELECT * FROM questions_category WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_' ORDER BY asc_order_list ASC");
				}
				########### end ##################################
			}
			
			$rdata = array();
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
			
		
		static public function br__answers_update__save_all_changes()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if($_REQUEST["ctype"] == "ADMIN") $ctype_ = "ADMIN"; else $ctype_ = "PUBLIC";
			$res = self::$database->query("SELECT id FROM questions_category WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type='$ctype_' ORDER BY asc_order_list ASC");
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
								self::$database->query("DELETE FROM ".self::$prefix."questions_category WHERE id='".$r->id."'");
							}
						}
						else
						{		
							self::$database->query("UPDATE ".self::$prefix."questions_category SET question_content='".self::$database->real_escape_string($_REQUEST["br__question_content".$r->id])."' WHERE id='".$r->id."'");
						}
						$i++;
					}

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save('', 'PRICING', 'Updated pricing category.');
						############### save logs ###############
						#########################################

				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'You changes has been successfully saved!'; 
			}
			else
			{
				$return_data["result_data"] = $rdata;
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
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

		/*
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
		*/			
	}
