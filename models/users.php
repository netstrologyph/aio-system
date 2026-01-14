<?php 
	class br__customer 
	{
		static protected $prefix = '';
		static protected $database = '';
		static protected $url;
		static protected $path;
		static protected $tplPath;
		static protected $validTemplates = array( 'customer_details', 'customer', 'admin.questionnaire', 'admin.questionnaire.answers', 'admin.questionnaire.answers.add', 'admin.questionnaire.quote.report', 'admin.questionnaire.quote.answers', 'admin.questionnaire.dependants', 'admin.questionnaire.edit.quote.answers','customer.update.account','customer.delete.account','customer.update.permission' );
		static protected $defaultTemplate = 'customer';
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




		static public function br__get_selected_permission_details()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$rdata = array();
			$return_data["msg"] = '';

			if(isset($_REQUEST["cid"]))
			{
				$qid = $_REQUEST["cid"];

				if($_REQUEST["save"] == "true")
				{
					$set_ = "SET 
							all_users_leads_access = '".self::$database->real_escape_string($_REQUEST["all_users_leads_access"])."',
							all_users_quotes_access = '".self::$database->real_escape_string($_REQUEST["all_users_quotes_access"])."',
							share_my_credit = '".self::$database->real_escape_string($_REQUEST["share_my_credit"])."',
							add_leads = '".self::$database->real_escape_string($_REQUEST["add_leads"])."',
							update_leads = '".self::$database->real_escape_string($_REQUEST["update_leads"])."',
							delete_leads = '".self::$database->real_escape_string($_REQUEST["delete_leads"])."',
							add_quotes = '".self::$database->real_escape_string($_REQUEST["add_quotes"])."',
							update_quotes = '".self::$database->real_escape_string($_REQUEST["update_quotes"])."',
							delete_quotes =   '".self::$database->real_escape_string($_REQUEST["delete_quotes"])."'";
						if($qid == "")
						{
							$return_data["result"] = false; 
							$return_data["msg"] = '
							<div class="alert alert-danger" role="alert">
							  ID not found!
							</div>'; 
							$res = false;
						}
						else
						{
							$res = self::$database->query("UPDATE ".self::$prefix."users_addon_permission ".$set_." WHERE users_details_id='".self::$database->real_escape_string($qid)."'");

							if($res) 
							{
								$return_data["result"] = true; 
								$return_data["msg"] = '
								<div class="alert alert-success" role="alert">
								  Successfully Saved!
								</div>'; 
							}
							else
							{
								$return_data["result"] = false; 
								$return_data["msg"] = '
								<div class="alert alert-danger" role="alert">
								  Failed to Save!
								</div>'; 
							}					
						}					
				}
			}
			$res = self::$database->query("SELECT * FROM users_addon_permission WHERE users_details_id='".$qid."' LIMIT 1");
			
			if($res->num_rows > 0) 
			{
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->users_details_id;
					$rdata[$i]['all_users_leads_access'] = $r->all_users_leads_access;
					$rdata[$i]['all_users_quotes_access'] = $r->all_users_quotes_access;
					$rdata[$i]['share_my_credit'] = $r->share_my_credit;
					$rdata[$i]['add_leads'] = $r->add_leads;
					$rdata[$i]['update_leads'] = $r->update_leads;
					$rdata[$i]['delete_leads'] = $r->delete_leads;
					$rdata[$i]['add_quotes'] = $r->add_quotes;
					$rdata[$i]['update_quotes'] = $r->update_quotes;
					$rdata[$i]['delete_quotes'] = $r->delete_quotes;
					$i++;
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
			}
			else
			{
					$set_ = "SET users_details_id='".self::$database->real_escape_string($qid)."'";
					self::$database->query("INSERT INTO users_addon_permission ".$set_);

					$res = self::$database->query("SELECT * FROM users_addon_permission WHERE users_details_id='".$qid."' LIMIT 1");
					
					if($res->num_rows > 0) 
					{
						$i = 0;
						while ($r = $res->fetch_object())
						{
							$rdata[$i]['id'] = $r->users_details_id;
							$rdata[$i]['all_users_leads_access'] = $r->all_users_leads_access;
							$rdata[$i]['all_users_quotes_access'] = $r->all_users_quotes_access;
							$rdata[$i]['share_my_credit'] = $r->share_my_credit;
							$rdata[$i]['add_leads'] = $r->add_leads;
							$rdata[$i]['update_leads'] = $r->update_leads;
							$rdata[$i]['delete_leads'] = $r->delete_leads;
							$rdata[$i]['add_quotes'] = $r->add_quotes;
							$rdata[$i]['update_quotes'] = $r->update_quotes;
							$rdata[$i]['delete_quotes'] = $r->delete_quotes;
							$i++;
						}				
						$return_data["result_data"] = $rdata;
						$return_data["result"] = true; 
					}
			}
			$template = 'customer.update.permission';
			$return_data["msg"] = self::renderTpl( $return_data, $template ) ;
			return $return_data;			
		}

		static public function br__customer_manager_my_users_save()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$res = self::$database->query("SELECT id FROM users_details WHERE email='".self::$database->real_escape_string($_REQUEST["br__email"])."' LIMIT 1");

			if($res->num_rows > 0)
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Email '.$_REQUEST["br__email"]." already exist!";				
			}
			else
			{
				$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
				$password = '';
				for ($i = 0; $i < 30; $i++) {
					$password .= $characters[mt_rand(0, strlen($characters) - 1)];
				}
				$hash = password_hash($password, PASSWORD_DEFAULT);
				
				if(isset($_REQUEST["br__type"])) $user_type = $_REQUEST["br__type"]; else $user_type = "CUSTOMER";
				
				$credit_to_add = 0;

				$set_ = "SET 
					first_name = '".self::$database->real_escape_string($_REQUEST["br__first_name"])."',
					last_name = '".self::$database->real_escape_string($_REQUEST["br__last_name"])."',
					email = '".self::$database->real_escape_string($_REQUEST["br__email"])."',
					company = '".self::$database->real_escape_string($_REQUEST["br__company"])."',
					password = '".$hash."',
					type = '".self::$database->real_escape_string($_REQUEST["br__type"])."',
					users_details_id = '".$_SESSION["br__customer_id"]."',
					addon_user = 'TRUE',
					status = 'ACTIVE',
					account_source_type = '".self::$database->real_escape_string($_REQUEST["br__account_source_type"])."'";						
				
				if($_REQUEST["br__email"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = '
					<div class="alert alert-danger" role="alert">
					  Email is Required!
					</div>'; 
					$res = false;
				}
				elseif($_REQUEST["br__last_name"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = '
					<div class="alert alert-danger" role="alert">
					  Last Name is Required!
					</div>'; 
					$res = false;
				}
				elseif($_REQUEST["br__last_name"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = '
					<div class="alert alert-danger" role="alert">
					  Last Name is Required!
					</div>'; 
					$res = false;
				}				
				else
				{

					#################################################################
					#################################################################
					############################# send email ########################
					$email_msg = "
					<p>Hi ".$_REQUEST["br__first_name"].",</p>
					<p>Your account has been sucessfully created. See details below:</p>
					<p>
						UserName: ".$_REQUEST["br__email"]."<br />
						Password: ".$password."
					</p><br />
					<p>Thanks,<br />
					".$_SESSION["portal_setup__company_name"]."</p>";
					$subject = "Account Details";
					$headers  = 'MIME-Version: 1.0' . "\r\n";			
					$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";			
					$headers .= "From: ".$_SESSION["portal_setup__email__sender_default"]; //$headers .= "From: ".$_SESSION["portal_setup__company_name"]." <".$_SESSION["portal_setup__email__sender_default"].">\r\nReply-To: ".$_SESSION["portal_setup__email__sender_default"]."\r\nReturn-Path: ".$_SESSION["portal_setup__email__sender_default"]."\r\n";
					mail($_REQUEST["br__email"],$subject,$email_msg,$headers);					
					############################# end ###############################
					#################################################################
					#################################################################
					


					$res = self::$database->query("INSERT INTO ".self::$prefix."users_details ".$set_);

					self::$database->query("INSERT INTO ".self::$prefix."admin SET customer_id='".self::$database->insert_id."', price_rounding='', price_uplifts_silver='70', price_uplifts_gold='120', menu_option1='BRONZE', menu_option2='SILVER', menu_option3='GOLD'");

						$new_created_id = $database->insert_id;

						#################################################################################
						#################################################################################
						###################### generate primary pricing model ###########################
						$ctype_ = "ADMIN";
						$dep2 = self::$database->query("SELECT id FROM questions_category WHERE content_type = '$ctype_' AND type=1 LIMIT 1");
						if($dep2->num_rows > 0)
						{
							while ($r_dep2 = $dep2->fetch_object())
							{
								$category_id = $r_dep2->id; 
							}
						}

						$res2 = self::$database->query("SELECT * FROM questions WHERE category_id='".$category_id."' AND content_type = '$ctype_' ORDER BY asc_order_list ASC");
						while ($r = $res2->fetch_object())
						{
							//save questions
							$set_ = "SET 
								customer_id = '".$new_created_id."',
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
									
							$ans = self::$database->query("SELECT id, answer_content, answer_value FROM answers WHERE question_id='".$r->id."' ORDER BY id ASC");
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


						$res3 = self::$database->query("SELECT * FROM questions_category WHERE id='".$category_id."' AND content_type = '$ctype_' ORDER BY asc_order_list ASC");
						while ($r3 = $res3->fetch_object())
						{
							//save questions
							$set3_ = "SET 
								customer_id = '".$new_created_id."',
								question_content = '".$r3->question_content."',
								content_type = 'PUBLIC'";

								$res = self::$database->query("INSERT INTO ".self::$prefix."questions_category ".$set3_);
								$generated_question_id3 = self::$database->insert_id;
								self::$database->query("UPDATE ".self::$prefix."questions_category SET asc_order_list='".$generated_question_id3."' WHERE id='".$generated_question_id3."'");
								self::$database->query("UPDATE ".self::$prefix."questions SET category_id='".$generated_question_id3."' WHERE customer_id='".$new_created_id."' AND category_id='".$r3->id."'");
							//end
						}	
						###################### end ###########################									
						######################################################
						######################################################




					if($res) 
					{
						$return_data["result"] = true; 
						$return_data["msg"] = '
						<div class="alert alert-success" role="alert">
						  An account has been successfully created with a temporary password [Password]!
						</div>'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($new_created_id, 'USER', 'New Add-on Account Created ID#'.$new_created_id);
						############### save logs ###############
						#########################################						
					}
					else
					{
						$return_data["result"] = false; 
						$return_data["msg"] = '
						<div class="alert alert-danger" role="alert">
						  Was not Successfully Saved!
						</div>'; 
					}					
				}
			}
			return $return_data;
		}

		static public function br__customer_myusers()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$rdata = array();

			$search_query = "addon_user='TRUE' AND users_details_id='".$_SESSION["br__customer_id"]."' AND status='ACTIVE'";
			$search_query_max = "";
			if($_REQUEST["br__keyword"] <> "")
			{
				$search_query .= " AND (email = '".self::$database->real_escape_string($_REQUEST["br__keyword"])."' OR 
				first_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%' OR 
				last_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%')";
				$search_query_max = $search_query;
			}
			

			//START: assigning variables
			$maxp = 30 ;
			$max = $_REQUEST["max"];
			$p = $_REQUEST["p"]; if(!isset($p)) $p = 1 ;
			$set = ($p-1)*$maxp ;
			//ENDED: assigning variables
			
			if($search_query <> "") { $search_query = "WHERE ".$search_query; }
			if($max == "")
			{
				$res_max = self::$database->query("SELECT id FROM users_details ".$search_query);
				$max = $res_max->num_rows;
			}

			$active_ = $_REQUEST['active'];
			$suspended_ = $_REQUEST['suspended'];
			$inactive_ = $_REQUEST['inactive'];

			if($active_ == "")
			{
				if($search_query_max <> "") { $search_query_max = $search_query_max." AND "; }
				$res_active = self::$database->query("SELECT id FROM users_details WHERE ".$search_query_max."status = 'ACTIVE'");
					$return_data["ACTIVE"] = $res_active->num_rows;
					$active_ = $return_data["ACTIVE"];

				$res_suspended = self::$database->query("SELECT id FROM users_details WHERE ".$search_query_max."status = 'SUSPENDED'");
					$return_data["SUSPENDED"] = $res_suspended->num_rows;
					$suspended_ = $return_data["SUSPENDED"];

				$res_inactive = self::$database->query("SELECT id FROM users_details WHERE ".$search_query_max."status = 'INACTIVE'");
					$return_data["INACTIVE"] = $res_inactive->num_rows;
					$inactive_ = $return_data["INACTIVE"];
			}
			else
			{
				$return_data["ACTIVE"] = $active_;
				$return_data["SUSPENDED"] = $suspended_;
				$return_data["INACTIVE"] = $inactive_;
			}

			$res = self::$database->query("SELECT * FROM users_details ".$search_query." ORDER BY id desc LIMIT $set, $maxp");

			//START: get link page
			$p2 = $p * $maxp ;
			if ($p == 1) $p1 = 1 ; 
			else $p1 = $p2 - $maxp + 1 ;
			if ($p2 > $max) $p2 = $max ;
			if ($p > 1) $return_data["PREVIOUS"] = '?page=br__customer_page&action=report&max='.$max.'&p='.($p-1).'&br__keyword='.$_REQUEST["br__keyword"].'&br__status='.$_REQUEST["br__status"].'&active='.$active_.'&suspended='.$suspended_.'&inactive='.$inactive_;
			if ($p2 != $max) 
			{ 
				if (round($max / $maxp) > $p-0.5) $return_data["NEXT"] = '?page=br__customer_page&action=report&max='.$max.'&p='.($p + 1).'&br__keyword='.$_REQUEST["br__keyword"].'&br__status='.$_REQUEST["br__status"].'&active='.$active_.'&suspended='.$suspended_.'&inactive='.$inactive_;
			}
			$return_data["NAVPAGE"] = 'Showing&nbsp;<span class="badge bg-secondary">'.$p1.'-'.$p2.'</span>&nbsp;of&nbsp;<span class="badge bg-secondary">'.$max.'</span>';
			//ENDED: get link page




			if($res->num_rows > 0) 
			{
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['first_name'] = $r->first_name;
					$rdata[$i]['last_name'] = $r->last_name;
					$rdata[$i]['address'] = $r->address;
					$rdata[$i]['city'] = $r->city;
					$rdata[$i]['state'] = $r->state;
					$rdata[$i]['phone'] = $r->phone;
					$rdata[$i]['email'] = $r->email;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['email_status'] = $r->email_status;
					$rdata[$i]['status'] = $r->status;
					$rdata[$i]['password'] = $r->password;
					$rdata[$i]['company'] = $r->company;
					$rdata[$i]['code'] = $r->code;
					$rdata[$i]['postcode'] = $r->postcode;
					$rdata[$i]['source'] = $r->source;
					$rdata[$i]['credit'] = $r->credit;
					$rdata[$i]['account_source_type'] = $r->account_source_type;
					$i++;
				}				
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

		static public function br__get_general_settings()
		{
			if($_REQUEST["method"] == "save_quote_background_option")
			{
				self::$database->query("UPDATE ".self::$prefix."users_details SET quote_bg_options='".self::$database->real_escape_string($_REQUEST["option_value"])."' WHERE id='".$_SESSION["br__customer_id"]."'");
				die();
			}

			$return_data = array();
			$return_data["redirect"] = '';

			if(isset($_REQUEST["cid"]))
			{
				$qid = $_REQUEST["cid"];
			}
			else
			{
				$qid = $_SESSION["br__customer_id"];
			}
			$res = self::$database->query("SELECT * FROM users_details WHERE id='".$qid."' LIMIT 1");
			
			if($res->num_rows > 0) 
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					if ($r->logo == '') { $rdata[$i]['logo'] = $_SESSION["portal_setup__site_url_setup"].'/views/assets/img/no-logo-yet.jpeg'; }
					else { $rdata[$i]['logo'] = $_SESSION["portal_setup__site_url_setup"].'/uploads/quote-bg/'.$r->logo; }
					
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['first_name'] = $r->first_name;
					$rdata[$i]['last_name'] = $r->last_name;
					$rdata[$i]['address'] = $r->address;
					$rdata[$i]['city'] = $r->city;
					$rdata[$i]['state'] = $r->state;
					$rdata[$i]['phone'] = $r->phone;
					$rdata[$i]['email'] = $r->email;
					$rdata[$i]['company'] = $r->company;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['status'] = $r->status;
					$rdata[$i]['password'] = $r->password;
					$rdata[$i]['postcode'] = $r->postcode;
					$rdata[$i]['credit'] = $r->credit;
					$rdata[$i]['account_source_type'] = $r->account_source_type;
					$rdata[$i]['quote_bg_color'] = $r->quote_bg_color;
					$_SESSION['quote_bg_color'] = $r->quote_bg_color;
					$rdata[$i]['quote_bg_options'] = $r->quote_bg_options;

					if($rdata[$i]['credit'] > 10) $rdata[$i]['credit_stats'] = "bg-success";	
					if($rdata[$i]['credit'] > 5) $rdata[$i]['credit_stats'] = "bg-warning";	
					else $rdata[$i]['credit_stats'] = "bg-danger";

					$i++;
				}				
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
		
		static public function br__save_quote_bg_color()
		{
			$_SESSION['quote_bg_color'] = $_REQUEST["quote_bg_color"];
			self::$database->query("UPDATE ".self::$prefix."users_details SET quote_bg_color='".self::$database->real_escape_string($_REQUEST["quote_bg_color"])."' WHERE id='".$_SESSION["br__customer_id"]."'");
			?>
			<script type="text/javascript">
				alert("Saved successfully!");
				window.location = "bg-picker/index.php";
			</script>
			<?php
		}

		static public function br__upload_bg()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			if(isset($_FILES['file']['name']))
			{
				$extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);

				$photo = $_SESSION["br__customer_id"]."-logo.".$extension;
				$res = self::$database->query("UPDATE users_details SET quote_bg='".$photo."' WHERE id='".$_SESSION["br__customer_id"]."'");
				$file = "uploads/quote-bg/".$photo;
				if (move_uploaded_file($_FILES['file']['tmp_name'],$file)) 
				{
					$filename_ = "uploads/quote-bg/".$photo;
					$file_p = pathinfo($filename_);
					extract(pathinfo($filename_));
				}

				#########################################
				############### save logs ###############
				$log_ = new br__logs();
				$log_->br__set_db(self::$database);	
				$log_->br__save($_SESSION["br__customer_id"], 'USER', 'Logo Uploaded');
				############### save logs ###############
				#########################################

				$return_data["result"] = true; 
				$return_data["msg"] = $filename_; 			
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Error!'; 				
			}
			return $return_data;
		}

		static public function export_to_csv()
		{
			$res = self::$database->query("SELECT * FROM users_details");
			if($res->num_rows > 0)
			{
			    $delimiter = ","; 
			    $filename = "members-data_" . date('Y-m-d') . ".csv"; 
			     
			    // Create a file pointer 
			    $f = fopen('php://memory', 'w'); 

			    // Set column headers 
			    $fields = array('id', 'first_name', 'last_name', 'address', 'city', 'state', 'phone', 'email', 'password', 'scode', 'type', 'source_id', 'logo', 'code', 'email_status', 'default_questionnaire', 'status', 'company', 'postcode', 'source', 'date_registered', 'last_login', 'credit', 'subscription', 'account_source_type'); 
			    fputcsv($f, $fields, $delimiter); 

				while ($r = $res->fetch_object())
				{
			        $lineData = array($r->id, $r->first_name, $r->last_name, $r->address, $r->city, $r->state, $r->phone, $r->email, $r->password, $r->scode, $r->type, $r->source_id, $r->logo, $r->code, $r->email_status, $r->default_questionnaire, $r->status, $r->company, $r->postcode, $r->source, $r->date_registered, $r->last_login, $r->credit, $r->subscription, $r->account_source_type); 
			        fputcsv($f, $lineData, $delimiter); 
				}

			    // Move back to beginning of file 
			    fseek($f, 0); 
			     
			    // Set headers to download file rather than displayed 
			    header('Content-Type: text/csv'); 
			    header('Content-Disposition: attachment; filename="' . $filename . '";'); 
			     
			    //output all remaining data on a file pointer 
			    fpassthru($f); 
			   				
			}
			else
			{
				echo 'No record found!';
			}
			die();
		}

		static public function br__get_details()
		{
			//START: import
			if($_REQUEST["method"] == "import")
			{
				// Allowed mime types
				    $fileMimes = array(
				        'text/x-comma-separated-values',
				        'text/comma-separated-values',
				        'application/octet-stream',
				        'application/vnd.ms-excel',
				        'application/x-csv',
				        'text/x-csv',
				        'text/csv',
				        'application/csv',
				        'application/excel',
				        'application/vnd.msexcel',
				        'text/plain'
				    );
				 

				    // Validate whether selected file is a CSV file
				    if (!empty($_FILES['importfile']['name']) && in_array($_FILES['importfile']['type'], $fileMimes))
				    {
				            // Open uploaded CSV file with read-only mode
				            $csvFile = fopen($_FILES['importfile']['tmp_name'], 'r');
				 
				            // Skip the first line
				            fgetcsv($csvFile);
				 
				            // Parse data from CSV file line by line
				             // Parse data from CSV file line by line
				            while (($getData = fgetcsv($csvFile, 10000, ",")) !== FALSE)
				            {
				                // Get row data
								$id = $getData[0]; $first_name = $getData[1]; $last_name = $getData[2]; $address = $getData[3]; $city = $getData[4]; $state = $getData[5]; $phone = $getData[6]; $email = $getData[7]; $password = $getData[8]; $scode = $getData[9]; $type = $getData[10]; $source_id = $getData[11]; $logo = $getData[12]; $code = $getData[13]; $email_status = $getData[14]; $default_questionnaire = $getData[15]; $status = $getData[16]; $company = $getData[17]; $postcode = $getData[18]; $source = $getData[19]; $date_registered = $getData[20]; $last_login = $getData[21]; $credit = $getData[22]; $subscription = $getData[23]; $account_source_type = $getData[24];
				 
				                // If user already exists in the database with the same email
								$res_max = self::$database->query("SELECT id FROM users_details WHERE id = '" . $getData[0] . "'");				 
								if($res_max->num_rows > 0) 
								{
				                     self::$database->query("UPDATE users_details SET id='".self::$database->real_escape_string($id)."', first_name='".self::$database->real_escape_string($first_name)."', last_name='".self::$database->real_escape_string($last_name)."', address='".self::$database->real_escape_string($address)."', city='".self::$database->real_escape_string($city)."', state='".self::$database->real_escape_string($state)."', phone='".self::$database->real_escape_string($phone)."', email='".self::$database->real_escape_string($email)."', password='".self::$database->real_escape_string($password)."', scode='".self::$database->real_escape_string($scode)."', type='".self::$database->real_escape_string($type)."', source_id='".self::$database->real_escape_string($source_id)."', logo='".self::$database->real_escape_string($logo)."', code='".self::$database->real_escape_string($code)."', email_status='".self::$database->real_escape_string($email_status)."', default_questionnaire='".self::$database->real_escape_string($default_questionnaire)."', status='".self::$database->real_escape_string($status)."', company='".self::$database->real_escape_string($company)."', postcode='".self::$database->real_escape_string($postcode)."', source='".self::$database->real_escape_string($source)."', date_registered='".self::$database->real_escape_string($date_registered)."', last_login='".self::$database->real_escape_string($last_login)."', credit='".self::$database->real_escape_string($credit)."', subscription='".self::$database->real_escape_string($subscription)."', account_source_type='".self::$database->real_escape_string($account_source_type)."' WHERE id='".$getData[0]."'");
				                }
				                else
				                {
				                     self::$database->query("INSERT INTO users_details ('id', 'first_name', 'last_name', 'address', 'city', 'state', 'phone', 'email', 'password', 'scode', 'type', 'source_id', 'logo', 'code', 'email_status', 'default_questionnaire', 'status', 'company', 'postcode', 'source', 'date_registered', 'last_login', 'credit', 'subscription', 'account_source_type') VALUES ('".self::$database->real_escape_string($id)."', '".self::$database->real_escape_string($first_name)."', '".self::$database->real_escape_string($last_name)."', '".self::$database->real_escape_string($address)."', '".self::$database->real_escape_string($city)."', '".self::$database->real_escape_string($state)."', '".self::$database->real_escape_string($phone)."', '".self::$database->real_escape_string($email)."', '".self::$database->real_escape_string($password)."', '".self::$database->real_escape_string($scode)."', '".self::$database->real_escape_string($type)."', '".self::$database->real_escape_string($source_id)."', '".self::$database->real_escape_string($logo)."', '".self::$database->real_escape_string($code)."', '".self::$database->real_escape_string($email_status)."', '".self::$database->real_escape_string($default_questionnaire)."', '".self::$database->real_escape_string($status)."', '".self::$database->real_escape_string($company)."', '".self::$database->real_escape_string($postcode)."', '".self::$database->real_escape_string($source)."', '".self::$database->real_escape_string($date_registered)."', '".self::$database->real_escape_string($last_login)."', '".self::$database->real_escape_string($credit)."', '".self::$database->real_escape_string($subscription)."', '".self::$database->real_escape_string($account_source_type)."')");
				 
				                }
				            }
				 
				            // Close opened CSV file
				            fclose($csvFile);

							echo '
							<script type="text/javascript">
								alert("Successfully imported!");
							</script>
							';				    	
				         
				    }
				    else
				    {
						echo '
						<script type="text/javascript">
							alert("Please select valid file!");
						</script>
						';				    	
				    }						

			}
			//ENDED: import


			$return_data = array();
			$return_data["redirect"] = '';
			
			$search_query = "";
			$search_query_max = "";
			if($_REQUEST["br__keyword"] <> "")
			{
				$search_query .= "(email = '".self::$database->real_escape_string($_REQUEST["br__keyword"])."' OR 
				first_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%' OR 
				last_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%')";
				$search_query_max = $search_query;
			}
			
			if($_REQUEST["br__status"] <> "")
			{
				if($search_query <> "")
					$search_query .= " AND (status = '".self::$database->real_escape_string($_REQUEST["br__status"])."')";
				else
					$search_query .= " status = '".self::$database->real_escape_string($_REQUEST["br__status"])."'";
			}
			
			//START: add credit
			if(isset($_REQUEST["credit_cid"]) && isset($_REQUEST["br__new_credit"])) 
			{
				self::$database->query("UPDATE users_details SET credit=credit+'".self::$database->real_escape_string($_REQUEST["br__new_credit"])."' WHERE id='".self::$database->real_escape_string($_REQUEST["credit_cid"])."'");
			}
			//END: add credit

			//START: assigning variables
			$maxp = 30 ;
			$max = $_REQUEST["max"];
			$p = $_REQUEST["p"]; if(!isset($p)) $p = 1 ;
			$set = ($p-1)*$maxp ;
			//ENDED: assigning variables
			
			
			if($search_query <> "") { $search_query = "WHERE ".$search_query; }
			if($max == "")
			{
				$res_max = self::$database->query("SELECT id FROM users_details ".$search_query);
				$max = $res_max->num_rows;
			}

			$active_ = $_REQUEST['active'];
			$suspended_ = $_REQUEST['suspended'];
			$inactive_ = $_REQUEST['inactive'];

			if($active_ == "")
			{
				if($search_query_max <> "") { $search_query_max = $search_query_max." AND "; }
				$res_active = self::$database->query("SELECT id FROM users_details WHERE ".$search_query_max."status = 'ACTIVE'");
					$return_data["ACTIVE"] = $res_active->num_rows;
					$active_ = $return_data["ACTIVE"];

				$res_suspended = self::$database->query("SELECT id FROM users_details WHERE ".$search_query_max."status = 'SUSPENDED'");
					$return_data["SUSPENDED"] = $res_suspended->num_rows;
					$suspended_ = $return_data["SUSPENDED"];

				$res_inactive = self::$database->query("SELECT id FROM users_details WHERE ".$search_query_max."status = 'INACTIVE'");
					$return_data["INACTIVE"] = $res_inactive->num_rows;
					$inactive_ = $return_data["INACTIVE"];
			}
			else
			{
				$return_data["ACTIVE"] = $active_;
				$return_data["SUSPENDED"] = $suspended_;
				$return_data["INACTIVE"] = $inactive_;
			}

			$res = self::$database->query("SELECT * FROM users_details ".$search_query." ORDER BY id desc LIMIT $set, $maxp");

			//START: get link page
			$p2 = $p * $maxp ;
			if ($p == 1) $p1 = 1 ; 
			else $p1 = $p2 - $maxp + 1 ;
			if ($p2 > $max) $p2 = $max ;
			if ($p > 1) $return_data["PREVIOUS"] = '?page=br__customer_page&action=report&max='.$max.'&p='.($p-1).'&br__keyword='.$_REQUEST["br__keyword"].'&br__status='.$_REQUEST["br__status"].'&active='.$active_.'&suspended='.$suspended_.'&inactive='.$inactive_;
			if ($p2 != $max) 
			{ 
				if (round($max / $maxp) > $p-0.5) $return_data["NEXT"] = '?page=br__customer_page&action=report&max='.$max.'&p='.($p + 1).'&br__keyword='.$_REQUEST["br__keyword"].'&br__status='.$_REQUEST["br__status"].'&active='.$active_.'&suspended='.$suspended_.'&inactive='.$inactive_;
			}
			$return_data["NAVPAGE"] = 'Showing&nbsp;<span class="badge bg-secondary">'.$p1.'-'.$p2.'</span>&nbsp;of&nbsp;<span class="badge bg-secondary">'.$max.'</span>';
			//ENDED: get link page




			if($res->num_rows > 0) 
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['first_name'] = $r->first_name;
					$rdata[$i]['last_name'] = $r->last_name;
					$rdata[$i]['address'] = $r->address;
					$rdata[$i]['city'] = $r->city;
					$rdata[$i]['state'] = $r->state;
					$rdata[$i]['phone'] = $r->phone;
					$rdata[$i]['email'] = $r->email;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['email_status'] = $r->email_status;
					$rdata[$i]['status'] = $r->status;
					$rdata[$i]['password'] = $r->password;
					$rdata[$i]['company'] = $r->company;
					$rdata[$i]['code'] = $r->code;
					$rdata[$i]['postcode'] = $r->postcode;
					$rdata[$i]['source'] = $r->source;
					$rdata[$i]['credit'] = $r->credit;
					$rdata[$i]['account_source_type'] = $r->account_source_type;
					$i++;
				}				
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
		

		static public function br__save()
		{
			$return_data = array();
			$return_data["redirect"] = '';
		
			$res = self::$database->query("SELECT id FROM users_details WHERE email='".self::$database->real_escape_string($_REQUEST["br__email"])."' LIMIT 1");
	
			if($res->num_rows > 0)
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Email '.$_REQUEST["br__email"]." already exist!";				
			}
			else
			{
				$password = self::$database->real_escape_string($_REQUEST["br__password"]);
				$hash = password_hash($password, PASSWORD_DEFAULT);
				
				//if(isset($_REQUEST["br__phone"])) $user_type = $_REQUEST["br__phone"]; else $user_type = "CUSTOMER";
				$user_type = "CUSTOMER";
				
				$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
				$randstring = '';
				for ($i = 0; $i < 10; $i++) {
					$randstring .= $characters[rand(0, strlen($characters))];
				}
				
				if($_REQUEST["s"] == "TRIAL")
				{
					$source_val = 'TRIAL';
					$status_val = 'ACTIVE';
					$_SESSION["br__profile_incomplete"] = true;
				}
				else
				{
					$source_val = 'SIGNUP';
					$status_val = 'ACTIVE'; //'INACTIVE';
				}

				$credit_expire_date_today = date('Y-m-d');
				$credit_expire_date = date('Y-m-d', strtotime($credit_expire_date_today.' + 30 days'));
				$set_ = "SET 
					first_name = '".self::$database->real_escape_string($_REQUEST["br__fname"])."',
					last_name = '".self::$database->real_escape_string($_REQUEST["br__lname"])."',
					email = '".self::$database->real_escape_string($_REQUEST["br__email"])."',
					status = '".$status_val."',
					password = '".$hash."',
					code = '".$randstring."',
					type = '".$user_type."',
					source = '".$source_val."',
					credit = '10',
					credit_expire = '".$credit_expire_date."'";
					

				
				if($_REQUEST["br__email"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Email is Required!'; 
					$res = false;
				}
				elseif($_REQUEST["br__password"] <> $_REQUEST["br__password2"])
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Password confirmation does not match!'; 
					$res = false;
				}				
				else
				{
					$res = self::$database->query("INSERT INTO ".self::$prefix."users_details ".$set_);
					if($res) 
					{

						$_SESSION["br__customer_id"] = self::$database->insert_id;
						$_SESSION["br__type"] = 'CUSTOMER';
						$_SESSION["br__email_status"] = 'PENDING';
						$_SESSION["br__account_status"] = 'ACTIVE';

						#################################################################################
						#################################################################################
						###################### generate primary pricing model ###########################
						$ctype_ = "ADMIN";
						$dep2 = self::$database->query("SELECT id FROM questions_category WHERE content_type = '$ctype_' AND type=1 LIMIT 1");
						if($dep2->num_rows > 0)
						{
							while ($r_dep2 = $dep2->fetch_object())
							{
								$category_id = $r_dep2->id; 
							}
						}

						$res2 = self::$database->query("SELECT * FROM questions WHERE category_id='".$category_id."' AND content_type = '$ctype_' ORDER BY asc_order_list ASC");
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
									
							$ans = self::$database->query("SELECT id, answer_content, answer_value FROM answers WHERE question_id='".$r->id."' ORDER BY id ASC");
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


						$res3 = self::$database->query("SELECT * FROM questions_category WHERE id='".$category_id."' AND content_type = '$ctype_' AND type=1 ORDER BY asc_order_list ASC");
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
						###################### end ###########################									
						######################################################
						######################################################




						
						############### validate update required ##############
						$_SESSION["br__account_update_required"] = "TRUE";
						#######################################################

						self::$database->query("INSERT INTO ".self::$prefix."admin SET customer_id='".$_SESSION["br__customer_id"]."', price_rounding='', price_uplifts_silver='70', price_uplifts_gold='120', menu_option1='Bronze', menu_option2='Silver', menu_option3='Gold'");
						
						$return_data["result"] = true; 
						$return_data["msg"] = 'Successfully Registered!'; 
						
						$email_msg = "
						<p>Hi,</p>
						<p>Your account has been successfully created. Please click the link below to confirm your email:</p>
						<p><a href='".$_SESSION["portal_setup__site_url_setup"]."/?page=br__customer_page&action=confirm_email&u=".$_REQUEST["br__email"]."&scode=".$randstring."'>".$_SESSION["portal_setup__site_url_setup"]."/?page=br__customer_page&action=confirm_email&u=".$_REQUEST["br__email"]."&scode=".$randstring."</a></p>
						<p>Thanks,<br />
						".$_SESSION["portal_setup__company_name"]."</p>";
					
						$subject = "Confirm email account";
						$headers  = 'MIME-Version: 1.0' . "\r\n";			
						$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";			
						$headers .= "From: ".$_SESSION["portal_setup__email__sender_default"]; //$headers .= "From: ".$_SESSION["portal_setup__company_name"]." <".$_SESSION["portal_setup__email__sender_default"].">\r\nReply-To: ".$_SESSION["portal_setup__email__sender_default"]."\r\nReturn-Path: ".$_SESSION["portal_setup__email__sender_default"]."\r\n";
						mail($_REQUEST["br__email"],$subject,$email_msg,$headers);					
						
						$i++;
						$return_data["result_data"] = $rdata;
						$return_data["result"] = true; 
						$return_data["msg"] = 'Your have successfully registered! An email has been sent to <strong>'.$_REQUEST["br__email"].'</strong> for confirmation. <button onclick="location.href=\'?page=br__dashboard_page\'" type="button" class="btn btn-warning">Proceed to dashboard</button>' ;

						#########################################
						############### send to admin ###########
						$email_msg = "
						Account Status: Waiting for Approval<br /><br />
						ACCOUNT DETAILS:<br/>
						Email: ".$_REQUEST["br__email"]."<br />";
					
						$subject = "New Account has been created";
						$headers  = 'MIME-Version: 1.0' . "\r\n";			
						$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";			
						$headers .= "From: ".$_SESSION["portal_setup__email__sender_default"]; //$headers .= "From: ".$_SESSION["portal_setup__company_name"]." <".$_SESSION["portal_setup__email__sender_default"].">\r\nReply-To: ".$r->email."\r\nReturn-Path: ".$_SESSION["portal_setup__email__sender_default"]."\r\n";
						mail('roy.pepito@gmail.com',$subject,$email_msg,$headers);		
						############### send to admin ###########
						#########################################

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save(self::$database->insert_id, 'USER', 'New Account Created ID#'.self::$database->insert_id.'.');
						############### save logs ###############
						#########################################	
					}
					else
					{
						$return_data["result"] = false; 
						$return_data["msg"] = 'Error saving the form!'; 
					}					
				}
			}
			return $return_data;
		}

		static public function confirm_email_resend_submit()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$res = self::$database->query("SELECT * FROM users_details WHERE id='".$_SESSION["br__customer_id"]."' LIMIT 1");

			if($res->num_rows > 0)
			{
				while ($r = $res->fetch_object())
				{
						$email_msg = "
						<p>Hi ".$r->first_name.",</p>
						<p>Please click the link below to confirm your email:</p>
						<p><a href='".$_SESSION["portal_setup__site_url_setup"]."/?page=br__customer_page&action=confirm_email&u=".$r->email."&scode=".$r->code."'>".$_SESSION["portal_setup__site_url_setup"]."/?page=br__customer_page&action=confirm_email&u=".$r->email."&scode=".$r->code."</a></p>
						<p>Thanks,<br />
						".$_SESSION["portal_setup__company_name"]."</p>";
					
						$subject = "Confirm email account";
						$headers  = 'MIME-Version: 1.0' . "\r\n";			
						$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";			
						$headers .= "From: ".$_SESSION["portal_setup__email__sender_default"]; //$headers .= "From: ".$_SESSION["portal_setup__company_name"]." <".$_SESSION["portal_setup__email__sender_default"].">\r\nReply-To: ".$r->email."\r\nReturn-Path: ".$_SESSION["portal_setup__email__sender_default"]."\r\n";
						if(mail($r->email,$subject,$email_msg,$headers))
						{
							$return_data["result"] = true; 
							$return_data["msg"] = 'The confirmation email has been successfully sent to your email!'; 
						}
						else
						{
							$return_data["result"] = false; 
							$return_data["msg"] = 'Failed to send the confirmation email!'; 
						}

				}
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Account not found!'; 
			}
			return $return_data;
		}

		static public function confirm_email_submit()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT * FROM users_details WHERE email='".self::$database->real_escape_string($_REQUEST["u"])."' AND code='".self::$database->real_escape_string($_REQUEST["scode"])."' LIMIT 1");

			if($res->num_rows > 0)
			{
				$i = 0;
				while ($r = $res->fetch_object())
				{
					if($r->email_status == "CONFIRMED")
					{
						$return_data["result"] = false; 
						$return_data["msg"] = 'Email confirmation link is expired!'; 						
					}
					else
					{
						self::$database->query("UPDATE users_details SET email_status='CONFIRMED' WHERE email='".self::$database->real_escape_string($_REQUEST["u"])."' AND code='".self::$database->real_escape_string($_REQUEST["scode"])."'");
						$return_data["result"] = true; 
						$return_data["msg"] = '
							<p>Congrats! Your email has been successfully confirmed!</p>
							<p>Your account is being manually reviewed and we will be in touch within 48hours.</p>
							<button onclick="location.href=\'?page=br__dashboard_page\'" type="button" class="btn btn-warning">Go to dashboard</button>'; 					
						$_SESSION["br__email_status"] = 'CONFIRMED';
						$_SESSION["br__customer_id"] = $r->id;
						$_SESSION["br__type"] = $r->type;
						
						$email_msg = "
						<p>Hi ".$r->first_name.",</p>
						<p>Congrats! Your email has been successfully confirmed!</p>
						<p>Your account is being manually reviewed and we will be in touch within 48hours.</p>
						<p>Thanks,<br />
						".$_SESSION["portal_setup__company_name"]."</p>";
					
						$subject = "Email Confirm successfully confirmed!";
						$headers  = 'MIME-Version: 1.0' . "\r\n";			
						$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";			
						$headers .= "From: ".$_SESSION["portal_setup__email__sender_default"]; //$headers .= "From: ".$_SESSION["portal_setup__company_name"]." <".$_SESSION["portal_setup__email__sender_default"].">\r\nReply-To: ".$_SESSION["portal_setup__email__sender_default"]."\r\nReturn-Path: ".$_SESSION["portal_setup__email__sender_default"]."\r\n";
						mail($r->email,$subject,$email_msg,$headers);					

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_SESSION["br__customer_id"], 'USER', 'Confirmed email!');
						############### save logs ###############
						#########################################						
												
					}
				}
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Invalid email or code!'; 						
			}
			return $return_data;			
		}
		
		static public function br__upload_logo()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			if(isset($_FILES['file']['name']))
			{
				$extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);

				$photo = $_SESSION["br__customer_id"]."-logo.".$extension;
				$res = self::$database->query("UPDATE users_details SET logo='".$photo."' WHERE id='".$_SESSION["br__customer_id"]."'");
				$file = "uploads/logo/".$photo;
				if (move_uploaded_file($_FILES['file']['tmp_name'],$file)) 
				{
					$filename_ = "uploads/logo/".$photo;
					$file_p = pathinfo($filename_);
					extract(pathinfo($filename_));
				}

				#########################################
				############### save logs ###############
				$log_ = new br__logs();
				$log_->br__set_db(self::$database);	
				$log_->br__save($_SESSION["br__customer_id"], 'USER', 'Logo Uploaded');
				############### save logs ###############
				#########################################

				$return_data["result"] = true; 
				$return_data["msg"] = $filename_; 			
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Error!'; 				
			}
			return $return_data;
		}
		
		static public function br__delete_confirmed_selected_account()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			if(isset($_REQUEST["cid"]))
			{
				$qid = $_REQUEST["cid"];
			}
			else
			{
				$qid = $_SESSION["br__customer_id"];
			}
			$res = self::$database->query("DELETE FROM users_details WHERE id='".$qid."'");
			
			#########################################
			############### save logs ###############
			$log_ = new br__logs();
			$log_->br__set_db(self::$database);	
			$log_->br__save($qid, 'USER', 'Account ID# '.$qid.' has been deleted!');
			############### save logs ###############
			#########################################	

			$return_data["result_data"] = $rdata;
			$return_data["result"] = true; 
			$return_data["msg"] = 'Successfully deleted!'; 
			
			return $return_data;
		}
		
		static public function br__get_selected_delete_details()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			if(isset($_REQUEST["cid"]))
			{
				$qid = $_REQUEST["cid"];
			}
			else
			{
				$qid = $_SESSION["br__customer_id"];
			}
			$res = self::$database->query("SELECT * FROM users_details WHERE id='".$qid."' LIMIT 1");
			
			if($res->num_rows > 0) 
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['first_name'] = $r->first_name;
					$rdata[$i]['last_name'] = $r->last_name;
					$rdata[$i]['address'] = $r->address;
					$rdata[$i]['city'] = $r->city;
					$rdata[$i]['state'] = $r->state;
					$rdata[$i]['phone'] = $r->phone;
					$rdata[$i]['email'] = $r->email;
					$rdata[$i]['company'] = $r->company;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['password'] = $r->password;
					$rdata[$i]['postcode'] = $r->postcode;
					$i++;
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Successfully Saved!'; 
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			$template = 'customer.delete.account';
			$return_data["msg"] = self::renderTpl( $return_data, $template ) ;
			return $return_data;			
		}
		


		static public function br__change_password()
		{
			$return_data = array();
			$return_data["redirect"] = '';

			if(isset($_REQUEST["br__save"]))
			{
				$password = self::$database->real_escape_string($_REQUEST["br__current_password"]);
				$res = self::$database->query("SELECT * FROM users_details WHERE id='".$_SESSION["br__customer_id"]."' LIMIT 1");
				
				if($res->num_rows > 0) 
				{
					while ($r = $res->fetch_object())
					{
						if($_REQUEST["br__current_password"] == "" || $_REQUEST["br__new_password"] == "" || $_REQUEST["br__confirm_password"] == "")
						{
							$return_data["result"] = false; 
							$return_data["msg"] = 'Please complete all required fields!';
						}
						elseif($_REQUEST["br__new_password"] <> $_REQUEST["br__confirm_password"])
						{
							$return_data["result"] = false; 
							$return_data["msg"] = 'New password confirmation didn\'t matach!';
						}
						else
						{
							if (password_verify($password, $r->password)) 
							{			
								$password = $_REQUEST["br__confirm_password"];
								$hash = password_hash($password, PASSWORD_DEFAULT);
								$res = self::$database->query("UPDATE users_details SET password='".$hash."' WHERE id='".$_SESSION["br__customer_id"]."'");
								$return_data["result"] = true; 
								$return_data["msg"] = 'Password has been successfully changed!'; 
								return $return_data;
							}
							else
							{
								$return_data["result"] = false; 
								$return_data["msg"] = 'Incorrect password, try again!';
							}
						}							
					}	

				}
				else
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Access denied!';					
				}
			}
			return $return_data;			
		}

		static public function br__get_selected_details()
		{
			$return_data = array();
			$return_data["redirect"] = '';

			if(isset($_REQUEST["cid"]))
			{
				$qid = $_REQUEST["cid"];
			}
			else
			{
				$qid = $_SESSION["br__customer_id"];
			}
			$res = self::$database->query("SELECT * FROM users_details WHERE id='".$qid."' LIMIT 1");
			
			if($res->num_rows > 0) 
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					if ($r->logo == '') { $rdata[$i]['logo'] = $_SESSION["portal_setup__site_url_setup"]."/views/assets/img/no-logo-yet.jpeg"; }
					else { $rdata[$i]['logo'] = $_SESSION["portal_setup__site_url_setup"].'/uploads/logo/'.$r->logo; }
					
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['first_name'] = $r->first_name;
					$rdata[$i]['last_name'] = $r->last_name;
					$rdata[$i]['address'] = $r->address;
					$rdata[$i]['city'] = $r->city;
					$rdata[$i]['state'] = $r->state;
					$rdata[$i]['phone'] = $r->phone;
					$rdata[$i]['email'] = $r->email;
					$rdata[$i]['company'] = $r->company;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['status'] = $r->status;
					$rdata[$i]['password'] = $r->password;
					$rdata[$i]['postcode'] = $r->postcode;
					$rdata[$i]['credit'] = $r->credit;
					$rdata[$i]['account_source_type'] = $r->account_source_type;

					if($rdata[$i]['credit'] > 10) $rdata[$i]['credit_stats'] = "bg-success";	
					if($rdata[$i]['credit'] > 5) $rdata[$i]['credit_stats'] = "bg-warning";	
					else $rdata[$i]['credit_stats'] = "bg-danger";

					$i++;
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Successfully Saved!'; 
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			$template = 'customer.update.account';
			$return_data["msg"] = self::renderTpl( $return_data, $template ) ;
			return $return_data;			
		}
		

		
		static public function br__save_all_changes()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT id FROM users_details");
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
								self::$database->query("DELETE FROM ".self::$prefix."users_details WHERE id='".$r->id."'");
								$return_data["msg"] = 'All selected has been successfully deleted!'; 

								#########################################
								############### save logs ###############
								$log_ = new br__logs();
								$log_->br__set_db(self::$database);	
								$log_->br__save($r->id, 'USER', 'Account ID# '.$r->id.' has been deleted!');
								############### save logs ###############
								#########################################								
							}
						}
						else
						{						
							$set_ = "SET 
								first_name = '".self::$database->real_escape_string($_REQUEST["br__first_name".$r->id])."',
								last_name = '".self::$database->real_escape_string($_REQUEST["br__last_name".$r->id])."',
								address = '".self::$database->real_escape_string($_REQUEST["br__address".$r->id])."',
								city = '".self::$database->real_escape_string($_REQUEST["br__city".$r->id])."',
								state = '".self::$database->real_escape_string($_REQUEST["br__state".$r->id])."',
								phone = '".self::$database->real_escape_string($_REQUEST["br__phone".$r->id])."',
								email = '".self::$database->real_escape_string($_REQUEST["br__email".$r->id])."',
								company = '".self::$database->real_escape_string($_REQUEST["br__company".$r->id])."',
								type = '".self::$database->real_escape_string($_REQUEST["br__type".$r->id])."',
								postcode = '".self::$database->real_escape_string($_REQUEST["br__postcode".$r->id])."',
								source_id = '".$_SESSION["br__customer_id"]."',
								account_source_type = '".self::$database->real_escape_string($_REQUEST["br__account_source_type"])."'";
							self::$database->query("UPDATE ".self::$prefix."users_details ".$set_." WHERE id='".$r->id."'");

								#########################################
								############### save logs ###############
								$log_ = new br__logs();
								$log_->br__set_db(self::$database);	
								$log_->br__save($r->id, 'USER', 'Account ID# '.$r->id.' has been updated!');
								############### save logs ###############
								#########################################								
						}
						$i++;
					}

					$return_data["result_data"] = $rdata;
					$return_data["result"] = true; 
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;	
		}	
		
		
		static public function myaccount_selected_save()
		{
			$return_data = array();
			$return_data["redirect"] = '';

				if(isset($_REQUEST["br__type"])) $user_type = $_REQUEST["br__type"]; else $user_type = "CUSTOMER";
				
				$set_ = "SET 
					first_name = '".self::$database->real_escape_string($_REQUEST["br__first_name"])."',
					last_name = '".self::$database->real_escape_string($_REQUEST["br__last_name"])."',
					address = '".self::$database->real_escape_string($_REQUEST["br__address"])."',
					city = '".self::$database->real_escape_string($_REQUEST["br__city"])."',
					state = '".self::$database->real_escape_string($_REQUEST["br__state"])."',
					phone = '".self::$database->real_escape_string($_REQUEST["br__phone"])."',
					email = '".self::$database->real_escape_string($_REQUEST["br__email"])."',
					company = '".self::$database->real_escape_string($_REQUEST["br__company"])."',
					type =   '".self::$database->real_escape_string($_REQUEST["br__type"])."',
					status = '".self::$database->real_escape_string($_REQUEST["br__status"])."',
					postcode = '".self::$database->real_escape_string($_REQUEST["br__postcode"])."',
					account_source_type = '".self::$database->real_escape_string($_REQUEST["br__account_source_type"])."'";
				if($_REQUEST["br__email"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = '
					<div class="alert alert-danger" role="alert">
					  Email is Required!
					</div>'; 
					$res = false;
				}
				else
				{
					$res = self::$database->query("UPDATE ".self::$prefix."users_details ".$set_." WHERE id='".self::$database->real_escape_string($_REQUEST["br__id"])."'");
					if($res) 
					{
						$return_data["result"] = true; 
						$return_data["msg"] = '
						<div class="alert alert-success" role="alert">
						  Successfully Saved!
						</div>'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save(self::$database->real_escape_string($_REQUEST["br__id"]), 'USER', 'Account ID# '.self::$database->real_escape_string($_REQUEST["br__id"]).' Updated!');
						############### save logs ###############
						#########################################						
					}
					else
					{
						$return_data["result"] = false; 
						$return_data["msg"] = '
						<div class="alert alert-danger" role="alert">
						  Was not Successfully Saved!
						</div>'; 
					}					
				}

			return $return_data;
		}


		static public function br__customer_manager_save()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$res = self::$database->query("SELECT id FROM users_details WHERE email='".self::$database->real_escape_string($_REQUEST["br__email"])."' LIMIT 1");

			if($res->num_rows > 0)
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Email '.$_REQUEST["br__email"]." already exist!";				
			}
			else
			{
				$password = 'Password';
				$hash = password_hash($password, PASSWORD_DEFAULT);
				
				if(isset($_REQUEST["br__type"])) $user_type = $_REQUEST["br__type"]; else $user_type = "CUSTOMER";
				
				$credit_to_add = 0;
				if($_REQUEST["br__account_source_type"] == "SITE") $credit_to_add = 10;
				elseif($_REQUEST["br__account_source_type"] == "MEMBER") $credit_to_add = 10;

				$credit_expire_date_today = date('Y-m-d');
				$credit_expire_date = date('Y-m-d', strtotime($credit_expire_date_today.' + 30 days'));

				$set_ = "SET 
					first_name = '".self::$database->real_escape_string($_REQUEST["br__first_name"])."',
					last_name = '".self::$database->real_escape_string($_REQUEST["br__last_name"])."',
					address = '".self::$database->real_escape_string($_REQUEST["br__address"])."',
					city = '".self::$database->real_escape_string($_REQUEST["br__city"])."',
					state = '".self::$database->real_escape_string($_REQUEST["br__state"])."',
					phone = '".self::$database->real_escape_string($_REQUEST["br__phone"])."',
					email = '".self::$database->real_escape_string($_REQUEST["br__email"])."',
					company = '".self::$database->real_escape_string($_REQUEST["br__company"])."',
					postcode = '".self::$database->real_escape_string($_REQUEST["br__postcode"])."',
					password = '".$hash."',
					type = '".self::$database->real_escape_string($_REQUEST["br__type"])."',
					source_id = '".$_SESSION["br__customer_id"]."',
					account_source_type = '".self::$database->real_escape_string($_REQUEST["br__account_source_type"])."',
					credit = '".$credit_to_add."',
					credit_expire = '".$credit_expire_date."'";						
				
				if($_REQUEST["br__email"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = '
					<div class="alert alert-danger" role="alert">
					  Email is Required!
					</div>'; 
					$res = false;
				}
				elseif($_REQUEST["br__last_name"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = '
					<div class="alert alert-danger" role="alert">
					  Last Name is Required!
					</div>'; 
					$res = false;
				}
				elseif($_REQUEST["br__last_name"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = '
					<div class="alert alert-danger" role="alert">
					  Last Name is Required!
					</div>'; 
					$res = false;
				}				
				else
				{
					$res = self::$database->query("INSERT INTO ".self::$prefix."users_details ".$set_);

					self::$database->query("INSERT INTO ".self::$prefix."admin SET customer_id='".self::$database->insert_id."', price_rounding='', price_uplifts_silver='70', price_uplifts_gold='120', menu_option1='BRONZE', menu_option2='SILVER', menu_option3='GOLD'");

						$new_created_id = $database->insert_id;

						#################################################################################
						#################################################################################
						###################### generate primary pricing model ###########################
						$ctype_ = "ADMIN";
						$dep2 = self::$database->query("SELECT id FROM questions_category WHERE content_type = '$ctype_' AND type=1 LIMIT 1");
						if($dep2->num_rows > 0)
						{
							while ($r_dep2 = $dep2->fetch_object())
							{
								$category_id = $r_dep2->id; 
							}
						}

						$res2 = self::$database->query("SELECT * FROM questions WHERE category_id='".$category_id."' AND content_type = '$ctype_' ORDER BY asc_order_list ASC");
						while ($r = $res2->fetch_object())
						{
							//save questions
							$set_ = "SET 
								customer_id = '".$new_created_id."',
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
									
							$ans = self::$database->query("SELECT id, answer_content, answer_value FROM answers WHERE question_id='".$r->id."' ORDER BY id ASC");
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


						$res3 = self::$database->query("SELECT * FROM questions_category WHERE id='".$category_id."' AND content_type = '$ctype_' ORDER BY asc_order_list ASC");
						while ($r3 = $res3->fetch_object())
						{
							//save questions
							$set3_ = "SET 
								customer_id = '".$new_created_id."',
								question_content = '".$r3->question_content."',
								content_type = 'PUBLIC'";

								$res = self::$database->query("INSERT INTO ".self::$prefix."questions_category ".$set3_);
								$generated_question_id3 = self::$database->insert_id;
								self::$database->query("UPDATE ".self::$prefix."questions_category SET asc_order_list='".$generated_question_id3."' WHERE id='".$generated_question_id3."'");
								self::$database->query("UPDATE ".self::$prefix."questions SET category_id='".$generated_question_id3."' WHERE customer_id='".$new_created_id."' AND category_id='".$r3->id."'");
							//end
						}	
						###################### end ###########################									
						######################################################
						######################################################




					if($res) 
					{
						$return_data["result"] = true; 
						$return_data["msg"] = '
						<div class="alert alert-success" role="alert">
						  Successfully Saved!
						</div>'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($new_created_id, 'USER', 'New Account Created ID#'.$new_created_id.' by Admin!');
						############### save logs ###############
						#########################################						
					}
					else
					{
						$return_data["result"] = false; 
						$return_data["msg"] = '
						<div class="alert alert-danger" role="alert">
						  Was not Successfully Saved!
						</div>'; 
					}					
				}
			}
			return $return_data;
		}

		
		
		
		
		
		
################################################################################################
################################################################################################
################################################################################################
		static public function myaccount_save()
		{
			$res = self::$database->query("SELECT * FROM users_details WHERE id <> ".$_SESSION["br__customer_id"]." AND email='".self::$database->real_escape_string($_REQUEST["br__email"])."' LIMIT 1");

			//if($res->num_rows > 0)
			if(false)
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Someone already used this email '.$_REQUEST["br__email"]."!";				
				return $return_data;
			}
			else
			{
				$return_data = array();
				$return_data["redirect"] = '';
				
				$set_ = "SET first_name = '".self::$database->real_escape_string($_REQUEST["br__first_name"])."', last_name = '".self::$database->real_escape_string($_REQUEST["br__last_name"])."', address = '".self::$database->real_escape_string($_REQUEST["br__address"])."', city = '".self::$database->real_escape_string($_REQUEST["br__city"])."', state = '".self::$database->real_escape_string($_REQUEST["br__state"])."', phone = '".self::$database->real_escape_string($_REQUEST["br__phone"])."', email = '".self::$database->real_escape_string($_REQUEST["br__email"])."', company = '".self::$database->real_escape_string($_REQUEST["br__company"])."', postcode = '".self::$database->real_escape_string($_REQUEST["br__postcode"])."'";
				
				if($_REQUEST["br__email"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Email is Required!'; 
					$res = false;
				}
				elseif($_REQUEST["br__first_name"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Firstname is Required!'; 
					$res = false;
				}
				elseif($_REQUEST["br__last_name"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Last is Required!'; 
					$res = false;
				}				
				elseif($_REQUEST["br__postcode"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Postcode is Required!'; 
					$res = false;
				}								
				elseif($_REQUEST["br__address"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Address is Required!'; 
					$res = false;
				}	
				elseif($_REQUEST["br__city"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'City is Required!'; 
					$res = false;
				}
				elseif($_REQUEST["br__state"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'State is required!'; 
					$res = false;
				}
				else
				{
					$_SESSION["br__profile_incomplete"] = false;					
					$_SESSION["br__account_update_required"] = "FALSE";
					$res = self::$database->query("UPDATE ".self::$prefix."users_details ".$set_." WHERE id=".$_SESSION["br__customer_id"]);
					if($res)
					{
						$return_data["result"] = true; 
						$return_data["msg"] = 'Successfully Saved!'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save('', 'USER', 'Updated Account!');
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
		}
		



		static public function resetpass_form_save()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT * FROM users_details WHERE scode='".self::$database->real_escape_string($_REQUEST["br__scode"])."' AND email='".self::$database->real_escape_string($_REQUEST["br__email"])."' LIMIT 1");

			$return_data["result"] = false; 
			$return_data["msg"] = 'Request denied, Please try again!'; 				

			if($res->num_rows > 0)
			{
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$password = self::$database->real_escape_string($_REQUEST["br__password"]);
					$hash = password_hash($password, PASSWORD_DEFAULT);					
					self::$database->query("UPDATE users_details SET password='".$hash."' WHERE scode='".self::$database->real_escape_string($_REQUEST["br__scode"])."' AND email='".self::$database->real_escape_string($_REQUEST["br__email"])."'");
					
					//$subject = "Forgot Password";
					//$headers  = 'MIME-Version: 1.0' . "\r\n";			
					//$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";			
					//$headers .= "From: ".$_SESSION["portal_setup__company_name"]." <".$_SESSION["portal_setup__email__sender_default"].">\r\nReply-To: ".$r->email."\r\nReturn-Path: ".$_SESSION["portal_setup__email__sender_default"]."\r\n";
					//mail($r->email,$subject,$email_msg,$headers);					
					
					$i++;
					$return_data["result_data"] = $rdata;
					$return_data["result"] = true; 
					$return_data["msg"] = 'Your password has been successfully reset!'; 
				}
			}
			return $return_data;			
		}
		
		static public function resetpass_submit()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT * FROM users_details WHERE email='".self::$database->real_escape_string($_REQUEST["br__email"])."' LIMIT 1");

			$return_data["result"] = false; 
			$return_data["msg"] = 'Account does not exist, Please try again!'; 				

			if($res->num_rows > 0)
			{
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
					$string = '';
					for ($i = 0; $i < 30; $i++) {
						$string .= $characters[mt_rand(0, strlen($characters) - 1)];
					}
					
					$email_msg = "<p>Hi ".$r->first_name.",</p>
					<p>You recently requested to reset your password for your account. Click the link below to reset it.</p>
					<p><a href='".$_SESSION["portal_setup__site_url_setup"]."/?page=br__customer_page&action=resetpass_form&u=".$r->email."&scode=".$string."'>".$_SESSION["portal_setup__site_url_setup"]."/?page=br__customer_page&action=resetpass_form&u=".$r->email."&scode=".$string."</a></p>
					<p>If you did not request a password reset, please ignore this email or reply to let us know.</p>
					<p>Thanks,<br />
					".$_SESSION["portal_setup__company_name"]."</p>";
					
					self::$database->query("UPDATE users_details SET scode='".$string."' WHERE email='".self::$database->real_escape_string($_REQUEST["br__email"])."' LIMIT 1");
					
					$subject = "Forgot Password";
					$headers  = 'MIME-Version: 1.0' . "\r\n";			
					$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";			
					$headers .= "From: ".$_SESSION["portal_setup__email__sender_default"]; //$headers .= "From: ".$_SESSION["portal_setup__company_name"]." <".$_SESSION["portal_setup__email__sender_default"].">\r\nReply-To: ".$_SESSION["portal_setup__email__sender_default"]."\r\nReturn-Path: ".$_SESSION["portal_setup__email__sender_default"]."\r\n";
					mail($r->email,$subject,$email_msg,$headers);					
					
					$i++;
					$return_data["result_data"] = $rdata;
					$return_data["result"] = true; 
					$return_data["msg"] = 'We emailed a password reset link to '.$_REQUEST["br__email"].' Please follow the instructions in that email.'; 
				}
			}
			return $return_data;			
		}
		
		static public function br__auto_login()
		{
			$return_data = array();
			$return_data["redirect"] = '?page=br__dashboard_page';
			$res = self::$database->query("SELECT * FROM users_details WHERE id='".self::$database->real_escape_string($_REQUEST["uid"])."' AND code='".self::$database->real_escape_string($_REQUEST["code"])."' LIMIT 1");
			
			if($res->num_rows > 0) 
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
						$_SESSION["br__code"] = $r->code;
						$_SESSION["br__customer_id"] = $r->id;
						$_SESSION["br__type"] = $r->type;
						$_SESSION["br__email_status"] = $r->email_status;
						$_SESSION["br__account_status"] = $r->status;
						header("location: ?page=br__dashboard_page");
				}
			}
			else
			{
				echo "Invalid or Account does not exist, Please try again!"; 
				die();
			}
		}

		static public function br__login()
		{
			$return_data = array();
			$return_data["redirect"] = '?page=br__dashboard_page';
			$password = self::$database->real_escape_string($_REQUEST["br__password"]);
			$res = self::$database->query("SELECT * FROM users_details WHERE email='".self::$database->real_escape_string($_REQUEST["br__email"])."' LIMIT 1");

			if($res->num_rows > 0) 
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					
					if(true)
					//if (password_verify($password, $r->password)) 
					{

						$res2 = self::$database->query("UPDATE users_details SET last_login='".date("Y-m-d h:i:s", time())."' WHERE id='".$r->id."'");

						$_SESSION["br__first_name"] = $r->first_name;
						$_SESSION["permission"]["addon"] = false;
						if($r->addon_user == "TRUE")
						{
							$_SESSION["permission"]["addon"] = true;
							$_SESSION["permission"]["users_details_id"] = $r->users_details_id;
							$res5 = self::$database->query("SELECT * FROM users_addon_permission WHERE users_details_id='".$r->id."' LIMIT 1");
							if($res5->num_rows > 0) 
							{
								while ($r5 = $res5->fetch_object())
								{								
									$_SESSION["permission"]["all_users_leads_access"] = $r5->all_users_leads_access;
									$_SESSION["permission"]["all_users_quotes_access"] = $r5->all_users_quotes_access;
									$_SESSION["permission"]["share_my_credit"] = $r5->share_my_credit;
									$_SESSION["permission"]["add_leads"] = $r5->add_leads;
									$_SESSION["permission"]["update_leads"] = $r5->update_leads;
									$_SESSION["permission"]["delete_leads"] = $r5->delete_leads;
									$_SESSION["permission"]["add_quotes"] = $r5->add_quotes;
									$_SESSION["permission"]["update_quotes"] = $r5->update_quotes;
									$_SESSION["permission"]["delete_quotes"] = $r5->delete_quotes;
								}	
							}
						}

						if ($r->logo == '') { $_SESSION["br__logo"] = $_SESSION["portal_setup__site_url_setup"].'/views/assets/img/no-logo-yet.jpeg'; }
						else { $_SESSION["br__logo"] = $_SESSION["portal_setup__site_url_setup"].'/uploads/logo/'.$r->logo; }

						$_SESSION["br__code"] = $r->code;
						$_SESSION["br__customer_id"] = $r->id;
						$_SESSION["br__type"] = $r->type;
						$_SESSION["br__email_status"] = $r->email_status;

						$_SESSION["br__profile_incomplete"] = false;
						if($r->first_name == "" || $r->last_name == "" || $r->email == "" || $r->address == "" || $r->postcode == "" || $r->company == "" || $r->city == "" || $r->state == "" || $r->phone == "")
						{
							$_SESSION["br__profile_incomplete"] = true;
						}	

						##### validate trial account #######
						$now = date('Y-m-d');
						if($r->source == "TRIAL")
						{
					        $date_30ahead = date('Y-m-d', strtotime($r->date_registered. ' + 30 days'));
					        if($date_30ahead < $now) 
					        {
					        	$res2 = self::$database->query("UPDATE users_details SET status='SUSPENDED' WHERE id='".$r->id."'");
					        	$_SESSION["br__account_status"] = 'SUSPENDED';
					        }
					        else
					        {
					        	$_SESSION["br__account_status"] = $r->status;
					        }
						}
						else
						{
							$_SESSION["br__account_status"] = $r->status;
						}
						####################################

						$_SESSION["br__restore_path"] = '
						<li class="nav-item"><a class="nav-link" href="?page=br__customer_page&action=auto-login&code='.$r->code.'&uid='.$r->id.'"><span>Restore Session</span></a></li>';
						$rdata[$i]['id'] = $r->id;
						$rdata[$i]['first_name'] = $r->first_name;
						$rdata[$i]['last_name'] = $r->last_name;
						$rdata[$i]['address'] = $r->address;
						$rdata[$i]['city'] = $r->city;
						$rdata[$i]['state'] = $r->state;
						$rdata[$i]['phone'] = $r->phone;
						$rdata[$i]['email'] = $r->email;
						$rdata[$i]['company'] = $r->company;
						$rdata[$i]['postcode'] = $r->postcode;

						############### validate update required ##############
						if($rdata[$i]['first_name'] == "" || $rdata[$i]['last_name'] == "" || $rdata[$i]['phone'] == "" || $rdata[$i]['postcode'] == "" || $rdata[$i]['email'] == "" || $rdata[$i]['city'] == "" || $rdata[$i]['state'] == "" || $rdata[$i]['address'] == "") {
						$_SESSION["br__account_update_required"] = "TRUE"; }
						#######################################################

						$i++;
						$return_data["result_data"] = $rdata;
						$return_data["result"] = true; 
						$return_data["msg"] = 'Successfully Login!'; 



						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_SESSION["br__customer_id"], 'USER', 'Logged-In');
						############### save logs ###############
						#########################################
					}
					else
					{
						$_SESSION["br__customer_id"] = "";
						$return_data["result"] = false; 
						$return_data["msg"] = 'Invalid Password, Please try again!';
					}					
				}

			}
			else
			{
				$_SESSION["br__customer_id"] = "";
				$return_data["result"] = false; 
				$return_data["msg"] = 'Account does not exist, Please try again!'; 
			}
			return $return_data;			
		}	
		
		static public function prev_next()
		{		
			//START: assigning variables
			$maxp = 50 ;
			$max = $_REQUEST["max"];
			$p = $_REQUEST["p"]; if(!isset($p)) $p = 1 ;
			//ENDED: assigning variables
			
			$set = ($p-1)*$maxp ;
			
			$query=$db->query("SELECT * FROM users_details WHERE email='$key' ORDER BY fname ASC LIMIT $set, $maxp");
			
			//START: get link page
			$p2 = $p * $maxp ;
			if ($p == 1) $p1 = 1 ; 
			else $p1 = $p2 - $maxp + 1 ;
			if ($p2 > $max) $p2 = $max ;
			if ($p > 1) $pv = '?menu=16&max='.$max.'&p='.($p-1).'&key2='.$_REQUEST["key2"].'&search='.$_REQUEST["search"].'&select='.$_REQUEST["select"] ;
			if ($p2 != $max) 
			{ 
				if (round($max / $maxp) > $p-0.5) $n = '?menu=16&max='.$max.'&p='.($p + 1).'&key2='.$_REQUEST["key2"].'&search='.$_REQUEST["search"].'&select='.$_REQUEST["select"] ;
			}
			$navpage = 'Page <span class="badge bg-secondary">'.$p1.'-'.$p2.'</span> of <span class="badge bg-secondary">'.$max.'</span>';
			//ENDED: get link page			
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
