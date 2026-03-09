<style>
    .ticket_logs{
        margin-left: 15px;
        margin-right: 15px;
        margin-top: -10px;
    }    
</style> 
<div class="ticket_logs">
    <?php
    if (!empty($log_entry)):
        echo form_open('logs/core_log/add_new_log_entry');
        ?>
        <div class="form-group">
            <!--<textarea id="message" name="message" vaue="<?= set_value('message'); ?>" class="form-control" placeholder="Message Text" rows="5" required="" onkeyup="javascript: textCounter('message', 'counter', 160);"></textarea>-->
            <?php
            $input_data = array(
                'name' => 'log_entry',
                'id' => 'log_entry',
                'class' => 'form-control',
                'placeholder' => 'Log Entry Text',
                'rows' => '5',
                'required' => 'required'
            );

            echo form_textarea($input_data);
            ?>
            <span style="color:red">
                <?= form_error('log_entry') ?>
            </span>
            <input type="hidden" value="<?= $item_id ?>" name="item_id">
        </div>
        <button type="submit" class="btn btn-default">Add</button>
        <button type="reset" class="btn btn-default">Reset</button>
        <hr>
        <?php
        echo form_close();
    endif;
    ?>

    <p>
        <?php
        $all_logs_form_url = 'logs/core_log/get_all_ticket_logs?ticket_id=' . $item_id;
        if (!empty($log_entry)) {
            $all_logs_form_url = 'logs/core_log/get_all_ticket_logs?ticket_id=' . $item_id . '&log_entry=1';
        }
        $all_logs_form_url = 'logs/core_log/get_all_ticket_logs?ticket_id=' . $item_id;
        echo form_open($all_logs_form_url);
        if (!empty($all_groups)):
            $groups_dropdown = array('' => 'Please Select');
            foreach ($all_groups as $group) {
                $groups_dropdown[$group->group_id] = $group->group_name;
            }
            ?>
        <div class="control-group">
            <div class="controls">
                <span class="blue">
                    Filter Comments By
                </span>:&nbsp;&nbsp;
                <?php
                echo form_dropdown('drpGroup', $groups_dropdown, $group_filter);
                echo form_submit('filter', 'Filter');
                ?>
            </div>
        </div>
        <br>
        <div class="control-group">
            <?php
        endif;
        echo form_close();
        $this->load->module('groups/groups');
        if (!empty($all_logs) || !empty($all_comments)) {
            //get user groups
            $user_group_ids = $this->groups->get_user_group_ids($user_info->user_id);
            $group_names = '-';
            if ($user_group_ids != '') {
                $groups = $this->groups->get_user_group_names($user_group_ids);
                $group_names = '';
                foreach ($groups as $group) {
                    $group_names .= $group->group_name . ', ';
                }
                if (!empty($group_names)) {
                    $group_names = trim($group_names, ', ');
                } else {
                    $group_names = '-';
                }
            }
            ?>
            <table width="100%" border="0" cellpadding="5" cellspacing="0" class="tcBorder">
                <tbody>
                    <tr class="trc2" id="log_items">
                        <td align="left">
                            <?php echo htmlspecialchars(date('d-m-Y, h:i A', $ticket_data['create_date']), ENT_QUOTES, 'UTF-8') . " " . $ticket_log->user_name . ' Group Of ' . '(' . $group_names . ')'; ?>
                        </td>
                    </tr>
                    <tr class="trc1" id="log_items">
                        <td align="left">
                            <?php echo '<span style="font-weight: bold;">Ticket Created: </span> ' . $user_info->user_name; ?>
                        </td>
                    </tr>
                    <?php
                    foreach ($all_logs as $ticket_log) {

                        //show comments logs
                        if ($show_comments == 1) {
                            $com_res = array();
                            $com_array = array();
                            foreach ($all_comments as $com_key => $com_val) {
                                foreach ($com_val as $ass_com_key => $ass_com_val) {
                                    if ($ass_com_key == 'time') {
                                        if ($ass_com_val < $ticket_log->log_date) {
                                            //get user groups
                                            $user_group_ids = $this->groups->get_user_group_ids($com_val->user_id);
                                            $group_names = '-';
                                            if ($user_group_ids != '') {
                                                $groups = $this->groups->get_user_group_names($user_group_ids);
                                                $group_names = array();
                                                foreach ($groups as $group) {
                                                    $group_names[] = $group->group_name;
                                                }
                                            }

                                            $com_array = array_merge_recursive($com_array, array(
                                                "'$ass_com_val'" => array(
                                                    'group_item_array' => $group_names,
                                                    'user_name' => $com_val->user_name,
                                                    'user_id' => $com_val->user_id,
                                                    'time' => $com_val->time,
                                                    'comment' => $com_val->comment
                                                )
                                                    )
                                            );
                                            unset($all_comments[$com_key]);
                                        }
                                    }
                                }
                            }

                            if (!empty($com_array)) {
                                ksort($com_array);
                                foreach ($com_array as $key => $value) {
                                    ?>
                                    <tr class="trc2" id="log_items">
                                        <td align="left">
                                            <?php echo htmlspecialchars(date('d-m-Y, h:i A', $value['time']), ENT_QUOTES, 'UTF-8') . " " . $value['user_name'] . " " . 'group of (' . implode(',', $value['group_item_array']) . '): '; ?>
                                        </td>
                                    </tr>
                                    <tr class="trc1" id="log_items">
                                        <td align="left">
                                            <?php echo '<span style="font-weight: bold;">Ticket Info: </span>' . $value['comment']; ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }
                        }
                        //show comments logs END
                        //show logs
                        $user_group_ids = $this->groups->get_user_group_ids($ticket_log->security_id);
                        if (!empty($group_filter) && !in_array($group_filter, $user_group_ids)) {
                            continue;
                        }

                        $group_names = '-';
                        if ($user_group_ids != '') {
                            $groups = $this->groups->get_user_group_names($user_group_ids);
                            $group_names = '';
                            foreach ($groups as $group) {
                                $group_names .= $group->group_name . ', ';
                            }
                            if (!empty($group_names)) {
                                $group_names = trim($group_names, ', ');
                            } else {
                                $group_names = '-';
                            }
                        }
                        ?>
                        <?php if ($ticket_log->log_text != '') { ?>
                            <tr class="trc2" id="log_items">
                                <td align="left">
                                    <?php echo htmlspecialchars(date('d-m-Y, h:i A', $ticket_log->log_date), ENT_QUOTES, 'UTF-8') . " " . $ticket_log->user_name . ' Group Of ' . '(' . $group_names . ')'; ?>
                                </td>
                            </tr>
                            <tr class="trc1" id="log_items">
                                <td align="left">
                                    <span style="font-weight: bold;">Ticket Info: </span><?= utf8_encode($ticket_log->log_text); ?>
                                </td>
                            </tr>
                            <?php
                        }
                        if ($ticket_log->status_text != '') {
                            ?>
                            <tr class="trc2" id="log_items">
                                <td align="left">
                                    <?php echo htmlspecialchars(date('d-m-Y, h:i A', $ticket_log->log_date), ENT_QUOTES, 'UTF-8') . " " . $ticket_log->user_name . ' Group Of ' . '(' . $group_names . ')'; ?>
                                </td>
                            </tr>
                            <tr class="trc1" id="log_items">
                                <td align="left">
                                    <span style="font-weight: bold;">Status Changed: </span><?= $ticket_log->status_text; ?>
                                </td>
                            </tr>
                            <?php
                        }
                        if ($ticket_log->support_group != '') {
                            ?>
                            <tr class="trc2" id="log_items">
                                <td align="left">
                                    <?php echo htmlspecialchars(date('d-m-Y, h:i A', $ticket_log->log_date), ENT_QUOTES, 'UTF-8') . " " . $ticket_log->user_name . ' Group Of ' . '(' . $group_names . ')'; ?>
                                </td>
                            </tr>
                            <tr class="trc1" id="log_items">
                                <td align="left">
                                    <span style="font-weight: bold;">Transfered: </span><?= $ticket_log->support_group; ?>
                                </td>
                            </tr>
                            <?php
                        }
                        if ($ticket_log->supporter_text != '') {
                            ?>
                            <tr class="trc2" id="log_items">
                                <td align="left">
                                    <?php echo htmlspecialchars(date('d-m-Y, h:i A', $ticket_log->log_date), ENT_QUOTES, 'UTF-8') . " " . $ticket_log->user_name . ' Group Of ' . '(' . $group_names . ')'; ?>
                                </td>
                            </tr>
                            <tr class="trc1" id="log_items">
                                <td align="left">
                                    <span style="font-weight: bold;">Transfered: </span><?= $ticket_log->supporter_text; ?>
                                </td>
                            </tr>
                            <?php
                        }
                        if ($ticket_log->priority_text != '') {
                            ?>
                            <tr class="trc2" id="log_items">
                                <td align="left">
                                    <?php echo htmlspecialchars(date('d-m-Y, h:i A', $ticket_log->log_date), ENT_QUOTES, 'UTF-8') . " " . $ticket_log->user_name . ' Group Of ' . '(' . $group_names . ')'; ?>
                                </td>
                            </tr>
                            <tr class="trc1" id="log_items">
                                <td align="left">
                                    <span style="font-weight: bold;">Priority Changed To: </span><?= $ticket_log->priority_text; ?>
                                </td>
                            </tr>
                            <?php
                        }
                        if ($ticket_log->sla_text != '') {
                            ?>
                            <tr class="trc2" id="log_items">
                                <td align="left">
                                    <?php echo htmlspecialchars(date('d-m-Y, h:i A', $ticket_log->log_date), ENT_QUOTES, 'UTF-8') . " " . $ticket_log->user_name . ' Group Of ' . '(' . $group_names . ')'; ?>
                                </td>
                            </tr>
                            <tr class="trc1" id="log_items">
                                <td align="left">
                                    <?= $ticket_log->sla_text; ?>
                                </td>
                            </tr>
                            <?php
                        }
                    }
                    //show comments logs
                    if ($show_comments == 1 && !empty($all_comments)) {
                        $com_res = array();
                        $com_array = array();
                        foreach ($all_comments as $com_key => $com_val) {
                            foreach ($com_val as $ass_com_key => $ass_com_val) {
                                if ($ass_com_key == 'time') {

                                    //get user groups
                                    $user_group_ids = $this->groups->get_user_group_ids($com_val->user_id);
                                    $group_names = array();
                                    if ($user_group_ids != '') {
                                        $groups = $this->groups->get_user_group_names($user_group_ids);
                                        $group_names = '';
                                        foreach ($groups as $group) {
                                            $group_names[] = $group->group_name;
                                        }
                                    }
                                    $com_array = array_merge_recursive($com_array, array(
                                        $ass_com_val => array(
                                            'group_item_array' => $group_names,
                                            'user_name' => $com_val->user_name,
                                            'user_id' => $com_val->user_id,
                                            'time' => $com_val->time,
                                            'comment' => $com_val->comment
                                        )
                                            )
                                    );
                                    unset($all_comments[$com_key]);
                                }
                            }
                        }

                        if (!empty($com_array)) {
                            ksort($com_array);
                            foreach ($com_array as $key => $value) {
                                ?>
                                <tr class="trc2" id="log_items">
                                    <td align="left">
                                        <?php echo htmlspecialchars(date('d-m-Y, h:i A', $value['time']), ENT_QUOTES, 'UTF-8') . " " . $value['user_name'] . " " . 'group of (' . implode(',', $value['group_item_array']) . '): '; ?>
                                    </td>
                                </tr>
                                <tr class="trc1" id="log_items">
                                    <td align="left">
                                        <?php echo '<span style="font-weight: bold;">Ticket Info: </span><span dir="auto">' . $value['comment'] . '</span>'; ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>