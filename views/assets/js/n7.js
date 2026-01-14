var selected_question_id = 0;
var btn_type = '';
var add_answer__option_type = '';
var update_answer__option_type = '';

$(document).ready(function(){ 

	var aid = '';
	var qid = '';
	var selected_item_id = '';

	/* ###############################################
	################# nav menu #######################
	############################################### */
	$('#br__submit').click(
        function (e) {
			var validate = true;
			if(validate)
			{
					e.preventDefault();
					$.ajax({
					   type: 'post',
					   data: $("#answers_add_form").serialize(),
					   url: 'index.php?page=n7&action=save',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								br__success(data.response_message);
								//window.location = "?page=br__admin_questionnaire&action=report&ctype="+ctype;
								window.location.reload();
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


	$(function(){
		delete_questionnaire__delete = function()
		{
					$('#br__delete_form_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');			
					var data = {
						'id': selected_item_id
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=n7&action=delete',
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__delete_form_container').html(data.response_message);					   
							$("#items_container"+selected_item_id).hide();
							window.location = data.redirect;
					   }
				   });
		}
	})


	$(function(){
			answers_update__save_all_changes = function()
			{
						$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
						var br__category_id = $('#br__category_id').val();
						$.ajax({
						   type: 'post',
						   data: $("#answers_update_form").serialize(),
						   url: 'index.php?page=n7&action=save-all',
						   dataType: 'json',
						   success: function (data) 
						   {
								if (data.response === true) 
								{
									$('#save_all_changes_loader').html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');
									window.location.reload();
								}
								else 
								{
									$('#save_all_changes_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
								}						   
								$('#br__answers_container'+sel_id).html(data.response_message);	
						   }
					   });
			}
		})	

	/* ###############################################
	################# end ############################
	############################################### */



	/* ###############################################
	################# pages ##########################
	############################################### */
		$('#br__submit_pages').click(
        function (e) {
			var validate = true;
			if(validate)
			{
					e.preventDefault();
					$.ajax({
					   type: 'post',
					   data: $("#answers_add_form").serialize(),
					   url: 'index.php?page=n7&action=save-pages',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								br__success(data.response_message);
								//window.location = "?page=br__admin_questionnaire&action=report&ctype="+ctype;
								window.location.reload();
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

	$(function(){
		delete_questionnaire__pages__delete = function()
		{
					$('#br__delete_form_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');			
					var data = {
						'id': selected_item_id
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=n7&action=delete-pages',
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__delete_form_container').html(data.response_message);					   
							$("#items_container"+selected_item_id).hide();
							window.location = data.redirect;
					   }
				   });
		}
	})

	$(function(){
		answers_update_pages__save_all_changes = function()
		{
						$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
						var br__category_id = $('#br__category_id').val();
						$.ajax({
						   type: 'post',
						   data: $("#answers_update_form").serialize(),
						   url: 'index.php?page=n7&action=save-all-pages',
						   dataType: 'json',
						   success: function (data) 
						   {
								if (data.response === true) 
								{
									$('#save_all_changes_loader').html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');
									window.location.reload();
								}
								else 
								{
									$('#save_all_changes_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
								}						   
								$('#br__answers_container'+sel_id).html(data.response_message);	
						   }
					   });
		}
	})        
	/* ###############################################
	################# end ############################
	############################################### */



	/* ###############################################
	################# pages ##########################
	############################################### */
		$('#br__submit_content').click(
        function (e) {
			var validate = true;
			if(validate)
			{
					e.preventDefault();
					$.ajax({
					   type: 'post',
					   data: $("#answers_add_form").serialize(),
					   url: 'index.php?page=n7&action=save-content',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								br__success(data.response_message);
								//window.location = "?page=br__admin_questionnaire&action=report&ctype="+ctype;
								window.location.reload();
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

	$(function(){
		delete_questionnaire__content__delete = function()
		{
					$('#br__delete_form_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');			
					var data = {
						'id': selected_item_id
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=n7&action=delete-content',
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__delete_form_container').html(data.response_message);					   
							$("#items_container"+selected_item_id).hide();
							window.location = data.redirect;
					   }
				   });
		}
	})

	$(function(){
		answers_update_content__save_all_changes = function()
		{
						$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
						var br__category_id = $('#br__category_id').val();
						$.ajax({
						   type: 'post',
						   data: $("#answers_update_form").serialize(),
						   url: 'index.php?page=n7&action=save-all-content',
						   dataType: 'json',
						   success: function (data) 
						   {
								if (data.response === true) 
								{
									$('#save_all_changes_loader').html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');
									window.location.reload();
								}
								else 
								{
									$('#save_all_changes_loader').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
								}						   
								$('#br__answers_container'+sel_id).html(data.response_message);	
						   }
					   });
		}
	})        
	/* ###############################################
	################# end ############################
	############################################### */


	$(function(){
		delete_selection__delete = function(id)
		{
			selected_item_id = id;
		}
	})


});

