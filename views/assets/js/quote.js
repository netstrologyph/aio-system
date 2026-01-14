
$(document).ready(function(){

	$('#br__add_email_template_submit').click(
	        function (e) {
				var validate = true;
						e.preventDefault();
						$('#br__email_template_add_container_loader').html('<img src="views/assets/img/loading.gif" style="height:80px;" align=center>');					
						$.ajax({
						   type: 'post',
						   data: $("#br__add_email_template_submit_form").serialize(),
						   url: 'index.php?page=br__quote_page&action=br__email_template_add',
						   dataType: 'json',
						   success: function (data) 
						   {
								if (data.response === true) 
								{
									location.reload();
								}
								else 
								{
									$('#br__email_template_add_container_loader').html(data.response_message);
								}
							   
						   }
					   });
	        });
			
	
	$(function(){
		var qid = '';	
		var email_template_id = '';

		populate_template = function(d)
		{
			document.getElementById("br__email_subject").value = subject[d];
			document.getElementById("br__email_message").value = document.getElementById("content-"+d).value;
		}

		br__get_selected_email_template_edit_save = function(a)
		{
					$('#br__email_template_update_container_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					$.ajax({
					   type: 'post',
					   data: $("#br__email_template_edit_modal_form").serialize(),
					   url: 'index.php?page=br__quote_page&action=br__get_selected_email_template_edit_save',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								location.reload();
							}
							else 
							{
								$('#br__email_template_update_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}
					   }
				   });
		}

		br__email_template_delete = function()
		{
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'id': email_template_id
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__quote_page&action=br__email_template_delete',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								location.reload();
							}
							else 
							{
								$('#br__email_template_delete_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}

		br__email_template_delete_form_confirmed = function(id)
		{
					email_template_id = id;

					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'id': id
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__quote_page&action=br__email_template_delete_confirmed',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__email_template_delete_container').html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');
								$('#tr_id'+cid).hide();
							}
							else 
							{
								$('#br__email_template_delete_container_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}

		br__email_template_edit_form = function(id)
		{
					email_template_id = id;

					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'id': id
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__quote_page&action=br__get_selected_email_template_edit',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader').html('');
								$('#br__email_template_update_container').html(data.response_message);
							}
							else 
							{
								$('#save_all_changes_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}						   
					   }
				   });
		}		

		quote_new__search = function()
		{
			$('#br__quote_search_container_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: $("#br__quote_search_form").serialize(), 
			   url: 'index.php?page=br__quote_page&action=br__quote_search',
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#br__quote_search_container_loader').html(data.response_message);	
			   }
		   });
		}
		
		quote_questionnaire__save = function(qid)
		{
			$('#br__edit_quote_answer_modal_form_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: $("#br__edit_answers_modal_form").serialize(), 
			   url: 'index.php?page=br__questionnaire&action=save_quote_questionnaire',
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#br__edit_quote_answer_modal_form_container').html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');	
					$('#br__edit_quote_answer_modal_form_loader').html('');
					location.reload();
			   }
		   });
		}


        		
		br__quote_delete_form_confirmed = function()
		{
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var data = {
						'qid': qid
					};					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__quote_page&action=br__quote_delete_confirmed_selected_account',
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
		
		br__quote_delete_form = function(id, name)
		{
					qid = id;
					$('#br__lead_delete_container').html('Are you sure you want to delete the quote "'+name+'"');
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
		}

		admin_quote_questionnaire__add_new = function(qid)
		{
			$('#br__edit_admin_quote_answer_modal_form_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: $("#br__edit_options_admin_questionnaire_form").serialize(),
			   url: 'index.php?page=br__admin_questionnaire&action=add_admin_quote_questionnaire',
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#br__edit_options_modal_form_container').html('');	
					$('#br__edit_admin_quote_answer_modal_form_loader').html('');
					quote_view__admin_edit_options_questionnaire(qid);
			   }
		   });
		}

		admin_quote_questionnaire__save = function(qid)
		{
			$('#br__edit_admin_quote_answer_modal_form_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: $("#br__edit_options_admin_questionnaire_form").serialize(),
			   url: 'index.php?page=br__admin_questionnaire&action=save_quote_questionnaire',
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#br__edit_options_modal_form_container').html('');	
					$('#br__edit_admin_quote_answer_modal_form_loader').html('');
					quote_view__admin_edit_options_questionnaire(qid);
			   }
		   });
		}

		admin_quote_questionnaire__delete = function(qid)
		{
			$('#br__edit_admin_quote_answer_modal_form_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: $("#br__edit_options_admin_questionnaire_form").serialize(),
			   url: 'index.php?page=br__admin_questionnaire&action=delete_quote_questionnaire',
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#br__edit_options_questionnaire_modal_form_container').html('');	
					$('#br__edit_admin_quote_answer_modal_form_loader').html('');
					quote_view__admin_edit_options_questionnaire(qid);
			   }
		   });
		}

		quote_questionnaire__delete = function(qid)
		{
			$('#br__edit_quote_answer_modal_form_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: $("#br__edit_answers_modal_form").serialize(),
			   url: 'index.php?page=br__questionnaire&action=delete_quote_questionnaire',
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#br__edit_options_modal_form_container').html('');	
					$('#br__edit_quote_answer_modal_form_loader').html('');
					quote_view__edit_answers(qid,0);
			   }
		   });
		}

		
		quote_questionnaire__add_new = function(qid)
		{
			$('#br__edit_quote_answer_modal_form_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: $("#br__edit_answers_modal_form").serialize(),
			   url: 'index.php?page=br__questionnaire&action=add_quote_questionnaire',
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#br__edit_options_modal_form_container').html('');	
					$('#br__edit_quote_answer_modal_form_loader').html('');
					quote_view__edit_answers(qid,0);
			   }
		   });
		}

		quote_view__admin_edit_options = function(qid)
		{
			$('#br__edit_options_modal_form_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: '',
			   url: 'index.php?page=br__admin&action=update_menu_option_quote_details&id='+qid,
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#br__edit_options_modal_form_container').html(data.response_message);	
			   }
		   });
		}

		quote_view__edit_answers = function(qid,cid)
		{
			$('#br__edit_quote_answer_modal_form_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: '',
			   url: 'index.php?page=br__questionnaire&action=quote_answers_edit&quote_id='+qid+'&customer_id='+cid,
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#br__edit_quote_answer_modal_form_container').html(data.response_message);	
			   }
		   });
		}

		quote_view__admin_edit_options_questionnaire = function(qid,cid)
		{
			$('#br__edit_options_questionnaire_modal_form_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: '',
			   url: 'index.php?page=br__admin_questionnaire&action=quote_admin_answers_edit&quote_id='+qid+'&customer_id='+cid,
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#br__edit_options_questionnaire_modal_form_container').html(data.response_message);	
			   }
		   });
		}

		quote_view__show_answers = function(qid,cid)
		{
			$('#quote_view__show_answers_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: '',
			   url: 'index.php?page=br__questionnaire&action=quote_answers&quote_id='+qid+'&customer_id='+cid,
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#quote_view__show_answers_container').html(data.response_message);	
			   }
		   });
		}

		quote_view__show_activity = function(qid)
		{
			$('#quote_view__show_activity_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: '',
			   url: 'index.php?page=br__quote_page&action=show_activity&quote_id='+qid,
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#quote_view__show_activity_container').html(data.response_message);	
			   }
		   });
		}

		quote_view__show_comments = function(qid)
		{
			$('#quote_view__show_comments_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: '',
			   url: 'index.php?page=br__quote_page&action=show_comments&quote_id='+qid,
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#quote_view__show_comments_container').html(data.response_message);	
			   }
		   });
		}

		quote_view__discount_select = function(v)
		{
			if(v == "FIXED")
			{
				$('#br__discount_value_fixed_container').show();
				$('#br__discount_value_percentage_container').hide();
			}
			if(v == "PERCENTAGE")
			{
				$('#br__discount_value_fixed_container').hide();
				$('#br__discount_value_percentage_container').show();
			}
		}
	})	
	
	$('#br__submit_admin_edit_options').click(
			function (e) {
				var validate = true;
				if(validate)
				{

						e.preventDefault();
						$.ajax({
						   type: 'post',
						   data: $("#br__edit_options_modal_form").serialize(),
						   url: '?page=br__admin&action=update_menu_option_quote_save',
						   dataType: 'json',
						   success: function (data) 
						   {
								if (data.response === true) 
								{
									window.location = data.redirect;
								}
								else 
								{
									alert(data.response_message);
								}
						   }
					   });
				}
				else
				{
					alert('failed..');
				}
			});
	
	$('#br__submit').click(
        function (e) {
			var validate = true;
			if(validate)
			{
					e.preventDefault();
					$.ajax({
					   type: 'post',
					   data: $("#quote_form").serialize(),
					   url: 'index.php?page=br__quote_page&action=save',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								br__success(data.response_message);
								window.location = data.redirect;
								$('#client-card').html('');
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
	
	$('#br__add_comment_save').click(
        function (e) {
					e.preventDefault();
					$.ajax({
					   type: 'post',
					   data: $("#br__add_comment_form").serialize(),
					   url: 'index.php?page=br__quote_page&action=add_comments',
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
					   url: 'index.php?page=br__quote_page&action=send_email',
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
	
	$('#br__update_quote_price').click(
        function (e) {
					e.preventDefault();
					$.ajax({
					   type: 'post',
					   data: $("#br__price_form").serialize(),
					   url: 'index.php?page=br__quote_page&action=update_discount_price',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								br__success2(data.response_message);
							}
							else 
							{
								br__failed2(data.response_message);
							}
					   }
				   });
        });	
	
	$('#br__type').change(
        function (e) {
			if($(this).val() == "QUESTIONNAIRE")
			{
				$('#br__service_fee').val('0');
				$( "#br__service_fee" ).prop( "disabled", true );
			}
			else
			{
				$( "#br__service_fee" ).prop( "disabled", false );
			}
        });	
	
	
	
	$('#br__add_new_customer').change(
        function (e) {
			var check_result = ($(this).is(":checked"));
			$('#br__quote_search_container_selected').html('');
			$('#br__lead_id').val('');
			$('#lead_form_container').show();
			$('#lead_search_container').hide();
        });	
	
	$('#br__existing_customer').change(
        function (e) {
				$('#lead_form_container').hide();
				$('#lead_search_container').show();
        });	

	$(myleads).each( function(index, item) {
		var option = $('<option value="'+item+' #'+index+'">'+item+'</option>');
		$('#br__lead_list').append(option);
	});



});

