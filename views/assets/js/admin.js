$(document).ready(function(){
	$('#br__submit').click(
			function (e) {
				var validate = true;
				if(validate)
				{
						e.preventDefault();
						$.ajax({
						   type: 'post',
						   data: $("#update_menu_option_form").serialize(),
						   url: '?page=br__admin&action=update_menu_option_save',
						   dataType: 'json',
						   success: function (data) 
						   {
								if (data.response === true) 
								{
									br__success(data.response_message);
									//window.location = data.redirect;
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


	$('#vat_registered').change(
			function (e) {
				if(document.getElementById('vat_registered').checked)
					$("#vat_inclusive_exclusive_container").show(); 
				else
					$("#vat_inclusive_exclusive_container").hide(); 
	});

	if($("#vat_registered_hid").val() == "YES")
		$("#vat_inclusive_exclusive_container").show(); 
	else
		$("#vat_inclusive_exclusive_container").hide(); 
	
});
