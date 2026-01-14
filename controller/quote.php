<?php
	
		static public function br__quote_update_answers()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__quote();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__answers__edit();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__quote_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__quote();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__quote_delete_confirmed_selected_account()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__quote();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__delete_confirmed_selected_account();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__quote_delete_selected_account()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__quote();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__get_selected_delete_details();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__quote_report_selected()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__quote();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'quote.report.selected';
			$tplData  = $profile->br__get_details_selected();

			echo self::renderTpl( $tplData, $template ) ;
		}	

		static public function br__quote_report()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__quote();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'quote.report';
			$tplData  = $profile->br__get_details();

			echo self::renderTpl( $tplData, $template ) ;
		}


		static public function br__quote_info()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__quote();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			if($_REQUEST["type"] == "PDF") 
			{
									#########################################
									############### save logs ###############
									$log_ = new br__logs();
									$log_->br__set_db(self::$database_obj);	
									$log_->br__save($_REQUEST["id"], 'QUOTE', 'Quote ID#'.$_REQUEST["id"].' viewed in PDF.');
									############### save logs ###############
									#########################################

				if($_REQUEST["v"]=="1.1") $template = 'quote.info.pdf.1.1';
				else $template = 'quote.info.pdf';
			} 
			elseif($_REQUEST["mode"] == "view") 
			{
									#########################################
									############### save logs ###############
									$log_ = new br__logs();
									$log_->br__set_db(self::$database_obj);	
									$log_->br__save($_REQUEST["id"], 'QUOTE', 'Quote ID#'.$_REQUEST["id"].' has been viewed via online quote page with an IP #'.$_SERVER['REMOTE_ADDR'].'.');
									############### save logs ###############
									#########################################

				$template = 'quote.info.view';
			} 
			else
			{
									#########################################
									############### save logs ###############
									$log_ = new br__logs();
									$log_->br__set_db(self::$database_obj);	
									$log_->br__save($_REQUEST["id"], 'QUOTE', 'Quote ID#'.$_REQUEST["id"].' viewed.');
									############### save logs ###############
									#########################################

				$template = 'quote.info';
			}	

			$tplData  = $profile->br__get_info();
			echo self::renderTpl( $tplData, $template ) ;
		}	

		static public function br__quote_activity()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__quote();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__get_quote_activity();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	

		static public function br__quote_comments()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__quote();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__get_quote_comments();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	

		static public function br__quote_add_comments()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__quote();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__get_quote_add_comments();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	

		static public function br__send_email()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__quote();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__send_email();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	

		static public function br__quote_update_status()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__quote();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			$profile->br__update_status();
			
			$return_data = array();
			$template = 'quote.info';
			$tplData  = $profile->br__get_info();
			echo self::renderTpl( $tplData, $template ) ;
		}

		static public function br__quote_update_reference()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__quote();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			$profile->br__update_reference();
			
			$return_data = array();
			$template = 'quote.info';
			$tplData  = $profile->br__get_info();
			echo self::renderTpl( $tplData, $template ) ;
		}	

		static public function br__quote_update_discount_price()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__quote();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__quote_update_discount_price();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__quote_new__search()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__quote();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__quote_new__search();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );	
		}

		static public function br__quote_email__list()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__quote();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$template = 'email-template.list';
			$tplData  = $profile->br__email_template_list();
			
			echo self::renderTpl( $tplData, $template ) ;	
		}

		static public function br__get_selected_email_template_delete()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__quote();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__get_selected_email_template('delete');

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__email_template_delete()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__quote();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__email_template_delete();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}


		static public function br__get_selected_email_template_edit()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__quote();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__get_selected_email_template('edit');

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__get_selected_email_template_edit_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__quote();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__get_selected_email_template_edit_save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__email_template_add()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__quote();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__email_template_add();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__quote_page()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$template = 'quote';
			$tplData  = null;
			
			$items = new br__quote();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$tplData = $items->br__get_lead_options();

			echo self::renderTpl( $tplData, $template ) ;		
		}		
																																											
?>