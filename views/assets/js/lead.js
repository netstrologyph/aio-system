$(document).ready(function(){
$(function(){
		var lid = '';	

		lead_task_view__show_comments = function(qid)
		{
			$('#quote_view__show_comments_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: '',
			   url: 'index.php?page=br__lead_page&action=show_comments&task_id='+qid,
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#quote_view__show_comments_container').html(data.response_message);	
			   }
		   });
		}

		br__lead_task_delete_form_confirmed = function()
		{
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'qid': qid
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__lead_page&action=br__lead_task_delete_confirmed_selected_account',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__quote_delete_container').html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');
								$('#tr_id'+qid).hide();
							}
							else 
							{
								$('#br__customers_delete_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}

		populate_template = function(d)
		{
			document.getElementById("br__email_subject").value = subject[d];
			document.getElementById("br__email_message").value = document.getElementById("content-"+d).value;
		}

		br__lead_email_update_form = function(id, email)
		{
			document.getElementById("lead_id").value = id;
			document.getElementById("br__email").value = email;
		}		

		br__lead_update_form_confirmed = function()
		{
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');

					var temp = $("#br__lead_update_form").serialize();
					var nameArr = temp.split('&');

					var br__first_name = nameArr[1]; 			var br__first_name_ = br__first_name.split('=');						var br__first_name__ = br__first_name_[1];
					var br__last_name = nameArr[2]; 			var br__last_name_ = br__last_name.split('=');							var br__last_name___ = br__last_name_[1];
					var br__email = nameArr[3];  				var br__email_ = br__email.split('=');									var br__email__ = br__email_[1];
					var br__company = nameArr[4];  				var br__company_ = br__company.split('=');								var br__company__ = br__company_[1];
					/*
					var br__address = nameArr[5];  				var br__address_ = br__address.split('=');								var br__address__ = br__address_[1];
					var br__city = nameArr[6];  				var br__city_ = br__city.split('=');									var br__city__ = br__city_[1];
					var br__state = nameArr[7];  				var br__state_ = br__state.split('=');									var br__state__ = br__state_[1];
					var br__postcode = nameArr[8];  			var br__postcode_ = br__postcode.split('=');							var br__postcode__ = br__postcode_[1];
					*/
					var br__phone = nameArr[9];  				var br__phone_ = br__phone.split('=');									var br__phone__ = br__phone_[1];

					$.ajax({
					   type: 'post',
					   data: $("#br__lead_update_form").serialize(),
					   url: 'index.php?page=br__lead_page&action=br__lead_update_confirmed_selected_account',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$("#first_name"+lid).text(br__first_name__);
								$("#last_name"+lid).text(br__last_name___);
								$("#email"+lid).text(br__email__);
								$("#company"+lid).text(br__company__);
								$("#phone"+lid).text(br__phone__);

								//$("#address"+lid).text(br__address__);
								//$("#city"+lid).text(br__city__);
								//$("#state"+lid).text(br__state__);
								//$("#postcode"+lid).text(br__postcode__);
								

								$('#save_all_changes_loader').html('');
								$('#br__lead_update_container').html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');
							}
							else 
							{
								$('#br__lead_update_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}
		
		br__lead_task_form = function(id)
		{
					lid = id;
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'id': id
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__lead_page&action=br__lead_task',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__lead_task_container').html(data.response_message);
							}
							else 
							{
								$('#br__lead_task_container').html(data.response_message);
								//$('#br__lead_task_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}
		br__lead_task_add_form = function(id)
		{
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'id': id,
						'add_new_task': 1,
						'description': $('#description').val(),
						'due_date': $('#due_date').val()
					};				

					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__lead_page&action=br__lead_task',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__lead_task_container').html(data.response_message);
							}
							else 
							{
								$('#br__lead_task_container').html(data.response_message);
								//$('#br__lead_task_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}		
		br__lead_task_edit_form = function(id, task_id)
		{
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'id': id,
						'task_id': task_id,
						'edit_task': 1
					};				

					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__lead_page&action=br__lead_task',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__lead_task_container').html(data.response_message);
							}
							else 
							{
								$('#br__lead_task_container').html(data.response_message);
								//$('#br__lead_task_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}
		br__lead_task_delete_form = function(id, task_id)
		{
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'id': id,
						'task_id': task_id,
						'delete_task': 1
					};				

					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__lead_page&action=br__lead_task',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__lead_task_container').html(data.response_message);
							}
							else 
							{
								$('#br__lead_task_container').html(data.response_message);
								//$('#br__lead_task_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}		
		br__lead_task_edit_save_form = function(id, task_id)
		{
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'id': id,
						'task_id': task_id,
						'task__description': $('#task__description').val(),
						'task__status': $('#task__status').val(),
						'task__due_date': $('#task__due_date').val(),
						'task__date_completed': $('#task__date_completed').val(),
						'task__remarks': $('#task__remarks').val(),
						'edit_save_task': 1
					};				

					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__lead_page&action=br__lead_task',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__lead_task_container').html(data.response_message);
							}
							else 
							{
								$('#br__lead_task_container').html(data.response_message);
								//$('#br__lead_task_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}		

		br__lead_update_form = function(id)
		{
					lid = id;
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'lid': id
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__lead_page&action=br__lead_update_selected_account',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__lead_update_container').html(data.response_message);
							}
							else 
							{
								$('#br__lead_update_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}
		
		br__lead_delete_form_confirmed = function()
		{
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'lid': lid
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__lead_page&action=br__lead_delete_confirmed_selected_account',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__lead_delete_container').html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');
								$('#tr_id'+lid).hide();
							}
							else 
							{
								$('#br__lead_delete_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}
		
		br__lead_delete_form = function(id)
		{
					lid = id;
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'lid': id
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__lead_page&action=br__lead_delete_selected_account',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__lead_delete_container').html(data.response_message);
							}
							else 
							{
								$('#br__lead_delete_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}
	})

	$('#br__add_comment_save').click(
        function (e) {
					e.preventDefault();
					$.ajax({
					   type: 'post',
					   data: $("#br__add_comment_form").serialize(),
					   url: 'index.php?page=br__lead_page&action=add_task_comments',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								br__success(data.response_message);
							}
							else 
							{
								br__failed(data.response_message);
							}
					   }
				   });
        });

	$('#br__quote__send_email').click(
        function (e) {

					$('#br__form_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					
					e.preventDefault();
					$.ajax({
					   type: 'post',
					   data: $("#br__email_form").serialize(),
					   url: 'index.php?page=br__quote_page&action=send_email&email_method=lead',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#br__form_loader').html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');
							}
							else 
							{
								$('#br__form_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}
					   }
				   });
        });	

	$('#br__submit').click(
        function (e) {
			var validate = true;
			if(validate)
			{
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
					var br__group = $('#br__group').val();
					var data = {
						'br__first_name': br__first_name,
						'br__last_name': br__last_name,
						'br__address': br__address,
						'br__city': br__city,
						'br__state': br__state,
						'br__phone': br__phone,
						'br__company': br__company,
						'br__email': br__email,
						'br__postcode': br__postcode,
						'br__group': br__group,
					};

					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__lead_page&action=save',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#client-card').html('');
								//window.location = "?page=br__quote_page&lid="+data.response_message+"&lname="+br__first_name+" "+br__last_name;
								window.location = "?page=br__lead_page&action=report";
							}
							else 
							{
								br__failed(data.response_message);
							}
						   
					   }
				   });
			}
			else
			{
				br__failed('failed..');
			}
        });


});

