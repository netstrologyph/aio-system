<?php
	class br__logs
	{
		static protected $prefix = '';
		static protected $database = '';
		static protected $url;
		static protected $path; 
		static protected $tplPath;
		static protected $validTemplates = array( 'logs.report');
		static protected $defaultTemplate = 'logs.report';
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
		
		static public function br__get_selected_details($t)
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT q.id, q.quote_id, q.customer_id, u.first_name, u.last_name, q.type, q.notes, q.date FROM quote_activity q, users_details u WHERE q.customer_id=u.id AND q.id='".self::$database->real_escape_string($_REQUEST["lid"])."' LIMIT 1");
			
			if($res->num_rows > 0) 
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['id'] = $r->id;
					$rdata[$i]['quote_id'] = $r->quote_id;
					$rdata[$i]['customer_id'] = $r->customer_id;
					$rdata[$i]['customer_name'] = $r->first_name." ".$r->last_name;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['notes'] = $r->notes;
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
			$template = $t;
			$return_data["msg"] = self::renderTpl( $return_data, $template ) ;
			return $return_data;			
		}
		
		static public function br__save($action_id, $type, $notes)
		{
			$return_data = array();
			$return_data["redirect"] = '';

			$set_ = "SET 
				quote_id = '".$action_id."',
				customer_id = '".$_SESSION["br__customer_id"]."',
				type = '".$type."',
				notes = '".$notes."'";
			
			if($_SESSION["br__customer_id"] == "")
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Session Expired!'; 
				$res = false;
			}
			elseif($type == "")
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Missing Type!'; 
				$res = false;
			}
			elseif($notes == "")
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Missing Notes!'; 
				$res = false;
			}
			else
			{
				$res = self::$database->query("INSERT INTO ".self::$prefix."quote_activity ".$set_);
				if($res)
				{
					$return_data["result"] = true; 
					$return_data["msg"] = self::$database->insert_id; 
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
			$return_data = array();
			$return_data["redirect"] = '';
			
			$search_query = "q.customer_id=u.id";
			$search_query_max = "";

			if($_REQUEST["br__keyword"] <> "")
			{
				$search_query .= " AND (u.email = '".self::$database->real_escape_string($_REQUEST["br__keyword"])."' OR q.customer_id = '".self::$database->real_escape_string($_REQUEST["br__keyword"])."')";
				$search_query_max = $search_query;
			}
			if($_REQUEST["br__type"] <> "")
			{
				$search_query .= " AND (q.type = '".self::$database->real_escape_string($_REQUEST["br__type"])."')";
			}	
			if($_REQUEST["br__date1"] <> "" && $_REQUEST["br__date2"] <> "")
			{
				$search_query .= " AND (q.date >= '".self::$database->real_escape_string($_REQUEST["br__date1"])."' AND q.date <= '".self::$database->real_escape_string($_REQUEST["br__date2"])."')";
			}
			if($search_query <> "") { $search_query = "WHERE ".$search_query; }

			//START: assigning variables
			$maxp = 30 ;
			$max = $_REQUEST["max"];
			$p = $_REQUEST["p"]; if(!isset($p)) $p = 1 ;
			$set = ($p-1)*$maxp ;
			//ENDED: assigning variables

			if($max == "")
			{
				$res_max = self::$database->query("SELECT q.id, q.quote_id, q.customer_id, u.first_name, u.last_name, q.type, q.notes, q.date FROM quote_activity q, users_details u ".$search_query." order by q.date DESC");
				$max = $res_max->num_rows;
			}

			$res = self::$database->query("SELECT q.id, q.quote_id, q.customer_id, u.first_name, u.last_name, q.type, q.notes, q.date FROM quote_activity q, users_details u ".$search_query." order by q.date DESC LIMIT $set, $maxp");

			//START: get link page
			$return_data["MAX"] = $max;
			$p2 = $p * $maxp ;
			if ($p == 1) $p1 = 1 ; 
			else $p1 = $p2 - $maxp + 1 ;
			if ($p2 > $max) $p2 = $max ;
			if ($p > 1) $return_data["PREVIOUS"] = '?page=br__logs&action=report&max='.$max.'&p='.($p-1).'&br__keyword='.$_REQUEST["br__keyword"].'&br__type='.$_REQUEST["br__type"].'&br__date1='.$_REQUEST["br__date1"].'&br__date2='.$_REQUEST["br__date2"];
			if ($p2 != $max) 
			{ 
				if (round($max / $maxp) > $p-0.5) $return_data["NEXT"] = '?page=br__logs&action=report&max='.$max.'&p='.($p + 1).'&br__keyword='.$_REQUEST["br__keyword"].'&br__type='.$_REQUEST["br__type"].'&br__date1='.$_REQUEST["br__date1"].'&br__date2='.$_REQUEST["br__date2"];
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
					$rdata[$i]['quote_id'] = $r->quote_id;
					$rdata[$i]['customer_id'] = $r->customer_id;
					$rdata[$i]['customer_name'] = $r->first_name." ".$r->last_name;
					$rdata[$i]['type'] = $r->type;
					$rdata[$i]['notes'] = $r->notes;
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
