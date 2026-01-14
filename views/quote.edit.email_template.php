<?php $temp = $data['result_data']; ?>
<?php for ($x = 0; $x< count($temp); $x++) { ?>
<input type="hidden" id="id" name="id" value="<?php echo $temp[$x]['id']; ?>" />
<p><strong>Subject:</strong><br /><input type="text" class="form-control" name="subject" id="subject" value="<?php echo $temp[$x]['subject']; ?>" /></p>
<br><INPUT TYPE="button" NAME="insert" VALUE="Prospect First Name" class="btn-xs" onClick="this.form.content.value=this.form.content.value.concat('%CustomerFirstName%');">
    <INPUT TYPE="button" NAME="insert" VALUE="Prospect Surname" class="btn-xs" onClick="this.form.content.value=this.form.content.value.concat('%CustomerLastName%');">
    <INPUT TYPE="button" NAME="insert" VALUE="Prospect Company" class="btn-xs" onClick="this.form.content.value=this.form.content.value.concat('%CompanyName%');">
    <INPUT TYPE="button" NAME="insert" VALUE="Prospect Email Address" class="btn-xs" onClick="this.form.content.value=this.form.content.value.concat('%CustomerEmail%');">
    <INPUT TYPE="button" NAME="insert" VALUE="Your First Name" class="btn-xs" onClick="this.form.content.value=this.form.content.value.concat('%UserFirstName%');">
    <INPUT TYPE="button" NAME="insert" VALUE="Your Surname" class="btn-xs" onClick="this.form.content.value=this.form.content.value.concat('%UserLastName%');">
<p><strong>Content:</strong><br /><textarea name="content" id="content" class="form-control"><?php echo $temp[$x]['content']; ?></textarea></p>
<?php } ?>
