<?php
	class br__n7 
	{
		static protected $prefix = '';
		static protected $database = '';
		static protected $url;
		static protected $path;
		static protected $tplPath;
		static protected $validTemplates = array( 'br__n7' );
		static protected $defaultTemplate = 'br__n7';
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
		 

		####################################################
		################## custom page  ####################
		####################################################
		static public function br__n7_a1_custompage_get_details()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$rdata = array();
			$rdata_nav = array();

			$res = self::$database->query("SELECT * FROM page_contents WHERE customer_id='".self::$database->real_escape_string($_REQUEST["cid"])."' AND page_id='".self::$database->real_escape_string($_REQUEST["pid"])."' ORDER BY asc_order_list ASC");

			if($res->num_rows > 0)
			{
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['asc_order_list'] = $r->asc_order_list;
					$rdata[$i]['customer_id'] = $r->customer_id;
					$rdata[$i]['name'] = $r->name;
					$rdata[$i]['asc_order'] = $r->asc_order;
					$rdata[$i]['content_data'] = $r->content_data;
					$rdata[$i]['page_id'] = $r->page_id;
					$i++;
				}
			}
				$res3 = self::$database->query("SELECT name, nav_id FROM pages WHERE id='".self::$database->real_escape_string($_REQUEST["pid"])."' LIMIT 1");
				if($res3->num_rows > 0) 
				{
					while ($r3 = $res3->fetch_object())
					{
						$page_nav_id = $r3->nav_id;
						$page_name = $r3->name;
					}
				}

				$res4 = self::$database->query("SELECT n.id, n.name, n.customer_id, p.id as page_id FROM navigation_menu n, pages p WHERE n.id=p.nav_id AND n.customer_id='".self::$database->real_escape_string($_REQUEST["cid"])."' ORDER BY n.asc_order_list ASC");
				if($res4->num_rows > 0)
				{
					$i = 0;
					while ($r4 = $res4->fetch_object())
					{
						$rdata_nav[$i]['id'] = $r4->id;
						$rdata_nav[$i]['customer_id'] = $r4->customer_id;
						$rdata_nav[$i]['name'] = $r4->name;
						$rdata_nav[$i]['page_id'] = $r4->page_id;
						$i++;
					}
				}

				$return_data["result_page_name"] = $page_name;

				$return_data["result_data"] = $rdata;
				$return_data["result_nav"] = $rdata_nav;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 			
			return $return_data;				
		}
		####################################################
		################## end #############################
		####################################################


		####################################################
		################## page contents/rows ##############
		####################################################
		static public function br__content__save() 
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$set_ = "SET 
				customer_id = '".$_SESSION["br__customer_id"]."',
				page_id = '".self::$database->real_escape_string($_REQUEST["page_id"])."',
				name = '".self::$database->real_escape_string($_REQUEST["br__question_content"])."'";
			
				self::$database->query("INSERT INTO ".self::$prefix."page_contents ".$set_);
				$return_data["result"] = true; 
				$return_data["msg"] = 'Successfully Saved!'; 

			return $return_data;
		}

		static public function br__n7__a1__content__delete()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if(isset($_REQUEST["id"]))
			{
				self::$database->query("DELETE FROM ".self::$prefix."page_contents WHERE id='".self::$database->real_escape_string($_REQUEST["id"])."' AND customer_id='".$_SESSION["br__customer_id"]."'");
				$return_data["result"] = true; 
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

		static public function br__n7__a1__content__sort()
		{
			$ids = $_REQUEST['ids'];
			$arr = explode(',',$ids);
			for($i=1;$i<=count($arr);$i++)
			{
				if($arr[$i-1] <> "undefined") { self::$database->query("UPDATE page_contents SET asc_order_list = ".$i." WHERE id = ".$arr[$i-1]); }
			}
		}

		static public function br__n7__a1__content__save_all_changes()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT id FROM page_contents WHERE customer_id='".$_SESSION["br__customer_id"]."' ORDER BY asc_order_list ASC");
			
			if($res->num_rows > 0)
			{
					$rdata = array();
					$i = 0;
					while ($r = $res->fetch_object())
					{
						self::$database->query("UPDATE ".self::$prefix."page_contents SET name='".self::$database->real_escape_string($_REQUEST["br__question_content".$r->id])."', content_data='".self::$database->real_escape_string($_REQUEST["br__content_data".$r->id])."' WHERE id='".$r->id."'");
						$i++;
					}

				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'You changes has been successfully saved!'; 
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;	
		}			

		static public function br__n7_a1_content_get_details()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$rdata = array();
			$rdata2 = array();

			$res = self::$database->query("SELECT * FROM page_contents WHERE customer_id='".$_SESSION["br__customer_id"]."' AND page_id='".self::$database->real_escape_string($_REQUEST["pid"])."' ORDER BY asc_order_list ASC");

			if($res->num_rows > 0)
			{
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['asc_order_list'] = $r->asc_order_list;
					$rdata[$i]['customer_id'] = $r->customer_id;
					$rdata[$i]['name'] = $r->name;
					$rdata[$i]['asc_order'] = $r->asc_order;
					$rdata[$i]['content_data'] = $r->content_data;

					$i++;
				}

				$res3 = self::$database->query("SELECT name FROM pages WHERE id='".self::$database->real_escape_string($_REQUEST["pid"])."' LIMIT 1");
				if($res3->num_rows > 0) 
				{
					while ($r3 = $res3->fetch_object())
					{
						$page_name = $r3->name;
					}
				}

				$return_data["result_page_name"] = $page_name;
				$return_data["result_data"] = $rdata;
				$return_data["result_options"] = $rdata2;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 
			}
			return $return_data;				
		}			
		####################################################
		################## end #############################
		####################################################
			


		####################################################
		################## nav #############################
		####################################################
		static public function br__save() 
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$set_ = "SET 
				customer_id = '".$_SESSION["br__customer_id"]."',
				name = '".self::$database->real_escape_string($_REQUEST["br__question_content"])."'";
			
				self::$database->query("INSERT INTO ".self::$prefix."navigation_menu ".$set_);
				$return_data["result"] = true; 
				$return_data["msg"] = 'Successfully Saved!'; 

			return $return_data;
		}

		static public function br__n7__a1__delete()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if(isset($_REQUEST["id"]))
			{
				self::$database->query("DELETE FROM ".self::$prefix."navigation_menu WHERE id='".self::$database->real_escape_string($_REQUEST["id"])."' AND customer_id='".$_SESSION["br__customer_id"]."'");
				$return_data["result"] = true; 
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

		static public function br__n7__a1__sort()
		{
			$ids = $_REQUEST['ids'];
			$arr = explode(',',$ids);
			for($i=1;$i<=count($arr);$i++)
			{
				if($arr[$i-1] <> "undefined") { self::$database->query("UPDATE navigation_menu SET asc_order_list = ".$i." WHERE id = ".$arr[$i-1]); }
			}
		}

		static public function br__n7__a1__save_all_changes()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT id FROM navigation_menu WHERE customer_id='".$_SESSION["br__customer_id"]."' ORDER BY asc_order_list ASC");
			
			if($res->num_rows > 0)
			{
					$rdata = array();
					$i = 0;
					while ($r = $res->fetch_object())
					{
						self::$database->query("UPDATE ".self::$prefix."navigation_menu SET name='".self::$database->real_escape_string($_REQUEST["br__question_content".$r->id])."' WHERE id='".$r->id."'");
						$i++;
					}

				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'You changes has been successfully saved!'; 
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;	
		}			

		static public function br__n7_a1_get_details()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$rdata = array();
			$rdata2 = array();

			$res = self::$database->query("SELECT * FROM navigation_menu WHERE customer_id='".$_SESSION["br__customer_id"]."' ORDER BY asc_order_list ASC");

			if($res->num_rows > 0)
			{
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['asc_order_list'] = $r->asc_order_list;
					$rdata[$i]['customer_id'] = $r->customer_id;
					$rdata[$i]['name'] = $r->name;
					$rdata[$i]['asc_order'] = $r->asc_order;
					$i++;
				}
				
				$return_data["result_data"] = $rdata;
				$return_data["result_options"] = $rdata2;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 
			}
			return $return_data;				
		}			
		####################################################
		################## end #############################
		####################################################
			


		####################################################
		################## pages ###########################
		####################################################
		static public function br__pages__save() 
		{
			$return_data = array();
			$return_data["redirect"] = '';
			
			$set_ = "SET 
				customer_id = '".$_SESSION["br__customer_id"]."',
				name = '".self::$database->real_escape_string($_REQUEST["br__question_content"])."',
				nav_id = '".self::$database->real_escape_string($_REQUEST["nav_id"])."'";
				self::$database->query("INSERT INTO ".self::$prefix."pages ".$set_);
				$return_data["result"] = true; 
				$return_data["msg"] = 'Successfully Saved!'; 

			return $return_data;
		}


		static public function br__n7__a1__pages__delete()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			if(isset($_REQUEST["id"]))
			{
				self::$database->query("DELETE FROM ".self::$prefix."pages WHERE id='".self::$database->real_escape_string($_REQUEST["id"])."' AND customer_id='".$_SESSION["br__customer_id"]."'");
				$return_data["result"] = true; 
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

		static public function br__n7__a1__pages__sort()
		{
			$ids = $_REQUEST['ids'];
			$arr = explode(',',$ids);
			for($i=1;$i<=count($arr);$i++)
			{
				if($arr[$i-1] <> "undefined") { self::$database->query("UPDATE pages SET asc_order_list = ".$i." WHERE id = ".$arr[$i-1]); }
			}
		}


		static public function br__n7__a1__pages__save_all_changes()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT id FROM pages WHERE customer_id='".$_SESSION["br__customer_id"]."' ORDER BY asc_order_list ASC");
			
			if($res->num_rows > 0)
			{
					$rdata = array();
					$i = 0;
					while ($r = $res->fetch_object())
					{
						self::$database->query("UPDATE ".self::$prefix."pages SET name='".self::$database->real_escape_string($_REQUEST["br__question_content".$r->id])."', nav_id='".self::$database->real_escape_string($_REQUEST["br__nav_id".$r->id])."' WHERE id='".$r->id."'");
						$i++;
					}

				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'You changes has been successfully saved!'; 
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Not found!'; 
			}
			return $return_data;	
		}


		static public function br__n7_a1_pages_get_details()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$rdata = array();
			$rdata2 = array();

			$res = self::$database->query("SELECT * FROM pages WHERE customer_id='".$_SESSION["br__customer_id"]."' ORDER BY asc_order_list ASC");

			if($res->num_rows > 0)
			{
				$i = 0;

				$res2 = self::$database->query("SELECT id, name FROM navigation_menu WHERE customer_id='".$_SESSION["br__customer_id"]."' ORDER BY asc_order_list ASC");
				if($res2->num_rows > 0)
				{
					while ($r2 = $res2->fetch_object())
					{
						$return_data["result_options"] .= '
							<option value="'.$r2->id.'">'.$r2->name.'</option>			
						';
					}
				}

				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['asc_order_list'] = $r->asc_order_list;
					$rdata[$i]['customer_id'] = $r->customer_id;
					$rdata[$i]['name'] = $r->name;
					$rdata[$i]['asc_order'] = $r->asc_order;
					$rdata[$i]['nav_id'] = $r->nav_id;
					$res3 = self::$database->query("SELECT id, name FROM navigation_menu WHERE id='".$r->nav_id."' LIMIT 1");
					if($res3->num_rows > 0) 
					{
						while ($r3 = $res3->fetch_object())
						{
							$rdata[$i]["nav_selected_option"] = "<option value='".$r3->id."'>".$r3->name."</option>";
						}
					}
					else
					{
						$rdata[$i]["nav_selected_option"] = "<option>No Selected Menu</option>";
					}
					$i++;
				}

				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$return_data["msg"] = 'Found!'; 
			}
			return $return_data;				
		}	
		####################################################
		################## end #############################
		####################################################



		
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
