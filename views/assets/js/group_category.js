var selected_question_id = 0;
var btn_type = '';
var add_answer__option_type = '';
var update_answer__option_type = '';

var disabled_container = [];
var disabled_container_qid = [];
var disabled_container_arr_counter = 1;
var copy_category_id = '';
var isexecuted = 0;

$(document).ready(function(){

	$(function(){
		

		edit_model_save = function()
		{
					$('#br__edit_form_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');			
					var data = {
						'id': copy_category_id,
						'br__edit_form_text': $('#br__edit_form_text').val(),
						'br__edit_event_date_time': $('#br__edit_event_date_time').val(),
						'br__edit_max_limit': $('#br__edit_max_limit').val()
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__group&action=edit-model&method=save&category_id='+copy_category_id,
					   dataType: 'json',
					   success: function (data) 
					   {
						   //$('#br__edit_form_container').html(data.response_message);
						   $('#br__edit_form_container').html('<div class="alert alert-success" role="alert">Sucessfully Saved!</div>');
						   $('#question_content'+copy_category_id).html($('#br__edit_form_text').val());
							//window.location.reload();
					   }
				   });
		}

		edit_model = function(id)
		{
					copy_category_id = id;
					$('#br__edit_form_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');			
					var data = {
						'id': selected_item_id
					};		
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__group&action=edit-model&category_id='+id,
					   dataType: 'json',
					   success: function (data) 
					   {
					   		const str = data.response_message;
					   		const result_ = str.split("#");
					   		$('#br__edit_form_container').html('');
					   		$('#br__edit_form_text').val(result_[0]);
					   		$('#br__edit_event_date_time').val(result_[1]);
					   		$('#br__edit_max_limit').val(result_[2]);
					   }
				   });
		}

		set_primary = function()
		{
					$('#br__primary_form_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');			
					var data = {
						'id': selected_item_id
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__group&action=set-primary&category_id='+copy_category_id,
					   dataType: 'json',
					   success: function (data) 
					   {
						   $('#br__primary_form_container').html(data.response_message);
							window.location.reload();
					   }
				   });
		}


		copy_default = function()
		{
					$('#br__copy_form_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');			
					var data = {
						'id': selected_item_id
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__group&action=copy_default_pricing&category_id='+copy_category_id,
					   dataType: 'json',
					   success: function (data) 
					   {
						   $('#br__copy_form_container').html(data.response_message);
							//window.location.reload();
					   }
				   });
		}
	});

	$('#br__submit').click(
        function (e) {
			var validate = true;
			if(validate)
			{
                if(isexecuted == 0)
                {
                	isexecuted = 1;
					e.preventDefault();
					$.ajax({
					   type: 'post',
					   data: $("#answers_add_form").serialize(),
					   url: 'index.php?page=br__group&action=save',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								br__success(data.response_message);
								$('#client-card').html('');
								window.location.reload(); //window.location = "?page=br__group&action=report&ctype="+ctype;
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
					   url: 'index.php?page=br__questionnaire&action=answers_add',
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
					   url: 'index.php?page=br__questionnaire&action=answers',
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
			document.getElementById("br__minimum_container").style.display = "none";
			switch(add_answer__option_type)
			{
				case "Multiple Choice":
					var data = {
						'option_type': add_answer__option_type,
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__questionnaire&action=answers_add__add_option_new',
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
					   url: 'index.php?page=br__questionnaire&action=answers_add__add_option_new',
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
					   url: 'index.php?page=br__questionnaire&action=answers_add__add_option_new',
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__answers_container').html(data.response_message);					   
					   }
				   });
					break;
				case "Inputboxes":
					document.getElementById("br__minimum_container").style.display = "block";
					var data = {
						'option_type': add_answer__option_type,
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__questionnaire&action=answers_add__add_option_new',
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
					   url: 'index.php?page=br__questionnaire&action=reset_to_default',
					   dataType: 'json',
					   success: function (data) 
					   {
						   $('#save_all_changes_loader').html(data.response_message);
							window.location.reload();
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
					   url: 'index.php?page=br__group&action=delete_selected_group',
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
					document.getElementById("br__minimum_container"+sel_id).style.display = "none";
					var data = {
						'option_type': v,
						'selected_question_id': sel_id
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__questionnaire&action=answers_update__add_option_new',
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__answers_container'+sel_id).html(data.response_message);
					   }
				   });
					break;
				case "Checkboxes":
					document.getElementById("br__minimum_container"+sel_id).style.display = "none";
					var data = {
						'option_type': v,
						'selected_question_id': sel_id
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__questionnaire&action=answers_update__add_option_new',
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__answers_container'+sel_id).html(data.response_message);					   
					   }
				   });
					break;
				case "Comment Box":
					document.getElementById("br__minimum_container"+sel_id).style.display = "none";
					var data = {
						'option_type': v,
						'selected_question_id': sel_id
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__questionnaire&action=answers_update__add_option_new',
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__answers_container'+sel_id).html(data.response_message);					   
					   }
				   });
					break;
				case "Inputboxes":
					document.getElementById("br__minimum_container"+sel_id).style.display = "block";
					var data = {
						'option_type': v,
						'selected_question_id': sel_id
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__questionnaire&action=answers_update__add_option_new',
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
					   url: 'index.php?page=br__questionnaire&action=answers_update__add_option&selected_question_id='+sel_id+'&option_type='+update_answer__option_type,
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
					   url: 'index.php?page=br__questionnaire&action=answers_update__move&ctype='+ctype,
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
					   url: 'index.php?page=br__questionnaire&action=br__answers_update__delete_option&selected_question_id='+sel_id+'&delete_id='+v+'&option_type='+update_answer__option_type,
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
					$.ajax({
					   type: 'post',
					   data: $("#answers_update_form").serialize(),
					   url: 'index.php?page=br__group&action=answers_update__save_all_changes&a='+a+'&ctype='+a,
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
					   url: 'index.php?page=br__questionnaire&action=answers_add__add_option&option_type='+add_answer__option_type,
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
					   url: 'index.php?page=br__questionnaire&action=br__answers_add__delete_option&delete_id='+v,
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
					   url: 'index.php?page=br__questionnaire&action=answers_update&br__question_id='+selected_question_id,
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
					   url: 'index.php?page=br__questionnaire&action=answers_add_save&br__question_id='+selected_question_id,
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
					   url: 'index.php?page=br__questionnaire&action=quote-questionnaire-save&quote_id='+quote_id+'&customer_id='+customer_id,
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === false) 
							{
								$('#br__result_status').html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
							}
							else
							{
								$('#br__result_status').html(data.response_message);
								window.location = data.redirect;
							}
					   }
				   });
		}
	})	
	
	var aid = '';
	var qid = '';
	$(function(){
		dependants_container__listing = function(aid_,qid_,ctype_)
		{
			aid = aid_;
			qid = qid_;
			$('#br__dependants_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: '',
			   url: 'index.php?page=br__questionnaire&action=dependants&aid='+aid+'&qid='+qid+'&ctype='+ctype_,
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#br__dependants_container').html(data.response_message);	
			   }
		   });
		}
	})	
	
	$(function(){
		dependants_container__add_new = function(ctype)
		{
			$('#loader_').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: $("#br__dependants_form").serialize(),
			   url: 'index.php?page=br__questionnaire&action=dependants_add_new',
			   dataType: 'json',
			   success: function (data) 
			   {
				   if (data.response === true) 
				   {
					   dependants_container__listing(aid,qid,ctype);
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
		auto_check = function(id)
		{
			document.getElementById("answer"+id).checked = true;
		}
	})

	$(function(){
		dependants_container__delete = function(ctype)
		{
			$('#loader_').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: $("#br__dependants_form").serialize(),
			   url: 'index.php?page=br__questionnaire&action=dependants_delete',
			   dataType: 'json',
			   success: function (data) 
			   {
				   if (data.response === true) 
				   {
					   dependants_container__listing(aid,qid,ctype);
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
		dependants_container__show_hide = function(aid,qid)
		{
			for (let i = 1; i <= disabled_container_arr_counter; i++) 
			{
				if(disabled_container_qid[i] == qid)
				{
					$('#questonnaire_container'+disabled_container[i]).show();
				}
			}

			$.ajax({
			   type: 'post',
			   data: '',
			   url: 'index.php?page=br__questionnaire&action=dependants_show_hide&aid='+aid,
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
							disabled_container_arr_counter = disabled_container_arr_counter + 1;
							disabled_container[disabled_container_arr_counter] = array[i];
							disabled_container_qid[disabled_container_arr_counter] = qid;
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
