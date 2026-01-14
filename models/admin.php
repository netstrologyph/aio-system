<?php
	class br__admin
	{
		static protected $prefix = '';
		static protected $database = '';
		static protected $url;
		static protected $path;
		static protected $tplPath;
		static protected $validTemplates = array( 'lead', 'admin.update_menu_option_quote_details' );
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
		
		static public function br__update_menu_option_quote_save() 
		{
			$return_data = array();
			$return_data["redirect"] = $_REQUEST["redirect_path"];

			$set_ = "SET 
				price_rounding = '".self::$database->real_escape_string($_REQUEST["price_rounding"])."',
				price_uplifts_silver = '".self::$database->real_escape_string($_REQUEST["price_uplifts_silver"])."',
				quote_accepted = '".self::$database->real_escape_string($_REQUEST["quote_accepted"])."',
				quote_issued = '".self::$database->real_escape_string($_REQUEST["quote_issued"])."',
				quote_rejected = '".self::$database->real_escape_string($_REQUEST["quote_rejected"])."'";
			$res = self::$database->query("UPDATE ".self::$prefix."quote_admin ".$set_." WHERE quote_id='".$_REQUEST["quote_id"]."'");
				
			if($res)
			{
				$return_data["result"] = true; 
				$return_data["msg"] = 'Successfully Saved!'; 

						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save('', 'ADMIN', 'Quote edit options settings updated on quote ID#'.$_REQUEST["quote_id"].'.');
						############### save logs ###############
						#########################################				
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = 'Was not Successfully Saved!'; 
			}
			return $return_data;
		}
		
		static public function br__update_menu_option_save() 
		{
			$return_data = array();
			$return_data["redirect"] = '?page=br__admin&action=update_menu_option';
			$res = self::$database->query("SELECT id FROM admin WHERE customer_id='".$_SESSION["br__customer_id"]."' LIMIT 1");

			if($_REQUEST["vat_registered"] == 1) $vat_registered_val = "YES";
			else $vat_registered_val = "NO";

			if($_REQUEST["vat_inclusive_exclusive"] == 1) $vat_inclusive_exclusive_val = "inclusive";
			else $vat_inclusive_exclusive_val = "exclusive";
			
			$set_ = "SET 
				customer_id = '".$_SESSION["br__customer_id"]."',
				price_rounding = '".self::$database->real_escape_string($_REQUEST["price_rounding"])."',
				price_uplifts_silver = '".self::$database->real_escape_string($_REQUEST["price_uplifts_silver"])."',
				price_uplifts_gold = '".self::$database->real_escape_string($_REQUEST["price_uplifts_gold"])."',
				menu_option1 = '".self::$database->real_escape_string($_REQUEST["menu_option1"])."',
				menu_option2 = '".self::$database->real_escape_string($_REQUEST["menu_option2"])."',
				menu_option3 = '".self::$database->real_escape_string($_REQUEST["menu_option3"])."',
				lead_accept_quote = '".self::$database->real_escape_string($_REQUEST["lead_accept_quote"])."',
				attach_pdf = '".self::$database->real_escape_string($_REQUEST["attach_pdf"])."',
				vat_inclusive_exclusive = '".$vat_inclusive_exclusive_val."',
				vat_registered = '".$vat_registered_val."',
				default_currency = '".self::$database->real_escape_string($_REQUEST["default_currency"])."',
				quote_accepted = '".self::$database->real_escape_string($_REQUEST["quote_accepted"])."',
				quote_issued = '".self::$database->real_escape_string($_REQUEST["quote_issued"])."',
				quote_rejected = '".self::$database->real_escape_string($_REQUEST["quote_rejected"])."',
				twilio_accountSid = '".self::$database->real_escape_string($_REQUEST["twilio_accountSid"])."',
				twilio_apiKeySid = '".self::$database->real_escape_string($_REQUEST["twilio_apiKeySid"])."',
				twilio_apiKeySecret = '".self::$database->real_escape_string($_REQUEST["twilio_apiKeySecret"])."',
				twilio_identity = '".self::$database->real_escape_string($_REQUEST["twilio_identity"])."',
				twilio_twimlAppSid = '".self::$database->real_escape_string($_REQUEST["twilio_twimlAppSid"])."',
				twilio_callerId = '".self::$database->real_escape_string($_REQUEST["twilio_callerId"])."'";
			
			if($res->num_rows > 0)
			{
				$res = self::$database->query("UPDATE ".self::$prefix."admin ".$set_." WHERE customer_id='".$_SESSION["br__customer_id"]."'");
			}
			else
			{
				$res = self::$database->query("INSERT INTO ".self::$prefix."admin ".$set_);
			}
			
			if($res)
			{
						#########################################
						############### save logs ###############
						$log_ = new br__logs();
						$log_->br__set_db(self::$database);	
						$log_->br__save('', 'ADMIN', 'Updated quote menu option.');
						############### save logs ###############
						#########################################

				$return_data["result"] = true; 
				$return_data["msg"] = 'Successfully Saved!'; 
			}
			else
			{
				$return_data["result"] = false; 
				$return_data["msg"] = "INSERT INTO ".self::$prefix."admin ".$set_; //'Was not Successfully Saved!'; 
			}
			return $return_data;
		}


		static public function br__update_menu_option_get_details()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$res = self::$database->query("SELECT * FROM admin WHERE customer_id='".$_SESSION["br__customer_id"]."' LIMIT 1");
			
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['lead_accept_quote'] = $r->lead_accept_quote;
					$rdata[$i]['attach_pdf'] = $r->attach_pdf;

					$rdata[$i]['price_rounding'] = $r->price_rounding;
					$rdata[$i]['price_uplifts_silver'] = $r->price_uplifts_silver;
					$rdata[$i]['price_uplifts_gold'] = $r->price_uplifts_gold;
					
					$rdata[$i]['menu_option1'] = $r->menu_option1;
					$rdata[$i]['menu_option2'] = $r->menu_option2;
					$rdata[$i]['menu_option3'] = $r->menu_option3;

					$rdata[$i]['quote_accepted'] = $r->quote_accepted;
					$rdata[$i]['quote_issued'] = $r->quote_issued;
					$rdata[$i]['quote_rejected'] = $r->quote_rejected;

					$rdata[$i]['default_currency'] = $r->default_currency;

					$rdata[$i]['vat_inclusive_exclusive'] = $r->vat_inclusive_exclusive;
					$rdata[$i]['vat_registered'] = $r->vat_registered;

					$rdata[$i]['twilio_accountSid'] = $r->twilio_accountSid;
					$rdata[$i]['twilio_apiKeySid'] = $r->twilio_apiKeySid;
					$rdata[$i]['twilio_apiKeySecret'] = $r->twilio_apiKeySecret;
					$rdata[$i]['twilio_identity'] = $r->twilio_identity;
					$rdata[$i]['twilio_twimlAppSid'] = $r->twilio_twimlAppSid;
					$rdata[$i]['twilio_callerId'] = $r->twilio_callerId;
					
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
		
		
		static public function br__update_menu_option_get_quote_details()
		{
			$return_data = array();
			$return_data["redirect"] = '';
			$template = 'admin.update_menu_option_quote_details';
			$res = self::$database->query("SELECT * FROM quote_admin WHERE quote_id='".$_REQUEST["id"]."' LIMIT 1");
			
			if($res->num_rows > 0)
			{
				$rdata = array();
				$i = 0;
				while ($r = $res->fetch_object())
				{
					$rdata[$i]['lead_accept_quote'] = $r->lead_accept_quote;
					$rdata[$i]['attach_pdf'] = $r->attach_pdf;
										
					$rdata[$i]['price_rounding'] = $r->price_rounding;
					$rdata[$i]['price_uplifts_silver'] = $r->price_uplifts_silver;
					$rdata[$i]['price_uplifts_gold'] = $r->price_uplifts_gold;

					$rdata[$i]['quote_accepted'] = $r->quote_accepted;
					$rdata[$i]['quote_issued'] = $r->quote_issued;
					$rdata[$i]['quote_rejected'] = $r->quote_rejected;
					
					$res2 = self::$database->query("SELECT menu_option1, menu_option2, menu_option3 FROM admin WHERE customer_id='".$_SESSION["br__customer_id"]."' LIMIT 1");
					if($res2->num_rows > 0)
					{
						while ($r2 = $res2->fetch_object())
						{
							$rdata[$i]['menu_option1'] = $r2->menu_option1;
							$rdata[$i]['menu_option2'] = $r2->menu_option2;
							$rdata[$i]['menu_option3'] = $r2->menu_option3;
						}
					}					
					
					$i++;
				}				
				$return_data["result_data"] = $rdata;
				$return_data["result"] = true; 
				$tplData = $return_data;
				$return_data["msg"] = self::renderTpl( $tplData, $template ) ;; 
			}
			else
			{
				$return_data["result"] = false; 
				$tplData = $return_data;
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
