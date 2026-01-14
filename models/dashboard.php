<?php 
	class br__dashboard 
	{
		
		static protected $prefix = '';
		static protected $database = '';
		static protected $url;
		static protected $path;
		static protected $tplPath;
		static protected $validTemplates = array( 'dashboard' );
		static protected $defaultTemplate = 'dashboard';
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

		static public function br__set_dashboard_bar($d)
		{
			if($d <= 0) $res = 0;
			elseif($d <= 10) $res = 10;
			elseif($d >= 10 && $d <= 20) $res = 20;
			elseif($d >= 20 && $d <= 30) $res = 30;
			elseif($d >= 30 && $d <= 40) $res = 40;
			elseif($d >= 40 && $d <= 50) $res = 50;
			elseif($d >= 50 && $d <= 60) $res = 60;
			elseif($d >= 60 && $d <= 70) $res = 70;
			elseif($d >= 70 && $d <= 80) $res = 80;
			elseif($d >= 80 && $d <= 90) $res = 90;
			elseif($d >= 90 && $d <= 100) $res = 100;
			else $res = 100;
			return $res;
		}
		
		static public function br__get_details()
		{
			$i = 0;
			$return_data = array();
			$return_data["redirect"] = '';
			
			#########################
			##### delete alert ######
			$now = date('Y-m-d');
			if($_REQUEST["alert_status"] == "true") 
			{
				if(isset($_REQUEST["qstatus"])) 
				{
					if($_REQUEST["qstatus"] == "quotes-expired")
					{
						$stat_query = " AND status='ISSUED' AND expiry_date < '".$now."'";	
					}
					elseif($_REQUEST["qstatus"] == "quotes-expiring-today")
					{
						$stat_query = " AND status='ISSUED' AND expiry_date = '".$now."'";
					}	
					elseif($_REQUEST["qstatus"] == "quotes-review")
					{
						$stat_query = " AND status='ACCEPTED' AND ((date_review >= DATE(NOW())) AND (date_review <= DATE(NOW()) + INTERVAL 90 DAY))";
					}	
				} 				
				$res = self::$database->query("UPDATE quote_details SET alert_status=0 WHERE customer_id='".$_SESSION["br__customer_id"]."'".$stat_query);
			}
			##### delete alert ######
			#########################
			







			#########################
			$stat_query = "(date_created >= DATE(NOW()) - INTERVAL 30 DAY) AND date_created <= DATE(NOW())";
			$res = self::$database->query("SELECT id FROM lead_tasks WHERE ".$stat_query);
			$rdata[$i]['LEADSTASKSCREATEDIN30DAYS'] = $res->num_rows;

			$stat_query = "(expiry_date >= DATE(NOW()) - INTERVAL 30 DAY) AND expiry_date <= DATE(NOW())";
			$res = self::$database->query("SELECT id FROM lead_tasks WHERE status='ISSUED' AND ".$stat_query);
			$rdata[$i]['LEADSTASKSDUEIN30DAYS'] = $res->num_rows;			

			$stat_query = "(date_completed >= DATE(NOW()) - INTERVAL 30 DAY) AND date_completed <= DATE(NOW())";
			$res = self::$database->query("SELECT id FROM lead_tasks WHERE ".$stat_query);
			$rdata[$i]['LEADSTASKSCOMPLETEDIN30DAYS'] = $res->num_rows;			
			#########################



			#########################
			$stat_query = "(date >= DATE(NOW()) - INTERVAL 30 DAY) AND date <= DATE(NOW())";
			$res = self::$database->query("SELECT id FROM quote_details WHERE ".$stat_query);
			$rdata[$i]['QUOTES30DAYS'] = $res->num_rows;

			$stat_query = "(date >= DATE(NOW()) - INTERVAL 30 DAY) AND date <= DATE(NOW())";
			$res = self::$database->query("SELECT id FROM quote_details WHERE status='ISSUED' AND ".$stat_query);
			$rdata[$i]['QUOTESISSUED30DAYS'] = $res->num_rows;			

			$stat_query = "(date >= DATE(NOW()) - INTERVAL 30 DAY) AND date <= DATE(NOW())";
			$res = self::$database->query("SELECT id FROM lead_details WHERE ".$stat_query);
			$rdata[$i]['LEADS30DAYS'] = $res->num_rows;			

			$stat_query = "(last_login >= DATE(NOW()) - INTERVAL 30 DAY) AND last_login <= DATE(NOW())";
			$res = self::$database->query("SELECT id FROM users_details WHERE ".$stat_query);
			$rdata[$i]['USERLOGIN30DAYS'] = $res->num_rows;			
			#########################			


			#########################	
			$res = self::$database->query("SELECT id FROM products WHERE active='Y'");
			$rdata[$i]['TOTALAPPS'] = $res->num_rows;	

			$res = self::$database->query("SELECT p.id FROM products p, product_services_transaction t WHERE p.id=t.product_id AND t.lead_id='".$_SESSION["br__customer_id"]."'");
			$rdata[$i]['MYTOTALAPPS'] = $res->num_rows;		

			$stat_query = "(date_created >= DATE(NOW()) - INTERVAL 30 DAY) AND date_created <= DATE(NOW())";
			$res = self::$database->query("SELECT id FROM products WHERE ".$stat_query);
			$rdata[$i]['TOTALAPPSIN30DAYS'] = $res->num_rows;						
			#########################	



			#########################
			$res = self::$database->query("SELECT id FROM quote_details WHERE customer_id='".$_SESSION["br__customer_id"]."' AND status='DRAFT'");
			$rdata[$i]['DRAFT'] = $res->num_rows;
			$rdata[$i]['DRAFT_BAR'] = self::br__set_dashboard_bar($rdata[$i]['DRAFT']);
			
			$res = self::$database->query("SELECT id FROM quote_details WHERE customer_id='".$_SESSION["br__customer_id"]."' AND status='ISSUED'");
			$rdata[$i]['ISSUED'] = $res->num_rows;
			$rdata[$i]['ISSUED_BAR'] = self::br__set_dashboard_bar($rdata[$i]['ISSUED']);
			
			$res = self::$database->query("SELECT id FROM quote_details WHERE customer_id='".$_SESSION["br__customer_id"]."' AND status='ACCEPTED'");
			$rdata[$i]['ACCEPTED'] = $res->num_rows;
			$rdata[$i]['ACCEPTED_BAR'] = self::br__set_dashboard_bar($rdata[$i]['ACCEPTED']);
			
			$res = self::$database->query("SELECT id FROM quote_details WHERE customer_id='".$_SESSION["br__customer_id"]."' AND status='REJECTED'");
			$rdata[$i]['REJECTED'] = $res->num_rows;
			$rdata[$i]['REJECTED_BAR'] = self::br__set_dashboard_bar($rdata[$i]['REJECTED']);
			
			$rdata[$i]['OVERALL_QUOTE'] = $rdata[$i]['DRAFT'] + $rdata[$i]['ISSUED'] + $rdata[$i]['ACCEPTED'] + $rdata[$i]['REJECTED'];

			if($rdata[$i]['ACCEPTED'] <> 0 && $rdata[$i]['OVERALL_QUOTE'] <> 0)
			{
				$rdata[$i]['ACCEPTED_CHART'] = ($rdata[$i]['ACCEPTED'] / $rdata[$i]['OVERALL_QUOTE']);
				$rdata[$i]['ACCEPTED_PERCENTAGE'] = round(($rdata[$i]['ACCEPTED'] / $rdata[$i]['OVERALL_QUOTE']) * 100);				
				$rdata[$i]['REJECTED_PERCENTAGE'] = round(($rdata[$i]['REJECTED'] / $rdata[$i]['OVERALL_QUOTE']) * 100);				
			}	
			#########################
			
			
			#########################
			$res = self::$database->query("SELECT id FROM quote_comments WHERE customer_id='".$_SESSION["br__customer_id"]."'");
			$rdata[$i]['TOTAL_COMMENTS'] = $res->num_rows;
			$rdata[$i]['TOTAL_COMMENTS_BAR'] = self::br__set_dashboard_bar($rdata[$i]['TOTAL_COMMENTS']);
			
			$res = self::$database->query("SELECT id FROM quote_activity WHERE customer_id='".$_SESSION["br__customer_id"]."'");
			$rdata[$i]['TOTAL_QUOTE_ACTIVITY'] = $res->num_rows;
			$rdata[$i]['TOTAL_QUOTE_ACTIVITY_BAR'] = self::br__set_dashboard_bar($rdata[$i]['TOTAL_QUOTE_ACTIVITY']);			
			
			$res = self::$database->query("SELECT id FROM lead_details WHERE customer_id='".$_SESSION["br__customer_id"]."'");
			$rdata[$i]['TOTAL_PROSPECTS'] = $res->num_rows;
			$rdata[$i]['TOTAL_PROSPECTS_BAR'] = self::br__set_dashboard_bar($rdata[$i]['TOTAL_PROSPECTS']);			
			#########################
			
			
			#########################
			$res1 = self::$database->query("SELECT SUM(service_fee) AS service_fee_total FROM quote_details WHERE customer_id='".$_SESSION["br__customer_id"]."' AND status='ACCEPTED' AND date BETWEEN '2021-01-01' AND '2021-12-31'");
			$r1 = $res1->fetch_object(); 

			$rdata[$i]['ACCEPTED_2021'] = $r1->service_fee_total;
			if($rdata[$i]['ACCEPTED_2021'] == "") $rdata[$i]['ACCEPTED_2021'] = 0;
			
			$res2 = self::$database->query("SELECT SUM(service_fee) AS service_fee_total FROM quote_details WHERE customer_id='".$_SESSION["br__customer_id"]."' AND status='ISSUED' AND date BETWEEN '2021-01-01' AND '2021-12-31'");
			$r2 = $res2->fetch_object();
			$rdata[$i]['ISSUED_2021'] = $r2->service_fee_total;
			if($rdata[$i]['ISSUED_2021'] == "") $rdata[$i]['ISSUED_2021'] = 0;
			#########################
			

			#########################
			$res_ = self::$database->query("SELECT menu_option1, menu_option2, menu_option3 FROM admin WHERE customer_id='".$_SESSION["br__customer_id"]."' LIMIT 1");
			if($res_->num_rows > 0) 
			{
				$option_data = "";
				while ($r_ = $res_->fetch_object())
				{
					$menu_option1_val = $r_->menu_option1;
					$menu_option2_val = $r_->menu_option2;
					$menu_option3_val = $r_->menu_option3;
				}						
			}			
			
			#########################
			$res_ = self::$database->query("SELECT menu_option1, menu_option2, menu_option3 FROM admin WHERE customer_id='".$_SESSION["br__customer_id"]."' LIMIT 1");
			if($res_->num_rows > 0) 
			{
				$option_data = "";
				while ($r_ = $res_->fetch_object())
				{
					$menu_option1_val = $r_->menu_option1;
					$menu_option2_val = $r_->menu_option2;
					$menu_option3_val = $r_->menu_option3;
				}						
			}

			$res3 = self::$database->query("SELECT l.first_name, l.last_name, l.company, q.id, q.lead_id, q.description_of_work, q.service_fee, q.other_fee, q.date, q.public_code, q.type, q.expiry_date, q.date_updated, q.status, q.discount_type, q.discount_value, q.payment_option_type, q.alert_status, q.date_review FROM quote_details q, lead_details l WHERE l.id=q.lead_id AND q.customer_id='".$_SESSION["br__customer_id"]."' ORDER BY q.date DESC LIMIT 10");
			if($res3->num_rows > 0)
			{
				$rdata3 = array();
				$i3 = 0;
				$expired_counter = 0;
				$expiring_today_counter = 0;
				$review_counter = 0;
				while ($r3 = $res3->fetch_object())
				{
					$rdata3[$i3]['id'] = $r3->id;
					$rdata3[$i3]['company'] = $r3->company;
					$rdata3[$i3]['name'] = $r3->first_name." ".$r3->last_name;
					$rdata3[$i3]['lead_id'] = $r3->lead_id;
					$rdata3[$i3]['description_of_work'] = $r3->description_of_work;
					$rdata3[$i3]['type'] = $r3->type;
					$rdata3[$i3]['status'] = $r3->status;
					$rdata3[$i3]['service_fee'] = $r3->service_fee;
					$rdata3[$i3]['other_fee'] = $r3->other_fee;
					$rdata3[$i3]['discount_type'] = $r3->discount_type;
					$rdata3[$i3]['discount_value'] = $r3->discount_value;
					$rdata3[$i3]['link'] = '?page=br__quote_page&action=info&id='.$r3->id.'&c='.$r3->public_code;
					$rdata3[$i3]['date'] = date("d/m/y", strtotime($r3->date));
					$rdata3[$i3]['expiry_date'] = date("d/m/y", strtotime($r3->expiry_date));
					$rdata3[$i3]['date_updated'] = date("d/m/y", strtotime($r3->date_updated));
					$rdata3[$i3]['payment_option_type'] = $r3->payment_option_type;


					###############################################################
					##################### expired alert ###########################
			        $now = date('Y-m-d');
			        $datetime1 = $r3->expiry_date;
			        $datetime1 = date("Y-m-d", strtotime($datetime1));

			        if($datetime1 < $now && $rdata3[$i3]['status'] == 'ISSUED') 
			        {
			        	$rdata3[$i3]['alert_warning'] = ' class="table-danger"'; 
			        }
			        elseif($datetime1 == $now && $rdata3[$i3]['status'] == 'ISSUED') 
			        {
			        	$rdata3[$i3]['alert_warning'] = ' class="table-warning"'; 
			        }
			        elseif($date_90ahead >= $now && $rdata3[$i3]['status'] == 'ACCEPTED')
			        {
			        	$rdata3[$i3]['alert_warning'] = ' class="table-info"'; 
			        }
			        else $rdata3[$i3]['alert_warning'] = ' class="table-light"'; 	


		            if($r3->alert_status)
		            {
			            if($datetime1 == $now)
			            {
							$expiring_today_counter++;
							$rdata[$i]['alert_status_expiring_today'] = '
				            <div class="alert alert-warning alert-dismissible fade show" role="alert">
				                <strong class="me-auto">You have Expiring record(s) today&nbsp;&nbsp;
				                <a href="?page=br__quote_page&action=report&qstatus=quotes-expiring-today" target="_blank">View</a></strong>
				                <button type="button" class="close" data-dismiss="alert" aria-label="Close" onClick="javascript: window.location=\'?page=br__dashboard_page&alert_status=true&qstatus=quotes-expiring-today\'; ">
                                            <span aria-hidden="true">&times;</span>

				            </div>';
				        }

			            if($datetime1 < $now && $rdata3[$i3]['status'] == 'ISSUED')
			            {
			            	$expired_counter++;
							$rdata[$i]['alert_status_expired'] = '
				           
				              <div class="alert alert-danger alert-dismissible fade show" role="alert">
				                <strong class="me-auto">You have expired record(s)&nbsp;&nbsp;
				                <a href="?page=br__quote_page&action=report&qstatus=quotes-expired" target="_blank">View</a></strong>
				                <button type="button" class="close" data-dismiss="alert" aria-label="Close" onClick="javascript: window.location=\'?page=br__dashboard_page&alert_status=true&qstatus=quotes-expired\'; ">
                                            <span aria-hidden="true">&times;</span>
                                        </button>  
				            </div>';
				        }


				        $date_90ahead0 = date('Y-m-d', strtotime($r3->date_review));	
				        $date_90ahead2 = date('Y-m-d', strtotime($now. ' + 90 days'));

			            if(($date_90ahead0 >= $now && $date_90ahead0 <= $date_90ahead2) && $rdata3[$i3]['status'] == 'ACCEPTED')
			            {
			            	$review_counter++;
							$rdata[$i]['alert_status_review'] = '
				            <div class="alert alert-info" role="alert">
				              <div class="toast-header">
				                <strong class="me-auto">You have <span class="badge bg-danger">'.$review_counter.'</span> record(s) for review &nbsp;&nbsp;
				                <a href="?page=br__quote_page&action=report&qstatus=quotes-review" target="_blank">View</a></strong>
				                <small><!--'.date("d/m/y", strtotime($r3->expiry_date)).'--></small>
				                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close" onClick="javascript: window.location=\'?page=br__dashboard_page&alert_status=true&qstatus=quotes-review\'; "></button>
				              </div>
				            </div>';		            
				        }
				    }
					##################### expired alert ###########################				    
					###############################################################
					

				        	
					switch($r3->status)
					{
						case "ACCEPTED":
							$option_data = "";
							if($rdata3[$i3]['payment_option_type'] == 1) $option_data = "<br />".$menu_option1_val;
							elseif($rdata3[$i3]['payment_option_type'] == 2) $option_data = "<br />".$menu_option2_val;
							elseif($rdata3[$i3]['payment_option_type'] == 3) $option_data = "<br />".$menu_option3_val;
							$rdata3[$i3]['status_type'] = '<span class="badge bg-secondary">ACCEPTED</span><font size=1>'.$option_data.'</font>';
							break;
						case "REJECTED":
							$rdata3[$i3]['status_type'] = '<span class="badge badge-danger">REJECTED</span>';
							break;	
						case "DRAFT":
							$rdata3[$i3]['status_type'] = '<span class="badge badge-default">DRAFT</span>';
							break;
						default:	
							$rdata3[$i3]['status_type'] = '<span class="badge badge-primary">'.$r3->status.'</span>';
							break;	
					}


					
					$i3++;
				}
				
				$rdata[$i]['new_quotes'] = $rdata3;
			}			
			#########################
			
			
			$return_data["result_data"] = $rdata;
			$return_data["result"] = true; 
			$return_data["msg"] = 'Successfully Saved!'; 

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
