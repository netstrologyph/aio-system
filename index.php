<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

//error_reporting(E_ALL);
//ini_set('display_errors', 1);

session_start();

if((@$_SESSION["br__account_status"] == "INACTIVE" || @$_SESSION["br__account_status"] == "SUSPENDED") && @$_SESSION["br__type"] <> "ADMIN")
{
	if($_REQUEST["action"] <> "myaccount_save" && $_REQUEST["action"] <> "upload-logo" && $_REQUEST["action"] <> "confirm_email_resend" && $_REQUEST["action"] <> "resetpass" && $_REQUEST["action"] <> "resetpass_submit" && $_REQUEST["action"] <> "resetpass_form" && $_REQUEST["action"] <> "resetpass_form_save" && $_REQUEST["page"] <> "br__terms" && $_REQUEST["page"] <> "br__privacy")    
	{
		if($_REQUEST["action"] <> "br__customer_myaccount") 
		{

			header("location: ?page=br__customer_page&action=br__customer_myaccount");
		}
	}
}

switch(@$_REQUEST["page"])
{
	case "custom": 
		if (!class_exists('br__n7')) require_once("models/n7.php"); 
		break;		
	case "n7": 
		if (!class_exists('br__n7')) require_once("models/n7.php"); 
		break;	
	case "br__billing": 
		if (!class_exists('br__billing')) require_once("models/billing.php"); 
		break;
	case "br__customer_page": 
		if (!class_exists('br__customer')) require_once("models/users.php"); 
		break;
	case "br__admin_questionnaire": 
		if (!class_exists('br__lead')) require_once("models/admin_questionnaire_1.1.php"); 
		break;		
	case "br__group": 
		if (!class_exists('br__group')) require_once("models/group.php"); 
		break;				
	case "br__questionnaire_category": 
		if (!class_exists('br__questionnaire')) require_once("models/questionnaire_category_1.1.php"); 
		break;		
	case "br__questionnaire": 
		if (!class_exists('br__lead')) require_once("models/questionnaire_1.1.php"); 
		break;		
	case "br__lead_page": 
		if (!class_exists('br__lead')) require_once("models/lead.php"); 
		break;
	case "br__quote_page": 
		if (!class_exists('br__quote')) require_once("models/quote.php"); 
		if (!class_exists('FPDF')) require_once("models/fpdf.php"); 
		break;
	case "br__admin": 
		if (!class_exists('br__dashboard')) require_once("models/admin.php"); 
		break;
	case "br__customer_details_page": 
		if (!class_exists('br__customer')) require_once("models/users.php"); 
		break;	
	case "br__dashboard_page": 
		if (!class_exists('br__dashboard')) require_once("models/dashboard.php"); 
		break;	
}

if(@$_REQUEST["action"] == "register-qa" && @$_REQUEST["page"] == "br__quote_page")
{
	require_once("models/questionnaire_1.1.php"); 
}

if (!class_exists('br__logs')) require_once("models/logs.php"); 
	
