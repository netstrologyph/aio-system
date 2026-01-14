$(document).ready(function(){

	
	$(function(){
		var cid = '';	
		
		general_settings_save_quote_options = function(v)
		{
					alert("Sucessfully Saved!");
					var data = {
						'option_value': v
					};			
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__customer_page&action=br__get_general_settings&method=save_quote_background_option',
					   dataType: 'json',
					   success: function (data) 
					   {
					   		
					   }
				   });
		}

		confirm_email_resend = function()
		{
					$('#loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'cid': ''
					};			
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__customer_page&action=confirm_email_resend',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#loader').html('');
								$('#loader').html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');
							}
							else 
							{
								$('#loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}
		
		br__customer_upload_logo = function()
		{
                var fd = new FormData();
                var files = $('#file')[0].files;				
				
				$("#img").attr("src",'views/assets/img/loader.gif');
				$('.preview img').show();
								
				if(files.length > 0 )
				{
                    fd.append('file',files[0]);
					$.ajax({
					type: 'post',
					data: fd,
					url: 'index.php?page=br__customer_page&action=upload-logo',
					contentType: false,
					processData: false,
					success: function (data) 
					{
							if (data.response === true) 
							{
								$("#img").attr("src",data.response_message);
								$('.preview img').show();
								$('#br__upload_log_container').html('<div class="alert alert-success" role="alert">Logo has been successfully uploaded!</div>');
							}
							else 
							{
								$('#br__customers_delete_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					}
				   });
				}
		}
		
		br__customer_delete_form_confirmed = function()
		{
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'cid': cid
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__customer_page&action=br__customer_delete_confirmed_selected_account',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__customers_delete_container').html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');
								$('#tr_id'+cid).hide();
							}
							else 
							{
								$('#br__customers_delete_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}
		
		br__customer_delete_form = function(id)
		{
					cid = id;
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'cid': id
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__customer_page&action=br__customer_delete_selected_account',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__customers_delete_container').html(data.response_message);
							}
							else 
							{
								$('#br__customers_delete_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}
		
		
		br__customer_add_credit_form = function(id)
		{
			$('#credit_cid').val(id);
		}


		br__customer_permission_form_edit_save = function()
		{
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					$.ajax({
					   type: 'post',
					   data: $("#br__customer_permission_form").serialize(),
					   url: 'index.php?page=br__customer_page&action=br__customer_selected_permission&save=true',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__customers_permission_container').html(data.response_message);
							}
							else 
							{
								$('#save_all_changes_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}

		br__customer_permission_form = function(id)
		{
					cid = id;
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'cid': id
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__customer_page&action=br__customer_selected_permission',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__customers_permission_container').html(data.response_message);
							}
							else 
							{
								$('#save_all_changes_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}

		br__customer_edit_form = function(id)
		{
					cid = id;
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'cid': id
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__customer_page&action=br__customer_selected_account',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__customers_update_container').html(data.response_message);
							}
							else 
							{
								$('#save_all_changes_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}
		
		br__customer_edit_form_save = function(a)
		{
					$('#br__customers_update_container_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var temp = $("#br__customer_edit_form").serialize();
					var nameArr = temp.split('&');

					var br_id = nameArr[0]; 					var br_id_ = br_id.split('=');											var br_id__ = br_id_[1];
					var br__first_name = nameArr[1]; 			var br__first_name_ = br__first_name.split('=');						var br__first_name__ = br__first_name_[1];
					var br__last_name = nameArr[2]; 			var br__last_name_ = br__last_name.split('=');							var br__last_name___ = br__last_name_[1];
					var br__address = nameArr[3];  				var br__address_ = br__address.split('=');								var br__address__ = br__address_[1];
					var br__city = nameArr[4];  				var br__city_ = br__city.split('=');									var br__city__ = br__city_[1];
					var br__postcode = nameArr[5];  			var br__postcode_ = br__postcode.split('=');							var br__postcode__ = br__postcode_[1];
					var br__phone = nameArr[6];  				var br__phone_ = br__phone.split('=');									var br__phone__ = br__phone_[1];
					var br__email = nameArr[7];  				var br__email_ = br__email.split('=');									var br__email__ = br__email_[1];
					var br__type = nameArr[8];  				var br__type_ = br__type.split('=');									var br__type__ = br__type_[1];
					var br__status = nameArr[9];  				var br__status_ = br__status.split('=');								var br__status__ = br__status_[1];
					var br__account_source_type = nameArr[10];  var br__account_source_type_ = br__account_source_type.split('=');		var br__account_source_type__ = br__account_source_type_[1];

					$.ajax({
					   type: 'post',
					   data: $("#br__customer_edit_form").serialize(),
					   url: 'index.php?page=br__customer_page&action=br__customer_selected_account_save',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$("#first_name"+cid).text(br__first_name__ + " " + br__last_name___);
								$("#br__email"+cid).text(br__email__);
								$("#account_source_type"+cid).text(br__account_source_type__);

                                if(br__status__ == "ACTIVE") 
                                {
                                	$("#status"+cid).html('<span class="badge bg-success">ACTIVE</span>');
								}
                                if(br__status__ == "INACTIVE") 
                                {
                                	$("#status"+cid).html('<span class="badge bg-secondary">INACTIVE</span>');
								}
                                if(br__status__ == "SUSPENDED") 
                                {
                                	$("#status"+cid).html('<span class="badge bg-danger">SUSPENDED</span>');
                                }

								$('#br__customers_update_container_loader').html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');
							}
							else 
							{
								$('#br__customers_update_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}
					   }
				   });
		}
		

		br__customer_upload_bg = function()
		{
                var fd = new FormData();
                var files = $('#file')[0].files;				
				
				$("#img").attr("src",'views/assets/img/loader.gif');
				$('.preview img').show();
								
				if(files.length > 0 )
				{
                    fd.append('file',files[0]);
					$.ajax({
					type: 'post',
					data: fd,
					url: 'index.php?page=br__customer_page&action=upload-bg',
					contentType: false,
					processData: false,
					success: function (data) 
					{
							if (data.response === true) 
							{
								$("#img").attr("src",data.response_message);
								$('.preview img').show();
								$('#br__upload_log_container').html('<div class="alert alert-success" role="alert">Logo has been successfully uploaded!</div>');
							}
							else 
							{
								$('#br__customers_delete_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					}
				   });
				}
		}		
		
		admin_update__save_all_changes = function(a)
		{
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					$.ajax({
					   type: 'post',
					   data: $("#customer_manager_update_form").serialize(),
					   url: 'index.php?page=br__customer_page&action=answers_update__save_all_changes&a='+a,
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');
							}
							else 
							{
								$('#save_all_changes_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
							$('#br__answers_container'+sel_id).html(data.response_message);	
							window.location = "?page=br__customer_page&action=report";
					   }
				   });
		}
	})
	
	$('#br__admin_submit').click(
        function (e) {
			var validate = true;
					e.preventDefault();
					$('#customer_manager_save_form_loader_div').html('<img src="views/assets/img/loading.gif" style="height:80px;" align=center>');					
					$.ajax({
					   type: 'post',
					   data: $("#customer_manager_save_form").serialize(),
					   url: 'index.php?page=br__customer_page&action=customer_manager_save',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#customer_manager_save_form_loader_div').html(data.response_message);
								$('#client-card').html('');
								window.location = "?page=br__customer_page&action=report";
							}
							else 
							{
								$('#customer_manager_save_form_loader_div').html(data.response_message);
							}
						   
					   }
				   });
        });
	
	$('#br__submit').click(
        function (e) {
			var validate = true;
			if(validate)
			{
					$('#loader_div').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					
					e.preventDefault();
					
					var br__fname = $('#br__fname').val();
					var br__lname = $('#br__lname').val();
					var br__email = $('#br__email').val();
					var br__password = $('#br__password').val();
					var br__password2 = $('#br__password2').val();
					var br__source = $('#br__source').val();

					var data = {
						'br__fname': br__fname,
						'br__lname': br__lname,
						'br__email': br__email,
						'br__password': br__password,
						'br__password2': br__password2,
						's': br__source
					};

					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__customer_page&action=save',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#loader_div').html('<br /><div class="alert alert-success" role="alert">'+data.response_message+'</div>');
								//window.location = "?page=br__dashboard_page";
							}
							else 
							{
								$('#loader_div').html('<br /><div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}
						   
					   }
				   });
			}
			else
			{
				br__failed('failed..');
			}
        });


	$('#br__save_account').click(
        function (e) {
			var validate = true;
			if(validate)
			{
					$('#loader_div').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					e.preventDefault();
					
					var br__first_name = $('#br__first_name').val();
					var br__last_name = $('#br__last_name').val();
					var br__address = $('#br__address').val();
					var br__city = $('#br__city').val();
					var br__state = $('#br__state').val();
					var br__phone = $('#br__phone').val();
					var br__email = $('#br__email').val();
					var br__company = $('#br__company').val();
					var br__postcode = $('#br__postcode').val();
					var data = {
						'br__first_name': br__first_name,
						'br__last_name': br__last_name,
						'br__address': br__address,
						'br__city': br__city,
						'br__state': br__state,
						'br__phone': br__phone,
						'br__email': br__email,
						'br__company': br__company,
						'br__postcode': br__postcode
					};

					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__customer_page&action=myaccount_save',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#loader_div').html('<br /><div class="alert alert-success" role="alert">'+data.response_message+'</div>');
							}
							else 
							{
								$('#loader_div').html('<br /><div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}
						   
					   }
				   });
			}
			else
			{
				br__failed('failed..');
			}
        });


	$('#br__login').click(
        function (e) {
			var validate = true;
			if(validate)
			{
					$('#loader_div').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					e.preventDefault();
					
					var br__email = $('#br__email').val();
					var br__password = $('#br__password').val();
					
					var data = {
						'br__email': br__email,
						'br__password': br__password
					};

					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__customer_page&action=login',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#loader_div').html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');
								window.location = data.redirect;
							}
							else
							{
								$('#loader_div').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}
						   
					   }
				   });
			}
			else
			{
				br__failed('failed..');
			}
        });
	
	$('#br__resetpass').click(
        function (e) {
			var validate = true;
			if(validate)
			{
					$('#loader_div').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					e.preventDefault();
					var br__email = $('#br__email').val();
					var data = {
						'br__email': br__email
					};

					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__customer_page&action=resetpass_submit',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#loader_div').html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');
							}
							else
							{
								$('#loader_div').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');								
							}
						   
					   }
				   });
			}
			else
			{
				br__failed('failed..');
			}
        });	
	
	$('#br__resetpass_form').click(
        function (e) {
			var validate = true;
			if(validate)
			{
					e.preventDefault();
					var br__email = $('#br__email').val();
					var br__scode = $('#br__scode').val();
					var br__password = $('#br__password').val();
					var br__password2 = $('#br__password2').val();
					if(br__password != br__password2)
					{
						br__failed('Password not matched!');
					}
					else
					{
						var data = {
							'br__email': br__email,
							'br__scode': br__scode,
							'br__password': br__password
						};
	
						$.ajax({
						   type: 'post',
						   data: data,
						   url: 'index.php?page=br__customer_page&action=resetpass_form_save',
						   dataType: 'json',
						   success: function (data) 
						   {
								if (data.response === true) 
								{
									br__success(data.response_message);
									//window.location = "?page=br__customer_page&action=resetpass_submit";
								}
								else
								{
									br__failed(data.response_message);
								}
							   
						   }
					   });
					}
			}
			else
			{
				br__failed('failed..');
			}
        });		
	

	$('#br__my_users_submit').click(
        function (e) {
			var validate = true;
					e.preventDefault();
					$('#customer_manager_save_form_loader_div').html('<img src="views/assets/img/loading.gif" style="height:80px;" align=center>');			

					$.ajax({
					   type: 'post',
					   data: $("#customer_manager_save_form").serialize(),
					   url: 'index.php?page=br__customer_page&action=customer_manager_my_users_save',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#customer_manager_save_form_loader_div').html(data.response_message);
								$('#client-card').html('');
								window.location = "?page=br__customer_page&action=br__customer_myusers";
							}
							else 
							{
								$('#customer_manager_save_form_loader_div').html(data.response_message);
							}
						   
					   }
				   });
        });


});

