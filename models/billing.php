<?php 
	class br__billing
	{
		static protected $prefix = '';
		static protected $database = '';
		static protected $url;
		static protected $path;
		static protected $tplPath;
		static protected $validTemplates = array( 'billing.checkout', 'billing.success', 'billing.services' );
		static protected $defaultTemplate = 'billing.services';
		private static $instance;

		static public function init($p)  
		{
			self::$url     = '/basic-registration/';
			self::$path    = $p;
			self::$tplPath = 'views';

			// \Stripe\Stripe::setApiKey($stripeDetails["secretKey"]);
		}
		
		static public function br__set_db($db)
		{
			self::$database = $db;
		}


		static public function br__get_product_login_manager()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$search_query = "";
			$search_query_max = "";

			//delete
			if($_REQUEST["delete_app"] == 1)
			{
				self::$database->query("DELETE FROM product_login_history WHERE id='".self::$database->real_escape_string($_REQUEST["delete_id"])."'");				
			}
			//end

			//edit save
			if($_REQUEST["add_app"] == 1)
			{
				self::$database->query("INSERT INTO product_login_history 
					SET 
					product_id = '".$_REQUEST["qid"]."', 
					username = '".$_REQUEST["app__username"]."', 
					password = '".$_REQUEST["app__password"]."', 
					status = 'AVAILABLE'");
			}
			//end

			//edit save
			if($_REQUEST["edit_save_app"] == 1)
			{
				self::$database->query("UPDATE product_login_history 
					SET 
					username = '".$_REQUEST["app__username"]."', 
					password = '".$_REQUEST["app__password"]."', 
					status = '".$_REQUEST["app__status"]."' 
					WHERE id='".self::$database->real_escape_string($_REQUEST["edit_id"])."'");				
			}
			//end

			//edit
			if($_REQUEST["edit_app"] == 1)
			{
				$res = self::$database->query("SELECT * FROM product_login_history WHERE id='".self::$database->real_escape_string($_REQUEST["edit_id"])."'");
			}
			else
			{
				$res = self::$database->query("SELECT * FROM product_login_history WHERE product_id='".self::$database->real_escape_string($_REQUEST["id"])."'");
			}
			//end

			
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['product_id'] = $r->product_id;
					$rdata[$i]['username'] = $r->username;
					$rdata[$i]['password'] = $r->password;
					$rdata[$i]['status'] = $r->status;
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

		static public function br__get_my_products_services()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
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
				$res_max = self::$database->query("SELECT u.id FROM users_details u, product_services_transaction pt, products p, product_services_transaction_orders t WHERE pt.lead_id='".$_SESSION["br__customer_id"]."' AND  u.id=pt.lead_id AND pt.order_id=t.id AND p.id=pt.product_id");
				$max = $res_max->num_rows;
			}
			$res = self::$database->query("SELECT u.id, u.first_name, u.last_name, p.name, p.sub_name, p.product_link, t.total, t.status, t.date, pt.order_id, p.id as pid, p.type, p.subscription_period, pt.date_of_expiration, pt.status as s_status FROM users_details u, product_services_transaction pt, products p, product_services_transaction_orders t WHERE pt.lead_id='".$_SESSION["br__customer_id"]."' AND  u.id=pt.lead_id AND pt.order_id=t.id AND p.id=pt.product_id LIMIT $set, $maxp");
			
			//START: get link page
			$return_data["MAX"] = $max;
			$p2 = $p * $maxp ;
			if ($p == 1) $p1 = 1 ; 
			else $p1 = $p2 - $maxp + 1 ;
			if ($p2 > $max) $p2 = $max ;
			if ($p > 1) $return_data["PREVIOUS"] = '?page=br__billing&action=transactions&max='.$max.'&p='.($p-1).'&br__keyword='.$_REQUEST["br__keyword"];
			if ($p2 != $max) 
			{ 
				if (round($max / $maxp) > $p-0.5) $return_data["NEXT"] = '?page=br__billing&action=transactions&max='.$max.'&p='.($p + 1).'&br__keyword='.$_REQUEST["br__keyword"];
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
					$rdata[$i]['order_id'] = $r->order_id;
					$rdata[$i]['customer_id'] = $r->customer_id;
					$rdata[$i]['first_name'] = $r->first_name;
					$rdata[$i]['last_name'] = $r->last_name;
					$rdata[$i]['name'] = $r->name;
					$rdata[$i]['sub_name'] = $r->sub_name;
					$rdata[$i]['total'] = $r->total;
					$rdata[$i]['status'] = $r->status;
					$rdata[$i]['date'] = $r->date;
					$rdata[$i]['product_link'] = $r->product_link;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['subscription_period'] = $r->subscription_period;
					$rdata[$i]['date_of_expiration'] = $r->date_of_expiration;
					$rdata[$i]['s_status'] = $r->s_status;

					$res5 = self::$database->query("SELECT username, password FROM product_login_history WHERE product_id='".$r->pid."' LIMIT 1");
					if($res5->num_rows > 0)
					{
						while ($r5 = $res5->fetch_object())
						{
							$rdata[$i]['username'] = $r5->username;
							$rdata[$i]['password'] = $r5->password;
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
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;
		}


		static public function br__add_monthly_free_credit()
		{

			if($_REQUEST["scode"]=="ogGM_pzr3yb3W") 
			{
				$credit_expire_date_today = date('Y-m-d');
				$credit_expire_date = date('Y-m-d', strtotime($credit_expire_date_today.' + 30 days'));
				self::$database->query("UPDATE users_details SET credit=0 WHERE credit < 11 AND account_source_type='SITE' AND credit_expire <= '".date('Y-m-d')."'");
				self::$database->query("UPDATE users_details SET credit=50, credit_expire = '".$credit_expire_date."' WHERE credit < 50 AND status='ACTIVE' AND account_source_type='MEMBER' AND credit_expire <= '".date('Y-m-d')."'");
			}
		}


		static public function br__subscription_cronjob()
		{
			$res = self::$database->query("SELECT id, lead_id FROM product_services_transaction WHERE type='SUBSCRIPTION' AND status='ACTIVE' AND date_of_expiration <= DATE(NOW())");
			if($res->num_rows > 0)
			{
				while ($r = $res->fetch_object())
				{
					$set_to_expired1 = self::$database->query("UPDATE product_services_transaction SET status='EXPIRED' WHERE id='".$r->id."'");
					$set_to_expired2 = self::$database->query("UPDATE users_details SET subscription='EXPIRED' WHERE id='".$r->lead_id."'");
				}
			}	
		}

		static public function br__get_product_price_history()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$search_query = "";
			$search_query_max = "";

			//START: save
			if(isset($_REQUEST["add"]))
			{
				self::$database->query("INSERT INTO product_price_history SET 
					product_id = '".self::$database->real_escape_string($_REQUEST["product_id"])."',
					amount = '".self::$database->real_escape_string($_REQUEST["amount"])."',
					currency = '1',
					admin_id = '1'");
			}
			//END: save

			$rdata = array();
			$res = self::$database->query("SELECT * FROM product_price_history WHERE product_id='".self::$database->real_escape_string($_REQUEST["id"])."'");
			if($res->num_rows > 0)
			{
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['product_id'] = $r->product_id;
					$rdata[$i]['amount'] = $r->amount;
					$rdata[$i]['currency'] = $r->currency;
					$rdata[$i]['date'] = $r->date;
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

		static public function br__get_services_admin()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$search_query = "";
			$search_query_max = "";

			//START: delete
			if(isset($_REQUEST["delid"]))
			{
				self::$database->query("UPDATE products SET active='D' WHERE id = '".self::$database->real_escape_string($_REQUEST["delid"])."'");
			}
			//END: delete

			//START: save
			if(isset($_REQUEST["add_new_price"]))
			{
				self::$database->query("INSERT INTO product_price_history SET 
					product_id	 = '".self::$database->real_escape_string($_REQUEST["new_price__product_id"])."',
					amount = '".self::$database->real_escape_string($_REQUEST["amount"])."',
					currency = '1',
					admin_id = '1'");
			}
			//END: save

			//START: save
			if(isset($_REQUEST["add_new_login"]))
			{
				self::$database->query("INSERT INTO product_login_history SET 
					product_id	 = '".self::$database->real_escape_string($_REQUEST["new_price__product_id"])."',
					username = '".self::$database->real_escape_string($_REQUEST["username"])."',
					password = '".self::$database->real_escape_string($_REQUEST["password"])."'");
			}
			//END: save			

			//START: save
			if(isset($_REQUEST["add"]))
			{
				self::$database->query("INSERT INTO products SET 
					name = '".self::$database->real_escape_string($_REQUEST["name"])."',
					sub_name = '".self::$database->real_escape_string($_REQUEST["sub_name"])."',
					details = '".self::$database->real_escape_string($_REQUEST["details"])."',
					quantity = '".self::$database->real_escape_string($_REQUEST["quantity"])."',
					active = '".self::$database->real_escape_string($_REQUEST["active"])."',
					type = '".self::$database->real_escape_string($_REQUEST["type"])."',
					credit = '".self::$database->real_escape_string($_REQUEST["credit"])."',
					product_link = '".self::$database->real_escape_string($_REQUEST["product_link"])."',
					product_page_link = '".self::$database->real_escape_string($_REQUEST["product_page_link"])."',
					subscription_period = '".self::$database->real_escape_string($_REQUEST["subscription_period"])."',
					created_by = '".$_SESSION["br__customer_id"]."'
					");

					//$check = @getimagesize($_FILES["file"]["tmp_name"]);
					if ($_FILES['file']['size'] == 0 && $_FILES['file']['error'] == 0) //if($check !== false) 
					{
						$extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
						$photo = self::$database->insert_id."-product.".$extension;
						$res = self::$database->query("UPDATE products SET image='".$photo."' WHERE id='".self::$database->insert_id."'");
						$file = "uploads/products/".$photo;
						if (move_uploaded_file($_FILES['file']['tmp_name'],$file)) 
						{
							$filename_ = "uploads/products/".$photo;
							$file_p = pathinfo($filename_);
							extract(pathinfo($filename_));
						}				
					}	
			}
			//END: save

			//START: save
			if(isset($_REQUEST["update"]))
			{
				self::$database->query("UPDATE products SET 
					name = '".self::$database->real_escape_string($_REQUEST["name_"])."',
					sub_name = '".self::$database->real_escape_string($_REQUEST["sub_name_"])."',
					details = '".self::$database->real_escape_string($_REQUEST["details_"])."',
					quantity = '".self::$database->real_escape_string($_REQUEST["quantity_"])."',
					active = '".self::$database->real_escape_string($_REQUEST["active_"])."',
					type = '".self::$database->real_escape_string($_REQUEST["type_"])."',
					credit = '".self::$database->real_escape_string($_REQUEST["credit_"])."',
					product_link = '".self::$database->real_escape_string($_REQUEST["product_link_"])."',
					product_page_link = '".self::$database->real_escape_string($_REQUEST["product_page_link_"])."',
					subscription_period = '".self::$database->real_escape_string($_REQUEST["subscription_period_"])."'
					WHERE id='".self::$database->real_escape_string($_REQUEST["id_"])."'");

					$check = getimagesize($_FILES["file"]["tmp_name"]);
					if($check !== false) 
					{
						$extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
						$photo = $_REQUEST["id_"]."-product.".$extension;
						$res = self::$database->query("UPDATE products SET image='".$photo."' WHERE id='".self::$database->real_escape_string($_REQUEST["id_"])."'");
						$file = "uploads/products/".$photo;
						if (move_uploaded_file($_FILES['file']['tmp_name'],$file)) 
						{
							$filename_ = "uploads/products/".$photo;
							$file_p = pathinfo($filename_);
							extract(pathinfo($filename_));
						}					
					}	
			}
			//END: save			

			//START: assigning variables
			$maxp = 30 ;
			$max = $_REQUEST["max"];
			$p = $_REQUEST["p"]; if(!isset($p)) $p = 1 ;
			$set = ($p-1)*$maxp ;
			//ENDED: assigning variables

			if($max == "")
			{
				if($_REQUEST["id"] <> "") $res_max = self::$database->query("SELECT * FROM products WHERE active='Y' AND id='".self::$database->real_escape_string($_REQUEST["id"])."'");	
				else $res_max = self::$database->query("SELECT * FROM products WHERE active='Y'");	
				$max = $res_max->num_rows;
			}
			if($_REQUEST["id"] <> "") $res = self::$database->query("SELECT * FROM products WHERE active='Y' AND id='".self::$database->real_escape_string($_REQUEST["id"])."' LIMIT $set, $maxp");
			else $res = self::$database->query("SELECT * FROM products WHERE active='Y' LIMIT $set, $maxp");

			//START: get link page
			$return_data["MAX"] = $max;
			$p2 = $p * $maxp ;
			if ($p == 1) $p1 = 1 ; 
			else $p1 = $p2 - $maxp + 1 ;
			if ($p2 > $max) $p2 = $max ;
			if ($p > 1) $return_data["PREVIOUS"] = '?page=br__billing&action=services-admin&max='.$max.'&p='.($p-1).'&br__keyword='.$_REQUEST["br__keyword"];
			if ($p2 != $max) 
			{ 
				if (round($max / $maxp) > $p-0.5) $return_data["NEXT"] = '?page=br__billing&action=services-admin&max='.$max.'&p='.($p + 1).'&br__keyword='.$_REQUEST["br__keyword"];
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
					$rdata[$i]['name'] = $r->name;
					$rdata[$i]['sub_name'] = $r->sub_name;
					$rdata[$i]['details'] = $r->details;
					$rdata[$i]['quantity'] = $r->quantity;
					$rdata[$i]['active'] = $r->active;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['subscription_period'] = $r->subscription_period;
					$rdata[$i]['amount'] = '';
					$rdata[$i]['code'] = '';
					$rdata[$i]['image'] = $r->image;
					$rdata[$i]['credit'] = $r->credit;
					$rdata[$i]['product_link'] = $r->product_link;
					$rdata[$i]['product_page_link'] = $r->product_page_link;
					if($rdata[$i]['image'] == "") $rdata[$i]['image'] = "no-image.jpg";
					$res_p = self::$database->query("SELECT c.code, p.amount FROM product_price_history p, currency_lookup c WHERE c.id=p.currency AND p.product_id='".$r->id."' ORDER BY p.date DESC LIMIT 1");
					if($res_p->num_rows > 0)
					{
						while ($rp = $res_p->fetch_object())
						{
							$rdata[$i]['amount'] = $rp->amount;
							$rdata[$i]['code'] = $rp->code;
						}	
					}
						
					$rdata[$i]['price'] = $r->active;
					$rdata[$i]['currency'] = $r->currency;

					$rdata[$i]['date_created'] = $r->date_created;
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


		static public function br__get_currency()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$search_query = "";
			$search_query_max = "";

			//START: save
			if(isset($_REQUEST["add"]))
			{
				self::$database->query("INSERT INTO currency_lookup SET 
					code = '".self::$database->real_escape_string($_REQUEST["code"])."',
					sign = '".self::$database->real_escape_string($_REQUEST["sign"])."',
					num = '".self::$database->real_escape_string($_REQUEST["num"])."',
					e = '".self::$database->real_escape_string($_REQUEST["e"])."',
					currency = '".self::$database->real_escape_string($_REQUEST["currency"])."',
					location = '".self::$database->real_escape_string($_REQUEST["location"])."'
					");
			}
			//END: save

			//START: save
			if(isset($_REQUEST["update"]))
			{
				self::$database->query("UPDATE currency_lookup SET 
					code = '".self::$database->real_escape_string($_REQUEST["code_"])."',
					sign = '".self::$database->real_escape_string($_REQUEST["sign_"])."',
					num = '".self::$database->real_escape_string($_REQUEST["num_"])."',
					e = '".self::$database->real_escape_string($_REQUEST["e_"])."',
					currency = '".self::$database->real_escape_string($_REQUEST["currency_"])."',
					location = '".self::$database->real_escape_string($_REQUEST["location_"])."'
					WHERE id='".self::$database->real_escape_string($_REQUEST["id_"])."'");
			}
			//END: save			

			//START: assigning variables
			$maxp = 30 ;
			$max = $_REQUEST["max"];
			$p = $_REQUEST["p"]; if(!isset($p)) $p = 1 ;
			$set = ($p-1)*$maxp ;
			//ENDED: assigning variables

			if($max == "")
			{
				if($_REQUEST["id"] <> "") $res_max = self::$database->query("SELECT * FROM currency_lookup WHERE id='".self::$database->real_escape_string($_REQUEST["id"])."'");	
				else $res_max = self::$database->query("SELECT * FROM currency_lookup");	
				$max = $res_max->num_rows;
			}
			if($_REQUEST["id"] <> "") $res = self::$database->query("SELECT * FROM currency_lookup WHERE id='".self::$database->real_escape_string($_REQUEST["id"])."' LIMIT $set, $maxp");
			else $res = self::$database->query("SELECT * FROM currency_lookup LIMIT $set, $maxp");
			
			//START: get link page
			$return_data["MAX"] = $max;
			$p2 = $p * $maxp ;
			if ($p == 1) $p1 = 1 ; 
			else $p1 = $p2 - $maxp + 1 ;
			if ($p2 > $max) $p2 = $max ;
			if ($p > 1) $return_data["PREVIOUS"] = '?page=br__billing&action=currency&max='.$max.'&p='.($p-1).'&br__keyword='.$_REQUEST["br__keyword"];
			if ($p2 != $max) 
			{ 
				if (round($max / $maxp) > $p-0.5) $return_data["NEXT"] = '?page=br__billing&action=currency&max='.$max.'&p='.($p + 1).'&br__keyword='.$_REQUEST["br__keyword"];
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
					$rdata[$i]['code'] = $r->code;
					$rdata[$i]['sign'] = $r->sign;
					$rdata[$i]['num'] = $r->num;
					$rdata[$i]['e'] = $r->e;
					$rdata[$i]['currency'] = $r->currency;
					$rdata[$i]['location'] = $r->location;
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

		static public function br__get_transactions()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			if(isset($_REQUEST["cid"])) $cid = $_REQUEST["cid"];
			else $cid = $_SESSION["br__customer_id"];
			
			$search_query = "";
			$search_query_max = "";

			################### activate ########################
			if(isset($_REQUEST["s_action"]) && $_REQUEST["order_id"] <> "")
			{
					$res_activate = self::$database->query("SELECT po.leads_id, t.credit FROM product_services_transaction_orders po, product_services_transaction t WHERE t.order_id=po.id AND po.id='".self::$database->real_escape_string($_REQUEST["order_id"])."' LIMIT 1");
					if($res_activate->num_rows > 0)
					{
						while ($r_res_activate = $res_activate->fetch_object())
						{
							$res_update = self::$database->query("UPDATE product_services_transaction_orders SET status='PAID' WHERE id='".self::$database->real_escape_string($_REQUEST["order_id"])."'");
							$res_update_lead = self::$database->query("UPDATE users_details SET credit=credit+$r_res_activate->credit, status='ACTIVE' WHERE id='".$r_res_activate->leads_id."'");
						}				
					}
			}
			#####################################################

			if(isset($_REQUEST["br__keyword"]))
			{
				$search_query = "
				(u.email = '".self::$database->real_escape_string($_REQUEST["br__keyword"])."' OR 
				t.id = '".self::$database->real_escape_string($_REQUEST["br__keyword"])."' OR 
				u.first_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%' OR 
				u.last_name LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%' OR 
				u.company LIKE '%".self::$database->real_escape_string($_REQUEST["br__keyword"])."%') AND";
			}

			//START: assigning variables
			$maxp = 30 ;
			$max = $_REQUEST["max"];
			$p = $_REQUEST["p"]; if(!isset($p)) $p = 1 ;
			$set = ($p-1)*$maxp ;
			//ENDED: assigning variables

			if($max == "")
			{
				$res_max = self::$database->query("SELECT u.id FROM users_details u, product_services_transaction pt, products p, product_services_transaction_orders t WHERE ".$search_query." u.id=pt.lead_id AND pt.order_id=t.id AND p.id=pt.product_id");
				$max = $res_max->num_rows;
			}
			$res = self::$database->query("SELECT u.id, u.first_name, u.last_name, p.name, p.sub_name, p.credit, t.total, t.status, t.date, pt.order_id, p.type, p.subscription_period, pt.date_of_expiration, pt.status as s_status, pt.notes FROM users_details u, product_services_transaction pt, products p, product_services_transaction_orders t WHERE ".$search_query." u.id=pt.lead_id AND pt.order_id=t.id AND p.id=pt.product_id LIMIT $set, $maxp");
			
			//START: get link page
			$return_data["MAX"] = $max;
			$p2 = $p * $maxp ;
			if ($p == 1) $p1 = 1 ; 
			else $p1 = $p2 - $maxp + 1 ;
			if ($p2 > $max) $p2 = $max ;
			if ($p > 1) $return_data["PREVIOUS"] = '?page=br__billing&action=transactions&max='.$max.'&p='.($p-1).'&br__keyword='.$_REQUEST["br__keyword"];
			if ($p2 != $max) 
			{ 
				if (round($max / $maxp) > $p-0.5) $return_data["NEXT"] = '?page=br__billing&action=transactions&max='.$max.'&p='.($p + 1).'&br__keyword='.$_REQUEST["br__keyword"];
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
					$rdata[$i]['order_id'] = $r->order_id;
					$rdata[$i]['customer_id'] = $r->customer_id;
					$rdata[$i]['first_name'] = $r->first_name;
					$rdata[$i]['last_name'] = $r->last_name;
					$rdata[$i]['name'] = $r->name;
					$rdata[$i]['sub_name'] = $r->sub_name;
					$rdata[$i]['total'] = $r->total;
					$rdata[$i]['status'] = $r->status;
					$rdata[$i]['date'] = $r->date;
					$rdata[$i]['credit'] = $r->credit;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['subscription_period'] = $r->subscription_period;
					$rdata[$i]['date_of_expiration'] = $r->date_of_expiration;
					$rdata[$i]['s_status'] = $r->s_status;
					$rdata[$i]['notes'] = $r->notes;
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

		static public function br__checkout()
		{
			$return_data = array();
			$return_data["redirect"] = '';

			if(isset($_REQUEST["submit"]) && $_SESSION["br__customer_id"] == "")
			{
				$res = self::$database->query("SELECT id FROM users_details WHERE email='".self::$database->real_escape_string($_REQUEST["email"])."' LIMIT 1");
		
				if($res->num_rows > 0)
				{
					$return_data["result"] = false; 
					$return_data["msg"] = 'Email '.$_REQUEST["email"]." already exist!";	
					return $return_data;				
				}
				else
				{
		    		$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
		    		$password_generated = substr(str_shuffle($chars),0,8); 
					$hash = password_hash($password_generated, PASSWORD_DEFAULT);
					
					//if(isset($_REQUEST["br__phone"])) $user_type = $_REQUEST["br__phone"]; else $user_type = "CUSTOMER";
					$user_type = "CUSTOMER";

					$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
					$randstring = '';
					for ($i = 0; $i < 10; $i++) {
						$randstring .= $characters[rand(0, strlen($characters))];
					}
					
					$_SESSION["br__profile_incomplete"] = true;
					if($_REQUEST["s"] == "TRIAL")
					{
						$source_val = 'TRIAL';
						$status_val = 'ACTIVE';
					}
					else
					{
						$source_val = 'SIGNUP';
						$status_val = 'INACTIVE';
					}

					$credit_expire_date_today = date('Y-m-d');
					$credit_expire_date = date('Y-m-d', strtotime($credit_expire_date_today.' + 30 days'));

					$set_ = "SET 
						first_name = '".self::$database->real_escape_string($_REQUEST["fname"])."',
						last_name = '".self::$database->real_escape_string($_REQUEST["lname"])."',
						email = '".self::$database->real_escape_string($_REQUEST["email"])."',
						phone = '".self::$database->real_escape_string($_REQUEST["phone"])."',
						address = '".self::$database->real_escape_string($_REQUEST["address"])."',
						status = '".$status_val."',
						password = '".$hash."',
						code = '".$randstring."',
						type = '".$user_type."',
						source = '".$source_val."',
						credit = '10',
						credit_expire = '".$credit_expire_date."'";

					if($_REQUEST["email"] == "")
					{
						$return_data["result"] = false; 
						$return_data["msg"] = 'Email is Required!'; 
						return $return_data;	
					}
					elseif($_REQUEST["email"] <> $_REQUEST["email2"])
					{
						$return_data["result"] = false; 
						$return_data["msg"] = 'Email confirmation does not match!'; 
						return $return_data;	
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
							
							############### validate update required ##############
							$_SESSION["br__account_update_required"] = "TRUE";
							#######################################################

							self::$database->query("INSERT INTO ".self::$prefix."admin SET customer_id='".$_SESSION["br__customer_id"]."', price_rounding='', price_uplifts_silver='70', price_uplifts_gold='120', menu_option1='Bronze', menu_option2='Silver', menu_option3='Gold'");
							
							$return_data["result"] = true; 
							$return_data["msg"] = 'Successfully Registered!'; 
							
							$email_msg = "
							<p>Hi,</p>
							<p>Your account has been successfully created. Please click the link below to confirm your email:</p>
							<p><a href='".$_SESSION["portal_setup__site_url_setup"]."/?page=br__customer_page&action=confirm_email&u=".$_REQUEST["br__email"]."&scode=".$randstring."'>".$_SESSION["portal_setup__site_url_setup"]."/?page=br__customer_page&action=confirm_email&u=".$_REQUEST["email"]."&scode=".$randstring."</a></p>
							<p>Thanks,<br />
							".$_SESSION["portal_setup__company_name"]."</p>";
						
							$subject = "Confirm email account";
							$headers  = 'MIME-Version: 1.0' . "\r\n";			
							$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";			
							$headers .= "From: ".$_SESSION["portal_setup__email__sender_default"]; //$headers .= "From: ".$_SESSION["portal_setup__company_name"]." <".$_SESSION["portal_setup__email__sender_default"].">\r\nReply-To: ".$_SESSION["portal_setup__email__sender_default"]."\r\nReturn-Path: ".$_SESSION["portal_setup__email__sender_default"]."\r\n";
							mail($_REQUEST["email"],$subject,$email_msg,$headers);					
							
							$i++;
							$return_data["result_data"] = $rdata;
							$return_data["result"] = true; 
							$return_data["msg"] = 'Your have successfully registered! An email has been sent to <strong>'.$_REQUEST["email"].'</strong> for confirmation. <button onclick="location.href=\'?page=br__dashboard_page\'" type="button" class="btn btn-warning">Proceed to dashboard</button>' ;

							#########################################
							############### send to admin ###########
							$email_msg = "
							Account Status: Waiting for Approval<br /><br />
							ACCOUNT DETAILS:<br/>
							Temporary Password: ".$password_generated."<br />
							Email: ".$_REQUEST["email"]."<br />";
						
							$subject = "New Account has been created";
							$headers  = 'MIME-Version: 1.0' . "\r\n";			
							$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";			
							$headers .= "From: ".$_SESSION["portal_setup__email__sender_default"]; //$headers .= "From: ".$_SESSION["portal_setup__company_name"]." <".$_SESSION["portal_setup__email__sender_default"].">\r\nReply-To: ".$r->email."\r\nReturn-Path: ".$_SESSION["portal_setup__email__sender_default"]."\r\n";
							mail($_SESSION["portal_setup__email__admin_default"],$subject,$email_msg,$headers);		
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
							return $return_data;	
						}					
					}
				}
			}

			//############################# save transaction ########################//
			if($_REQUEST["id"] <> "" && $_SESSION["br__customer_id"] <> "")
			{
				if($_REQUEST['currency'] <> "") $selected_currency = $_REQUEST['currency'];
				else $selected_currency = 'GBP';

				$res_currency = self::$database->query("SELECT id, code, sign, currency FROM currency_lookup WHERE code='".$selected_currency."' LIMIT 1");
				$i = 0;
				if($res_currency->num_rows > 0)
				{
					$rdata = array();
					while ($r_currency = $res_currency->fetch_object())
					{
						$currency_id = $r_currency->id;
						$currency_code = $r_currency->code;
						$currency_sign = $r_currency->sign;
						$currency = $r_currency->currency;
					}				
				}


				$res_products = self::$database->query("SELECT p.id, p.name, p.quantity, p.image, p.sub_name, p.details, p.credit, ph.id as ph_id, ph.amount, p.type, p.subscription_period FROM products p, product_price_history ph WHERE ph.currency='".$currency_id."' AND ph.product_id=p.id AND p.id='".self::$database->real_escape_string($_REQUEST["id"])."' LIMIT 1");

				if($res_products->num_rows > 0)
				{
					$rdata_product_set = array();
					while ($r_product_set = $res_products->fetch_object())
					{
						$res_save_order_transaction = self::$database->query("INSERT INTO product_services_transaction_orders SET leads_id = '".$_SESSION["br__customer_id"]."', total = '".$r_product_set->amount."', currency = '".$currency_id."', status = 'PENDING'");
						$order_number = self::$database->insert_id;
						$_SESSION["order_number"] = $order_number;

						$date_of_expiration = "";
						if($r_product_set->type == "SUBSCRIPTION")
						{
							switch ($r_product_set->subscription_period) {
								case '1 DAY':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 1 days'));
									break;
								case '2 DAYS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 2 days'));
									break;
								case '3 DAYS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 3 days'));
									break;
								case '4 DAYS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 4 days'));
									break;
								case '5 DAYS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 5 days'));
									break;
								case '6 DAYS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 6 days'));
									break;
								case '1 WEEK':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 7 days'));
									break;
								case '2 WEEKS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 14 days'));
									break;
								case '3 WEEKS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 21 days'));
									break;
								
								case '1 MONTH':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 30 days'));
									break;
								case '2 MONTHS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 60 days'));
									break;									
								case '3 MONTHS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 90 days'));
									break;									
								case '4 MONTHS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 120 days'));
									break;									
								case '5 MONTHS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 150 days'));
									break;									
								case '6 MONTHS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 180 days'));
									break;									
								case '7 MONTHS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 210 days'));
									break;									
								case '8 MONTHS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 240 days'));
									break;									
								case '9 MONTHS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 270 days'));
									break;									
								case '10 MONTHS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 300 days'));
									break;									
								case '11 MONTHS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 330 days'));
									break;									
								case '1 YEAR':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 365 days'));
									break;									
								case '2 YEARS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 730 days'));
									break;									
								case '3 YEARS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 1095 days'));
									break;									
								case '4 YEARS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 1460 days'));
									break;									
								case '5 YEARS':
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 1820 days'));
									break;	
								default:
									$date_of_expiration = date('Y-m-d', strtotime($now. ' + 30 days'));
									break;																		
							}
						}
						
						$res_save_transaction = self::$database->query("INSERT INTO product_services_transaction SET order_id = '".$order_number."', lead_id = '".$_SESSION["br__customer_id"]."', product_id = '".$r_product_set->id."', product_price_id = '".$r_product_set->ph_id."', quantity = 1, date_of_expiration='".$date_of_expiration."', credit='".$r_product_set->credit."', type='".$r_product_set->type."', notes='".self::$database->real_escape_string($_REQUEST["notes"])."'");
						//self::$database->query("UPDATE users_details SET credit=credit+$r_product_set->credit WHERE id='".$_SESSION["br__customer_id"]."'");
					}	
				}
				if($_REQUEST["format"] == "frame")
				{

					if($_REQUEST["mode"]=="logged") header("location: ?page=br__billing&action=checkout-charge&id=".$_REQUEST["id"]."&currency=".$_REQUEST["currency"]."&order_number=".$order_number."&mode=logged&format=frame");
					else header("location: ?page=br__billing&action=checkout-charge&id=".$_REQUEST["id"]."&currency=".$_REQUEST["currency"]."&order_number=".$order_number."&format=frame");			
				}
				else
				{
					if($_REQUEST["mode"]=="logged") header("location: ?page=br__billing&action=checkout-charge&id=".$_REQUEST["id"]."&currency=".$_REQUEST["currency"]."&order_number=".$order_number."&mode=logged");
					else header("location: ?page=br__billing&action=checkout-charge&id=".$_REQUEST["id"]."&currency=".$_REQUEST["currency"]."&order_number=".$order_number);			
				}
			}	
			//############################# save transaction ########################//			
		}

		static public function br__checkout_success()
		{
			$return_data = array();
			$return_data["redirect"] = '';

			//####################### activate automatically #####################//
			if($_REQUEST["order_number"] == $_SESSION["order_number"])
			{
				self::$database->query("UPDATE product_services_transaction_orders SET status='PAID' WHERE id='".$_SESSION["order_number"]."'");
				self::$database->query("UPDATE product_services_transaction SET product_login_history_id='PAID' WHERE order_id='".$_SESSION["order_number"]."'");

					$res5 = self::$database->query("SELECT id FROM product_login_history WHERE product_id='".self::$database->real_escape_string($_REQUEST["id"])."' AND status='AVAILABLE' LIMIT 1");
					if($res5->num_rows > 0)
					{
						while ($r5 = $res5->fetch_object())
						{
							self::$database->query("UPDATE product_services_transaction SET product_price_id='".$r5->id."' WHERE order_id='".$_SESSION["order_number"]."'");
							self::$database->query("UPDATE product_login_history SET status='USED' WHERE id='".$r5->id."'");
						}
					}					
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Error!'; 
				return $return_data;					
			}
			//#####################################################################//

			if($_REQUEST['currency'] <> "") $selected_currency = $_REQUEST['currency'];
			else $selected_currency = 'GBP';

			$res_currency = self::$database->query("SELECT id, code, sign, currency FROM currency_lookup WHERE code='".$selected_currency."' LIMIT 1");
			$i = 0;
			if($res_currency->num_rows > 0)
			{
				$rdata = array();
				while ($r_currency = $res_currency->fetch_object())
				{
					$rdata[$i]['currency_id'] = $r_currency->id;
					$rdata[$i]['currency_code'] = $r_currency->code;
					$rdata[$i]['currency_sign'] = $r_currency->sign;
					$rdata[$i]['currency'] = $r_currency->currency;
				}				
			}
	
			$res_products = self::$database->query("SELECT * FROM products WHERE id='".self::$database->real_escape_string($_REQUEST["id"])."' LIMIT 1");
			if($res_products->num_rows > 0)
			{
				$rdata_product_set = array();
				$x = 0;
				while ($r_product_set = $res_products->fetch_object())
				{
					$rdata_product_set[$x]['type'] = $r_product_set->type;
					$rdata_product_set[$x]['subscription_period'] = $r_product_set->subscription_period;	
					$rdata_product_set[$x]['id'] = $r_product_set->id;
					$rdata_product_set[$x]['name'] = $r_product_set->name;
					$rdata_product_set[$x]['quantity'] = $r_product_set->quantity;
					$rdata_product_set[$x]['image'] = $r_product_set->image;
					$rdata_product_set[$x]['amount'] = $r_product_set->amount;
					$rdata_product_set[$x]['sub_name'] = $r_product_set->sub_name;
					$rdata_product_set[$x]['details'] = $r_product_set->details;

							###############################################
							$res_product_history = self::$database->query("SELECT amount FROM product_price_history WHERE currency='".$rdata[$i]['currency_id']."' AND product_id='".$r_product_set->id."' ORDER BY date DESC LIMIT 1");
							if($res_product_history->num_rows > 0)
							{
								while ($r_product_history = $res_product_history->fetch_object())
								{
									$rdata_product_set[$x]['amount'] = $r_product_history->amount;
								}				
							}					
							###############################################						
					$x++;
				}	
			}				


			$res_users = self::$database->query("SELECT * FROM users_details WHERE id='".$_SESSION["br__customer_id"]."' LIMIT 1");
			if($res_users->num_rows > 0) 
			{
				$rdata_user_set = array();
				$i = 0;
				while ($r_users = $res_users->fetch_object())
				{
					if ($r_users->logo == '') { $rdata_user_set[$i]['logo'] = $_SESSION["portal_setup__site_url_setup"].'/views/assets/img/no-logo-yet.jpeg'; }
					else { $rdata_user_set[$i]['logo'] = $_SESSION["portal_setup__site_url_setup"].'/uploads/logo/'.$r_users->logo; }
					
					$rdata_user_set[$i]['id'] = $r_users->id;
					$rdata_user_set[$i]['first_name'] = $r_users->first_name;
					$rdata_user_set[$i]['last_name'] = $r_users->last_name;
					$rdata_user_set[$i]['address'] = $r_users->address;
					$rdata_user_set[$i]['city'] = $r_usersr->city;
					$rdata_user_set[$i]['state'] = $r_users->state;
					$rdata_user_set[$i]['phone'] = $r_users->phone;
					$rdata_user_set[$i]['email'] = $r_users->email;
					$rdata_user_set[$i]['company'] = $r_users->company;
					$rdata_user_set[$i]['type'] = $r_users->type;
					$rdata_user_set[$i]['status'] = $r_users->status;
					$rdata_user_set[$i]['password'] = $r_users->password;
					$rdata_user_set[$i]['postcode'] = $r_users->postcode;
				}
			}

			$return_data["result_data"] = $rdata;
			$return_data["rdata_product_set"] = $rdata_product_set;
			$return_data["rdata_user_set"] = $rdata_user_set;
			$return_data["result"] = true; 
			$return_data["msg"] = 'Found!'; 
			return $return_data;			
		}


		static public function br__checkout_charge()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			if($_REQUEST['currency'] <> "") $selected_currency = $_REQUEST['currency'];
			else $selected_currency = 'USD';

			$res_currency = self::$database->query("SELECT id, code, sign, currency FROM currency_lookup WHERE code='".$selected_currency."' LIMIT 1");
			$i = 0;
			if($res_currency->num_rows > 0)
			{
				$rdata = array();
				while ($r_currency = $res_currency->fetch_object())
				{
					$rdata[$i]['currency_id'] = $r_currency->id;
					$rdata[$i]['currency_code'] = $r_currency->code;
					$rdata[$i]['currency_sign'] = $r_currency->sign;
					$rdata[$i]['currency'] = $r_currency->currency;
				}				
			}
	
			$res_products = self::$database->query("SELECT * FROM products WHERE id='".self::$database->real_escape_string($_REQUEST["id"])."' LIMIT 1");
			if($res_products->num_rows > 0)
			{
				$rdata_product_set = array();
				$x = 0;
				while ($r_product_set = $res_products->fetch_object())
				{
					$rdata_product_set[$x]['type'] = $r_product_set->type;
					$rdata_product_set[$x]['subscription_period'] = $r_product_set->subscription_period;					
					$rdata_product_set[$x]['id'] = $r_product_set->id;
					$rdata_product_set[$x]['name'] = $r_product_set->name;
					$rdata_product_set[$x]['quantity'] = $r_product_set->quantity;
					$rdata_product_set[$x]['image'] = $r_product_set->image;
					$rdata_product_set[$x]['sub_name'] = $r_product_set->sub_name;
					$rdata_product_set[$x]['details'] = $r_product_set->details;
					$rdata_product_set[$x]['credit'] = $r_product_set->credit;

							###############################################
							$res_product_history = self::$database->query("SELECT amount FROM product_price_history WHERE currency='".$rdata[$i]['currency_id']."' AND product_id='".$r_product_set->id."' ORDER BY date DESC LIMIT 1");
							if($res_product_history->num_rows > 0)
							{
								while ($r_product_history = $res_product_history->fetch_object())
								{
									$rdata_product_set[$x]['amount'] = $r_product_history->amount;
								}				
							}					
							###############################################		
								
					$x++;
				}	
			}				


			$res_users = self::$database->query("SELECT * FROM users_details WHERE id='".$_SESSION["br__customer_id"]."' LIMIT 1");
			if($res_users->num_rows > 0) 
			{
				$rdata_user_set = array();
				$i = 0;
				while ($r_users = $res_users->fetch_object())
				{
					if ($r_users->logo == '') { $rdata_user_set[$i]['logo'] = $_SESSION["portal_setup__site_url_setup"].'/views/assets/img/no-logo-yet.jpeg'; }
					else { $rdata_user_set[$i]['logo'] = $_SESSION["portal_setup__site_url_setup"].'/uploads/logo/'.$r_users->logo; }
					
					$rdata_user_set[$i]['id'] = $r_users->id;
					$rdata_user_set[$i]['first_name'] = $r_users->first_name;
					$rdata_user_set[$i]['last_name'] = $r_users->last_name;
					$rdata_user_set[$i]['address'] = $r_users->address;
					$rdata_user_set[$i]['city'] = $r_usersr->city;
					$rdata_user_set[$i]['state'] = $r_users->state;
					$rdata_user_set[$i]['phone'] = $r_users->phone;
					$rdata_user_set[$i]['email'] = $r_users->email;
					$rdata_user_set[$i]['company'] = $r_users->company;
					$rdata_user_set[$i]['type'] = $r_users->type;
					$rdata_user_set[$i]['status'] = $r_users->status;
					$rdata_user_set[$i]['password'] = $r_users->password;
					$rdata_user_set[$i]['postcode'] = $r_users->postcode;
					$rdata_user_set[$i]['credit'] = $r_users->credit;
				}
			}

			$return_data["result_data"] = $rdata;
			$return_data["rdata_product_set"] = $rdata_product_set;
			$return_data["rdata_user_set"] = $rdata_user_set;
			$return_data["result"] = true; 
			$return_data["msg"] = 'Found!'; 
			return $return_data;			
		}

		static public function br__get_services()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			if($_REQUEST['currency'] <> "") $selected_currency = $_REQUEST['currency'];
			else $selected_currency = 'USD';

			$res_currency = self::$database->query("SELECT id, code, sign, currency FROM currency_lookup WHERE code='".$selected_currency."' LIMIT 1");
			
			$i = 0;
			if($res_currency->num_rows > 0)
			{
				$rdata = array();
				while ($r_currency = $res_currency->fetch_object())
				{
					$rdata[$i]['currency_id'] = $r_currency->id;
					$rdata[$i]['currency_code'] = $r_currency->code;
					$rdata[$i]['currency_sign'] = $r_currency->sign;
					$rdata[$i]['currency'] = $r_currency->currency;
				}				
			}
	
			if($_REQUEST["type"] == "bp")
			{
				$res_products = self::$database->query("SELECT * FROM products WHERE ID=100 AND active='Y'");
			}
			else
			{
				$res_products = self::$database->query("SELECT * FROM products WHERE active='Y'");
			}

			
			if($res_products->num_rows > 0)
			{
				$rdata_product_set = array();
				$x = 0;
				while ($r_product_set = $res_products->fetch_object())
				{
					$rdata_product_set[$x]['type'] = $r_product_set->type;
					$rdata_product_set[$x]['subscription_period'] = $r_product_set->subscription_period;						
					$rdata_product_set[$x]['id'] = $r_product_set->id;
					$rdata_product_set[$x]['name'] = $r_product_set->name;
					$rdata_product_set[$x]['quantity'] = $r_product_set->quantity;
					$rdata_product_set[$x]['image'] = $r_product_set->image;
					$rdata_product_set[$x]['sub_name'] = $r_product_set->sub_name;
					$rdata_product_set[$x]['details'] = $r_product_set->details;
					$rdata_product_set[$x]['image'] = $r_product_set->image;
					$rdata_product_set[$x]['credit'] = $r_product_set->credit;
					$rdata_product_set[$x]['product_page_link'] = $r_product_set->product_page_link;
					if($rdata_product_set[$x]['image'] == "") $rdata_product_set[$x]['image'] = "no-image.jpg";

							###############################################
							$res_product_history = self::$database->query("SELECT amount FROM product_price_history WHERE currency='".$rdata[$i]['currency_id']."' AND product_id='".$r_product_set->id."' ORDER BY date DESC LIMIT 1");
							if($res_product_history->num_rows > 0)
							{
								while ($r_product_history = $res_product_history->fetch_object())
								{
									$rdata_product_set[$x]['amount'] = $r_product_history->amount;
								}				
							}					
							###############################################

											

					$x++;
				}	
			}				

			$return_data["result_data"] = $rdata;
			$return_data["rdata_product_set"] = $rdata_product_set;
			$return_data["result"] = true; 
			$return_data["msg"] = 'Found!'; 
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
?>