<?php $temp = $data['result_data']; ?>

																<?php for ($x = 0; $x< count($temp); $x++) { ?>
                                                                    <div style="margin-left: 20px;">
                                                                <input type="hidden" id="cid" name="cid" value="<?php echo $temp[$x]['id']; ?>" />
                                                                <p>
                                                                  <input class="form-check-input" type="checkbox" role="switch" id="all_users_leads_access" name="all_users_leads_access" value="1" <?php if($temp[$x]['all_users_leads_access']) echo "checked"; ?>>
                                                                  <label class="form-check-label" for="flexSwitchCheckDefault">All users leads access</label>
                                                                <p></p>

                                                                  <input class="form-check-input" type="checkbox" role="switch" id="all_users_quotes_access" name="all_users_quotes_access" value="1" <?php if($temp[$x]['all_users_quotes_access']) echo "checked"; ?>>
                                                                  <label class="form-check-label" for="flexSwitchCheckDefault">All users quotes access</label>

</p><p>
                                                                  <input class="form-check-input" type="checkbox" role="switch" id="share_my_credit" name="share_my_credit" value="1" <?php if($temp[$x]['share_my_credit']) echo "checked"; ?>>
                                                                  <label class="form-check-label" for="flexSwitchCheckDefault">Share my credit</label>

</p><p>
                                                                  <input class="form-check-input" type="checkbox" role="switch" id="add_leads" name="add_leads" value="1" <?php if($temp[$x]['add_leads']) echo "checked"; ?>>
                                                                  <label class="form-check-label" for="flexSwitchCheckDefault">Add leads</label>

</p><p>
                                                                  <input class="form-check-input" type="checkbox" role="switch" id="update_leads" name="update_leads" value="1" <?php if($temp[$x]['update_leads']) echo "checked"; ?>>
                                                                  <label class="form-check-label" for="flexSwitchCheckDefault">Update leads</label>

</p><p>
                                                                  <input class="form-check-input" type="checkbox" role="switch" id="delete_leads" name="delete_leads" value="1" <?php if($temp[$x]['delete_leads']) echo "checked"; ?>>
                                                                  <label class="form-check-label" for="flexSwitchCheckDefault">Delete leads</label>
</p><p>

                                                                  <input class="form-check-input" type="checkbox" role="switch" id="add_quotes" name="add_quotes" value="1" <?php if($temp[$x]['add_quotes']) echo "checked"; ?>>
                                                                  <label class="form-check-label" for="flexSwitchCheckDefault">Add quotes</label>

</p><p>
                                                                  <input class="form-check-input" type="checkbox" role="switch" id="update_quotes" name="update_quotes" value="1" <?php if($temp[$x]['update_quotes']) echo "checked"; ?>>
                                                                  <label class="form-check-label" for="flexSwitchCheckDefault">Update quotes</label>

</p><p>
                                                                  <input class="form-check-input" type="checkbox" role="switch" id="delete_quotes" name="delete_quotes" value="1" <?php if($temp[$x]['delete_quotes']) echo "checked"; ?>>
                                                                  <label class="form-check-label" for="flexSwitchCheckDefault">Delete quotes</label>
</p><p>
                                                                <?php if($data['result_data'] <> "") echo $data['msg']; ?></p>

                                                            </div>
																<?php } ?>