if (!class_exists( 'Basic_Registration' ) ) :

	class Basic_Registration
	{

		public $post;
		public $wpdb;	
		static protected $prefix = '';
		static protected $database = '';
		static protected $databaseHost = '';
		static protected $portal_setup__redirect_home_to_services = '';
		static protected $databaseUsername = ''; 
		static protected $databasePassword = ''; 
		static protected $database_obj = '';
		static protected $database_connected = false;
		static protected $url;
		static protected $current_user;
		static protected $path;
		static protected $tplPath;
		static protected $validTemplates = array( 'home','dashboard', 'lead', 'customer', 'quote', 'customer.details', 'lead.report', 'quote.report', 'quote.info', 'customer.resetpass', 'customer.resetpass.form', 'customer.myaccount', 'questionnaire', 'questionnaire.update', 'admin.questionnaire', 'questionnaire.answers', 'admin.questionnaire.answers', 'questionnaire.answers.add', 'admin.questionnaire.answers.add', 'questionnaire.lead.report', 'admin.questionnaire.lead.report', 'questionnaire.quote.report', 'admin.questionnaire.quote.report', 'home', 'admin.update_menu_option', 'admin.update_menu_option_quote_details', 'customer.list', 'quote.report.selected', 'quote.info.pdf', 'quote.info.pdf.1.1', 'index', 'customer.email.confirm', 'privacy', 'terms', 'login', 'email-template.list','quote.info.view','logs.report','customer.security','billing.services','billing.checkout','billing.checkout.pay','billing.checkout.pay.frame','billing.checkout.pay.logged','billing.checkout.pay.logged.frame','billing.checkout.success','billing.transactions','billing.currency','billing.currency.id','billing.services-admin','billing.services-admin.id','billing.services-admin.currency','billing.my-products-services','pricing.model','billing.services.logged','billing.checkout.logged','billing.checkout.logged.frame','billing.checkout.frame','billing.checkout.pay.logged','customer.addon.list','customer.general_settings','dependency','dependency.update','billing.services-admin.product-login-manager','lead.task','billing.services_app_login_edit','lead.sent-emails','lead.tasks.list','task.info','group.model','quote.create.public','quote.create.public.lead','quote.create.public.question-answer','quote.create.public.thankyou-page','quote.create.public.email-confirmation','n7','n7-pages','n7-content','n7-page-template','lead.report-mass-email');
		
		static protected $defaultTemplate = 'dashboard';
		private static $instance;

		static public function init() 
		{
			require_once("lib/conf.php");
			$_SESSION["portal_setup__email__sender_default"] = $portal_setup__email__sender_default;
			$_SESSION["portal_setup__email__admin_default"] = $portal_setup__email__admin_default;
			$_SESSION["portal_setup__site_url_setup"] = $portal_setup__site_url_setup;
			$_SESSION["portal_setup__company_name"] = $portal_setup__company_name;
			$_SESSION["portal_setup__subscriber"] = $portal_setup__subscriber;
			self::$portal_setup__redirect_home_to_services = $portal_setup__redirect_home_to_services;
			self::$databaseHost = $databaseHost_;
			self::$databaseUsername = $databaseUsername_;
			self::$databasePassword = $databasePassword_;
			self::$database = $database_;
			self::$url     = '/bs-registration/';
			self::$path    = '';
			self::$tplPath = 'views';
			$process_filter = true;

			if(!isset($_SESSION["br__customer_id"]) && !isset($_REQUEST["action"]))
			{ 
				if(@$_REQUEST["action"] == "login")
				{
					self::br__customer_login();						
				}
				else
				{
					if(@$_REQUEST["page"] == "br__customer_page")
						self::br__customer_page();
					elseif(@$_REQUEST["page"] == "br__terms")
						self::br__terms();
					elseif(@$_REQUEST["page"] == "br__privacy")
						self::br__privacy();
					elseif(@$_REQUEST["page"] == "br__login")
						self::br__login();
					elseif(@$_REQUEST["page"] == "br__billing")
						self::br__services();
					elseif(@$_REQUEST["page"] == "br__zapier")
						self::br__zapier();					
					elseif(@$_REQUEST["page"] == "custom")
						self::br__load_custom_pages();					
					else
					{
							$whitelist = array(
							    '127.0.0.1',
							    '::1'
							);
							if(self::$portal_setup__redirect_home_to_services) 
							{
								if(!in_array($_SERVER['REMOTE_ADDR'], $whitelist)){
								    header("location: ".$_SESSION["portal_setup__site_url_setup"]."/?page=br__billing&currency=USD");
								}
							}	
							self::br__home();
					}		
				}
										

			}
			else
			{

				if(!isset($_SESSION["br__customer_id"]))
				{
					if(@$_REQUEST["action"] <> "login") 
					{
						if(@$_REQUEST["action"] == "save") 
						{
							self::br__customer_save();
							$process_filter = false;
						}	
						elseif(@$_REQUEST["action"] == "register" && @$_REQUEST["page"] == "br__quote_page")
						{
							self::br__quote_create_public();					
						}
						elseif((@$_REQUEST["action"] == "register-lead" OR @$_REQUEST["action"] == "register-lead2") && @$_REQUEST["page"] == "br__quote_page")
						{
							self::br__quote_create_lead_public();					
						}
						elseif(@$_REQUEST["action"] == "register-qa" && @$_REQUEST["page"] == "br__quote_page")
						{
							self::br__quote_create_qa_public();					
						}	
						elseif(@$_REQUEST["action"] == "register-ty-page" && @$_REQUEST["page"] == "br__quote_page")
						{
							self::br__quote_create_ty_page_public();					
						}						
						elseif(@$_REQUEST["action"] == "register-confirm-email" && @$_REQUEST["page"] == "br__quote_page")
						{
							self::br__quote_create_email_confirmation_public();
						}						
						elseif(@$_REQUEST["action"] == "quote-questionnaire-save")
						{
							self::br__questionnaire_quote_questionnaire_save();
						}
						elseif(@$_REQUEST["action"] == "confirm_email") 
						{
							self::br__customer_confirm_email_submit();								
							$process_filter = false;
						}	
						elseif(@$_REQUEST["action"] == "resetpass_form") 
						{
							self::br__customer_resetpass_form();							
							$process_filter = false;
						}	
						elseif(@$_REQUEST["action"] == "resetpass_form_save") 
						{
							self::br__customer_resetpass_form_save();							
							$process_filter = false;
						}	
						elseif(@$_REQUEST["action"] == "resetpass") 
						{
							self::br__customer_resetpass();							
							$process_filter = false;
						}
						elseif(@$_REQUEST["action"] == "resetpass_submit") 
						{
							self::br__customer_resetpass_submit();							
							$process_filter = false;
						}	
						elseif(@$_REQUEST["action"] == "info" && $_REQUEST["mode"] == "view") 
						{
							self::br__quote_info();							
							$process_filter = false;
						}		
						elseif(@$_REQUEST["action"] == "checkout")
						{
							self::br__checkout();
							$process_filter = false;
						}
						elseif(@$_REQUEST["action"] == "success")
						{
							self::br__checkout_sucess();
							$process_filter = false;
						}						
						elseif(@$_REQUEST["action"] == "checkout-charge")
						{
							self::br__checkout_charge();							
							$process_filter = false;
						}		
						elseif(@$_REQUEST["action"] == "subscription-cronjob")
						{
							self::br__subscription_cronjob(); //cronjob: ?page=br__billing&action=subscription-cronjob	 						
							$process_filter = false;
						}	
						elseif(@$_REQUEST["action"] == "add-free-monthly-credit")
						{
							self::br__add_monthly_free_credit(); //cronjob: ?page=br__billing&action=add-free-monthly-credit&scode=ogGM_pzr3yb3W			 				
							$process_filter = false;
						}	
						else
						{
							$whitelist = array(
							    '127.0.0.1',
							    '::1'
							);
							if(self::$portal_setup__redirect_home_to_services) {
								if(!in_array($_SERVER['REMOTE_ADDR'], $whitelist)){
								    header("location: ".$_SESSION["portal_setup__site_url_setup"]."/?page=br__billing&currency=USD");
								}
							}	

							require_once("models/users.php");
							self::br__home();	
							$process_filter = false;
						}
					}

				}

				if($process_filter)
				{
					switch($_REQUEST["page"])
					{
						case "n7": 
							if(@$_REQUEST["action"] == "a1")
								self::br__n7__a1();
							elseif(@$_REQUEST["action"] == "save-all")
								self::br__n7__a1__save_all_changes();	
							elseif(@$_REQUEST["action"] == "sort")
								self::br__n7__a1__sort();	
							elseif(@$_REQUEST["action"] == "delete")
								self::br__n7__a1__delete();	
							elseif(@$_REQUEST["action"] == "save")
								self::br__n7__a1__save();	

							elseif(@$_REQUEST["action"] == "a1-pages")
								self::br__n7__a1__pages();
							elseif(@$_REQUEST["action"] == "save-all-pages")
								self::br__n7__a1__pages__save_all_changes();	
							elseif(@$_REQUEST["action"] == "sort-pages")
								self::br__n7__a1__pages__sort();	
							elseif(@$_REQUEST["action"] == "delete-pages")
								self::br__n7__a1__pages__delete();	
							elseif(@$_REQUEST["action"] == "save-pages")
								self::br__n7__a1__pages__save();	

							elseif(@$_REQUEST["action"] == "a1-content")
								self::br__n7__a1__content();
							elseif(@$_REQUEST["action"] == "save-all-content")
								self::br__n7__a1__content__save_all_changes();	
							elseif(@$_REQUEST["action"] == "sort-content")
								self::br__n7__a1__content__sort();	
							elseif(@$_REQUEST["action"] == "delete-content")
								self::br__n7__a1__content__delete();	
							elseif(@$_REQUEST["action"] == "save-content")
								self::br__n7__a1__content__save();	
							break;							
						case "custom": 
							self::br__load_custom_pages();
							break;	
						case "br__billing": 
							if(@$_REQUEST["action"] == "save")
								self::br__log_save();
							elseif(@$_REQUEST["action"] == "checkout")
								self::br__checkout();
							elseif(@$_REQUEST["action"] == "checkout-charge")
								self::br__checkout_charge();	
							elseif(@$_REQUEST["action"] == "success")
								self::br__checkout_sucess();
							elseif(@$_REQUEST["action"] == "transactions")
								self::br__transactions();
							elseif(@$_REQUEST["action"] == "currency")
								self::br__currency();
							elseif(@$_REQUEST["action"] == "services-admin")
								self::br__services_admin();
							elseif(@$_REQUEST["action"] == "my-products-services")
								self::br__my_products_services();
							elseif(@$_REQUEST["action"] == "subscription-cronjob")
								self::br__subscription_cronjob(); //cronjob: ?page=br__billing&action=subscription-cronjob		
							elseif(@$_REQUEST["action"] == "add-free-monthly-credit")
								self::br__add_monthly_free_credit(); //cronjob: ?page=br__billing&action=add-free-monthly-credit&scode=ogGM_pzr3yb3W
							else
								self::br__services();
							break;							
						case "br__logs": 
							if(@$_REQUEST["action"] == "save")
								self::br__log_save();
							elseif(@$_REQUEST["action"] == "report")
								self::br__logs();
							else
								self::br__logs();
							break;							
						case "br__customer_page": 
								if(@$_REQUEST["action"] == "customer_manager_save")
									self::br__customer_manager_save();
								elseif(@$_REQUEST["action"] == "customer_manager_my_users_save")
									self::customer_manager_my_users_save();								
								elseif(@$_REQUEST["action"] == "answers_update__save_all_changes")
									self::br__customer_manager__save_all_changes();
								elseif(@$_REQUEST["action"] == "report")
									self::br__customer_manager();
								elseif(@$_REQUEST["action"] == "upload-logo")
									self::br__customer_manager__upload_logo();	

								elseif(@$_REQUEST["action"] == "upload-bg")
									self::br__customer_manager__upload_bg();
								elseif(@$_REQUEST["action"] == "save-bg-color")
									self::br__customer_save_quote_bg_color();


								elseif(@$_REQUEST["action"] == "br__customer_selected_permission")
									self::br__customer_selected_permission();	


								elseif(@$_REQUEST["action"] == "save")
									self::br__customer_save();
								elseif(@$_REQUEST["action"] == "auto-login")
									self::br__customer_auto_login();	
								elseif(@$_REQUEST["action"] == "login")
									self::br__customer_login();	
								elseif(@$_REQUEST["action"] == "br__customer_delete_confirmed_selected_account")
									self::br__customer_delete_confirmed_selected_account();	
								elseif(@$_REQUEST["action"] == "br__customer_delete_selected_account")
									self::br__customer_delete_selected_account();	
								elseif(@$_REQUEST["action"] == "br__customer_selected_account")
									self::br__customer_selected_account();	
								elseif(@$_REQUEST["action"] == "br__customer_myaccount")
									self::br__customer_myaccount();	


								elseif(@$_REQUEST["action"] == "br__get_general_settings")
									self::br__customer_generate_settings();	
								elseif(@$_REQUEST["action"] == "br__customer_myusers")
									self::br__customer_myusers();	


								elseif(@$_REQUEST["action"] == "br__customer_security")
									self::br__customer_security();	
								elseif(@$_REQUEST["action"] == "br__customer_selected_account_save")
									self::br__customer_selected_account_save();	
								elseif(@$_REQUEST["action"] == "myaccount_save")
									self::br__customer_myaccount_save();	
								elseif(@$_REQUEST["action"] == "resetpass")
									self::br__customer_resetpass();	
								elseif(@$_REQUEST["action"] == "confirm_email_resend")
									self::confirm_email_resend_submit();		
								elseif(@$_REQUEST["action"] == "export_to_csv" || @$_REQUEST["action"] == "export-to-csv")
									self::export_to_csv();		
								elseif(@$_REQUEST["action"] == "confirm_email")
									self::br__customer_confirm_email_submit();							
								elseif(@$_REQUEST["action"] == "resetpass_submit")
									self::br__customer_resetpass_submit();				
								elseif(@$_REQUEST["action"] == "resetpass_form")
									self::br__customer_resetpass_form();
								elseif(@$_REQUEST["action"] == "resetpass_form_save")
									self::br__customer_resetpass_form_save();
								elseif(@$_REQUEST["action"] == "logout")
									self::br__customer_logout();						
								else
									self::br__customer_page();
								break;
						case "br__lead_page": 
							if(@$_REQUEST["action"] == "save")
								self::br__lead_save();
							elseif(@$_REQUEST["action"] == "br__lead_task_delete_confirmed_selected_account")
								self::br__lead_task_delete_confirmed_selected_account();	
							elseif(@$_REQUEST["action"] == "report-mass-email")
								self::br__lead_report_mass_email();														
							elseif(@$_REQUEST["action"] == "report")
								self::br__lead_report();
							elseif(@$_REQUEST["action"] == "sent-emails")
								self::br__lead_sent_emails();							
							elseif(@$_REQUEST["action"] == "br__lead_update_sent_email_status")
								self::br__lead_update_sent_email_status();	
							elseif(@$_REQUEST["action"] == "br__lead_update_confirmed_selected_account")
								self::br__lead_update_confirmed_selected_account();	
							elseif(@$_REQUEST["action"] == "br__lead_update_selected_account")
								self::br__lead_update_selected_account();			
							elseif(@$_REQUEST["action"] == "br__lead_task")
								self::br__lead_task();	
							elseif(@$_REQUEST["action"] == "info")
								self::br__lead_task_info();	
							elseif(@$_REQUEST["action"] == "add_task_comments")
								self::br__get_task_add_comments();	
							elseif(@$_REQUEST["action"] == "show_comments")
								self::br__lead_task_comments();
							elseif(@$_REQUEST["action"] == "update_status")
								self::br__lead_task_info();							
							elseif(@$_REQUEST["action"] == "br__lead_tasks_list")
								self::br__lead_tasks_list();	
							elseif(@$_REQUEST["action"] == "br__lead_delete_confirmed_selected_account")
								self::br__lead_delete_confirmed_selected_account();	
							elseif(@$_REQUEST["action"] == "br__lead_delete_selected_account")
								self::br__lead_delete_selected_account();	
							elseif(@$_REQUEST["action"] == "export_to_csv" || @$_REQUEST["action"] == "export-to-csv")
								self::br__lead_export_to_csv();															
							else
								self::br__lead_page();
							break;	
						case "br__quote_page": 
							if(@$_REQUEST["action"] == "save")
								self::br__quote_save();
							elseif(@$_REQUEST["action"] == "register")
								self::br__quote_create_public();		
							elseif(@$_REQUEST["action"] == "register-lead" OR @$_REQUEST["action"] == "register-lead2")
								self::br__quote_create_lead_public();
							elseif(@$_REQUEST["action"] == "register-qa")
								self::br__quote_create_qa_public();
							elseif(@$_REQUEST["action"] == "register-ty-page")
								self::br__quote_create_ty_page_public();					
							elseif(@$_REQUEST["action"] == "register-confirm-email")
								self::br__quote_create_email_confirmation_public();
							elseif(@$_REQUEST["action"] == "register-qa")
								self::br__quote_create_qa_public();
							elseif(@$_REQUEST["action"] == "br__quote_delete_confirmed_selected_account")
								self::br__quote_delete_confirmed_selected_account();	
							elseif(@$_REQUEST["action"] == "br__quote_delete_selected_account")
								self::br__quote_delete_selected_account();						
							elseif(@$_REQUEST["action"] == "report-selected")
								self::br__quote_report_selected();						
							elseif(@$_REQUEST["action"] == "report")
								self::br__quote_report();						
							elseif(@$_REQUEST["action"] == "info")
								self::br__quote_info();						
							elseif(@$_REQUEST["action"] == "show_activity")
								self::br__quote_activity();
							elseif(@$_REQUEST["action"] == "show_comments")
								self::br__quote_comments();
							elseif(@$_REQUEST["action"] == "add_comments")
								self::br__quote_add_comments();	
							elseif(@$_REQUEST["action"] == "send_email")
								self::br__send_email();							
							elseif(@$_REQUEST["action"] == "update_status")
								self::br__quote_update_status();
							elseif(@$_REQUEST["action"] == "update_ref")
								self::br__quote_update_reference();
							elseif(@$_REQUEST["action"] == "update_discount_price")
								self::br__quote_update_discount_price();
							elseif(@$_REQUEST["action"] == "br__quote_search")
								self::br__quote_new__search();
							elseif(@$_REQUEST["action"] == "email-template")
								self::br__quote_email__list();	
							elseif(@$_REQUEST["action"] == "br__email_template_delete_confirmed")
								self::br__get_selected_email_template_delete();	
							elseif(@$_REQUEST["action"] == "br__email_template_delete")
								self::br__email_template_delete();		
							elseif(@$_REQUEST["action"] == "br__get_selected_email_template_edit")
								self::br__get_selected_email_template_edit();	
							elseif(@$_REQUEST["action"] == "br__get_selected_email_template_edit_save")
								self::br__get_selected_email_template_edit_save();	
							elseif(@$_REQUEST["action"] == "br__email_template_add")
								self::br__email_template_add();	
							else
								self::br__quote_page();
							break;		
						case "br__admin_questionnaire": 
							if(@$_REQUEST["action"] == "save")
								self::br__admin_questionnaire_save();
							elseif(@$_REQUEST["action"] == "report")
								self::br__admin_questionnaire();	
							elseif(@$_REQUEST["action"] == "sort")
								self::br__admin_questionnaire_sort();								
							elseif(@$_REQUEST["action"] == "reset_to_default")
								self::br__admin_reset_to_default();									
							elseif(@$_REQUEST["action"] == "answers")
								self::br__admin_questionnaire_answers();	
							elseif(@$_REQUEST["action"] == "answers_add")
								self::br__admin_questionnaire_answers_add();	
							elseif(@$_REQUEST["action"] == "answers_add_save")
								self::br__admin_questionnaire_answers_add_save();	
							elseif(@$_REQUEST["action"] == "answers_update")
								self::br__admin_questionnaire_answers_update();	
							elseif(@$_REQUEST["action"] == "lead_report")
								self::br__admin_questionnaire_lead_report();	
							elseif(@$_REQUEST["action"] == "quote-questionnaire")
								self::br__admin_questionnaire_quote_questionnaire();
							elseif(@$_REQUEST["action"] == "answers_update__move")
								self::br__admin_questionnaire_answers_update__move();
							elseif(@$_REQUEST["action"] == "quote-questionnaire-save")
								self::br__admin_questionnaire_quote_questionnaire_save();
							elseif(@$_REQUEST["action"] == "answers_add__add_option")
								self::br__admin_questionnaire_answers_add__add_option();
							elseif(@$_REQUEST["action"] == "br__answers_add__delete_option")
								self::br__admin_questionnaire_answers_add__delete_option();
							elseif(@$_REQUEST["action"] == "answers_add__add_option_new")
								self::br__admin_questionnaire_answers_add__add_option_new();
							elseif(@$_REQUEST["action"] == "answers_update__add_option")
								self::br__admin_questionnaire_answers_update__add_option();
							elseif(@$_REQUEST["action"] == "br__answers_update__delete_option")
								self::br__admin_questionnaire_answers_update__delete_option();
							elseif(@$_REQUEST["action"] == "answers_update__add_option_new")
								self::br__admin_questionnaire_answers_update__add_option_new();	
							elseif(@$_REQUEST["action"] == "answers_update__save_all_changes")
								self::br__admin_questionnaire_answers_update__save_all_changes();	
							elseif(@$_REQUEST["action"] == "quote_answers")
								self::br__admin_quote_answers();	
							elseif(@$_REQUEST["action"] == "quote_answers_edit")
								self::br__admin_quote_answers_edit();		
							elseif(@$_REQUEST["action"] == "quote_admin_answers_edit")
								self::br__admin_questionnaire_quote_answers_edit();		
							elseif(@$_REQUEST["action"] == "add_quote_questionnaire")
								self::br__admin_quote_add_questionnaire();
							elseif(@$_REQUEST["action"] == "add_admin_quote_questionnaire")
								self::br__admin_quote_option_add_questionnaire();
							elseif(@$_REQUEST["action"] == "save_quote_questionnaire")
								self::br__admin_quote_edit_quote_answers_save();
							elseif(@$_REQUEST["action"] == "delete_quote_questionnaire")
								self::br__admin_quote_edit_quote_answers_delete();
							elseif(@$_REQUEST["action"] == "dependants")
								self::br__admin_dependants__listing();	
							elseif(@$_REQUEST["action"] == "dependants_add_new")
								self::br__admin_dependants__add_new();
							elseif(@$_REQUEST["action"] == "delete_selected_admin_questionnaire")
								self::br__delete_selected_admin_questionnaire();
							elseif(@$_REQUEST["action"] == "dependants_delete")
								self::br__admin_dependants__delete();	
							elseif(@$_REQUEST["action"] == "dependants_show_hide")
								self::br__admin_dependants__show_hide();	
							break;				
						case "br__group": 
							if(@$_REQUEST["action"] == "save")
								self::br__group_category_save();
							elseif(@$_REQUEST["action"] == "report")
								self::br__group_category();	
							elseif(@$_REQUEST["action"] == "set-primary")
								self::br__group_set_primary();
							elseif(@$_REQUEST["action"] == "edit-model")
								self::br__group_edit_model();							
							elseif(@$_REQUEST["action"] == "delete_selected_group")
								self::br__delete_selected_group();
							break;							
						case "br__questionnaire_category": 
							if(@$_REQUEST["action"] == "save")
								self::br__questionnaire_category_save();
							elseif(@$_REQUEST["action"] == "report")
								self::br__questionnaire_category();	
							elseif(@$_REQUEST["action"] == "set-primary")
								self::br__set_primary();
							elseif(@$_REQUEST["action"] == "edit-model")
								self::br__edit_model();							
							elseif(@$_REQUEST["action"] == "copy_default_pricing")
								self::br__copy_default_pricing();										
							elseif(@$_REQUEST["action"] == "sort")
								self::br__questionnaire_category_sort();
							elseif(@$_REQUEST["action"] == "reset_to_default")
								self::br__reset_to_default();		
							elseif(@$_REQUEST["action"] == "delete_selected_questionnaire")
								self::br__delete_selected_questionnaire();
							elseif(@$_REQUEST["action"] == "answers_update__save_all_changes")
								self::br__questionnaire_answers_update_category__save_all_changes();								
							break;
						case "br__questionnaire": 
							if(@$_REQUEST["action"] == "save")
								self::br__questionnaire_save();
							elseif(@$_REQUEST["action"] == "report")
								self::br__questionnaire();		
							elseif(@$_REQUEST["action"] == "dependency-report")
								self::br__dependency_report();		
							elseif(@$_REQUEST["action"] == "report-update")
								self::br__questionnaire_update();	
							elseif(@$_REQUEST["action"] == "dependency-report-update")
								self::br__dependency_update();									
							elseif(@$_REQUEST["action"] == "sort")
								self::br__questionnaire_sort();
							elseif(@$_REQUEST["action"] == "reset_to_default")
								self::br__reset_to_default();		
							elseif(@$_REQUEST["action"] == "answers")
								self::br__questionnaire_answers();	
							elseif(@$_REQUEST["action"] == "answers_add")
								self::br__questionnaire_answers_add();	
							elseif(@$_REQUEST["action"] == "answers_add_save")
								self::br__questionnaire_answers_add_save();	
							elseif(@$_REQUEST["action"] == "answers_update")
								self::br__questionnaire_answers_update();	
							elseif(@$_REQUEST["action"] == "lead_report")
								self::br__questionnaire_lead_report();	
							elseif(@$_REQUEST["action"] == "quote-questionnaire")
								self::br__questionnaire_quote_questionnaire();
							elseif(@$_REQUEST["action"] == "answers_update__move")
								self::br__questionnaire_answers_update__move();
							elseif(@$_REQUEST["action"] == "quote-questionnaire-save")
								self::br__questionnaire_quote_questionnaire_save();
							elseif(@$_REQUEST["action"] == "answers_add__add_option")
								self::br__questionnaire_answers_add__add_option();
							elseif(@$_REQUEST["action"] == "br__answers_add__delete_option")
								self::br__questionnaire_answers_add__delete_option();
							elseif(@$_REQUEST["action"] == "answers_add__add_option_new")
								self::br__questionnaire_answers_add__add_option_new();
							elseif(@$_REQUEST["action"] == "answers_update__add_option")
								self::br__questionnaire_answers_update__add_option();
							elseif(@$_REQUEST["action"] == "br__answers_update__delete_option")
								self::br__questionnaire_answers_update__delete_option();
							elseif(@$_REQUEST["action"] == "answers_update__add_option_new")
								self::br__questionnaire_answers_update__add_option_new();	
							elseif(@$_REQUEST["action"] == "answers_update__save_all_changes")
								self::br__questionnaire_answers_update__save_all_changes();	
							elseif(@$_REQUEST["action"] == "quote_answers")
								self::br__quote_answers();	
							elseif(@$_REQUEST["action"] == "quote_answers_edit")
								self::br__quote_answers_edit();		
							elseif(@$_REQUEST["action"] == "add_quote_questionnaire")
								self::br__quote_add_questionnaire();
							elseif(@$_REQUEST["action"] == "save_quote_questionnaire")
								self::br__quote_edit_quote_answers_save();
							elseif(@$_REQUEST["action"] == "delete_quote_questionnaire")
								self::br__quote_edit_quote_answers_delete();
							elseif(@$_REQUEST["action"] == "dependants")
								self::br__dependants__listing();	
							elseif(@$_REQUEST["action"] == "dependants-add-rule")
								self::br__dependants__add_rule_listing();	
							elseif(@$_REQUEST["action"] == "dependants_add_rule_new")
								self::br__dependants__add_rules_new();	
							elseif(@$_REQUEST["action"] == "dependants_add_new")
								self::br__dependants__add_new();	
							elseif(@$_REQUEST["action"] == "dependants_delete")
								self::br__dependants__delete();	
							elseif(@$_REQUEST["action"] == "dependants_show_hide")
								self::br__dependants__show_hide();	
							elseif(@$_REQUEST["action"] == "delete_selected_questionnaire")
								self::br__delete_selected_questionnaire();
							elseif(@$_REQUEST["action"] == "delete_selected_dependency")
								self::br__delete_selected_dependency();
							break;						
						case "br__customer_details_page": 
							self::br__customer_details_page();
							break;
						case "br__admin": 
							if(@$_REQUEST["action"] == "update_menu_option")
								self::br__admin__update_menu_option();
							elseif(@$_REQUEST["action"] == "update_menu_option_quote_save")
								self::br__admin__update_menu_option_quote_save();
							elseif(@$_REQUEST["action"] == "update_menu_option_save")
								self::br__admin__update_menu_option_save();
							elseif(@$_REQUEST["action"] == "update_menu_option_quote_details")
								self::br__admin__update_menu_option_quote_details();
							else	
								self::br__dashboard_page();
							break;
						case "br__dashboard_page": 
							self::br__dashboard_page();
							break;	
						case "br__terms": 
							self::br__terms();
							break;	
						case "br__privacy": 
							self::br__privacy();
							break;	
						case "br__home-page": 
							self::br__home_page();
							break;	
						case "br__login": 
							self::br__login();
							break;								
						default: 
							$whitelist = array(
							    '127.0.0.1',
							    '::1'
							);
							if(self::$portal_setup__redirect_home_to_services) {
								if(!in_array($_SERVER['REMOTE_ADDR'], $whitelist)){
								    header("location: ".$_SESSION["portal_setup__site_url_setup"]."/?page=br__billing&currency=USD");
								}
							}	
							self::br__home();
							break;		
					}
				}
			}

		}
		################################################
		############### menu ###########################
		################################################
		






		################################################
		################################################
		################################################
		############### functions ######################
		################################################
		################################################
		################################################


		################################################
		############### n7 content #####################
		################################################
		static public function br__n7__a1__content()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__n7();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$template = 'n7-content';
			$tplData  = $profile->br__n7_a1_content_get_details();
			
			echo self::renderTpl( $tplData, $template ) ;	
		}	
		static public function br__n7__a1__content__save_all_changes()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__n7();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__n7__a1__content__save_all_changes();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__n7__a1__content__sort()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__n7();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$tplData  = $profile->br__n7__a1__content__sort();
		}				
		static public function br__n7__a1__content__delete()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__n7();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__n7__a1__content__delete();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}			
		static public function br__n7__a1__content__save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__n7();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__content__save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}			
		################################################
		############### end ############################
		################################################


		################################################
		############### n7 pages #######################
		################################################
		static public function br__n7__a1__pages()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__n7();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$template = 'n7-pages';
			$tplData  = $profile->br__n7_a1_pages_get_details();
			
			echo self::renderTpl( $tplData, $template ) ;	
		}	
		static public function br__n7__a1__pages__save_all_changes()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__n7();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__n7__a1__pages__save_all_changes();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__n7__a1__pages__sort()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__n7();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$tplData  = $profile->br__n7__a1__pages__sort();
		}				
		static public function br__n7__a1__pages__delete()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__n7();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__n7__a1__pages__delete();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}			
		static public function br__n7__a1__pages__save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__n7();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__pages__save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}			
		################################################
		############### end ############################
		################################################


		################################################
		############### n7 #############################
		################################################
		static public function br__n7__a1()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__n7();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$template = 'n7';
			$tplData  = $profile->br__n7_a1_get_details();
			
			echo self::renderTpl( $tplData, $template ) ;	
		}	
		static public function br__n7__a1__save_all_changes()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__n7();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__n7__a1__save_all_changes();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__n7__a1__sort()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__n7();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$tplData  = $profile->br__n7__a1__sort();
		}				
		static public function br__n7__a1__delete()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__n7();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__n7__a1__delete();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}			
		static public function br__n7__a1__save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__n7();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}			
		################################################
		############### end ############################
		################################################




		################################################
		############### admin ##########################
		################################################
		static public function br__admin__update_menu_option()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__admin();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'admin.update_menu_option';
			$tplData  = $profile->br__update_menu_option_get_details();
			
			echo self::renderTpl( $tplData, $template ) ;				
		}	
		static public function br__admin__update_menu_option_quote_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__admin();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__update_menu_option_quote_save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__admin__update_menu_option_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__admin();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__update_menu_option_save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__admin__update_menu_option_quote_details()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__admin();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__update_menu_option_get_quote_details();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );	
		}	
		################################################
		############### end ############################
		################################################				




		################################################
		############### admin question #################
		################################################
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
		################################################
		############### end ############################
		################################################

		################################################
		############### end ############################
		################################################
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
			if($_REQUEST["mode"]=="logged")
			{
				if($_GET["format"] == "frame")
				{
					$template = 'billing.checkout.logged.frame';	
				}
				else
				{
					$template = 'billing.checkout.logged';	
				}
			} 
			else
			{
				if($_GET['format'] == "frame")
				{
					$template = 'billing.checkout.frame';
				}
				else
				{
					$template = 'billing.checkout';	
				}
				
			} 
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
			if($_REQUEST["mode"]=="logged") 
			{

				if($_GET['format'] == "frame")
				{
					$template = 'billing.checkout.pay.logged.frame';
				}
				else
				{
					$template = 'billing.checkout.pay.logged';
				}
			}	
			else
			{ 
				if($_GET['format'] == "frame")
				{
					$template = 'billing.checkout.pay.frame';
				}
				else
				{
					$template = 'billing.checkout.pay';
				}
			}	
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
		################################################
		############### end ############################
		################################################

		################################################
		############### lead ###########################
		################################################
		static public function br__lead_save()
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
			$return_data = $items->br__save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	

		static public function br__lead_task_delete_confirmed_selected_account()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__lead();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__delete_confirmed_selected_account();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__lead_report_mass_email()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__lead();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'lead.report-mass-email';
			$tplData  = $profile->br__mass_email_get_details();
			echo self::renderTpl( $tplData, $template ) ;
		}	
		static public function br__lead_report()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__lead();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'lead.report';
			$tplData  = $profile->br__get_details();
			echo self::renderTpl( $tplData, $template ) ;
		}	

		static public function br__lead_sent_emails()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__lead();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'lead.sent-emails';
			$tplData  = $profile->br__lead_sent_emails();
			echo self::renderTpl( $tplData, $template ) ;
		}

		static public function br__lead_update_sent_email_status()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__lead();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__update_sent_email_status();
		}

		static public function br__lead_update_confirmed_selected_account()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__lead();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__update_confirmed_selected_account();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__lead_update_selected_account()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__lead();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__get_selected_details('lead.update');

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__lead_task()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__lead();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__get_task('lead.task');

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__lead_task_info()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__lead();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();

			$template = 'task.info';

			$tplData  = $profile->br__task_get_info();
			echo self::renderTpl( $tplData, $template ) ;
		}

		static public function br__get_task_add_comments()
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
			$return_data  = $items->br__get_task_add_comments();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__lead_task_comments()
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
			$return_data  = $items->br__get_task_comments();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__lead_tasks_list()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__lead();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'lead.tasks.list';
			$tplData  = $profile->br__lead_tasks_list();
			echo self::renderTpl( $tplData, $template ) ;	
		}

		static public function br__lead_delete_confirmed_selected_account()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__lead();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__delete_confirmed_selected_account();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__lead_delete_selected_account()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__lead();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__get_selected_details('lead.delete');

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__lead_page()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__lead();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'lead';
			$tplData  = $profile->br__lead_page_add_new();
			echo self::renderTpl( $tplData, $template ) ;					
		}	
		################################################
		############### end ############################
		################################################
						
		################################################
		############### logs ###########################
		################################################
		static public function br__logs()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__logs();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'logs.report';
			$tplData  = $profile->br__get_details();
			echo self::renderTpl( $tplData, $template ) ;
		}
		################################################
		############### end ############################
		################################################									
					
		################################################
		############### other ##########################
		################################################
		static public function br__load_custom_pages()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__n7();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$template = 'n7-page-template';
			$tplData  = $profile->br__n7_a1_custompage_get_details();
			
			echo self::renderTpl( $tplData, $template ) ;	
		}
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
		################################################
		############### end ############################
		################################################									

		################################################
		############### questionaire ###################
		################################################
		static public function br__questionnaire_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__questionnaire();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__questionnaire()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$template = 'questionnaire';
			$tplData  = $profile->br__get_details();
			
			echo self::renderTpl( $tplData, $template ) ;	
		}
		static public function br__dependency_report()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$template = 'dependency';
			$tplData  = $profile->br__get_details_dependency();
			
			echo self::renderTpl( $tplData, $template ) ;	
		}
		static public function br__questionnaire_update()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$template = 'questionnaire.update';
			$tplData  = $profile->br__get_details_update();

			self::passBack( 'true', self::renderTpl( $tplData, $template ), $return_data["redirect"] );	
		}
		static public function br__dependency_update()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$template = 'dependency.update';
			$tplData  = $profile->br__get_dependency_details_update();

			self::passBack( 'true', self::renderTpl( $tplData, $template ), $return_data["redirect"] );	
		}
		static public function br__questionnaire_sort()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$tplData  = $profile->br__admin_sort();
		}	
		static public function br__reset_to_default()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__reset_to_default();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );		
		}	
		static public function br__questionnaire_answers()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__get_answers();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );			
		}														
		static public function br__questionnaire_answers_add()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__get_answers_add();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__questionnaire_answers_add_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_add_save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );			
		}		
		static public function br__questionnaire_answers_update()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_update();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );			
		}	
		static public function br__questionnaire_lead_report()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'questionnaire.lead.report';
			$tplData  = $profile->br__questionnaire_lead_report();
			
			echo self::renderTpl( $tplData, $template ) ;	
		}
		static public function br__questionnaire_quote_questionnaire()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'questionnaire.quote.report';
			$tplData  = $profile->br__questionnaire_quote_report();
			
			echo self::renderTpl( $tplData, $template ) ;	
		}	
		static public function br__questionnaire_answers_update__move()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__questionnaire_answers_update__move();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__questionnaire_quote_questionnaire_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__questionnaire_quote_save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}		
		static public function br__questionnaire_answers_add__add_option()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_add__add_option();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}

		static public function br__questionnaire_answers_add__delete_option()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_add__delete_option();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__questionnaire_answers_add__add_option_new()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_add__add_option_new();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__questionnaire_answers_update__add_option()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_update__add_option();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__questionnaire_answers_update__delete_option()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_update__delete_option();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__questionnaire_answers_update__add_option_new()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_update__add_option_new();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}		
		static public function br__questionnaire_answers_update__save_all_changes()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_update__save_all_changes();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__quote_answers()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__questionnaire();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__get_quote_answers();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__quote_answers_edit()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__questionnaire();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__edit_quote_answers();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__quote_add_questionnaire()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__questionnaire();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__edit_quote_answers__add_new();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		
		static public function br__quote_edit_quote_answers_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__questionnaire();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__edit_quote_answers_save();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__quote_edit_quote_answers_delete()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__questionnaire();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $items->br__edit_quote_answers_delete();
			
			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__dependants__listing()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__dependants__listing();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__dependants__add_rule_listing()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__dependants__add_rule_listing();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__dependants__add_rules_new()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__dependants__add_rules_new();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		
		static public function br__dependants__add_new()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__dependants__add_new();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__dependants__delete()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__dependants__delete();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__dependants__show_hide()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__dependants__show_hide();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__delete_selected_questionnaire()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__delete_selected_questionnaire();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}
		static public function br__delete_selected_dependency()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__delete_selected_dependency();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		################################################
		############### end ############################
		################################################


		################################################
		############### group ##########################
		################################################
		static public function br__group_category_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__group();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__group_category()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__group();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$template = 'group.model';
			$tplData  = $profile->br__get_details();
			
			echo self::renderTpl( $tplData, $template ) ;	
		}	
		static public function br__group_set_primary()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__group();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__set_primary();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );		
		}
		static public function br__group_edit_model()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__group();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__edit_model();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );		
		}	
		static public function br__delete_selected_group()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__group();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data  = $profile->br__delete_selected_group();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}		
		################################################
		############### end ############################
		################################################


		################################################
		############### questionnaire_category #########
		################################################
		static public function br__questionnaire_category_save()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$items = new br__questionnaire();
			$items->init(self::$path);
			$items->br__set_db(self::$database_obj);

			$return_data = array();
			$return_data = $items->br__save();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		static public function br__questionnaire_category()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$return_data = array();
			$template = 'pricing.model';
			$tplData  = $profile->br__get_details();
			
			echo self::renderTpl( $tplData, $template ) ;	
		}	
		static public function br__set_primary()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__set_primary();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );		
		}
		static public function br__edit_model()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__edit_model();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );		
		}	
		static public function br__copy_default_pricing()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__copy_default_pricing();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );		
		}	
		static public function br__questionnaire_category_sort()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);

			$tplData  = $profile->br__admin_sort();
		}	
		static public function br__questionnaire_answers_update_category__save_all_changes()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}
			
			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$return_data  = $profile->br__answers_update__save_all_changes();

			self::passBack( $return_data["result"], $return_data["msg"], $return_data["redirect"] );
		}	
		################################################
		############### end ############################
		################################################





		################################################
		############### quote ##########################
		################################################
		static public function br__quote_create_email_confirmation_public()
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

			$template = 'quote.create.public.email-confirmation';
			$tplData  = $profile->br__quote_create_public();
			echo self::renderTpl( $tplData, $template ) ;
			die();
		}		
		static public function br__quote_create_ty_page_public()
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

			$template = 'quote.create.public.thankyou-page';
			$tplData  = $profile->br__quote_create_public();
			echo self::renderTpl( $tplData, $template ) ;
			die();
		}		
		static public function br__quote_create_qa_public()
		{
			//stablish database connection
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}

			$profile = new br__questionnaire();
			$profile->init(self::$path);
			$profile->br__set_db(self::$database_obj);
			
			$return_data = array();
			$template = 'quote.create.public.question-answer';
			$tplData  = $profile->br__questionnaire_quote_report();
			echo self::renderTpl( $tplData, $template ) ;	
			die();
		}		
		static public function br__quote_create_lead_public()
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

			$template = 'quote.create.public.lead';
			$tplData  = $profile->br__quote_create_public();
			echo self::renderTpl( $tplData, $template ) ;
			die();
		}			
		static public function br__quote_create_public()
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

			$template = 'quote.create.public';
			$tplData  = $profile->br__quote_create_public();
			echo self::renderTpl( $tplData, $template ) ;
			die();
		}		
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
									$log_->br__save($_REQUEST["id"], 'QUOTE', $nav3__caption.' ID#'.$_REQUEST["id"].' viewed in PDF.');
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
									$log_->br__save($_REQUEST["id"], 'QUOTE', $nav3__caption.' ID#'.$_REQUEST["id"].' has been viewed via online '.$nav3__caption.' page with an IP #'.$_SERVER['REMOTE_ADDR'].'.');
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
									$log_->br__save($_REQUEST["id"], 'QUOTE', $nav3__caption.' ID#'.$_REQUEST["id"].' viewed.');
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
		################################################
		############### end ############################
		################################################

		################################################
		############### users ##########################
		################################################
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
			else header("location: ".$_SESSION["portal_setup__site_url_setup"]."/?page=br__login");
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
		################################################
		############### end ############################
		################################################

		################################################
		################################################
		################################################
		############### end ############################
		################################################
		################################################
		################################################		











		static public function externalDatabase() 
		{
			$mysql = new mysqli( self::$databaseHost, self::$databaseUsername, self::$databasePassword, self::$database );
				if ( ! $mysql ) die( "Could not connect to MySQL" );
					return $mysql;
		}

		static public function database() 
		{
			if ( ! self::$instance ) self::$instance = self::externalDatabase();
				return self::$instance;
		}		
		
		public static function smartquote( $value, $valType = "" ) 
		{
			if(!self::$database_connected) 
			{
				self::$database_obj = self::database();
				self::$database_connected = true;
			}			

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
						$value = "'" . self::$database_obj->real_escape_string( trim( htmlspecialchars_decode( $value, ENT_QUOTES ) ) ) . "'";
					}
				} 
				else 
				{
					if ( $valType == 'MYSQL_STRING' ) 
					{
						$value = "'" . self::$database_obj->real_escape_string( trim( htmlspecialchars_decode( $value, ENT_QUOTES ) ) ) . "'";
					}
				}

				return $value;
			}
		}
		
		static public function renderTpl( $data, $templateFile ) 
		{
			if($_REQUEST["page"] == "custom")
			{
				ob_start();
				require self::$tplPath . '/subscribers/'.$_SESSION["portal_setup__subscriber"]. '/' . $templateFile . '.php';
				return ob_get_clean();				
			}
			else
			{
				if ( ! in_array( $templateFile, self::$validTemplates ) ) 
					$templateFile = self::$defaultTemplate;
				if ( is_array( $data ) ) 
					extract( $data );
				ob_start();
				require self::$tplPath . '/' . $templateFile . '.php';
				return ob_get_clean();				
			}
			die();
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
		################################################
		################################################
		################################################
	}
	
	Basic_Registration::init();

endif; ?>