<?php
		static public function br__customer_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__customer();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	

		static public function br__customer_confirm_email_submit()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__customer();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$template = 'customer.email.confirm';
			$tplData = $items->confirm_email_submit();
			echo self::renderTpl( $tplData, $template ) ;
		}

		static public function br__customer_resetpass_form()
		{
			$template = 'customer.resetpass.form';
			$tplData  = null;
			echo self::renderTpl( $tplData, $template ) ;		
		}

		static public function br__customer_resetpass_form_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__customer();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->resetpass_form_save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__customer_resetpass()
		{
			$template = 'customer.resetpass';
			$tplData  = null;
			echo self::renderTpl( $tplData, $template ) ;		
		}

		static public function br__customer_resetpass_submit()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__customer();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->resetpass_submit();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	

		static public function br__customer_manager_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__customer();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__customer_manager_save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function customer_manager_my_users_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__customer();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__customer_manager_my_users_save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	

		static public function br__customer_manager__save_all_changes()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__customer();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__save_all_changes();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	

		static public function br__customer_manager()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__customer();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$template = 'customer.list';
			$tplData  = $profile->br__get_details();
			
			echo self::renderTpl( $tplData, $template ) ;	
		}	

		static public function br__customer_manager__upload_logo()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__customer();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__upload_logo();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__customer_manager__upload_bg()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__customer();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__upload_bg();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__customer_save_quote_bg_color()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__customer();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__save_quote_bg_color();
		}	

		static public function br__customer_selected_permission()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__customer();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__get_selected_permission_details();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__customer_auto_login()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__customer();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__auto_login();
		}

		static public function br__customer_login()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__customer();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__login();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function export_to_csv()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__customer();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->export_to_csv();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__customer_delete_confirmed_selected_account()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__customer();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__delete_confirmed_selected_account();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__customer_delete_selected_account()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__customer();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__get_selected_delete_details();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__customer_selected_account()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__customer();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__get_selected_details();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__customer_myaccount()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__customer();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'customer.myaccount';
			$tplData  = $profile->br__get_selected_details();
			echo self::renderTpl( $tplData, $template ) ;
		}	

		static public function br__customer_generate_settings()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__customer();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'customer.general_settings';
			$tplData  = $profile->br__get_general_settings();
			echo self::renderTpl( $tplData, $template ) ;
		}

		
		static public function br__customer_myusers()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__customer();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'customer.addon.list';
			$tplData  = $profile->br__customer_myusers();
			echo self::renderTpl( $tplData, $template ) ;
		}

		static public function br__customer_security()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__customer();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'customer.security';
			$tplData  = $profile->br__change_password();
			echo self::renderTpl( $tplData, $template ) ;
		}

		static public function br__customer_selected_account_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__customer();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->myaccount_selected_save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__customer_myaccount_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__customer();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->myaccount_save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	

		static public function confirm_email_resend_submit()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__customer();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->confirm_email_resend_submit();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__lead_export_to_csv()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__lead();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->export_to_csv();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__customer_logout()
		{
			session_unset();
			session_destroy();	
			if(@$_REQUEST["r"] == "reset") header("location: ?page=br__customer_page&action=resetpass");
			else header("location: https://portal.ndm.one/?page=br__login");
		}	

		static public function br__customer_page()
		{
			$template = 'customer';
			$tplData  = null;
			echo self::renderTpl( $tplData, $template ) ;		
		}																																								
		static public function br__customer_details_page()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__customer();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'customer.details';
			$tplData  = $profile->br__get_details();
			echo self::renderTpl( $tplData, $template ) ;
		}						
?>