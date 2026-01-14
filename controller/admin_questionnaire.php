<?php

		static public function br__admin_questionnaire_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__admin_questionnaire();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__admin_questionnaire()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$template = 'admin.questionnaire';
			$tplData  = $profile->br__get_details();
			
			echo self::renderTpl( $tplData, $template ) ;	
		}
		static public function br__admin_questionnaire_sort()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$tplData  = $profile->br__admin_sort();
		}	
		static public function br__admin_reset_to_default()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__reset_to_default();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );		
		}
		static public function br__admin_questionnaire_answers()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__get_answers();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );			
		}
		static public function br__admin_questionnaire_answers_add()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__get_answers_add();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__admin_questionnaire_answers_add_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_add_save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );			
		}	
		static public function br__admin_questionnaire_answers_update()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_update();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );			
		}
		static public function br__admin_questionnaire_lead_report()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'admin.questionnaire.lead.report';
			$tplData  = $profile->br__questionnaire_lead_report();
			
			echo self::renderTpl( $tplData, $template ) ;	
		}
		static public function br__admin_questionnaire_quote_questionnaire()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'admin.questionnaire.quote.report';
			$tplData  = $profile->br__questionnaire_quote_report();
			
			echo self::renderTpl( $tplData, $template ) ;	
		}
		static public function br__admin_questionnaire_answers_update__move()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__questionnaire_answers_update__move();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__admin_questionnaire_quote_questionnaire_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__questionnaire_quote_save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__admin_questionnaire_answers_add__add_option()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_add__add_option();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__admin_questionnaire_answers_add__delete_option()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_add__delete_option();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__admin_questionnaire_answers_add__add_option_new()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_add__add_option_new();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__admin_questionnaire_answers_update__add_option()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_update__add_option();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__admin_questionnaire_answers_update__delete_option()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_update__delete_option();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__admin_questionnaire_answers_update__add_option_new()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_update__add_option_new();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__admin_questionnaire_answers_update__save_all_changes()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_update__save_all_changes();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__admin_quote_answers()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__admin_questionnaire();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__get_quote_answers();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__admin_quote_answers_edit()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__admin_questionnaire();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__edit_quote_answers();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__admin_questionnaire_quote_answers_edit()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__admin_questionnaire();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__edit_quote_admin_answers();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__admin_quote_add_questionnaire()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__admin_questionnaire();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__edit_quote_answers__add_new();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__admin_quote_option_add_questionnaire()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__admin_questionnaire();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__edit_quote_questionnaire_option_answers__add_new();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__admin_quote_edit_quote_answers_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__admin_questionnaire();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__edit_quote_answers_save();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__admin_quote_edit_quote_answers_delete()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__admin_questionnaire();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__edit_quote_answers_delete();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__admin_dependants__listing()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__dependants__listing();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__admin_dependants__add_new()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__dependants__add_new();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	

		static public function br__delete_selected_admin_questionnaire()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__delete_selected_admin_questionnaire();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__admin_dependants__delete()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__dependants__delete();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__admin_dependants__show_hide()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__admin_questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__dependants__show_hide();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}																																																												
?>