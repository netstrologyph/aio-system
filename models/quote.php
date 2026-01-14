<?php 
//error_reporting(E_ALL);
//ini_set('display_errors', 1);

	class br__quote
	{
		static protected $prefix = '';
		static protected $database = '';
		static protected $url;
		static protected $path;
		static protected $tplPath;
		static protected $validTemplates = array( 'quote', 'quote.show.activity', 'quote.show.comments', 'quote.report.selected','quote.delete','quote.delete.email_template','quote.edit.email_template');
		static protected $defaultTemplate = 'quote';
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


		static public function br__quote_create_public()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			if(isset($_REQUEST["cid"]))
			{
				$_SESSION["br__customer_id_public"] = $_REQUEST["cid"];
			}
			
			if(isset($_REQUEST["group_id"]) && $_REQUEST["new"]=="yes")
			{
					$_SESSION["br__group_id_public"] = $_REQUEST["group_id"];
					$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
					$randstring = '';
					for ($i = 0; $i < 10; $i++) {
						$randstring .= $characters[rand(0, strlen($characters))];
					}			
					$res_products = self::$database->query("SELECT question_content, event_date_time FROM group_category WHERE id='".self::$database->real_escape_string($_REQUEST["group_id"])."' LIMIT 1");
					if($res_products->num_rows > 0)
					{
						while ($r_product_set = $res_products->fetch_object())
						{
							$question_content_ = $r_product_set->question_content;
							$t = strtotime($r_product_set->event_date_time);
							$event_date_time_ = date('d/m/y h:i A',$t);							
						}	
					}		
					$_SESSION["br__customer_selected_group_public"] = $question_content_."<i>(".$event_date_time_.")</i>";
					$set_ = "SET 
						customer_id = '".$_SESSION["br__customer_id_public"]."',
						description_of_work = '".$question_content_."',
						public_code = '".$randstring."',
						group_id = '".self::$database->real_escape_string($_REQUEST["group_id"])."'";
					$res = self::$database->query("INSERT INTO ".self::$prefix."quote_details ".$set_);		
					$_SESSION["br__quote_id_public"] = self::$database->insert_id;			
			}

			if(isset($_REQUEST["save_lead"]))
			{
				$res_products = self::$database->query("SELECT * FROM lead_details WHERE email='".self::$database->real_escape_string($_REQUEST["br__email"])."' LIMIT 1");
				if($res_products->num_rows > 0)
				{
					$_REQUEST["is_email_already_exit"] = 1;
					if($_REQUEST["action"] == "register-lead2")
					{
						header("location: ?page=br__quote_page&action=register&sub_action=exist&cid=".$_REQUEST['cid']."&category=".$_REQUEST['category']);
					}
				}
				else
				{
					$_REQUEST["is_email_already_exit"] = 0;
					$notes_text = "";
					if(isset($_REQUEST["br__first_choice"]) || isset($_REQUEST["br__second_choice"]))
					{
						$notes_text = "First Choice: ".self::$database->real_escape_string($_REQUEST["br__first_choice"])."<br />Second Choice: ".self::$database->real_escape_string($_REQUEST["br__second_choice"]);
					}

			        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
			        $randstring = '';
			        for ($i = 0; $i < 10; $i++) {
			            $randstring = $characters[rand(0, strlen($characters))];
			        }

					$set_ = "SET 
						customer_id = '".$_SESSION["br__customer_id_public"]."',
						first_name = '".self::$database->real_escape_string($_REQUEST["br__first_name"])."',
						last_name = '".self::$database->real_escape_string($_REQUEST["br__last_name"])."',
						email = '".self::$database->real_escape_string($_REQUEST["br__email"])."',
						group_id = '".$_SESSION["br__group_id_public"]."',
						notes = '".$notes_text."',
						code = '".$randstring."'";

					$res = self::$database->query("INSERT INTO ".self::$prefix."lead_details ".$set_);
					$_SESSION["br__lead_id_public"] = self::$database->insert_id;
					$res = self::$database->query("UPDATE ".self::$prefix."quote_details SET lead_id='".$_SESSION["br__lead_id_public"]."' WHERE id='".$_SESSION["br__quote_id_public"]."'");
					if($_REQUEST["action"] == "register-lead2")
					{
						header("location: ?page=br__quote_page&action=register&sub_action=success&cid=".$_REQUEST['cid']."&category=".$_REQUEST['category']);
					}
					else
					{
						header("location: ?page=br__quote_page&action=register-qa&cid=".$_REQUEST['cid']."&quote_id=".$_SESSION["br__quote_id_public"]."&group_id=".$_REQUEST['group_id']."&category=".$_REQUEST['category']);	
					}
					
				}	
			}

			if(isset($_REQUEST["save_group"]))
			{
				$_SESSION["br__group_id_public"] = $_REQUEST["group_id"];
			}

			if($_REQUEST["action"] == "register")
			{
				$res_products = self::$database->query("SELECT * FROM group_category WHERE customer_id='".self::$database->real_escape_string($_REQUEST["cid"])."'");
				if($res_products->num_rows > 0)
				{
					$rdata_product_set = array();
					$x = 0;
					while ($r_product_set = $res_products->fetch_object())
					{
						$rdata_product_set[$x]['id'] = $r_product_set->id;
						$rdata_product_set[$x]['customer_id'] = $r_product_set->customer_id;
						$rdata_product_set[$x]['question_content'] = $r_product_set->question_content	;						
						$rdata_product_set[$x]['content_type'] = $r_product_set->content_type;
						$rdata_product_set[$x]['type'] = $r_product_set->type;

						if($r_product_set->event_date_time <> "")
						{
							$t = strtotime($r_product_set->event_date_time);
							$rdata_product_set[$x]['event_date_time'] = date('d/m/y h:i A',$t);
						}
						else
						{
							$rdata_product_set[$x]['event_date_time'] = "";
						}

						$rdata_product_set[$x]['max_limit'] = $r_product_set->max_limit;

						if($r_product_set->max_limit > 0)
						{
							$rdata_product_set[$x]['available'] = $r_product_set->max_limit;
							$res_products2 = self::$database->query("SELECT id FROM quote_details WHERE group_id='".$r_product_set->id."'");
							if($res_products2->num_rows > 0)
							{
								$rdata_product_set[$x]['available'] = $r_product_set->max_limit - $res_products2->num_rows;
							}
						}	
						else
						{
							$rdata_product_set[$x]['available'] = 0;
						}
						$x++;
					}	
				}				
			}

			if($_REQUEST["action"] == "register-lead")
			{

			}

			if($_REQUEST["action"] == "register-confirm-email")
			{
				$res = self::$database->query("UPDATE ".self::$prefix."lead_details l, ".self::$prefix."quote_details q SET l.email_confirm='1' WHERE q.lead_id=l.id AND q.public_code='".self::$database->real_escape_string($_REQUEST["c"])."'");
			}			

			$return_data["result_data"] = $rdata_product_set;
			$return_data["result"] = true; 
			$return_data["msg"] = 'Found!'; 
			return $return_data;			
		}	

		static public function br__email_template_add()
		{
			$return_data = array();
			$return_data["redirect"] = '';
				
				$set_ = "SET customer_id='".$_SESSION["br__customer_id"]."', subject = '".self::$database->real_escape_string($_REQUEST["subject"])."', content = '".self::$database->real_escape_string($_REQUEST["content"])."'";
				
				if($_SESSION["br__customer_id"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = '
					<div class="alert alert-danger" role="alert">
					  Session Expired!
					</div>'; 
					$res = false;
				}
				else
				{
					$res = self::$database->query("INSERT INTO ".self::$prefix."email_template ".$set_);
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
						$log_->br__save('', 'QUOTE', 'Added an email template.');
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

		static public function br__get_selected_email_template_edit_save()
		{
			$return_data = array();
			$return_data["redirect"] = '';
				
				$set_ = "SET subject = '".self::$database->real_escape_string($_REQUEST["subject"])."', content = '".self::$database->real_escape_string($_REQUEST["content"])."'";
				
				if($_REQUEST["id"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = '
					<div class="alert alert-danger" role="alert">
					  Missing Template ID!
					</div>'; 
					$res = false;
				}
				else
				{
					$res = self::$database->query("UPDATE ".self::$prefix."email_template ".$set_." WHERE id='".self::$database->real_escape_string($_REQUEST["id"])."'");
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
						$log_->br__save($_REQUEST["id"], 'QUOTE', 'Updated an email template.');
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

		static public function br__email_template_delete()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$id = $_REQUEST["id"];
			$res = self::$database->query("DELETE FROM email_template WHERE id='".$id."'");
			
			$return_data["result_data"] = $rdata;
			$return_data["result"] = true; 
			$return_data["msg"] = 'Successfully deleted!'; 
			
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($id, 'QUOTE', 'Delete email template.');
						############### save logs ###############
						#########################################

			return $return_data;
		}

		static public function br__get_selected_email_template($t)
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$id = $_REQUEST["id"];
			$res = self::$database->query("SELECT * FROM email_template WHERE id='".$id."' LIMIT 1");
			
			if($res->num_rows > 0) 
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['subject'] = $r->subject;
					$rdata[$i]['content'] = $r->content;
					$rdata[$i]['date'] = $r->date;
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

			if($t == "delete") $template = 'quote.delete.email_template';
			if($t == "edit") $template = 'quote.edit.email_template';
			$return_data["msg"] = self::renderTpl( $return_data, $template ) ;
			return $return_data;			
		}

		static public function br__email_template_list()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$search_query = "";
			
			$res = self::$database->query("SELECT * FROM email_template WHERE customer_id='".$_SESSION["br__customer_id"]."'");

			if($res->num_rows > 0) 
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['subject'] = $r->subject;
					$rdata[$i]['content'] = $r->content;
					$rdata[$i]['date'] = $r->date;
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
		




















		static public function br__quote_new__search()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$return_data["result_data"] = $rdata;
			$return_data["result"] = true; 
			
			$permission_query = "customer_id='".$_SESSION["br__customer_id"]."'";
			if($_SESSION["permission"]["addon"] && $_SESSION["permission"]["all_users_quotes_access"] == 1)
			{
				$permission_query = "(customer_id='".$_SESSION["br__customer_id"]."' OR customer_id='".$_SESSION["permission"]["users_details_id"]."')";
			}

			$res = self::$database->query("SELECT id, first_name, last_name FROM lead_details WHERE ".$permission_query." AND (first_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__search_keyword"])."%' OR last_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__search_keyword"])."%')");

			if($res->num_rows > 0) 
			{
				$return_data["msg"] = '<ul class="list-group">';
				$rdata = array();
				while ($r = $res->fetch_object())
				{
					$return_data["msg"] .= '
					  <li class="list-group-item">
						<input class="form-check-input me-1" data-bs-dismiss="modal" onclick="javascript: select_lead('.$r->id.', \''.$r->first_name.' '.$r->last_name.'\'); " id="lead_id'.$r->id.'" name="lead_id" type="radio" value="" aria-label="...">
						'.$r->first_name.' '.$r->last_name.'
					  </li>';
				}
				$return_data["msg"] .= '</ul>';
			}
			else
			{
				$return_data["msg"] = '
				<div class="alert alert-danger" role="alert">
				  No result found!
				</div>				
				';				
			}
			
			
			return $return_data;
		}
		
		static public function br__send_email()
		{
			require_once("lib/conf_mini.php");
			$return_data = array();
			$return_data["redirect"] = '';

			
			#################################################
			$res4 = self::$database->query("SELECT * FROM admin WHERE customer_id='".$_SESSION["br__customer_id"]."' LIMIT 1");
			if($res4->num_rows > 0)
			{
				while ($r4 = $res4->fetch_object())
				{
					$attach_pdf = $r4->attach_pdf;

					$menu_option1 = $r4->menu_option1;
					$menu_option2 = $r4->menu_option2;
					$menu_option3 = $r4->menu_option3;
				}
			}
			#################################################
			
					
			#################################################
			$res__ = self::$database->query("SELECT first_name, last_name, email, logo, email_status, company FROM users_details WHERE id='".$_SESSION["br__customer_id"]."' LIMIT 1");
			if($res__->num_rows > 0) 
			{
				while ($r = $res__->fetch_object())
				{
					$from = $r->first_name." ".$r->last_name;
					$from_email = $r->email;
					$logo = $r->logo;
					$email_status = $r->email_status;
					$user_company = $r->company;
				}
			}
			if($logo == "") $logo = $_SESSION["portal_setup__site_url_setup"]."/views/assets/img/no-logo-yet.jpeg";
			else $logo = $_SESSION["portal_setup__site_url_setup"]."/uploads/logo/".$logo;

			if($email_status == "PENDING")
			{
				$return_data["result"] = false; 
				$return_data["msg"] = "You haven't confirmed your email address yet? Please go to your <a href='?page=br__customer_page&action=br__customer_myaccount'>account</a> and confirm!"; 
				return $return_data;	
			}
			#################################################
			
			
			#################################################	
			$quote_id = $_REQUEST["quote_id"];
			$to = $_REQUEST["br__email"];
			$br__email_cc = $_REQUEST["br__email_cc"];
			$br__email_options = $_REQUEST["br__email_options"];
			$br__email_subject = $_REQUEST["br__email_subject"];
			
			
			##############################################################################################
			############################## generate PDF attachment #######################################
			##############################################################################################
			/*
			$tplData  = self::br__get_info();
			$temp = $tplData['result_data'];
			$temp2 = $tplData['result_data_pdf'];

			if($attach_pdf) {
				$pdf = new FPDF();
			
				$pdf->AddPage();
						// HEADER --------------------------------
						// Logo
						$pdf->Image($logo,10,6,30);
						// Line break
						$pdf->Ln(20);
				
				
				
				############### Quote Overview ###############################
				//$pdf->ChapterTitle(0,'Quote Overview');
						// Arial 12
						$pdf->SetFont('Arial','',12);
						// Background color
						$pdf->SetFillColor(200,220,255);
						// Title
						$pdf->Cell(0,6,'Quote Overview',0,1,'L',true);
						// Line break
						$pdf->Ln(4);
				
				
				$pdf->Cell(60,6,'Customer Name: ',0);
				$pdf->Cell(80,6,$temp[0]['name'],0);
				$pdf->Ln();
				
				$pdf->Cell(60,6,'Quoted Company Name: ',0);
				$pdf->Cell(80,6,$temp[0]['company'],0);
				$pdf->Ln();
				
				$pdf->Cell(60,6,'Quoted Date: ',0);
				$pdf->Cell(80,6,$temp[0]['date_created'],0);
				$pdf->Ln();
				
				$pdf->Cell(60,6,'Expiry Date: ',0);
				$pdf->Cell(80,6,$temp[0]['expiry_date'],0);
				$pdf->Ln();
				$pdf->Ln();
				############### end ###############################
				
				
				############### Quote Options ###############################
				//---------------------------
				// Colors, line width and bold font
				$pdf->SetFillColor(000,0,0);
				$pdf->SetTextColor(000);
				$pdf->SetDrawColor(000,0,0);
				$pdf->SetLineWidth(0);
				$pdf->SetFont('','B');
				// Header
				
				// Color and font restoration
				$pdf->SetFillColor(000,000,000);
				$pdf->SetTextColor(0);
				$pdf->SetFont('');
				// Data
				$fill = false;
				//---------------------		
				
				//$pdf->ChapterTitle(0,'Quote Options');
						// Arial 12
						$pdf->SetFont('Arial','',12);
						// Background color
						$pdf->SetFillColor(200,220,255);
						// Title
						$pdf->Cell(0,6,'Quote Options',0,1,'L',true);
						// Line break
						$pdf->Ln(4);
				
				$pdf->Ln();
				$pdf->Cell(98,7,'',0,0,'L',true);
				$pdf->Cell(30,7,$temp[0]['menu_option1'],0,0,'L',true);
				$pdf->Cell(30,7,$temp[0]['menu_option2'],0,0,'L',true);
				$pdf->Cell(30,7,$temp[0]['menu_option3'],0,0,'L',true);
				$pdf->Ln();
				
				$y = 95;
				foreach($temp2 as $row)
				{
					$x=79;
					$i = 1;
					foreach($row as $col)
					{
						//$pdf->Cell(47,6,$col,0,0,'L',$fill);
						if($i == 1) $pdf->Cell(30,6,$col,0,0,'L');
						else $pdf->Image($col,$x,$y,4);
						$x = $x + 30;
						$i++;
					}
					$y = $y + 6;
					$fill = !$fill;
					$pdf->Ln();
				}			
				
				$pdf->Ln();
				$pdf->Cell(98,7,'MONTHLY PRICE',0,0,'L',true);
				$pdf->Cell(30,7,$temp[0]['service_fee'],0,0,'L',true);
				$pdf->Cell(30,7,$temp[0]['price_uplifts_silver'],0,0,'L',true);
				$pdf->Cell(30,7,$temp[0]['price_uplifts_gold'],0,0,'L',true);
				$pdf->Ln();

				if($temp[0]['payment_option_type'] == 1 || $temp[0]['payment_option_type'] == 2 || $temp[0]['payment_option_type'] == 3)
				{
					$pdf->Ln();
					if($temp[0]['payment_option_type'] == 1) $pdf->Image($_SESSION["portal_setup__site_url_setup"].'/views/assets/img/check.png',107,120,10);
					if($temp[0]['payment_option_type'] == 2) $pdf->Image($_SESSION["portal_setup__site_url_setup"].'/views/assets/img/check.png',137,120,10);
					if($temp[0]['payment_option_type'] == 3) $pdf->Image($_SESSION["portal_setup__site_url_setup"].'/views/assets/img/check.png',167,120,10);
					$pdf->Ln();		
				}		

				if($temp[0]['vat_registered'] == "YES") 
				{
					$pdf->SetTextColor(0 ,0,0);
					$pdf->SetFont('Arial','',8);
					$pdf->Ln();
					$pdf->Cell(98,7, 'All prices '.$temp[0]['vat_inclusive_exclusive'].' of VAT!',0,0,'L',false);
					$pdf->Ln();
				}				
				############### end ###############################

				$file = ''; //$pdf->output("", "S");
			}	
			*/
			##############################################################################################
			############################## END generate PDF attachment ###################################
			##############################################################################################			
			
			
			
			$rancode = rand();
			$file_name_content = md5(rand()) . '.pdf';
			$file_name = $file_name_content;
			
			//file_put_contents($file_name_content, $file);
			//$file_name_content = file_get_contents($file);
		    $file_name_content = chunk_split(base64_encode($file));
			

			// a random hash will be necessary to send mixed content
			$separator = md5(time());
		
			// carriage return type (RFC)
			$eol = "\r\n";			
			
			// main header (multipart mandatory)
			$headers = "From: ".$from." <".$from_email.">" . $eol;
			$headers .= "MIME-Version: 1.0" . $eol;
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; //$headers .= "Content-Type: multipart/mixed; boundary=\"" . $separator . "\"" . $eol;
			//$headers .= "Content-Transfer-Encoding: 7bit" . $eol;
			//$headers .= "This is a MIME encoded message." . $eol;			
			$headers .= "From: <".$portal_setup__email__sender_default."> \r\n"."Reply-To: <".$from.">\r\n";
			if($br__email_cc <> "") { $headers .= "Cc: <".$br__email_cc."> \r\n"; }
			
			$message = $_REQUEST["br__email_message"];
			$message = str_replace("%UserCompanyName%",$user_company,$message);
			$message = str_replace("%CompanyName%",$temp[0]['company'],$message);
			$message = str_replace("%CustomerFirstName%",$temp[0]['first_name'],$message);
			$message = str_replace("%CustomerLastName%",$temp[0]['last_name'],$message);
			$message = str_replace("%CustomerEmail%",$temp[0]['email'],$message);
			
			$message = str_replace("%UserFirstName%",$temp[0]['first_name2'],$message);
			$message = str_replace("%UserLastName%",$temp[0]['last_name2'],$message);
			$message = str_replace("%UserLastCompany%",$temp[0]['company2'],$message);
			
			$message = str_replace("%QuoteBronze%",$temp[0]['service_fee'],$message);
			$message = str_replace("%QuoteSilver%",$temp[0]['price_uplifts_silver'],$message);
			$message = str_replace("%QuoteGold%",$temp[0]['price_uplifts_gold'],$message);
			$message = str_replace("%QuoteOnlineLink%",'https://FINALWEBSITE.COM/quote/link/',$message);
			$message = str_replace("%QuotedDate%",$temp[0]['date_created'],$message);
			$message = str_replace("%ExpiryDate%",$temp[0]['expiry_date'],$message);

			$f = $_SESSION["portal_setup__site_url_setup"]."?page=br__quote_page&action=info&id=".$_REQUEST["id"]."&c=".$_REQUEST["c"]."&mode=view";
			$message = str_replace("%QuoteLink%",$f,$message);
			$message .= "<img src='".$_SESSION["portal_setup__site_url_setup"]."/?page=br__lead_page&action=br__lead_update_sent_email_status&rancode=".$rancode."' width='1' height='1' style='display:none;' />";

			// message
			//$body = "--" . $separator . $eol;
			//$body .= "Content-Type: text/plain; charset=\"iso-8859-1\"" . $eol;
			//$body .= "Content-Transfer-Encoding: 8bit" . $eol;
			$body .= $message . $eol;
			
			// attachment
			/*
			if($attach_pdf)
			{
				$body .= "--" . $separator . $eol;
				$body .= "Content-Type: application/octet-stream; name=\"" . $file_name . "\"" . $eol;
				$body .= "Content-Transfer-Encoding: base64" . $eol;
				$body .= "Content-Disposition: attachment" . $eol;
				$body .= $file_name_content . $eol;
				$body .= "--" . $separator . "--";
			}
			*/

			if($to == "")
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Email is missing!'; 
			}
			else
			{


				//TEMPORARY SOLUTION TO FIX ISSUE 
				$headers = "MIME-Version: 1.0" . "\r\n";
				$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

				// More headers
				//$headers .= 'From: <'.$from_email.'>' . "\r\n";
				//$headers .= 'From: <'.$portal_setup__email__sender_default.'>' . "\r\n";
				$headers .= "From: <".$portal_setup__email__sender_default."> \r\n"."Reply-To: <".$from_email.">\r\n";
				if($br__email_cc <> "") { $headers .= 'Cc: '.$br__email_cc. "\r\n"; }
				//END

				if(mail($to,$br__email_subject,$body,$headers))
				{
					$return_data["result"] = true; 
					$return_data["msg"] = 'Email has been successfully sent!'; 

					if($_REQUEST["email_method"] == "lead")
					{
						//do nothing
					}
					else
					{
						self::$database->query("INSERT INTO ".self::$prefix."quote_activity SET customer_id = '".$_SESSION["br__customer_id"]."', quote_id='".self::$database->real_escape_string($_REQUEST["quote_id"])."', notes='Quote sent to ".$to.".'");

							#########################################
							############### save logs ###############
							$log_ = new br__logs();
							$log_->br__set_db(self::$database);	
							$log_->br__save($_REQUEST["quote_id"], 'QUOTE', 'Quote #'.$_REQUEST["quote_id"].' has been sent to '.$to.' and updated status to ISSUED.');
							############### save logs ###############
							#########################################

							#########################################
							############# execute api ###############
							$res20 = self::$database->query("SELECT quote_accepted, quote_issued, quote_rejected FROM quote_admin WHERE quote_id='".$_REQUEST["quote_id"]."' LIMIT 1");
							if($res20->num_rows > 0)
							{
								while ($r20 = $res20->fetch_object())
								{	
									if($r20->quote_issued <> "") echo "<img src='".$r20->quote_issued."' width=1>";
								}
							}

							$res21 = self::$database->query("SELECT quote_accepted, quote_issued, quote_rejected FROM admin WHERE customer_id=".$_SESSION["br__customer_id"]." LIMIT 1");
							if($res21) 
							{
								while ($r21 = $res21->fetch_object())
								{
									if($r21->quote_issued <> "") echo "<img src='".$r21->quote_issued."' width=1>";
								}					
							}
							################# end ###################
							#########################################

							$res = self::$database->query("UPDATE quote_details SET status='ISSUED', date_review = '".date('Y-m-d')."', date_updated='".date("Y-m-d H:i:s")."' WHERE id='".self::$database->real_escape_string($_REQUEST["quote_id"])."' AND customer_id = '".$_SESSION["br__customer_id"]."'");
					}	

					self::$database->query("INSERT INTO ".self::$prefix."email_sent_status SET customer_id = '".$_SESSION["br__customer_id"]."', lead_id='".self::$database->real_escape_string($_REQUEST["lead_id"])."', email='".$to."', subject='".$br__email_subject."', status='SENT', rancode='".$rancode."'");					
				}
				else
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Error!'; 
				}
			}
			#################################################	

			return $return_data;
		}
		
		static public function br__delete_confirmed_selected_account()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$qid = $_REQUEST["qid"];
			$res = self::$database->query("UPDATE quote_details SET status='DELETED' WHERE id='".$qid."'");
			
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($qid, 'QUOTE', 'Delete the quote #'.$qid);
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
			$res = self::$database->query("SELECT description_of_work FROM quote_details WHERE id='".self::$database->real_escape_string($_REQUEST["qid"])."' LIMIT 1");
			
			if($res->num_rows > 0) 
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['description_of_work'] = $r->description_of_work;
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
			$template = 'quote.delete';
			$return_data["msg"] = self::renderTpl( $return_data, $template ) ;
			return $return_data;			
		}
		
		static public function br__update_reference()
		{
			$return_data = array();
			$return_data["redirect"] = '';

			if($_REQUEST["id"] <> "" && $_REQUEST["status"] <> "")
			{
				$set_ = "SET payment_reference = '".self::$database->real_escape_string($_REQUEST["status"])."', date_updated='".date("Y-m-d H:i:s")."'";
				$res = self::$database->query("UPDATE ".self::$prefix."quote_details ".$set_." WHERE customer_id = '".$_SESSION["br__customer_id"]."' AND id='".self::$database->real_escape_string($_REQUEST["id"])."'");
				
				if(!$res)
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Error saving the changes!'; 
				}
				else
				{
					$return_data["result"] = true; 
					$return_data["msg"] = 'Changes successfully saved!'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_REQUEST["id"], 'QUOTE', 'Quote alternative payment options changed to '.$_REQUEST["status"]);
						############### save logs ###############
						#########################################
				}				
			}
			return $return_data;
		}

		static public function br__update_status()
		{
						$res20 = self::$database->query("SELECT quote_accepted, quote_issued, quote_rejected FROM quote_admin WHERE quote_id='".self::$database->real_escape_string($_REQUEST["id"])."' LIMIT 1");
						if($res20->num_rows > 0)
						{
							while ($r20 = $res20->fetch_object())
							{	
								$quote_accepted = $r20->quote_accepted;
								$quote_issued = $r20->quote_issued;
								$quote_rejected = $r20->quote_rejected;
							}
						}

						$res21 = self::$database->query("SELECT quote_accepted, quote_issued, quote_rejected FROM admin WHERE customer_id=".$_SESSION["br__customer_id"]." LIMIT 1");
						if($res21) 
						{
							while ($r21 = $res21->fetch_object())
							{
								$quote_accepted_ = $r21->quote_accepted;
								$quote_issued_ = $r21->quote_issued;
								$quote_rejected_ = $r21->quote_rejected;
							}					
						}


			$return_data = array();
			$return_data["redirect"] = '';

			if($_REQUEST["id"] <> "" && $_REQUEST["status"] <> "")
			{
				if($_REQUEST["status"] == "ACCEPTED") 
				{
					if($quote_accepted <> "") echo "<img src='".$quote_accepted."' width=1>";
					if($quote_accepted_ <> "") echo "<img src='".$quote_accepted_."' width=1>";
					$date_review_query = ", date_review = '".date('Y-m-d')."'";
				}
				if($_REQUEST["status"] == "ISSUED") 
				{
					if($quote_issued <> "") echo "<img src='".$quote_issued."' width=1>";
					if($quote_issued_ <> "") echo "<img src='".$quote_issued_."' width=1>";
					$undo_query = ", payment_option_type = '0'";
				}
				if($_REQUEST["status"] == "REJECTED") 
				{
					if($quote_rejected <> "") echo "<img src='".$quote_rejected."' width=1>";
					if($quote_rejected_ <> "") echo "<img src='".$quote_rejected_."' width=1>";
				}				

				if($_REQUEST["payment_option_type"] <> "") $payment_option_type_query = ", payment_option_type='".self::$database->real_escape_string($_REQUEST["payment_option_type"])."'";
				$set_ = "SET status = '".self::$database->real_escape_string($_REQUEST["status"])."', alert_status=1, date_updated='".date("Y-m-d H:i:s")."'".$payment_option_type_query.$date_review_query.$undo_query;
				$res = self::$database->query("UPDATE ".self::$prefix."quote_details ".$set_." WHERE customer_id = '".$_SESSION["br__customer_id"]."' AND id='".self::$database->real_escape_string($_REQUEST["id"])."'");
				
				if(!$res)
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Error saving the changes!'; 
				}
				else
				{

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_REQUEST["id"], 'QUOTE', 'Changed quote #'.$_REQUEST["id"].' status to '.$_REQUEST["status"]);
						############### save logs ###############
						#########################################

					header("location: ?page=br__quote_page&action=info&id=".$_REQUEST["id"]."&c=".$_REQUEST["c"]);
					$return_data["result"] = true; 
					$return_data["msg"] = 'Changes successfully saved!'; 
				}				
			}
			return $return_data;
		}
		
		static public function br__save()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$where_to_deduct_the_credit = "addon";

			$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
			$randstring = '';
			for ($i = 0; $i < 10; $i++) {
				$randstring .= $characters[rand(0, strlen($characters))];
			}
		
			$res5 = self::$database->query("SELECT credit, subscription FROM users_details WHERE id='".$_SESSION["br__customer_id"]."' LIMIT 1");
			if($res5->num_rows > 0) 
			{ 
				$r5 = $res5->fetch_object(); 
				if($_SESSION["permission"]["addon"] && $_SESSION["permission"]["share_my_credit"] == 1)
				{
					$res6 = self::$database->query("SELECT credit, subscription FROM users_details WHERE id='".$_SESSION["permission"]["users_details_id"]."' LIMIT 1");
					$r6 = $res6->fetch_object(); 
					if($res6->num_rows > 0) 
					{
						if($r6->credit > 0) 
						{
							$validate2 = false;
							$where_to_deduct_the_credit = "main";
						}	
					}
				}
				elseif($r5->credit > 0) $validate2 = false;
				elseif($r5->subscription == "EXPIRED") $validate2 = true;
				else $validate2 = true;
			}

			if($_REQUEST["br__customer"] == 2)
			{
		        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		        $randstring = '';
		        for ($i = 0; $i < 10; $i++) {
		            $randstring = $characters[rand(0, strlen($characters))];
		        }

				$set_ = "SET 
					customer_id = '".$_SESSION["br__customer_id"]."',
					first_name = '".self::$database->real_escape_string($_REQUEST["br__first_name"])."',
					last_name = '".self::$database->real_escape_string($_REQUEST["br__last_name"])."',
					email = '".self::$database->real_escape_string($_REQUEST["br__email"])."',
					address = '".self::$database->real_escape_string($_REQUEST["br__address"])."',
					city = '".self::$database->real_escape_string($_REQUEST["br__city"])."',
					state = '".self::$database->real_escape_string($_REQUEST["br__state"])."',
					phone = '".self::$database->real_escape_string($_REQUEST["br__phone"])."',
					company = '".self::$database->real_escape_string($_REQUEST["br__company"])."',
					code = '".$randstring."'";

				if($_REQUEST["br__email"] <> "")
				{
					$res2 = self::$database->query("SELECT * FROM lead_details WHERE email='".self::$database->real_escape_string($_REQUEST["br__email"])."' LIMIT 1");
					$validate = false;
					if($res2->num_rows > 0) 
					{
						$validate = true;
					}
				}
				
				if($validate)
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Email already exist!'; 
					$res = false;
					return $return_data;
				}
				elseif($validate2)
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'You have not enough credit or your subscription is expired! Click <a href="?page=br__billing">here</a> subscribe or buy credit.'; 
					$res = false;
					return $return_data;
				}					
				elseif($_REQUEST["br__email"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Email is Required!'; 
					$res = false;
					return $return_data;
				}
				elseif($_REQUEST["br__first_name"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'First-name is Required!'; 
					$res = false;
					return $return_data;
				}
				elseif($_REQUEST["br__last_name"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Last-name is Required!'; 
					$res = false;
					return $return_data;
				}				
				elseif($_REQUEST["br__address"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Address is Required!'; 
					$res = false;
					return $return_data;
				}				
				elseif($_REQUEST["br__city"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'City is Required!'; 
					$res = false;
					return $return_data;
				}				
				elseif($_REQUEST["br__state"] == "")
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'State is Required!'; 
					$res = false;
					return $return_data;
				}				
				else
				{
					$res = self::$database->query("INSERT INTO ".self::$prefix."lead_details ".$set_);
				}
				
				if(!$res)
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Error saving the lead!'; 
					return $return_data;
				}
				else
				{
					$generated_lead_id = self::$database->insert_id;
					$_SESSION["br__lead_id"] = $generated_lead_id;

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($generated_lead_id, 'LEAD', 'Added a new lead #'.$generated_lead_id);
						############### save logs ###############
						#########################################					
				}				
			}
			else
			{
				$generated_lead_id = $_REQUEST["br__lead_id"];
				$res2 = self::$database->query("SELECT * FROM lead_details WHERE id='".self::$database->real_escape_string($_REQUEST["br__lead_id"])."' LIMIT 1");
				if($res2->num_rows == 0) 
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Lead not found!'; 
					return $return_data;
				}				
			}

			$set_ = "SET 
				customer_id = '".$_SESSION["br__customer_id"]."',
				lead_id = '".$generated_lead_id."',
				description_of_work = '".self::$database->real_escape_string($_REQUEST["br__description_of_work"])."',
				payment_reference = '".self::$database->real_escape_string($_REQUEST["br__payment_reference"])."',
				expiry_date = '".self::$database->real_escape_string($_REQUEST["br__expiry_date"])."',
				date_updated = '".date("Y-m-d H:i:s")."',
				public_code = '".$randstring."'";	


			if($validate2)
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'You have not enough credit! Click <a href="?page=br__billing">here</a> to buy more credit.'; 
				$res = false;
				return $return_data;
			}	
			elseif($generated_lead_id == "")
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Lead is Required!'; 
				$res = false;
				return $return_data;
			}
			elseif($_REQUEST["br__description_of_work"] == "")
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Description of work is Required!'; 
				$res = false;
				return $return_data;
			}
			else
			{
				$res = self::$database->query("INSERT INTO ".self::$prefix."quote_details ".$set_);
			}



			if($res) 
			{
				$generated_quote_id = self::$database->insert_id;
				$_SESSION["br__quote_id"] = $generated_quote_id;
				
				$res5 = self::$database->query("SELECT * FROM admin WHERE customer_id='".$_SESSION["br__customer_id"]."' LIMIT 1");
				if($res5->num_rows > 0)
				{
					while ($r5 = $res5->fetch_object())
					{				
						$set_ = "SET 
							quote_id = '".$generated_quote_id."',
							price_rounding = '".$r5->price_rounding."',
							price_uplifts_silver = '".$r5->price_uplifts_silver."',
							price_uplifts_gold = '".$r5->price_uplifts_gold."'";
							self::$database->query("INSERT INTO ".self::$prefix."quote_admin ".$set_);
					}
				}


				if($where_to_deduct_the_credit == "main")
				{
					self::$database->query("UPDATE users_details SET credit=credit-1 WHERE id='".$_SESSION["permission"]["users_details_id"]."'");	
				}
				else
				{
					self::$database->query("UPDATE users_details SET credit=credit-1 WHERE id='".$_SESSION["br__customer_id"]."'");		
				}
				
				
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($generated_quote_id, 'QUOTE', 'Created a new quote #'.$generated_quote_id);
						############### save logs ###############
						#########################################	

				$return_data["result"] = true; 
				$return_data["redirect"] = '?page=br__questionnaire&action=quote-questionnaire&quote_id='.$generated_quote_id.'&customer_id='.$_SESSION["br__customer_id"];
				$return_data["msg"] = 'Successfully Saved!'; 
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Was not Successfully Saved!'; 
			}
			return $return_data;
		}


		static public function br__get_lead_options()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT id, first_name, last_name FROM lead_details WHERE customer_id='".$_SESSION["br__customer_id"]."'");
			if($res->num_rows > 0)
			{
				$rdata_options = '';
				$x = 0;
				while ($r = $res->fetch_object())
				{
					$rdata_options .= '
					myleads['.$x.'] = "'.$r->first_name.' '.$r->last_name.'";
					myleads_id['.$x.'] = '.$r->id.'; ';
					//$rdata_options .= "<option value='".$r->id."'>".$r->first_name." ".$r->last_name."</option>";
					$x++;
				}
			}

			$validate = false;
			
			$val1 = self::$database->query("SELECT * FROM questions WHERE customer_id='".$_SESSION["br__customer_id"]."'");
			if($val1->num_rows > 0) { $validate = true; }

			$val2 = self::$database->query("SELECT * FROM admin_questions WHERE customer_id='".$_SESSION["br__customer_id"]."'");
			if($val2->num_rows > 0) { $validate = true; }

			$return_data["result_data"] = $rdata_options;
			$return_data["result"] = true; 
			$return_data["result_validate"] = $validate; 
			$return_data["msg"] = 'Successfully Saved!'; 
			return $return_data;	
		}		

		
		static public function br__get_info()
		{
			$is_quote_updated = 0;
			$return_data = array();
			$return_data["redirect"] = '';

			if($_REQUEST["a"] <> "")
			{
				$is_quote_update = 1;
				$res = self::$database->query("UPDATE quote_details SET status='ACCEPTED', payment_option_type='".$_REQUEST["a"]."', date_review = '".date('Y-m-d')."', alert_status=1, date_updated='".date("Y-m-d H:i:s")."' WHERE id=".$_REQUEST["id"]." AND public_code='".$_REQUEST["c"]."'");
			}
			
			$res = self::$database->query("SELECT l.first_name, l.last_name, l.company, l.address, l.city, l.state, l.phone, l.email, l.email_confirm, q.id, q.customer_id, q.lead_id, q.description_of_work, q.service_fee, q.other_fee, q.date, q.type, q.payment_reference, q.expiry_date, q.status, q.discount_type, q.discount_value, q.payment_option_type, q.group_id FROM quote_details q, lead_details l WHERE l.id=q.lead_id AND q.id=".$_REQUEST["id"]." AND q.public_code='".$_REQUEST["c"]."' LIMIT 1");
			

			if($res->num_rows > 0)
			{
				$rdata = array();
				$rdata_pdf = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{

					$res5 = self::$database->query("SELECT lead_accept_quote, attach_pdf, quote_accepted, quote_issued, quote_rejected FROM admin WHERE customer_id=".$r->customer_id." LIMIT 1");
					$lead_accept_quote_setting = 1; //default
					if($res5) 
					{
						while ($r5 = $res5->fetch_object())
						{
							$lead_accept_quote_setting = $r5->lead_accept_quote;
							$attach_pdf = $r5->attach_pdf;
							$quote_accepted = $r5->quote_accepted;
							$quote_issued = $r5->quote_issued;
							$quote_rejected = $r5->quote_rejected;
						}					
					}
					
					if($quote_accepted <> "" && $is_quote_updated) echo "<img src='".$quote_accepted."' width=1>";

					$rdata[$i]["background"] = "";
					$res___ = self::$database->query("SELECT logo, quote_bg, quote_bg_color, quote_bg_options FROM users_details WHERE id='".$r->customer_id."' LIMIT 1");
					if($res___->num_rows > 0) 
					{
						while ($r__ = $res___->fetch_object())
						{
							if($r__->quote_bg_options <> "DEFAULT")
							{
								if($r__->quote_bg_options == "BACKGROUND IMAGE" && $r__->quote_bg <> "") $rdata[$i]["background"] = "url('".$_SESSION["portal_setup__site_url_setup"]."/uploads/quote-bg/".$r__->quote_bg."')";
								if($r__->quote_bg_options == "BACKGROUND COLOR" && $r__->quote_bg_color <> "") $rdata[$i]["background"] = $r__->quote_bg_color;	
							}
							
							if($r__->logo == "")
								$rdata[$i]["logo"] = $_SESSION["portal_setup__site_url_setup"]."/views/assets/img/no-logo-yet.jpeg";
							else
								$rdata[$i]["logo"] = $_SESSION["portal_setup__site_url_setup"]."/uploads/logo/".$r__->logo;
						}
					}

					$res2 = self::$database->query("SELECT * FROM users_details WHERE id=".$r->customer_id." LIMIT 1");
					if($res2) 
					{
						$i2 = 0;
						while ($r2 = $res2->fetch_object())
						{	
							$i2++;
							$rdata[$i]['address2'] = $r2->address;
							$rdata[$i]['city2'] = $r2->city;
							$rdata[$i]['state2'] = $r2->state;
							$rdata[$i]['phone2'] = $r2->phone;
							$rdata[$i]['email2'] = $r2->email;
							$rdata[$i]['company2'] = $r2->company;
							$rdata[$i]['first_name2'] = $r2->first_name;
							$rdata[$i]['last_name2'] = $r2->last_name;							
							$rdata[$i]['name2'] = $r2->first_name." ".$r2->last_name;
						}
					}

					$res11 = self::$database->query("SELECT question_content, event_date_time, max_limit FROM group_category WHERE id=".$r->group_id." LIMIT 1");
					if($res11) 
					{
						while ($r11 = $res11->fetch_object())
						{	
							$rdata[$i]['group_name'] = $r11->question_content;
							$t = strtotime($r11->event_date_time);
							$rdata[$i]['group_event_date_time'] = date('d/m/y h:i A',$t);								
							$rdata[$i]['group_max_limit'] = $r11->max_limit;
						}
					}

					$res4 = self::$database->query("SELECT menu_option1, menu_option2, menu_option3, vat_registered, vat_inclusive_exclusive FROM admin WHERE customer_id='".$_SESSION["br__customer_id"]."' LIMIT 1");
					if($res4->num_rows > 0)
					{
						while ($r4 = $res4->fetch_object())
						{
							if($_REQUEST["a"] == 1) $quote_level_accepted = $r4->menu_option1;
							if($_REQUEST["a"] == 2) $quote_level_accepted = $r4->menu_option2;
							if($_REQUEST["a"] == 3) $quote_level_accepted = $r4->menu_option3;

							$rdata[$i]['menu_option1'] = $r4->menu_option1;
							$rdata[$i]['menu_option2'] = $r4->menu_option2;
							$rdata[$i]['menu_option3'] = $r4->menu_option3;
							$rdata[$i]['vat_registered'] = $r4->vat_registered;
							$rdata[$i]['vat_inclusive_exclusive'] = $r4->vat_inclusive_exclusive;
						}
					}
					
					$res_ = self::$database->query("SELECT * FROM admin_quote_questionnaire WHERE quote_id='".self::$database->real_escape_string($_REQUEST["id"])."' ORDER BY questions_asc_order ASC");
					if($res_->num_rows > 0)
					{
						$admin_q_counter = 0;
						while ($r_ = $res_->fetch_object())
						{
							$dependency_result = true;


							#### check dependency ######################################################
							$depen1 = self::$database->query("SELECT question_id, answer_id, action FROM questions_dependant WHERE question_id = '".$r_->questions_id."' AND type='Menu Item'");
							if($depen1->num_rows > 0)
							{
								while ($r_depen1 = $depen1->fetch_object())
								{
									
									
										$depen3 = self::$database->query("SELECT answer_value FROM quote_questionnaire WHERE quote_id='".self::$database->real_escape_string($_REQUEST["id"])."'");
										if($depen3->num_rows > 0)
										{
											while ($r_depen3 = $depen3->fetch_object())
											{
												$lead_answer__ = $r_depen3->answer_value;
												$lead_answer_arr__ = explode(',', $lead_answer__);
												
												foreach($lead_answer_arr__ as $lead_answer_arr____)
												{
													if($lead_answer_arr____ == $r_depen1->answer_id) 
													{ 
														if($r_depen1->action == "DISABLED") 
														{
															$dependency_result = false;
														}
													} 
												}												
											}	
										}									
									
								}
							}
							######################################################	

							if($dependency_result)
							{
								$rdata_pdf[$admin_q_counter]['admin_options_pdf_qc'] = $r_->questions_question_content;
								$rdata[$i]['admin_options_counter'] = 0;
								$rdata[$i]['admin_options'] .= "<tr class=\"lead-invoice-list-content\">";
								$rdata[$i]['admin_options'] .= "<td>".$r_->questions_question_content."</td>";
								$lead_answer = $r_->answer_value;
								$lead_answer_arr = explode(',', $lead_answer);
			
								$ans_ = self::$database->query("SELECT * FROM admin_quote_answers_report WHERE quote_questionnaire_id='".self::$database->real_escape_string($_REQUEST["id"])."' AND question_id='".$r_->questions_id."' ORDER BY id ASC");

								if($ans_->num_rows > 0)
								{
									$ans_counter = 0;
									while ($r_ans_ = $ans_->fetch_object())
									{
											foreach($lead_answer_arr as $lead_answer_arr_)
											{
												if($lead_answer_arr_ == $r_ans_->answer_id) 
												{ 
													if($r_ans_->answer_value <> 0)
													{
														$ans_pdf_value = 'views/assets/img/check.png';
														$rdata[$i]['admin_options'] .= "<td class=\"text-center\"><font color='#006600'>&#10004;</font></td>"; 
													} 
													else 
													{ 
														$ans_pdf_value = 'views/assets/img/x.png';
														$rdata[$i]['admin_options'] .= "<td class=\"text-center\"><font color='#FF0000'>&#10006;</font></td>"; 
													}
													
													switch($ans_counter)
													{
														case 0:
															$rdata_pdf[$admin_q_counter]['admin_options_pdf_bronze'] = $ans_pdf_value;
															break;
														case 1:	
															$rdata_pdf[$admin_q_counter]['admin_options_pdf_silver'] = $ans_pdf_value;
															break;
														case 2:	
															$rdata_pdf[$admin_q_counter]['admin_options_pdf_gold'] = $ans_pdf_value;
															break;
													}
												} 
											}

											$ans_counter++;
									}
									$rdata[$i]['admin_options_counter'] = $ans_counter;
								}

								$rdata[$i]['admin_options'] .= "</tr>";
								$admin_q_counter++;
							}
						}				
					}
	
					$rdata[$i]['email_confirm'] = $r->email_confirm;
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['address'] = $r->address;
					$rdata[$i]['city'] = $r->city;
					$rdata[$i]['state'] = $r->state;
					$rdata[$i]['phone'] = $r->phone;
					$rdata[$i]['email'] = $r->email;
					$rdata[$i]['company'] = $r->company;
					$rdata[$i]['first_name'] = $r->first_name;
					$rdata[$i]['last_name'] = $r->last_name;
					$rdata[$i]['name'] = $r->first_name." ".$r->last_name;
					$rdata[$i]['lead_id'] = $r->lead_id;
					$rdata[$i]['description_of_work'] = $r->description_of_work;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['payment_reference'] = $r->payment_reference;
					$rdata[$i]['payment_option_type'] = $r->payment_option_type;

					$rdata[$i]['lead_accept_quote'] = $lead_accept_quote_setting;
					$rdata[$i]['attach_pdf'] = $attach_pdf;

					$date_ = strtotime($r->date);
					$date_ = strtotime("+30 day", $date_);
					$rdata[$i]['expiry_date_auto'] = date('j F Y', $date_);
					
					$rdata[$i]['expiry_date'] = date("d/m/y", strtotime($r->expiry_date));
					$rdata[$i]['date_created'] = date("d/m/y", strtotime($r->date));
					$rdata[$i]['status'] = $r->status;
					$rdata[$i]['discount_type'] = $r->discount_type;
					$rdata[$i]['discount_value'] = $r->discount_value;
					switch($rdata[$i]['payment_reference'])
					{
						case "WEEKLY":
							$rdata[$i]['service_fee'] = $r->service_fee / 48;
							break;
						case "MONTHLY":
							$rdata[$i]['service_fee'] = $r->service_fee / 12;
							break;
						case "ANNUALLY":
							$rdata[$i]['service_fee'] = $r->service_fee;
							break;
					}
					
					$rdata[$i]['service_fee'] = $r->service_fee;
					$rdata[$i]['service_fee_year'] = $r->service_fee;
					$rdata[$i]['service_fee_month'] = $r->service_fee / 12;
					$rdata[$i]['service_fee_week'] = $r->service_fee / 48;

					if($r->discount_value > 0)
					{
						if($rdata[$i]['discount_type'] == "PERCENTAGE")
						{
							$p = "0.".$r->discount_value; 
							$rdata[$i]['service_fee'] = $rdata[$i]['service_fee'] - ($rdata[$i]['service_fee'] * $p);
							$rdata[$i]['service_fee_year'] = $rdata[$i]['service_fee_year'] - ($rdata[$i]['service_fee_year'] * $p);
							$rdata[$i]['service_fee_month'] = $rdata[$i]['service_fee_month'] - ($rdata[$i]['service_fee_month'] * $p);
							$rdata[$i]['service_fee_week'] = $rdata[$i]['service_fee_week'] - ($rdata[$i]['service_fee_week'] * $p);
						}
						elseif($rdata[$i]['discount_type'] == "FIXED")
						{
							$p = $r->discount_value; 
							$rdata[$i]['service_fee'] = $rdata[$i]['service_fee'] - $p;
							$rdata[$i]['service_fee_year'] = $rdata[$i]['service_fee_year'] - $p;
							$rdata[$i]['service_fee_month'] = $rdata[$i]['service_fee_month'] - $p;
							$rdata[$i]['service_fee_week'] = $rdata[$i]['service_fee_week'] - $p;						
						}
					}
					
					//$rdata[$i]['service_fee'] = money_format("%i", $rdata[$i]['service_fee']);
					//$rdata[$i]['service_fee_year'] = money_format("%i", $rdata[$i]['service_fee']);
					//$rdata[$i]['service_fee_month'] = money_format("%i", $rdata[$i]['service_fee']);
					//$rdata[$i]['service_fee_week'] = money_format("%i", $rdata[$i]['service_fee']);
					
					$rdata[$i]['other_fee'] = $r->other_fee;
					$rdata[$i]['date'] = $r->date;

					$res3 = self::$database->query("SELECT * FROM quote_admin WHERE quote_id='".$_REQUEST["id"]."' LIMIT 1");
					if($res3->num_rows > 0)
					{
						while ($r3 = $res3->fetch_object())
						{	
							if($r3->quote_accepted <> "" && $is_quote_updated) echo "<img src='".$quote_accepted."' width=1>";

							$rdata[$i]['price_rounding'] = intval($r3->price_rounding);

							//price rouding
							if($rdata[$i]['price_rounding'])
							{
								if($rdata[$i]['service_fee'] > 9)
								{
									//bronze
									$price_uplifts = $rdata[$i]['service_fee'];
									$price_uplifts_num = str_split($price_uplifts);
									$last_degit_number = count($price_uplifts_num);
									$x = 1;
									foreach ($price_uplifts_num as $value) {
										if($x == $last_degit_number)
										{
											$price_uplifts_num_result .= '9';
										}
										else
										{
											$price_uplifts_num_result .= $value;
										}
										$x++;
									}
									if($value <= 5) { $price_uplifts_num_result = $price_uplifts_num_result - 10; }
									$rdata[$i]['service_fee'] = $price_uplifts_num_result;
									$price_uplifts_num_result = "";
									//end
									
									//silver
									$num__ = $r3->price_uplifts_silver;
									$rdata[$i]['price_uplifts_silver'] = intval($rdata[$i]['service_fee'] * (1+($num__ / 100)));
								
									$price_uplifts = $rdata[$i]['price_uplifts_silver'];
									$price_uplifts_num = str_split($price_uplifts);
									$last_degit_number = count($price_uplifts_num);
									$x = 1;
									foreach ($price_uplifts_num as $value) {
										if($x == $last_degit_number)
										{
											$price_uplifts_num_result .= '9';
										}
										else
										{
											$price_uplifts_num_result .= $value;
										}
										$x++;
									}
									if($value <= 5) { $price_uplifts_num_result = $price_uplifts_num_result - 10; }
									$rdata[$i]['price_uplifts_silver'] = $price_uplifts_num_result;
									$price_uplifts_num_result = "";								
									//end
									
									//gold
									$num__ = $r3->price_uplifts_gold;
									$rdata[$i]['price_uplifts_gold'] = intval($rdata[$i]['service_fee'] * (1+($num__ / 100)));
								
									$price_uplifts = $rdata[$i]['price_uplifts_gold'];
									$price_uplifts_num = str_split($price_uplifts);
									$last_degit_number = count($price_uplifts_num);
									$x = 1;
									foreach ($price_uplifts_num as $value) {
										if($x == $last_degit_number)
										{
											$price_uplifts_num_result .= '9';
										}
										else
										{
											$price_uplifts_num_result .= $value;
										}
										$x++;
									}
									if($value <= 5) { $price_uplifts_num_result = $price_uplifts_num_result - 10; }
									$rdata[$i]['price_uplifts_gold'] = $price_uplifts_num_result;
									$price_uplifts_num_result = "";									
									//end
								}
								else
								{
									$num__ = $r3->price_uplifts_silver;
									$rdata[$i]['price_uplifts_silver'] = intval($rdata[$i]['service_fee'] * (1+($num__ / 100)));
									$num__ = $r3->price_uplifts_gold;
									$rdata[$i]['price_uplifts_gold'] = intval($rdata[$i]['service_fee'] * (1+($num__ / 100)));
								}
							}
							else
							{
								$num__ = $r3->price_uplifts_silver;
								$rdata[$i]['price_uplifts_silver'] = intval($rdata[$i]['service_fee'] * (1+($num__ / 100)));
								
								$num__ = $r3->price_uplifts_gold;
								$rdata[$i]['price_uplifts_gold'] = intval($rdata[$i]['service_fee'] * (1+($num__ / 100)));
							}
							//end price rouding							
						}
					}

							#########################################
							############### send to admin ###########
							if($_REQUEST["a"] <> "")
							{
									if($_REQUEST["a"] == 1) $quote_value = $rdata[$i]['service_fee'];
									if($_REQUEST["a"] == 2) $quote_value = $rdata[$i]['price_uplifts_silver'];
									if($_REQUEST["a"] == 3) $quote_value = $rdata[$i]['price_uplifts_gold'];

									$res__ = self::$database->query("SELECT first_name, last_name, email, company FROM users_details WHERE id='".$r->customer_id."' LIMIT 1");
									if($res__->num_rows > 0) 
									{
										while ($r__ = $res__->fetch_object())
										{
											$user_first_name = $r__->first_name." ".$r->last_name;
											$user_email = $r__->email;
										}
									}

									$email_msg = "
									Amazing, ".$user_first_name.",<br /><br />
									Your prospect, ".$r____->first_name." ".$r____->last_name." just accepted your ".$quote_level_accepted." quote for £".$quote_value." a month.<br />
									Now your client onboarding process can kick in.<br /><br />
									Well done,<br />
									Kris<br />";
								
									$subject = "Woohoo!  A Booking/quote Was Accepted!";
									$headers  = 'MIME-Version: 1.0' . "\r\n";			
									$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";			
									$headers .= "From: ".$_SESSION["portal_setup__company_name"]." <".$_SESSION["portal_setup__email__sender_default"].">\r\nReply-To: ".$r->email."\r\nReturn-Path: ".$_SESSION["portal_setup__email__sender_default"]."\r\n";
									mail($user_email,$subject,$email_msg,$headers);		

									#########################################
									############### save logs ###############
									$log_ = new br__logs();
									$log_->br__set_db(self::$database);	
									$log_->br__save($_REQUEST["id"], 'QUOTE', 'Quote ID#'.$_REQUEST["id"].' has been accepted '.$quote_level_accepted.' £'.$quote_value.' a month.');
									############### save logs ###############
									#########################################									

									header("location: ?page=br__quote_page&action=info&id=".$_REQUEST["id"]."&c=".$_REQUEST["c"]."&mode=view");						
							}
							############### send to admin ###########
							#########################################
				}

				$res5 = self::$database->query("SELECT * FROM email_template WHERE customer_id='".$_SESSION["br__customer_id"]."'");
				if($res5->num_rows > 0)
				{
					$email_template_subject_options = '""';
					$email_template_contnt_options = '<input type="hidden" id="content-0" value="" />';
					$email_template_subject_options_list = '<option value="0">None</option>';
					$x = 0;
					while ($r5 = $res5->fetch_object())
					{
						$x++;
						$email_template_subject_options_list .= '<option value="'.$x.'">'.$r5->subject.'</option>';
						$email_template_subject_options .= ', "'.$r5->subject.'"';
						$email_template_contnt_options .= '<input type="hidden" id="content-'.$x.'" value="'.$r5->content.'" />'; 
					}
				}

				$return_data["result_data_pdf"] = $rdata_pdf;
				$return_data["result_data"] = $rdata;
				$return_data["email_template_subject_options_list"] = $email_template_subject_options_list;
				$return_data["email_template_subject"] = $email_template_subject_options;
				$return_data["email_template_content"] = $email_template_contnt_options;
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
		
		static public function br__get_details_selected()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if(isset($_REQUEST["status"]))
			{
				$stat_query = " AND q.status='".self::$database->real_escape_string($_GET["status"])."'";
			}
			$res = self::$database->query("SELECT l.first_name, l.last_name, l.company, q.id, q.lead_id, q.description_of_work, q.service_fee, q.other_fee, q.date, q.public_code, q.type, q.expiry_date, q.date_updated, q.status, q.discount_type, q.discount_value FROM quote_details q, lead_details l WHERE l.id=q.lead_id AND q.lead_id='".$_REQUEST["lead_id"]."' AND q.customer_id='".$_SESSION["br__customer_id"]."'".$stat_query);
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['company'] = $r->company;
					$rdata[$i]['name'] = $r->first_name." ".$r->last_name;
					$rdata[$i]['lead_id'] = $r->lead_id;
					$rdata[$i]['description_of_work'] = $r->description_of_work;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['status'] = $r->status;
					$rdata[$i]['service_fee'] = $r->service_fee;
					$rdata[$i]['other_fee'] = $r->other_fee;
					$rdata[$i]['discount_type'] = $r->discount_type;
					$rdata[$i]['discount_value'] = $r->discount_value;
					$rdata[$i]['link'] = '?page=br__quote_page&action=info&id='.$r->id.'&c='.$r->public_code;
					$rdata[$i]['date'] = date("d/m/y", strtotime($r->date));
					$rdata[$i]['expiry_date'] = date("d/m/y", strtotime($r->expiry_date));
					$rdata[$i]['date_updated'] = date("d/m/y", strtotime($r->date_updated));
					
					switch($r->status)
					{
						case "ACCEPTED":
							$rdata[$i]['status_type'] = 'table-success';
							break;
						case "REJECTED":
							$rdata[$i]['status_type'] = 'table-danger';
							break;	
						default:	
							$rdata[$i]['status_type'] = 'table-secondary';
							break;	
					}
					
					$q = self::$database->query("SELECT id FROM quote_questionnaire WHERE quote_id='".$r->id."' LIMIT 1");
					$q_ = $q->fetch_object();
					$rdata[$i]['questionnaire'] = $q->num_rows;
					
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

		
		static public function br__get_details()
		{
		    $now = date('Y-m-d');
			$return_data = array();
			$return_data["redirect"] = '';
			
			if($_REQUEST["status"] <> "") 
			{
				$stat_query = " AND q.status='".self::$database->real_escape_string($_GET["status"])."'";	
			}
			else
			{
				$stat_query = " AND q.status <> 'DELETED'";	
			}

			if(isset($_REQUEST["gid"]) && $_REQUEST["gid"] <> "") 
			{
				$stat_query = " AND q.group_id='".self::$database->real_escape_string($_GET["gid"])."'";	
			}			

			if(isset($_REQUEST["qstatus"]) && $_REQUEST["qstatus"] <> "") 
			{
				if($_REQUEST["qstatus"] == "quotes-expired")
				{
					$stat_query = " AND q.status='ISSUED' AND q.expiry_date < '".$now."'";	
				}
				elseif($_REQUEST["qstatus"] == "quotes-expiring-today")
				{
					$stat_query = " AND q.status='ISSUED' AND q.expiry_date = '".$now."'";
				}
				elseif($_REQUEST["qstatus"] == "quotes-review")
				{
					$stat_query = " AND q.status='ACCEPTED' AND ((q.date_review >= DATE(NOW())) AND (q.date_review <= DATE(NOW()) + INTERVAL 90 DAY))";
				}	
			} 

			if(isset($_REQUEST["br__keyword"]) && $_REQUEST["br__keyword"] <> "") 
			{
				$stat_query = " AND (q.id = '".self::$database->real_escape_string($_REQUEST["br__keyword"])."' OR 
				l.first_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%' OR 
				l.last_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%' OR 
				l.company LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%')";				
			}

			#########################
			##### delete alert ######
			if($_REQUEST["alert_status"] == "true") 
			{
				if(isset($_REQUEST["qstatus"])) 
				{
					if($_REQUEST["qstatus"] == "quotes-expired")
					{
						$delete_alert_status_set = "alert_status=0";
						$stat_query_ = " AND status='ISSUED' AND expiry_date < '".$now."'";	
						$res = self::$database->query("UPDATE quote_details SET ".$delete_alert_status_set." WHERE customer_id='".$_SESSION["br__customer_id"]."'".$stat_query_);
					}
					elseif($_REQUEST["qstatus"] == "quotes-expiring-today")
					{
						$delete_alert_status_set = "alert_status=0";
						$stat_query_ = " AND status='ISSUED' AND expiry_date = '".$now."'";
						$res = self::$database->query("UPDATE quote_details SET ".$delete_alert_status_set." WHERE customer_id='".$_SESSION["br__customer_id"]."'".$stat_query_);
					}	
					elseif($_REQUEST["qstatus"] == "quotes-review")
					{
						$stat_query = " AND q.status='ACCEPTED' AND ((q.date_review >= DATE(NOW())) AND (q.date_review <= DATE(NOW()) + INTERVAL 90 DAY))";
						if($_REQUEST["qstatus_set"] == "ALL")
						{
							$delete_alert_status_set = "alert_status=1, date_review = DATE(NOW()) + INTERVAL 365 DAY";
							$res = self::$database->query("UPDATE quote_details SET ".$delete_alert_status_set." WHERE customer_id='".$_SESSION["br__customer_id"]."'".$stat_query_);
						}
						elseif($_REQUEST["qstatus_set"] == "S")
						{
							$delete_alert_status_set = "alert_status=1, date_review = DATE(NOW()) + INTERVAL 365 DAY";
							$res = self::$database->query("UPDATE quote_details SET ".$delete_alert_status_set." WHERE customer_id='".$_SESSION["br__customer_id"]."' AND id='".$_REQUEST['qstatus_set_id']."'");
						}
						else
						{
							$delete_alert_status_set = "alert_status=0";
							$res = self::$database->query("UPDATE quote_details SET ".$delete_alert_status_set." WHERE customer_id='".$_SESSION["br__customer_id"]."'".$stat_query_);
						}	
					}	
					header("location: ?page=br__quote_page&action=report&qstatus=quotes-review");
				} 				
			}
			##### delete alert ######
			#########################

			if(isset($_REQUEST["cid"])) $cid = $_REQUEST["cid"];
			else $cid = $_SESSION["br__customer_id"];

			$search_query = "";
			$search_query_max = "";

			//START: assigning variables
			$maxp = 30 ;
			$max = $_REQUEST["max"];
			$p = $_REQUEST["p"]; if(!isset($p)) $p = 1 ;
			$set = ($p-1)*$maxp ;
			//ENDED: assigning variables

			if($max == "")
			{
				$res_max = self::$database->query("SELECT l.first_name, l.last_name, l.company, q.id, q.lead_id, q.description_of_work, q.service_fee, q.other_fee, q.date, q.public_code, q.type, q.expiry_date, q.date_updated, q.status, q.discount_type, q.discount_value, q.alert_status, q.date_review FROM quote_details q, lead_details l WHERE l.id=q.lead_id AND q.customer_id='".$cid."'".$stat_query);
				$max = $res_max->num_rows;
			}

			$res = self::$database->query("SELECT l.first_name, l.last_name, l.company, q.id, q.lead_id, q.description_of_work, q.service_fee, q.other_fee, q.date, q.public_code, q.type, q.expiry_date, q.date_updated, q.status, q.discount_type, q.discount_value, q.alert_status, q.date_review, q.group_id FROM quote_details q, lead_details l WHERE l.id=q.lead_id AND q.customer_id='".$cid."'".$stat_query." LIMIT $set, $maxp");

			//START: get link page
			$return_data["MAX"] = $max;
			$p2 = $p * $maxp ;
			if ($p == 1) $p1 = 1 ; 
			else $p1 = $p2 - $maxp + 1 ;
			if ($p2 > $max) $p2 = $max ;
			if ($p > 1) $return_data["PREVIOUS"] = '?page=br__quote_page&action=report&max='.$max.'&p='.($p-1).'&status='.$_REQUEST["status"];
			if ($p2 != $max) 
			{ 
				if (round($max / $maxp) > $p-0.5) $return_data["NEXT"] = '?page=br__quote_page&action=report&max='.$max.'&p='.($p + 1).'&status='.$_REQUEST["status"];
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
					$rdata[$i]['company'] = $r->company;
					$rdata[$i]['name'] = $r->first_name." ".$r->last_name;
					$rdata[$i]['lead_id'] = $r->lead_id;
					$rdata[$i]['description_of_work'] = $r->description_of_work;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['status'] = $r->status;
					$rdata[$i]['service_fee'] = $r->service_fee;
					$rdata[$i]['other_fee'] = $r->other_fee;
					$rdata[$i]['discount_type'] = $r->discount_type;
					$rdata[$i]['discount_value'] = $r->discount_value;
					$rdata[$i]['link'] = '?page=br__quote_page&action=info&id='.$r->id.'&c='.$r->public_code;
					$rdata[$i]['date'] = date("d/m/y", strtotime($r->date));
					$rdata[$i]['expiry_date'] = date("d/m/y", strtotime($r->expiry_date));
					$rdata[$i]['date_updated'] = date("d/m/y", strtotime($r->date_updated));
					$rdata[$i]['question_content'] = "ff";
					$rdata[$i]['event_date_time'] = "sss";
					$res11 = self::$database->query("SELECT question_content, event_date_time FROM group_category WHERE id='".$r->group_id."' LIMIT 1");
					if($res11->num_rows > 0)
					{
						while ($r11 = $res11->fetch_object())
						{
							$rdata[$i]['question_content'] = $r11->question_content; 
							$t = strtotime($r11->event_date_time);
							$rdata[$i]['event_date_time'] = date('d/m/y h:i A',$t);
						}
					}	

					###############################################################
					##################### expired alert ###########################
			        $now = date('Y-m-d');
			        $datetime1 = $r->expiry_date;
			        $datetime1 = date("Y-m-d", strtotime($datetime1));

			        if($datetime1 < $now && $rdata[$i]['status'] == 'ISSUED') 
			        {
			        	$rdata[$i]['alert_warning'] = ' class="table-danger"'; 
			        }
			        elseif($datetime1 == $now && $rdata[$i]['status'] == 'ISSUED') 
			        {
			        	$rdata[$i]['alert_warning'] = ' class="table-warning"'; 
			        }
			        elseif($date_90ahead >= $now && $rdata[$i]['status'] == 'ACCEPTED')
			        {
			        	$rdata[$i]['alert_warning'] = ' class="table-info"'; 
			        }
			        else $rdata[$i]['alert_warning'] = ' class="table-light"'; 				        


		            if($r->alert_status)
		            {
			            if($datetime1 == $now)
			            {
							$expiring_today_counter++;
							$rdata[0]['alert_status_expiring_today'] = '
				            <div class="alert alert-warning" role="alert">
				              <div class="toast-header">
				                <strong class="me-auto">You have <span class="badge bg-danger">'.$expiring_today_counter.'</span> Expiring Quote(s) today&nbsp;&nbsp;
				                <a href="?page=br__quote_page&action=report&qstatus=quotes-expiring-today" target="_blank">View</a></strong>
				                <small><!--'.date("l jS F Y", strtotime($r->expiry_date)).'--></small>
				                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close" onClick="javascript: window.location=\'?page=br__quote_page&action=report&alert_status=true&qstatus=quotes-expiring-today\'; "></button>
				              </div>
				            </div>';
				        }

			            if($datetime1 < $now && $rdata[$i]['status'] == 'ISSUED')
			            {
			            	$expired_counter++;
							$rdata[0]['alert_status_expired'] = '
				            <div class="alert alert-danger" role="alert">
				              <div class="toast-header">
				                <strong class="me-auto">You have new <span class="badge bg-danger">'.$expired_counter.'</span> expired quote(s)&nbsp;&nbsp;
				                <a href="?page=br__quote_page&action=report&qstatus=quotes-expired" target="_blank">View</a></strong>
				                <small><!--'.date("l jS F Y", strtotime($r->expiry_date)).'--></small>
				                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close" onClick="javascript: window.location=\'?page=br__quote_page&action=report&alert_status=true&qstatus=quotes-expired\'; "></button>
				              </div>
				            </div>';		            
				        }

				        $date_90ahead0 = date('Y-m-d', strtotime($r->date_review));	
				        $date_90ahead2 = date('Y-m-d', strtotime($now. ' + 90 days'));

			            if(($date_90ahead0 >= $now && $date_90ahead0 <= $date_90ahead2) && $rdata[$i]['status'] == 'ACCEPTED')
			            {
			            	$review_counter++;
							$rdata[0]['alert_status_review'] = '
				            <div class="alert alert-info" role="alert">
				              <div class="toast-header">
				                <strong class="me-auto">You have <span class="badge bg-danger">'.$review_counter.'</span> quote(s) for review &nbsp;&nbsp;
				                <a href="?page=br__quote_page&alert_status=true&action=report&qstatus=quotes-review&qstatus_set=ALL" target="_self">Set all as reviewed</a></strong>
				                <small><!--'.date("l jS F Y", strtotime($r->expiry_date)).'--></small>
				                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close" onClick="javascript: window.location=\'?page=br__quote_page&action=report&alert_status=true&qstatus=quotes-review\'; "></button>
				              </div>
				            </div>';		            
				        }
				    }
					##################### expired alert ###########################				    
					###############################################################




					switch($r->status)
					{
						case "ACCEPTED":
							$rdata[$i]['status_type'] = 'table-success';
							break;
						case "REJECTED":
							$rdata[$i]['status_type'] = 'table-danger';
							break;	
						default:	
							$rdata[$i]['status_type'] = 'table-secondary';
							break;	
					}
					
					$q = self::$database->query("SELECT id FROM quote_questionnaire WHERE quote_id='".$r->id."' LIMIT 1");
					$q_ = $q->fetch_object();
					$rdata[$i]['questionnaire'] = $q->num_rows;
					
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
		
		
		static public function br__get_quote_activity()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$template = 'quote.show.activity';

			$res = self::$database->query("SELECT * FROM quote_activity WHERE quote_id='".self::$database->real_escape_string($_GET["quote_id"])."' ORDER BY date ASC");
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$q = self::$database->query("SELECT first_name, last_name FROM customer_details WHERE id='".$r->customer_id."' LIMIT 1");
					$q_ = $q->fetch_object();
					$rdata[$i]['customer_name'] = $q_->first_name." ".$q_->last_name;
					$rdata[$i]['date'] = date("j F Y g:i A", strtotime($r->date));
					$rdata[$i]['notes'] = $r->notes; 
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
		
		static public function br__quote_update_discount_price()
		{
			$return_data = array();
			$return_data["redirect"] = '';

			if($_REQUEST["br__discount_type"])
			{
				if($_REQUEST["br__discount_type"] == "FIXED")
				{
					$set__ = "discount_type='".self::$database->real_escape_string($_REQUEST["br__discount_type"])."', discount_value='".self::$database->real_escape_string($_REQUEST["br__discount_value_fixed"])."'";
				}
				if($_REQUEST["br__discount_type"] == "PERCENTAGE")
				{
					$set__ = "discount_type='".self::$database->real_escape_string($_REQUEST["br__discount_type"])."', discount_value='".self::$database->real_escape_string($_REQUEST["br__discount_value_percentage"])."'";
				}
				
				$set_ = self::$database->query("UPDATE ".self::$prefix."quote_details SET ".$set__." WHERE id='".self::$database->real_escape_string($_REQUEST["quote_id"])."'");
				if($set_)
				{
					$return_data["result"] = true; 
					$return_data["msg"] = 'You changes has been successfully saved!'; 
					self::$database->query("INSERT INTO ".self::$prefix."quote_activity SET customer_id = '".$_SESSION["br__customer_id"]."', quote_id='".self::$database->real_escape_string($_REQUEST["quote_id"])."', notes='Quote discount changed.'");
				}
				else
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Error saving your changes!'; 
				}
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Please select price change type!'; 				
			}
			
			return $return_data;
		}		
		
		
		
		static public function br__get_quote_add_comments()
		{
			$return_data = array();
			$return_data["redirect"] = '';

			if($_REQUEST["br__add_comment"])
			{
				$set_ = self::$database->query("INSERT INTO ".self::$prefix."quote_comments SET quote_id='".self::$database->real_escape_string($_REQUEST["quote_id"])."', notes='".self::$database->real_escape_string($_REQUEST["br__add_comment"])."', customer_id='".$_SESSION["br__customer_id"]."'");
				if($set_)
				{
					$return_data["result"] = true; 
					$return_data["msg"] = 'Comment has been successfully saved!'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_REQUEST["quote_id"], 'QUOTE', 'Added a new comment on quote #'.$_REQUEST["quote_id"]);
						############### save logs ###############
						#########################################					
				}
				else
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Error saving your comment!'; 
				}
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Please enter your comment!'; 				
			}
			
			return $return_data;
		}		
		
		static public function br__get_quote_comments()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$template = 'quote.show.comments';

			$res = self::$database->query("SELECT * FROM quote_comments WHERE quote_id='".self::$database->real_escape_string($_GET["quote_id"])."' ORDER BY date ASC");
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$q = self::$database->query("SELECT first_name, last_name FROM customer_details WHERE id='".$r->customer_id."' LIMIT 1");
					$q_ = $q->fetch_object();
					$rdata[$i]['customer_name'] = $q_->first_name." ".$q_->last_name;
					$rdata[$i]['date'] = '<span class="badge bg-secondary">'.date("d/m/y", strtotime($r->date)).'</span>';
					$rdata[$i]['notes'] = $r->notes;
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
