<?php
		static public function br__checkout()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__billing();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			if($_REQUEST["mode"]=="logged") 'billing.checkout.logged';
			else $template = 'billing.checkout';
			$tplData  = $profile->br__checkout();
			echo self::renderTpl( $tplData, $template ) ;
		}

		static public function br__checkout_charge()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__billing();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			if($_REQUEST["mode"]=="logged") $template = 'billing.checkout.pay.logged';
			else $template = 'billing.checkout.pay';
			$tplData  = $profile->br__checkout_charge();
			echo self::renderTpl( $tplData, $template ) ;
		}

		static public function br__checkout_sucess()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__billing();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'billing.checkout.success';
			$tplData  = $profile->br__checkout_success();
			echo self::renderTpl( $tplData, $template ) ;
		}

		static public function br__transactions()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__billing();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'billing.transactions';
			$tplData  = $profile->br__get_transactions();
			echo self::renderTpl( $tplData, $template ) ;
		}

		static public function br__currency()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__billing();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();

			if($_REQUEST["id"] <> "") {
				$template = 'billing.currency.id';
				$tplData  = $profile->br__get_currency();
				$res_ = self::renderTpl( $tplData, $template ) ;
				self::passBack( $tplData["result"], $res_, $tplData["redirect"] );
			}	
			else 
			{
				$template = 'billing.currency';
				$tplData  = $profile->br__get_currency();
				echo self::renderTpl( $tplData, $template ) ;
			}	
		}

static public function br__services_admin()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__billing();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();

			if($_REQUEST["id"] <> "") 
			{
				if($_REQUEST["s_action"] == "product-login-manager-edit")
				{
					$template = 'billing.services_app_login_edit';
					$tplData  = $profile->br__get_product_login_manager();
					$res_ = self::renderTpl( $tplData, $template );
					self::passBack( $tplData["result"], $res_, $tplData["redirect"] );
				}					
				elseif($_REQUEST["s_action"] == "product-login-manager")
				{
					$template = 'billing.services-admin.product-login-manager';
					$tplData  = $profile->br__get_product_login_manager();
					$res_ = self::renderTpl( $tplData, $template );
					self::passBack( $tplData["result"], $res_, $tplData["redirect"] );
				}				
				elseif($_REQUEST["s_action"] == "currency")
				{
					$template = 'billing.services-admin.currency';
					$tplData  = $profile->br__get_product_price_history();
					$res_ = self::renderTpl( $tplData, $template );
					self::passBack( $tplData["result"], $res_, $tplData["redirect"] );
				}
				else
				{
					$template = 'billing.services-admin.id';
					$tplData  = $profile->br__get_services_admin();
					$res_ = self::renderTpl( $tplData, $template );
					self::passBack( $tplData["result"], $res_, $tplData["redirect"] );
				}
			}	
			else 
			{
				$template = 'billing.services-admin';
				$tplData  = $profile->br__get_services_admin();
				echo self::renderTpl( $tplData, $template );
			}	
		}

		static public function br__my_products_services()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__billing();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'billing.my-products-services';
			$tplData  = $profile->br__get_my_products_services();
			echo self::renderTpl( $tplData, $template ) ;
		}

		static public function br__subscription_cronjob()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__billing();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			$profile->br__subscription_cronjob();
			die();
		}

		static public function br__add_monthly_free_credit()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__billing();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			$profile->br__add_monthly_free_credit();
			die();
		}

		static public function br__services()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__billing();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();

			if($_REQUEST["mode"] == "logged") $template = 'billing.services.logged';
			else $template = 'billing.services';
			$tplData  = $profile->br__get_services();
			echo self::renderTpl( $tplData, $template ) ;
		}														


?>