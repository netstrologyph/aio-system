
var selected_id = '';
$(document).ready(function(){


			
	
	$(function(){

		br__services_admin_add_product_login_manager_form = function(id)
		{
					qid = id;
					$('#br__currency_container_loader3').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'qid': id,
						'app__username': $('#app__username').val(),
						'app__password': $('#app__password').val(),
						'add_app': 1
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__billing&action=services-admin&s_action=product-login-manager&id='+qid,
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#br__currency_container_loader3').html('');
								$('#br__currency_container3').html(data.response_message);
							}
							else 
							{
								$('#br__currency_container_loader3').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}	
		br__services_admin_edit_save_product_login_manager_form = function(id, edit_id)
		{
					qid = id;
					$('#br__currency_container_loader3').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'qid': id,
						'edit_id': edit_id,
						'app__username': $('#app__username').val(),
						'app__password': $('#app__password').val(),
						'app__status': $('#app__status').val(),
						'edit_save_app': 1
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__billing&action=services-admin&s_action=product-login-manager&id='+qid,
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#br__currency_container_loader3').html('');
								$('#br__currency_container3').html(data.response_message);
							}
							else 
							{
								$('#br__currency_container_loader3').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}		
		br__services_admin_update_product_login_manager_form = function(id)
		{
					qid = id;
					$('#br__currency_container_loader3').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'qid': id
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__billing&action=services-admin&s_action=product-login-manager&id='+qid,
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#br__currency_container_loader3').html('');
								$('#br__currency_container3').html(data.response_message);
							}
							else 
							{
								$('#br__currency_container_loader3').html('');
								$('#br__currency_container_loader3').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}
		br__services_admin_edit_product_login_manager_form = function(id, edit_id)
		{
					qid = id;
					$('#br__currency_container_loader3').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'qid': id,
						'edit_id': edit_id,
						'edit_app': 1
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__billing&action=services-admin&s_action=product-login-manager-edit&id='+qid,
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#br__currency_container_loader3').html('');
								$('#br__currency_container3').html(data.response_message);
							}
							else 
							{
								$('#br__currency_container_loader3').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}		
		br__services_admin_delete_product_login_manager_form = function(id, delete_id)
		{
					qid = id;
					$('#br__currency_container_loader3').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'qid': id,
						'delete_id': delete_id,
						'delete_app': 1
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__billing&action=services-admin&s_action=product-login-manager&id='+qid,
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#br__currency_container_loader3').html('');
								$('#br__currency_container3').html(data.response_message);
							}
							else 
							{
								$('#br__currency_container_loader3').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}

		br__currency_update_form = function(id)
		{
					qid = id;
					$('#br__currency_container_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'qid': id
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__billing&action=currency&id='+qid,
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#br__currency_container_loader').html('');
								$('#br__currency_container').html(data.response_message);
							}
							else 
							{
								$('#br__currency_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}

		br__services_admin_update_price_form = function(id)
		{
					qid = id;
					$('#br__currency_container_loader2').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'qid': id
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__billing&action=services-admin&s_action=currency&id='+qid,
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#br__currency_container_loader2').html('');
								$('#br__currency_container2').html(data.response_message);
							}
							else 
							{
								$('#br__currency_container_loader2').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}


		br__quote_delete_form = function(id)
		{
			selected_id = id;
		}	

		br__quote_delete_confirmed = function()
		{
			window.location = "?page=br__billing&action=services-admin&delid="+selected_id;
		}	

		br__services_admin_update_form = function(id)
		{
					qid = id;
					$('#br__currency_container_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'qid': id
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__billing&action=services-admin&id='+qid,
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#br__currency_container_loader').html('');
								$('#br__currency_container').html(data.response_message);
							}
							else 
							{
								$('#br__currency_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}		
		
	})	
	



});

