<?php
	class br__lead
	{
		static protected $prefix = '';
		static protected $database = '';
		static protected $url;
		static protected $path; 
		static protected $tplPath;
		static protected $validTemplates = array( 'lead', 'lead.delete', 'lead.update', 'lead.view','lead.task','lead.task.edit','lead.task.show.comments' );
		static protected $defaultTemplate = 'lead';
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
		


		static public function br__mass_email_get_details()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			if(isset($_REQUEST["cid"])) $cid = $_REQUEST["cid"];
			else $cid = $_SESSION["br__customer_id"];
			
			$search_query = "";
			$search_query_max = "";

			if(isset($_REQUEST["mass_email_status_setting_save"]) && $_REQUEST["mass_email_status_setting_save"] <> "")
			{
				$settings = "OFF";
				if($_REQUEST["mass_email_status_setting"] == 1)
				{
					$settings = "ON";	
				}
				self::$database->query("UPDATE users_details SET 
					mass_email='".$settings."',
					mass_email_template_id='".self::$database->real_escape_string($_REQUEST["mass_email_template_id"])."',
					mass_email_to='".self::$database->real_escape_string($_REQUEST["mass_email_to"])."',
					mass_email_cc='".self::$database->real_escape_string($_REQUEST["mass_email_cc"])."',
					mass_email_subject='".self::$database->real_escape_string($_REQUEST["mass_email_subject"])."',
					mass_email_content='".self::$database->real_escape_string($_REQUEST["mass_email_content"])."'
					WHERE id='".$cid."'");
			}

			if(isset($_REQUEST["gid"]))
			{
				$search_query = "group_id = '".self::$database->real_escape_string($_REQUEST["gid"])."' AND";
			}
			if(isset($_REQUEST["br__keyword"]) && $_REQUEST["br__keyword"] <> "")
			{
				$search_query .= "
				(email = '".self::$database->real_escape_string($_REQUEST["br__keyword"])."' OR 
				first_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%' OR 
				last_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%' OR 
				company LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%') AND";
			}

			if($_REQUEST["search_date1"] <> "" && $_REQUEST["search_date2"] <> "")
			{
				$search_query .= "
				date >= '".self::$database->real_escape_string($_REQUEST["search_date1"])."' AND date <= '".self::$database->real_escape_string($_REQUEST["search_date2"])."' AND";
			}			

			if(isset($_REQUEST["search_status"]) && $_REQUEST["search_status"] <> "")
			{
				$search_query .= "
				mass_email = '".self::$database->real_escape_string($_REQUEST["search_status"])."' AND";
			}
			else
			{
				$search_query .= "
				(mass_email = 'PENDING' OR mass_email = 'SENT') AND";
			}

			//START: assigning variables
			$maxp = 30 ;
			$max = $_REQUEST["max"];
			$p = $_REQUEST["p"]; if(!isset($p)) $p = 1 ;
			$set = ($p-1)*$maxp ;
			//ENDED: assigning variables

			if($max == "")
			{
				$res_max = self::$database->query("SELECT id FROM lead_details WHERE ".$search_query." customer_id='".$cid."'");
				$max = $res_max->num_rows;
			}

			$res = self::$database->query("SELECT id, customer_id, first_name, last_name, address, city, state, phone, email, company, postcode, notes, code,mass_email, mass_email_response FROM lead_details WHERE ".$search_query." customer_id='".$cid."' LIMIT $set, $maxp");


			//START: get link page
			$return_data["MAX"] = $max;
			$p2 = $p * $maxp ;
			if ($p == 1) $p1 = 1 ; 
			else $p1 = $p2 - $maxp + 1 ;
			if ($p2 > $max) $p2 = $max ;
			if ($p > 1) $return_data["PREVIOUS"] = '?page=br__lead_page&action=report-mass-email&max='.$max.'&p='.($p-1).'&br__keyword='.$_REQUEST["br__keyword"];
			if ($p2 != $max) 
			{ 
				if (round($max / $maxp) > $p-0.5) $return_data["NEXT"] = '?page=br__lead_page&action=report-mass-email&max='.$max.'&p='.($p + 1).'&br__keyword='.$_REQUEST["br__keyword"];
			}
			$return_data["NAVPAGE"] = '<div class="font-weight-bold small">Showing <b>'.$p1.'</b> to <b>'.$p2.'</b> of <b>'.$max.'</b> entries</div>';
			//ENDED: get link page

			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['customer_id'] = $r->customer_id;
					$rdata[$i]['first_name'] = $r->first_name;
					$rdata[$i]['last_name'] = $r->last_name;
					$rdata[$i]['address'] = $r->address;
					$rdata[$i]['city'] = $r->city;
					$rdata[$i]['state'] = $r->state;
					$rdata[$i]['phone'] = $r->phone;
					$rdata[$i]['email'] = $r->email;
					$rdata[$i]['company'] = $r->company;
					$rdata[$i]['postcode'] = $r->postcode;
					$rdata[$i]['group_id'] = $r->group_id;
					$rdata[$i]['notes'] = $r->notes;
					$rdata[$i]['code'] = $r->code;
					$rdata[$i]['mass_email'] = $r->mass_email;
					$rdata[$i]['mass_email_response	'] = $r->mass_email_response;
					$i++;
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

				$res6 = self::$database->query("SELECT mass_email, mass_email_template_id, mass_email_to, mass_email_cc, mass_email_subject, mass_email_content FROM users_details WHERE id='".$_SESSION["br__customer_id"]."' LIMIT 1");
				if($res6->num_rows > 0)
				{
					while ($r6 = $res6->fetch_object())
					{
						$mass_email = $r6->mass_email;
						$mass_email_template_id = $r6->mass_email_template_id;
						$mass_email_to = $r6->mass_email_to;
						$mass_email_cc = $r6->mass_email_cc;
						$mass_email_subject = $r6->mass_email_subject;
						$mass_email_content = $r6->mass_email_content;
					}
				}
				$return_data["mass_email"] = $mass_email;
				$return_data["mass_email_template_id"] = $mass_email_template_id;
				$return_data["mass_email_to"] = $mass_email_to;
				$return_data["mass_email_cc"] = $mass_email_cc;
				$return_data["mass_email_subject"] = $mass_email_subject;
				$return_data["mass_email_content"] = $mass_email_content;

				$return_data["email_template_subject_options_list"] = $email_template_subject_options_list;
				$return_data["email_template_subject"] = $email_template_subject_options;
				$return_data["email_template_content"] = $email_template_contnt_options;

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

		static public function br__lead_page_add_new()
		{
			$is_quote_updated = 0;
			$return_data = array();
			$return_data["redirect"] = '';

			$res = self::$database->query("SELECT * FROM group_category");
			
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				$options = "";
				while ($r = $res->fetch_object())
				{
					$options .= "<option value='".$r->id."'>".$r->question_content."</option>";
				}
				$return_data['group_options'] = $options;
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

		static public function br__get_task_comments()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$template = 'lead.task.show.comments';

			$res = self::$database->query("SELECT * FROM lead_task_comments WHERE task_id='".self::$database->real_escape_string($_GET["task_id"])."' ORDER BY date ASC");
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

		static public function br__get_task_add_comments()
		{
			$return_data = array();
			$return_data["redirect"] = '';

			if($_REQUEST["br__add_comment"])
			{
				$set_ = self::$database->query("INSERT INTO ".self::$prefix."lead_task_comments SET task_id='".self::$database->real_escape_string($_REQUEST["task_id"])."', notes='".self::$database->real_escape_string($_REQUEST["br__add_comment"])."', customer_id='".$_SESSION["br__customer_id"]."'");
				if($set_)
				{
					$return_data["result"] = true; 
					$return_data["msg"] = 'Comment has been successfully saved!'; 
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

		static public function br__task_get_info()
		{
			$is_quote_updated = 0;
			$return_data = array();
			$return_data["redirect"] = '';

			if($_REQUEST["action"] == "update_status" && $_REQUEST["status"] <> "")
			{
				$is_quote_update = 1;
				if($_REQUEST["status"] == "edit")
				{
					if(isset($_REQUEST["save_task_details"]))
					{
						$res = self::$database->query("UPDATE lead_tasks SET description='".$_REQUEST["description_"]."', remarks='".$_REQUEST["remarks_"]."' WHERE id=".$_REQUEST["id"]." AND public_code='".$_REQUEST["c"]."'");	
					}
				}
				else
				{
					$res = self::$database->query("UPDATE lead_tasks SET status='".$_REQUEST["status"]."', date_review = '".date('Y-m-d')."', alert_status=1, date_updated='".date("Y-m-d H:i:s")."' WHERE id=".$_REQUEST["id"]." AND public_code='".$_REQUEST["c"]."'");
				}	
			}
			
			$res = self::$database->query("SELECT l.first_name, l.last_name, l.company, t.id, t.lead_id, t.description, t.status, t.expiry_date, t.date_completed, t.date_created, t.alert_status, t.remarks FROM lead_tasks t, lead_details l WHERE l.id=t.lead_id AND t.id=".$_REQUEST["id"]." AND t.public_code='".$_REQUEST["c"]."' LIMIT 1");
			
			if($res->num_rows > 0)
			{
				$rdata = array();
				$rdata_pdf = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					if($quote_accepted <> "" && $is_quote_updated) echo "<img src='".$quote_accepted."' width=1>";
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['first_name'] = $r->first_name;
					$rdata[$i]['last_name'] = $r->last_name;
					$rdata[$i]['company'] = $r->company;
					$rdata[$i]['lead_id'] = $r->lead_id;
					$rdata[$i]['email'] = $r->email;
					$rdata[$i]['company'] = $r->company;
					$rdata[$i]['description'] = $r->description;
					$rdata[$i]['status'] = $r->status;
					$rdata[$i]['name'] = $r->first_name." ".$r->last_name;
					$rdata[$i]['expiry_date'] = $r->expiry_date;
					$rdata[$i]['date_completed'] = $r->date_completed;
					$rdata[$i]['date_created'] = $r->date_created;
					$rdata[$i]['alert_status'] = $r->alert_status;
					$rdata[$i]['remarks'] = $r->remarks;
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

		static public function br__lead_tasks_list()
		{
		    $now = date('Y-m-d');
			$return_data = array();
			$return_data["redirect"] = '';
			if($_REQUEST["status"] <> "") 
			{
				$stat_query = " AND t.status='".self::$database->real_escape_string($_GET["status"])."'";	
			}
			else
			{
				$stat_query = " AND t.status <> 'DELETED'";	
			}
			if(isset($_REQUEST["qstatus"]) && $_REQUEST["qstatus"] <> "") 
			{
				if($_REQUEST["qstatus"] == "quotes-expired")
				{
					$stat_query = " AND t.status='ISSUED' AND t.expiry_date < '".$now."'";	
				}
				elseif($_REQUEST["qstatus"] == "quotes-expiring-today")
				{
					$stat_query = " AND t.status='ISSUED' AND t.expiry_date = '".$now."'";
				}
				elseif($_REQUEST["qstatus"] == "quotes-review")
				{
					$stat_query = " AND t.status='ACCEPTED' AND ((t.date_review >= DATE(NOW())) AND (t.date_review <= DATE(NOW()) + INTERVAL 90 DAY))";
				}	
			} 

			if(isset($_REQUEST["br__keyword"]) && $_REQUEST["br__keyword"] <> "") 
			{
				$stat_query = " AND (q.id = '".self::$database->real_escape_string($_REQUEST["br__keyword"])."' OR 
				l.first_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%' OR 
				l.last_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%' OR 
				t.description LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%')";				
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
						$res = self::$database->query("UPDATE lead_tasks SET ".$delete_alert_status_set." WHERE customer_id='".$_SESSION["br__customer_id"]."'".$stat_query_);
					}
					elseif($_REQUEST["qstatus"] == "quotes-expiring-today")
					{
						$delete_alert_status_set = "alert_status=0";
						$stat_query_ = " AND status='ISSUED' AND expiry_date = '".$now."'";
						$res = self::$database->query("UPDATE lead_tasks SET ".$delete_alert_status_set." WHERE customer_id='".$_SESSION["br__customer_id"]."'".$stat_query_);
					}	
					elseif($_REQUEST["qstatus"] == "quotes-review")
					{
						$stat_query = " AND q.status='ACCEPTED' AND ((q.date_review >= DATE(NOW())) AND (q.date_review <= DATE(NOW()) + INTERVAL 90 DAY))";
						if($_REQUEST["qstatus_set"] == "ALL")
						{
							$delete_alert_status_set = "alert_status=1, date_review = DATE(NOW()) + INTERVAL 365 DAY";
							$res = self::$database->query("UPDATE lead_tasks SET ".$delete_alert_status_set." WHERE customer_id='".$_SESSION["br__customer_id"]."'".$stat_query_);
						}
						elseif($_REQUEST["qstatus_set"] == "S")
						{
							$delete_alert_status_set = "alert_status=1, date_review = DATE(NOW()) + INTERVAL 365 DAY";
							$res = self::$database->query("UPDATE lead_tasks SET ".$delete_alert_status_set." WHERE customer_id='".$_SESSION["br__customer_id"]."' AND id='".$_REQUEST['qstatus_set_id']."'");
						}
						else
						{
							$delete_alert_status_set = "alert_status=0";
							$res = self::$database->query("UPDATE lead_tasks SET ".$delete_alert_status_set." WHERE customer_id='".$_SESSION["br__customer_id"]."'".$stat_query_);
						}	
					}	
					header("location: ?page=br__lead_page&action=br__lead_tasks_list&qstatus=quotes-review");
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
				$res_max = self::$database->query("SELECT t.id FROM lead_tasks t, lead_details l WHERE l.id=t.lead_id AND t.lead_id='".$cid."'".$stat_query);
				$max = $res_max->num_rows;
			}

			$res = self::$database->query("SELECT l.first_name, l.last_name, l.company, t.id, t.lead_id, t.description, t.status, t.expiry_date, t.date_completed, t.date_created, t.alert_status, t.remarks, t.public_code FROM lead_tasks t, lead_details l WHERE l.id=t.lead_id AND t.customer_id='".$cid."'".$stat_query." LIMIT $set, $maxp");

			//START: get link page
			$return_data["MAX"] = $max;
			$p2 = $p * $maxp ;
			if ($p == 1) $p1 = 1 ; 
			else $p1 = $p2 - $maxp + 1 ;
			if ($p2 > $max) $p2 = $max ;
			if ($p > 1) $return_data["PREVIOUS"] = '?page=br__lead_page&action=br__lead_tasks_list&max='.$max.'&p='.($p-1).'&status='.$_REQUEST["status"];
			if ($p2 != $max) 
			{ 
				if (round($max / $maxp) > $p-0.5) $return_data["NEXT"] = '?page=br__lead_page&action=br__lead_tasks_list&max='.$max.'&p='.($p + 1).'&status='.$_REQUEST["status"];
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
					$rdata[$i]['description'] = $r->description;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['status'] = $r->status;
					$rdata[$i]['date_completed'] = $r->date_completed;
					$rdata[$i]['alert_status'] = $r->alert_status;
					$rdata[$i]['remarks'] = $r->remarks;
					$rdata[$i]['link'] = '?page=br__lead_page&action=update_status&id='.$r->id.'&c='.$r->public_code;
					$rdata[$i]['date_created'] = date("d/m/y", strtotime($r->date_created));
					$rdata[$i]['expiry_date'] = date("d/m/y", strtotime($r->expiry_date));
					$rdata[$i]['date_updated'] = date("d/m/y", strtotime($r->date_updated));
					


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
				                <strong class="me-auto">You have <span class="badge bg-danger">'.$expiring_today_counter.'</span> Expiring task(s) today&nbsp;&nbsp;
				                <a href="?page=br__lead_page&action=br__lead_tasks_list&qstatus=quotes-expiring-today" target="_blank">View</a></strong>
				                <small><!--'.date("l jS F Y", strtotime($r->expiry_date)).'--></small>
				                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close" onClick="javascript: window.location=\'?page=br__lead_page&action=br__lead_tasks_list&alert_status=true&qstatus=quotes-expiring-today\'; "></button>
				              </div>
				            </div>';
				        }

			            if($datetime1 < $now && $rdata[$i]['status'] == 'ISSUED')
			            {
			            	$expired_counter++;
							$rdata[0]['alert_status_expired'] = '
				            <div class="alert alert-danger" role="alert">
				              <div class="toast-header">
				                <strong class="me-auto">You have new <span class="badge bg-danger">'.$expired_counter.'</span> expired task(s)&nbsp;&nbsp;
				                <a href="?page=br__lead_page&action=br__lead_tasks_list&qstatus=quotes-expired" target="_blank">View</a></strong>
				                <small><!--'.date("l jS F Y", strtotime($r->expiry_date)).'--></small>
				                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close" onClick="javascript: window.location=\'?page=br__lead_page&action=br__lead_tasks_list&alert_status=true&qstatus=quotes-expired\'; "></button>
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
				                <strong class="me-auto">You have <span class="badge bg-danger">'.$review_counter.'</span> task(s) for review &nbsp;&nbsp;
				                <a href="?page=br__lead_page&alert_status=true&action=br__lead_tasks_list&qstatus=quotes-review&qstatus_set=ALL" target="_self">Set all as reviewed</a></strong>
				                <small><!--'.date("l jS F Y", strtotime($r->expiry_date)).'--></small>
				                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close" onClick="javascript: window.location=\'?page=br__lead_page&action=br__lead_tasks_list&alert_status=true&qstatus=quotes-review\'; "></button>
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

		static public function br__lead_sent_emails()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			if(isset($_REQUEST["cid"])) $cid = $_REQUEST["cid"];
			else $cid = $_SESSION["br__customer_id"];
			
			$search_query = "";
			$search_query_max = "";

			if(isset($_REQUEST["stat"]) || $_REQUEST["stat"] <> "")
			{
				$search_query = "
				e.status = '".self::$database->real_escape_string($_REQUEST["stat"])."' AND ";
			}

			//START: assigning variables
			$maxp = 30 ;
			$max = $_REQUEST["max"];
			$p = $_REQUEST["p"]; if(!isset($p)) $p = 1 ;
			$set = ($p-1)*$maxp ;
			//ENDED: assigning variables

			if($max == "")
			{
				$res_max = self::$database->query("SELECT e.id FROM email_sent_status e, lead_details l WHERE ".$search_query." e.lead_id=l.id AND l.customer_id='".$cid."'");
				$max = $res_max->num_rows;
			}

			if(isset($_REQUEST["sort"]) || $_REQUEST["sort"] <> "")
			{
				$search_query_order_by = "ORDER BY e.date ".$_REQUEST["sort"];
			}
			$res = self::$database->query("SELECT e.id, e.email, e.subject, e.status, e.rancode, e.date, l.first_name, l.last_name FROM email_sent_status e, lead_details l WHERE ".$search_query." e.lead_id=l.id AND l.customer_id='".$cid."' ".$search_query_order_by." LIMIT $set, $maxp");
			
			//START: get link page
			$return_data["MAX"] = $max;
			$p2 = $p * $maxp ;
			if ($p == 1) $p1 = 1 ; 
			else $p1 = $p2 - $maxp + 1 ;
			if ($p2 > $max) $p2 = $max ;
			if ($p > 1) $return_data["PREVIOUS"] = '?sort='.$_REQUEST["sort"].'&stat='.$_REQUEST["stat"].'&page=br__lead_page&action=sent-emails&max='.$max.'&p='.($p-1).'&br__keyword='.$_REQUEST["br__keyword"];
			if ($p2 != $max) 
			{ 
				if (round($max / $maxp) > $p-0.5) $return_data["NEXT"] = '?sort='.$_REQUEST["sort"].'&stat='.$_REQUEST["stat"].'&page=br__lead_page&action=sent-emails&max='.$max.'&p='.($p + 1).'&br__keyword='.$_REQUEST["br__keyword"];
			}
			$return_data["NAVPAGE"] = '<div class="font-weight-bold small">Showing <b>'.$p1.'</b> to <b>'.$p2.'</b> of <b>'.$max.'</b> entries</div>';
			//ENDED: get link page

			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['email'] = $r->email;
					$rdata[$i]['subject'] = $r->subject;
					$rdata[$i]['status'] = $r->status;
					$rdata[$i]['rancode'] = $r->rancode;
					$rdata[$i]['date'] = $r->date;
					$rdata[$i]['first_name'] = $r->first_name;
					$rdata[$i]['last_name'] = $r->last_name;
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
				
		static public function export_to_csv()
		{
			$res = self::$database->query("SELECT * FROM lead_details WHERE customer_id='".$_SESSION["br__customer_id"]."'");
			if($res->num_rows > 0)
			{
			    $delimiter = ","; 
			    $filename = "leads-data_" . date('Y-m-d') . ".csv"; 
			     
			    // Create a file pointer 
			    $f = fopen('php://memory', 'w'); 

			    // Set column headers 

			    $fields = array('id', 'customer_id', 'first_name', 'last_name', 'address', 'city', 'state', 'phone', 'email', 'company', 'postcode', 'date'); 
			    fputcsv($f, $fields, $delimiter); 

				while ($r = $res->fetch_object())
				{
			        $lineData = array($r->id, $r->customer_id, $r->first_name, $r->last_name, $r->address, $r->city, $r->state, $r->phone, $r->email, $r->company, $r->postcode, $r->date); 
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

		static public function br__update_sent_email_status()
		{
			if(isset($_REQUEST["rancode"]))
			{
				self::$database->query("UPDATE email_sent_status SET status = 'OPENED' WHERE rancode= '".self::$database->real_escape_string($_REQUEST["rancode"])."'");
			}
		}

		static public function br__update_confirmed_selected_account()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$lid = $_REQUEST["lid"];
			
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
				group_id = '".self::$database->real_escape_string($_REQUEST["br__group"])."'";
				
			$res = self::$database->query("UPDATE lead_details ".$set_." WHERE id='".$lid."'");
			
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($lid, 'LEAD', 'Lead ID#'.$lid.' updated.');
						############### save logs ###############
						#########################################

			$return_data["result_data"] = $rdata;
			$return_data["result"] = true; 
			$return_data["msg"] = 'Successfully Saved!'; 
			
			return $return_data;
		}
		
		static public function br__delete_confirmed_selected_account()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$lid = $_REQUEST["lid"];
			$res = self::$database->query("DELETE FROM lead_details WHERE id='".$lid."'");
			
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($lid, 'LEAD', 'Lead ID#'.$lid.' deleted.');
						############### save logs ###############
						#########################################

			$return_data["result_data"] = $rdata;
			$return_data["result"] = true; 
			$return_data["msg"] = 'Successfully deleted!'; 
			
			return $return_data;
		}
		
		static public function br__get_task($t)
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$search_query = "";
			$search_query_max = "";

			//START: save
			if(isset($_REQUEST["add_new_task"]))
			{
				self::$database->query("INSERT INTO lead_tasks SET 
					lead_id = '".self::$database->real_escape_string($_REQUEST["id"])."',
					customer_id = '".$_SESSION["br__customer_id"]."',
					description = '".self::$database->real_escape_string($_REQUEST["description"])."',
					expiry_date = '".self::$database->real_escape_string($_REQUEST["due_date"])."'");
			}
			//END: save

			//START: save
			if(isset($_REQUEST["edit_save_task"]))
			{
				self::$database->query("UPDATE lead_tasks SET 
					description = '".self::$database->real_escape_string($_REQUEST["task__description"])."',
					status = '".self::$database->real_escape_string($_REQUEST["task__status"])."',
					expiry_date = '".self::$database->real_escape_string($_REQUEST["task__due_date"])."',
					date_completed = '".self::$database->real_escape_string($_REQUEST["task__date_completed"])."',
					remarks = '".self::$database->real_escape_string($_REQUEST["task__remarks"])."' 
					WHERE id='".self::$database->real_escape_string($_REQUEST["task_id"])."'");
			}
			//END: save			

			//START: delete
			if(isset($_REQUEST["delete_task"]))
			{
				self::$database->query("DELETE FROM lead_tasks WHERE id='".self::$database->real_escape_string($_REQUEST["task_id"])."'");
			}
			//END: delete			

			//START: edit form
			if(isset($_REQUEST["edit_task"]))
			{
				$t = 'lead.task.edit';
				$res = self::$database->query("SELECT * FROM lead_tasks WHERE id='".self::$database->real_escape_string($_REQUEST["task_id"])."'");
			}
			else
			{
				$res = self::$database->query("SELECT * FROM lead_tasks WHERE lead_id='".self::$database->real_escape_string($_REQUEST["id"])."'");	
			}
			//END: edit form

			
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['lead_id'] = $r->lead_id;
					$rdata[$i]['description'] = $r->description;
					$rdata[$i]['due_date'] = str_replace("0000-00-00","",$r->expiry_date);
					$rdata[$i]['date_completed'] = str_replace("0000-00-00","",$r->date_completed);
					$rdata[$i]['date_created'] = str_replace("0000-00-00","",$r->date_created);
					$rdata[$i]['status'] = $r->status;
					$rdata[$i]['remarks'] = $r->remarks;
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



			$template = $t;
			$return_data["msg"] = self::renderTpl( $return_data, $template ) ;
			return $return_data;				
		}

		static public function br__get_selected_details($t)
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT * FROM lead_details WHERE id='".self::$database->real_escape_string($_REQUEST["lid"])."' LIMIT 1");
			
			if($res->num_rows > 0) 
			{
				$rdata = array();
				$i = 0;
				$g_id = "";
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['customer_id'] = $r->customer_id;
					$rdata[$i]['first_name'] = $r->first_name;
					$rdata[$i]['last_name'] = $r->last_name;
					$rdata[$i]['address'] = $r->address;
					$rdata[$i]['city'] = $r->city;
					$rdata[$i]['state'] = $r->state;
					$rdata[$i]['phone'] = $r->phone;
					$rdata[$i]['email'] = $r->email;
					$rdata[$i]['company'] = $r->company;
					$rdata[$i]['postcode'] = $r->postcode;
					$rdata[$i]['group_id'] = $r->group_id;
					$g_id = $r->group_id;
					$i++;
				}				

				$res2 = self::$database->query("SELECT * FROM group_category");
				if($res2->num_rows > 0)
				{
					$options = "";
					while ($r2 = $res2->fetch_object())
					{
						if($g_id == $r2->id)
							$options .= "<option value='".$r2->id."' selected>".$r2->question_content."</option>";
						else
							$options .= "<option value='".$r2->id."'>".$r2->question_content."</option>";
					}
				}	
				$return_data['group_options'] = $options;
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			$template = $t;
			$return_data["msg"] = self::renderTpl( $return_data, $template ) ;
			return $return_data;			
		}
		
		static public function br__save()
		{
			$return_data = array();
			$return_data["redirect"] = '';

	        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	        $randstring = '';
	        for ($i = 0; $i < 10; $i++) {
	            $randstring = $characters[rand(0, strlen($characters))];
	        }

			$set_ = "SET 
				customer_id = '".$_SESSION["br__customer_id"]."',
				first_name = '".self::$database->real_escape_string($_REQUEST["br__first_name"])."',
				last_name = '".self::$database->real_escape_string($_REQUEST["br__last_name"])."',
				address = '".self::$database->real_escape_string($_REQUEST["br__address"])."',
				city = '".self::$database->real_escape_string($_REQUEST["br__city"])."',
				state = '".self::$database->real_escape_string($_REQUEST["br__state"])."',
				phone = '".self::$database->real_escape_string($_REQUEST["br__phone"])."',
				email = '".self::$database->real_escape_string($_REQUEST["br__email"])."',
				company = '".self::$database->real_escape_string($_REQUEST["br__company"])."',
				postcode = '".self::$database->real_escape_string($_REQUEST["br__postcode"])."',
				group_id = '".self::$database->real_escape_string($_REQUEST["br__group"])."',
				code = '".$randstring."'";
			
			$res = self::$database->query("SELECT * FROM lead_details WHERE email='".self::$database->real_escape_string($_REQUEST["br__email"])."' LIMIT 1");
			
			if($res->num_rows > 0) 
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Email already exist!'; 
				$res = false;				
			}
			elseif($_REQUEST["br__email"] == "")
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Email is Required!'; 
				$res = false;
			}
			elseif($_REQUEST["br__first_name"] == "")
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'First name is Required!'; 
				$res = false;
			}
			elseif($_REQUEST["br__last_name"] == "")
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Last name is Required!'; 
				$res = false;
			}
			elseif($_REQUEST["br__state"] == "")
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'State is Required!'; 
				$res = false;
			}
			else
			{
				$res = self::$database->query("INSERT INTO ".self::$prefix."lead_details ".$set_);
				if($res)
				{
					$_SESSION["br__lead_id"] = self::$database->insert_id;
					$return_data["result"] = true; 
					$return_data["msg"] = self::$database->insert_id; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save($_SESSION["br__lead_id"], 'LEAD', 'New lead ID#'.$_SESSION["br__lead_id"].' added.');
						############### save logs ###############
						#########################################					
				}
				else
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Error!'; 
				}				
			}
			

			return $return_data;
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
					        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
					        $randstring = '';
					        for ($i = 0; $i < 10; $i++) {
					            $randstring = $characters[rand(0, strlen($characters))];
					        }

				            // Open uploaded CSV file with read-only mode
				            $csvFile = fopen($_FILES['importfile']['tmp_name'], 'r');
				 
				            // Skip the first line
				            fgetcsv($csvFile);
				 
				            // Parse data from CSV file line by line
				             // Parse data from CSV file line by line
				            while (($getData = fgetcsv($csvFile, 10000, ",")) !== FALSE)
				            {
				                // Get row data
								$id = $getData[0]; $customer_id = $getData[1]; $first_name = $getData[2]; $last_name = $getData[3]; $address = $getData[4]; $city = $getData[5]; $state = $getData[6]; $phone = $getData[7]; $email = $getData[8]; $company = $getData[9]; $postcode = $getData[10]; $date = $getData[11]; 
				 
				                // If user already exists in the database with the same email
								$res_max = self::$database->query("SELECT id FROM lead_details WHERE id = '" . $getData[0] . "'");				 
								if($res_max->num_rows > 0) 
								{
				                     self::$database->query("UPDATE lead_details SET id='".self::$database->real_escape_string($id)."', customer_id='".self::$database->real_escape_string($customer_id)."', first_name='".self::$database->real_escape_string($first_name)."', last_name='".self::$database->real_escape_string($last_name)."', address='".self::$database->real_escape_string($address)."', city='".self::$database->real_escape_string($city)."', state='".self::$database->real_escape_string($state)."', phone='".self::$database->real_escape_string($phone)."', email='".self::$database->real_escape_string($email)."', company='".self::$database->real_escape_string($company)."', postcode='".self::$database->real_escape_string($postcode)."', date='".self::$database->real_escape_string($date)."' WHERE id='".$getData[0]."'");
				                }
				                else
				                {

				                     self::$database->query("INSERT INTO lead_details SET id='".self::$database->real_escape_string($id)."', customer_id='".self::$database->real_escape_string($customer_id)."', first_name='".self::$database->real_escape_string($first_name)."', last_name='".self::$database->real_escape_string($last_name)."', address='".self::$database->real_escape_string($address)."', city='".self::$database->real_escape_string($city)."', state='".self::$database->real_escape_string($state)."', phone='".self::$database->real_escape_string($phone)."', email='".self::$database->real_escape_string($email)."', company='".self::$database->real_escape_string($company)."', postcode='".self::$database->real_escape_string($postcode)."', date='".self::$database->real_escape_string($date)."', code='".$randstring."'");
				                }
				            }
				 
				            // Close opened CSV file
				            fclose($csvFile);

							echo '
							<script type="text/javascript">
								alert("Successfully imported!!!!!!!!!!!!!!");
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
			
			if(isset($_REQUEST["cid"])) $cid = $_REQUEST["cid"];
			else $cid = $_SESSION["br__customer_id"];
			
			$search_query = "";
			$search_query_max = "";

			if(isset($_REQUEST["gid"]))
			{
				$search_query = "group_id = '".self::$database->real_escape_string($_REQUEST["gid"])."' AND";
			}
			if(isset($_REQUEST["br__keyword"]) && $_REQUEST["br__keyword"] <> "")
			{
				$search_query .= "
				(email = '".self::$database->real_escape_string($_REQUEST["br__keyword"])."' OR 
				first_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%' OR 
				last_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%' OR 
				company LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%') AND";
			}

			if(isset($_REQUEST["search_date1"]) && isset($_REQUEST["search_date2"]))
			{
				$search_query .= "
				date >= '".self::$database->real_escape_string($_REQUEST["search_date1"])."' AND date <= '".self::$database->real_escape_string($_REQUEST["search_date2"])."' AND";
			}			

			//START: assigning variables
			$maxp = 30 ;
			$max = $_REQUEST["max"];
			$p = $_REQUEST["p"]; if(!isset($p)) $p = 1 ;
			$set = ($p-1)*$maxp ;
			//ENDED: assigning variables

			if($max == "")
			{
				$res_max = self::$database->query("SELECT id FROM lead_details WHERE ".$search_query." customer_id='".$cid."'");
				$max = $res_max->num_rows;
			}

			$res = self::$database->query("SELECT id, customer_id, first_name, last_name, address, city, state, phone, email, company, postcode, notes, code FROM lead_details WHERE ".$search_query." customer_id='".$cid."' LIMIT $set, $maxp");

			if($_POST['search_mass_email_set'] == 1)
			{
				self::$database->query("UPDATE lead_details SET mass_email='NONE' WHERE customer_id='".$cid."'");
				self::$database->query("UPDATE lead_details SET mass_email='PENDING' WHERE ".$search_query." customer_id='".$cid."'");
			}

			//START: get link page
			$return_data["MAX"] = $max;
			$p2 = $p * $maxp ;
			if ($p == 1) $p1 = 1 ; 
			else $p1 = $p2 - $maxp + 1 ;
			if ($p2 > $max) $p2 = $max ;
			if ($p > 1) $return_data["PREVIOUS"] = '?page=br__lead_page&action=report&max='.$max.'&p='.($p-1).'&br__keyword='.$_REQUEST["br__keyword"];
			if ($p2 != $max) 
			{ 
				if (round($max / $maxp) > $p-0.5) $return_data["NEXT"] = '?page=br__lead_page&action=report&max='.$max.'&p='.($p + 1).'&br__keyword='.$_REQUEST["br__keyword"];
			}
			$return_data["NAVPAGE"] = '<div class="font-weight-bold small">Showing <b>'.$p1.'</b> to <b>'.$p2.'</b> of <b>'.$max.'</b> entries</div>';
			//ENDED: get link page

			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['customer_id'] = $r->customer_id;
					$rdata[$i]['first_name'] = $r->first_name;
					$rdata[$i]['last_name'] = $r->last_name;
					$rdata[$i]['address'] = $r->address;
					$rdata[$i]['city'] = $r->city;
					$rdata[$i]['state'] = $r->state;
					$rdata[$i]['phone'] = $r->phone;
					$rdata[$i]['email'] = $r->email;
					$rdata[$i]['company'] = $r->company;
					$rdata[$i]['postcode'] = $r->postcode;
					$rdata[$i]['group_id'] = $r->group_id;
					$rdata[$i]['notes'] = $r->notes;
					$rdata[$i]['code'] = $r->code;
					$i++;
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
				$return_data["email_template_subject_options_list"] = $email_template_subject_options_list;
				$return_data["email_template_subject"] = $email_template_subject_options;
				$return_data["email_template_content"] = $email_template_contnt_options;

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
