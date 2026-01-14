var selected_question_id = 0;
var btn_type = '';
var add_answer__option_type = '';
var update_answer__option_type = '';

$(document).ready(function(){ 

	$('#br__submit').click(
        function (e) {
			var validate = true;
			if(validate)
			{
					e.preventDefault();
					$.ajax({
					   type: 'post',
					   data: $("#answers_add_form").serialize(),
					   url: 'index.php?page=br__admin_questionnaire&action=save',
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


	$('.btn-primary').click(
        function (e) 
		{
			e.preventDefault();
			
			$('#popup_container').html('<img src="views/assets/img/loading.gif" style="height:80px;" align=center>');
			switch(btn_type)
			{
				
				case "answers_add":
					var data = {
						'br__question_id': selected_question_id,
					};
					
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__admin_questionnaire&action=answers_add',
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#popup_container').html(data.response_message);					   
					   }
				   });
					break;
				
				case "answers":
					var data = {
						'br__question_id': selected_question_id,
					};

					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__admin_questionnaire&action=answers',
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#popup_container').html(data.response_message);					   
					   }
				   });
					break;
			}
		}
	);	
	
	$('#br__type').change(
        function (e) 
		{
			add_answer__option_type = $(this).val();
			switch(add_answer__option_type)
			{
				case "Multiple Choice":
					var data = {
						'option_type': add_answer__option_type,
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__admin_questionnaire&action=answers_add__add_option_new',
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__answers_container').html(data.response_message);					   
					   }
				   });
					break;
				case "Checkboxes":
					var data = {
						'option_type': add_answer__option_type,
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__admin_questionnaire&action=answers_add__add_option_new',
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__answers_container').html(data.response_message);					   
					   }
				   });
					break;
				case "Comment Box":
					var data = {
						'option_type': add_answer__option_type,
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__admin_questionnaire&action=answers_add__add_option_new',
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__answers_container').html(data.response_message);					   
					   }
				   });
					break;
			}
		}
	);
	
	var selected_item_id = '';
	$(function(){
		delete_selection__delete = function(id)
		{
			selected_item_id = id;
		}
	})
	
	
	$(function(){
		reset_questionnaire__to_default = function()
		{
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');			
					var data = {
						'id': selected_item_id
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__admin_questionnaire&action=reset_to_default',
					   dataType: 'json',
					   success: function (data) 
					   {
						   $('#save_all_changes_loader').html(data.response_message);
							location.reload();
					   }
				   });
		}
	})
	
	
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
					   url: 'index.php?page=br__admin_questionnaire&action=delete_selected_admin_questionnaire',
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
		br__type_update = function(v, sel_id)
		{
			update_answer__option_type = v;
			switch(v)
			{
				case "Multiple Choice":
					var data = {
						'option_type': v,
						'selected_question_id': sel_id
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__admin_questionnaire&action=answers_update__add_option_new',
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__answers_container'+sel_id).html(data.response_message);
					   }
				   });
					break;
				case "Checkboxes":
					var data = {
						'option_type': v,
						'selected_question_id': sel_id
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__admin_questionnaire&action=answers_update__add_option_new',
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__answers_container'+sel_id).html(data.response_message);					   
					   }
				   });
					break;
				case "Comment Box":
					var data = {
						'option_type': v,
						'selected_question_id': sel_id
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__admin_questionnaire&action=answers_update__add_option_new',
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__answers_container'+sel_id).html(data.response_message);					   
					   }
				   });
					break;
			}			
		}
	})
	
	$(function(){
		answers_update__add_option = function(sel_id, v, t)
		{
			update_answer__option_type = t;
					$.ajax({
					   type: 'post',
					   data: $("#answers_update_form").serialize(),
					   url: 'index.php?page=br__admin_questionnaire&action=answers_update__add_option&selected_question_id='+sel_id+'&option_type='+update_answer__option_type,
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__answers_container'+sel_id).html(data.response_message);	
					   }
				   });
		}
	})
	
	$(function(){
		answers_update__move = function(action, selected_id, move_id, ctype)
		{
					$('#answers_update__move_loader_'+action+selected_id).html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');			
					var data = {
						'do_action': action,
						'selected_id': selected_id,
						'move_id': move_id
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__admin_questionnaire&action=answers_update__move&ctype='+ctype,
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#answers_update__move_loader_'+action+selected_id).html(data.response_message);					   
							window.location = data.redirect;
					   }
				   });					
		}
	})
	
	$(function(){
		answers_update__delete_option = function(sel_id, v, t)
		{
			update_answer__option_type = t;
					$.ajax({
					   type: 'post',
					   data: $("#answers_update_form").serialize(),
					   url: 'index.php?page=br__admin_questionnaire&action=br__answers_update__delete_option&selected_question_id='+sel_id+'&delete_id='+v+'&option_type='+update_answer__option_type,
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__answers_container'+sel_id).html(data.response_message);	
					   }
				   });
		}
	})
	$(function(){
		answers_update__save_all_changes = function(a)
		{
					$('#save_all_changes_loader').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					var br__category_id = $('#br__category_id').val();
					$.ajax({
					   type: 'post',
					   data: $("#answers_update_form").serialize(),
					   url: 'index.php?page=br__admin_questionnaire&action=answers_update__save_all_changes&a='+'&ctype='+a+'&category='+br__category_id,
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

	
	$(function(){
		answers_add__add_option = function(v)
		{
					$.ajax({
					   type: 'post',
					   data: $("#answers_add_form").serialize(),
					   url: 'index.php?page=br__admin_questionnaire&action=answers_add__add_option&option_type='+add_answer__option_type,
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__answers_container').html(data.response_message);	
					   }
				   });
		}
	})
	$(function(){
		answers_add__delete_option = function(v)
		{
					$.ajax({
					   type: 'post',
					   data: $("#answers_add_form").serialize(),
					   url: 'index.php?page=br__admin_questionnaire&action=br__answers_add__delete_option&delete_id='+v,
					   dataType: 'json',

					   success: function (data) 
					   {
							$('#br__answers_container').html(data.response_message);	
					   }
				   });
		}
	})
	
	$(function(){
		answers_update = function(v)
		{
					$('#br__result_status').html('<img src="views/assets/img/loading.gif" style="height:80px;" align=center>');
					selected_question_id = v;
					$.ajax({
					   type: 'post',
					   data: $("#answers_update_form").serialize(),
					   url: 'index.php?page=br__admin_questionnaire&action=answers_update&br__question_id='+selected_question_id,
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__result_status').html(data.response_message);					   
					   }
				   });
		}
	})
	
	$(function(){
		answers_add = function(v)
		{
					$('#br__result_status').html('<img src="views/assets/img/loading.gif" style="height:80px;" align=center>');
					selected_question_id = v;
					$.ajax({
					   type: 'post',
					   data: $("#answers_update_form").serialize(),
					   url: 'index.php?page=br__admin_questionnaire&action=answers_add_save&br__question_id='+selected_question_id,
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__result_status').html(data.response_message);
					   }
				   });
		}
	})	
	
	
	$(function(){
		questionnaire_lead_answer = function(quote_id, customer_id)
		{
					$('#br__result_status').html('<img src="views/assets/img/loading.gif" style="height:80px;" align=center>');
					$.ajax({
					   type: 'post',
					   data: $("#questionnaire_lead_answer_form").serialize(),
					   url: 'index.php?page=br__admin_questionnaire&action=quote-questionnaire-save&quote_id='+quote_id+'&customer_id='+customer_id,
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__result_status').html(data.response_message);
							window.location = data.redirect;
					   }
				   });
		}
	})	
	
	var aid = '';
	var qid = '';
	$(function(){
		dependants_container__listing = function(aid_,qid_,category_id_)
		{
			aid = aid_;
			qid = qid_;
			$('#br__dependants_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: '',
			   url: 'index.php?page=br__admin_questionnaire&action=dependants&aid='+aid+'&qid='+qid+'&category='+category_id_,
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#br__dependants_container').html(data.response_message);	
			   }
		   });
		}
	})	
	
	$(function(){
		dependants_container__add_new = function()
		{
			$('#loader_').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: $("#br__dependants_form").serialize(),
			   url: 'index.php?page=br__admin_questionnaire&action=dependants_add_new',
			   dataType: 'json',
			   success: function (data) 
			   {
				   if (data.response === true) 
				   {
					   dependants_container__listing(aid,qid);
				   }
				   else
				   {
						$('#br__dependants_container').html(data.response_message);						   
				   }
			   }
		   });
		}
	})	

	$(function(){
		dependants_container__delete = function()
		{
			$('#loader_').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: $("#br__dependants_form").serialize(),
			   url: 'index.php?page=br__admin_questionnaire&action=dependants_delete',
			   dataType: 'json',
			   success: function (data) 
			   {
				   if (data.response === true) 
				   {
					   dependants_container__listing(aid,qid);
				   }
				   else
				   {
						$('#br__dependants_container').html(data.response_message);						   
				   }
			   }
		   });
		}
	})	

	$(function(){
		dependants_container__show_hide = function(aid)
		{
			$.ajax({
			   type: 'post',
			   data: '',
			   url: 'index.php?page=br__admin_questionnaire&action=dependants_show_hide&aid='+aid,
			   dataType: 'json',
			   success: function (data) 
			   {
				   var data_to_show_hide = data.response_message;
				   var data_to_show_hide_action = data.redirect;
				   
				   var array = data_to_show_hide.split(",");
				   var array_action = data_to_show_hide_action.split(",");
				   
					$.each(array,function(i){
						if(array_action[i] == "DISABLED")
						{
							$('#questonnaire_container'+array[i]).hide();
						}
						else
						{
							$('#questonnaire_container'+array[i]).show();								  
						}
					});			
			   }
		   });
		}
	})
});

