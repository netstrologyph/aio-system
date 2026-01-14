<?php
		static public function br__login()
		{
			$template = 'login';
			$tplData  = null;
			echo self::renderTpl( $tplData, $template ) ;	
		}
		static public function br__terms()
		{
			$template = 'terms';
			$tplData  = null;
			echo self::renderTpl( $tplData, $template ) ;	
		}
		static public function br__dashboard_page()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__dashboard();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'dashboard';
			$tplData  = $profile->br__get_details();
			echo self::renderTpl( $tplData, $template ) ;
		}	
		static public function br__privacy()
		{
			$template = 'privacy';
			$tplData  = null;
			echo self::renderTpl( $tplData, $template ) ;	
		}
		static public function br__home_page()
		{
			$template = 'index';
			$tplData  = null;
			echo self::renderTpl( $tplData, $template ) ;	
		}	
		static public function br__home()
		{
			$template = 'home';
			$tplData  = null;
			echo self::renderTpl( $tplData, $template ) ;			
		}
												
?>