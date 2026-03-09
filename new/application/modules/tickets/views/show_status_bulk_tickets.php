<style>    
    .table_header{
        font-size: 13px;
        font-weight: bold;
        text-align: center;
    }
</style> 
<?php echo form_open_multipart('tickets/bulk_update/show_status_bulk_tickets', array('id' => 'show_status_bulk_tickets')); ?>
<div class="col-md-10">
    <div class="row">
        <pre><?php echo lang('tickets:show_status_bulk_upload_instructions') ?></pre>
        <br/>
        <input type="file" name="users_file" size="20" accept=".csv" id="users_file" required />
    </div>
    <br/><br/>
    <div class="row">
        <input type="submit" class="btn-md btn-primary" name="upload_button" value="<?php echo lang('tickets:upload'); ?>" />
    </div>
</div>
<?php echo form_close(); ?>

<?php if (sizeof($excel_result) > 0): ?>

    <table class="table table-bordered" id="dataTables-example">
        <thead class="thead-inverse">
            <tr>
                <th class="table_header" colspan="5"><?php echo $file_name . " " . lang('tickets:number_of_rows') . "(<span style='color:red;font-weight:bold;font-size:14px'>" . sizeof($excel_result) . "</span>)" ?></th>
            </tr>
            <tr>
                <th class="table_header"><?= lang('tickets:ticket_number'); ?></th>
                <th class="table_header"><?= lang('tickets:status'); ?></th>
                <th class="table_header"><?= lang('tickets:closing_date'); ?></th>
                <th class="table_header"><?= lang('tickets:message'); ?></th>

            </tr>
        </thead>
        <tbody>
            <?php foreach ($excel_result as $ticket_info): ?>
                <tr class="odd gradeX">
                    <td><?= $ticket_info['ticket_id'] ?></td>
                    <td><?= $ticket_info['status'] ?></td>
                    <td><?= $ticket_info['closing_date'] ?></td>
                    <td><?= $ticket_info['msg'] ?></td>

                </tr>
                <?php
            endforeach;
            ?>
        </tbody>
    </table>
<?php endif; ?>