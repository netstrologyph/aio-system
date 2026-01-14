<?php
	class br__group
	{
		static protected $prefix = '';  
		static protected $database = '';
		static protected $url;
		static protected $path;
		static protected $tplPath;  
		static protected $validTemplates = array( 'group.model');
		static protected $defaultTemplate = 'group.model';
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
				self::$database->query("UPDATE group_category SET 
					question_content='".$_REQUEST["br__edit_form_text"]."',
					event_date_time='".$_REQUEST["br__edit_event_date_time"]."',
					max_limit='".$_REQUEST["br__edit_max_limit"]."'  
					WHERE customer_id='".$_SESSION["br__customer_id"]."' AND id='".$_REQUEST["category_id"]."'");
			}

			$res = self::$database->query("SELECT * FROM group_category WHERE customer_id='".$_SESSION["br__customer_id"]."' AND id='".$_REQUEST["category_id"]."' LIMIT 1");

			$rdata = array();
			$rer_data = "";
			if($res->num_rows > 0)
			{
				while ($r = $res->fetch_object())
				{
					$rer_data = $r->question_content."#".$r->event_date_time."#".$r->max_limit;
				}
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = $rer_data; 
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

					//$res3 = self::$database->query("UPDATE group_category SET type=0 WHERE content_type = '$ctype_' AND type=1");
					$res3 = self::$database->query("UPDATE group_category SET type=0 WHERE customer_id='".$_SESSION["br__customer_id"]."'");
					$res3 = self::$database->query("UPDATE group_category SET type=1 WHERE id='".$_REQUEST['category_id']."'");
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


		static public function br__admin_sort()
		{
			$ids = $_REQUEST['ids'];
			$arr = explode(',',$ids);
			for($i=1;$i<=count($arr);$i++)
			{
				if($arr[$i-1] <> "undefined") { self::$database->query("UPDATE group_category SET asc_order_list = ".$i." WHERE id = ".$arr[$i-1]); }
			}
		}

		
		static public function br__delete_selected_group()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if(isset($_REQUEST["id"]))
			{
				self::$database->query("UPDATE ".self::$prefix."group_category SET content_type='DELETED' WHERE id='".self::$database->real_escape_string($_REQUEST["id"])."' AND customer_id='".$_SESSION["br__customer_id"]."'");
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
				content_type = '".$ctype_."',
				event_date_time = '".self::$database->real_escape_string($_REQUEST["br__event_date_time"])."',
				max_limit = '".self::$database->real_escape_string($_REQUEST["br__event_max_limit"])."'";
			
			$return_data["result"] = false; 
			if($_REQUEST["br__question_content"] == "")
				$return_data["msg"] = 'Question is Required!'; 
			else
			{
				$res = self::$database->query("INSERT INTO ".self::$prefix."group_category ".$set_);
				$generated_question_id = self::$database->insert_id;
				self::$database->query("UPDATE ".self::$prefix."group_category SET asc_order_list='".$generated_question_id."' WHERE id='".$generated_question_id."'");
				if($res)
				{

					$_SESSION['answer_add__add_otpions'] = array(); //reset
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

			$res2 = self::$database->query("SELECT id, asc_order_list FROM group_category WHERE asc_order_list='".self::$database->real_escape_string($_REQUEST["move_id"])."' OR asc_order_list='".self::$database->real_escape_string($_REQUEST["selected_id"])."'");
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
					$res = self::$database->query("UPDATE group_category SET asc_order_list='".self::$database->real_escape_string($_REQUEST["selected_id"])."' WHERE id='".$move_id__qid."'");
					$res = self::$database->query("UPDATE group_category SET asc_order_list='".self::$database->real_escape_string($_REQUEST["move_id"])."' WHERE id='".$selected_id__qid."'");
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
				$res = self::$database->query("SELECT * FROM group_category WHERE content_type ='$ctype_' ORDER BY asc_order_list ASC");
				//$res = self::$database->query("SELECT * FROM group_category WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_' ORDER BY asc_order_list ASC");
			}
			elseif(@$_REQUEST["ctype"] == "DELETED") 
			{
				$ctype_ = "DELETED";
				$res = self::$database->query("SELECT * FROM group_category WHERE content_type ='$ctype_' ORDER BY asc_order_list ASC");
			}			
			else 
			{
				$ctype_ = "PUBLIC";
				$res = self::$database->query("SELECT * FROM group_category WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_' ORDER BY asc_order_list ASC");
				echo "SELECT * FROM group_category WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type ='$ctype_' ORDER BY asc_order_list ASC"; die();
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
					$rdata[$i]['max_limit'] = $r->max_limit;

					$rdata[$i]['quotes'] = 0;
					$res5 = self::$database->query("SELECT id FROM quote_details WHERE group_id='".$r->id."'");
					if($res5->num_rows > 0)
					{					
						$rdata[$i]['quotes'] = $res5->num_rows;
					}
						
					if($r->event_date_time <> "")
					{
						$t = strtotime($r->event_date_time);
						$rdata[$i]['event_date_time'] = date('d/m/y h:i A',$t);
					}
					else
					{
						
					}
					$i++;
				}
				var_dump($return_data["result_data"]); die();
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
			$res = self::$database->query("SELECT id FROM group_category WHERE customer_id='".$_SESSION["br__customer_id"]."' AND content_type='$ctype_' ORDER BY asc_order_list ASC");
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
								self::$database->query("DELETE FROM ".self::$prefix."group_category WHERE id='".$r->id."'");
							}
						}
						else
						{		
							self::$database->query("UPDATE ".self::$prefix."group_category SET question_content='".self::$database->real_escape_string($_REQUEST["br__question_content".$r->id])."' WHERE id='".$r->id."'");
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
		
	}
