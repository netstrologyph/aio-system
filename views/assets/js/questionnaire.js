var selected_question_id = 0;
var btn_type = '';
var add_answer__option_type = '';
var update_answer__option_type = '';

var disabled_container = [];
var disabled_container_qid = [];
var disabled_container_arr_counter = 1;

var isexecuted = 0;

$(document).ready(function(){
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
					   url: 'index.php?page=br__questionnaire&action=save',
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								br__success(data.response_message);
								$('#client-card').html('');
								//window.location = "?page=br__questionnaire&action=report&ctype="+ctype;
								window.location.reload();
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
		delete_dependency__delete = function()
		{
					$('#br__delete_form_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');			
					var data = {
						'id': selected_dependency_id
					};		
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__questionnaire&action=delete_selected_dependency',
					   dataType: 'json',
					   success: function (data) 
					   {
					   		window.location.reload();
					   }
				   });
		}		
		delete_questionnaire__delete = function()
		{
					$('#br__delete_form_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');			
					var data = {
						'id': selected_item_id
					};				
					$.ajax({
					   type: 'post',
					   data: data,
					   url: 'index.php?page=br__questionnaire&action=delete_selected_questionnaire',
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
		dependency_details__update = function(sel_question_id)
		{
					if(sel_question_id == 0 || sel_question_id == "")
					{
						//do nothing
					}
					else
					{
						selected_question_id = sel_question_id;	
					}

					$.ajax({
					   type: 'post',
					   data: '',
					   url: 'index.php?page=br__questionnaire&action=dependency-report-update&selected_question_id='+selected_question_id,
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__details__update_container'+selected_question_id).html(data.response_message);	
					   }
				   });
		}

		details__update = function(sel_question_id)
		{
					if(sel_question_id == 0 || sel_question_id == "")
					{
						//do nothing
					}
					else
					{
						selected_question_id = sel_question_id;	
					}

					$.ajax({
					   type: 'post',
					   data: '',
					   url: 'index.php?page=br__questionnaire&action=report-update&selected_question_id='+selected_question_id,
					   dataType: 'json',
					   success: function (data) 
					   {
							$('#br__details__update_container'+selected_question_id).html(data.response_message);	
					   }
				   });
		}

		answers_update__save_all_changes = function(a,aid)
		{
					var br__category_id = $('#br__category_id'+selected_question_id).val();
					$('#save_all_changes_loader'+selected_question_id).html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
					$.ajax({
					   type: 'post',
					   data: $("#answers_update__save_all_changes"+selected_question_id).serialize(),
					   url: 'index.php?page=br__questionnaire&action=answers_update__save_all_changes&a='+a+'&aid='+aid,
					   dataType: 'json',
					   success: function (data) 
					   {
							if (data.response === true) 
							{
								$('#save_all_changes_loader'+selected_question_id).html('<div class="alert alert-success" role="alert">'+data.response_message+'</div>');
								details__update(0);
							}
							else 
							{
								$('#save_all_changes_loader'+selected_question_id).html('<div class="alert alert-danger" role="alert">'+data.response_message+'</div>');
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
		questionnaire_lead_answer_public = function(quote_id, customer_id, category_id_)
		{
					$('#br__result_status').html('<img src="views/assets/img/loading.gif" style="height:80px;" align=center>');
					$.ajax({
					   type: 'post',
					   data: $("#questionnaire_lead_answer_form").serialize(),
					   url: 'index.php?page=br__questionnaire&action=quote-questionnaire-save&sub_action=public&quote_id='+quote_id+'&customer_id='+customer_id+'&category='+category_id_,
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
	
	$(function(){
		questionnaire_lead_answer = function(quote_id, customer_id, category_id_)
		{
					$('#br__result_status').html('<img src="views/assets/img/loading.gif" style="height:80px;" align=center>');

					$.ajax({
					   type: 'post',
					   data: $("#questionnaire_lead_answer_form").serialize(),
					   url: 'index.php?page=br__questionnaire&action=quote-questionnaire-save&quote_id='+quote_id+'&customer_id='+customer_id+'&category='+category_id_,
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
	var cid = '';
	var selected_dependency_id = '';
	$(function(){
		
		dependants_container__listing_rule_type_option = function(v)
		{
			if(v == "Questions")
			{
				document.getElementById("br__question_id_hide_add_rule").style.display = "block";
				document.getElementById("br__question_id_hide_add_rule_menu_item").style.display = "none";
			}
			else
			{
				document.getElementById("br__question_id_hide_add_rule").style.display = "none";
				document.getElementById("br__question_id_hide_add_rule_menu_item").style.display = "block";
			}
		}		

		br__dependency_delete_form = function(id)
		{
			selected_dependency_id = id;
		}		
		dependants_container__add_rules_new = function(ctype)
		{
			$('#loader_').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: $("#br__dependants_add_rule_form").serialize(),
			   url: 'index.php?page=br__questionnaire&action=dependants_add_rule_new',
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#br__dependants_add_rule_container').html(data.response_message);						   
			   }
		   });
		}
		dependants_container__listing_rule_add = function(act)
		{
			var ctype_ = ctype;
			var br__category_id_add_rule = $('#br__category_id_add_rule_selected').val();
			var br__question_id_add_rule = '';
			var br__answer_id_add_rule = '';
			var br__question_id_hide_add_rule = '';

			if(act == 'add-button')
			{
			}
			else
			{
				if(br__category_id_add_rule == "")
				{
					br__category_id_add_rule = $('#br__category_id_add_rule_selected').val();
				}
				if(br__question_id_add_rule == "")
				{
					br__question_id_add_rule = $('#br__question_id_add_rule').val();
				}
				if(br__answer_id_add_rule == "")
				{
					br__answer_id_add_rule = $('#br__answer_id_add_rule').val();
				}
				if(br__question_id_hide_add_rule == "")
				{
					br__question_id_hide_add_rule = $('#br__question_id_hide_add_rule').val();
				}			
			}

			$('#br__dependants_add_rule_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: '',
			   url: 'index.php?page=br__questionnaire&action=dependants-add-rule&br__answer_id_add_rule='+br__answer_id_add_rule+'&br__question_id_add_rule='+br__question_id_add_rule+'&ctype='+ctype_+'&br__category_id_add_rule='+br__category_id_add_rule+'&br__question_id_hide_add_rule='+br__question_id_hide_add_rule,
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#br__dependants_add_rule_container').html(data.response_message);	
			   }

		   });
		}

		dependants_container__listing = function(aid_,qid_,ctype_,category_id_)
		{
			aid = aid_;
			qid = qid_;
			if(category_id_ == "")
			{
				category_id_ = $('#br__category_id').val();
			}
			cid = category_id_;
			$('#br__dependants_container').html('<div class="form-floating mb-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
			$.ajax({
			   type: 'post',
			   data: '',
			   url: 'index.php?page=br__questionnaire&action=dependants&aid='+aid+'&qid='+qid+'&ctype='+ctype_+'&category='+cid,
			   dataType: 'json',
			   success: function (data) 
			   {
					$('#br__dependants_container').html(data.response_message);	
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
					   dependants_container__listing(aid,qid,ctype,cid);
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
