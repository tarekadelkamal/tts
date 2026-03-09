<div class="col-lg-12"> 
    <div class="panel-body">
        <div class="dataTable_wrapper">
            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                <thead>
                    <tr>
                        <th><?php echo lang('tickets:file_name'); ?></th>
                        <th><?php echo lang('tickets:type'); ?></th>
                        <th><?php echo lang('tickets:size'); ?></th>
                        <th><?php echo lang('tickets:create_date'); ?></th>
                        <th><?php echo lang('tickets:attachment'); ?></th>
                        <th><?php echo lang('tickets:action'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($files)) :
                        foreach ($files as $file):
                            $filename = htmlspecialchars($file->filename, ENT_QUOTES, 'UTF-8');
                            $file_name = substr($filename, strpos($filename, ',,') + 2);
                            ?>
                            <tr class="odd gradeX">
                                <td><a download href='<?= $filename ?>'><?= $file_name; ?></a></td>
                                <td><?php echo htmlspecialchars($file->file_type, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($file->size, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars(date($this->config->item('log_date_format'), $file->created), ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($file->source, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                </td>
                            </tr>
                        <?php
                        endforeach;
                    endif;
					if (!empty($files_old)) :
                        foreach ($files_old as $file_old):
                            $filename = htmlspecialchars($file_old->file_name, ENT_QUOTES, 'UTF-8');
                            $file_name = substr($filename, strpos($filename, ',,') + 2);
                            ?>
                            <tr class="odd gradeX">
                                <td><a download href='/writeable/itemAttachments/newattach<?= $filename ?>'><?= $file_name; ?></a></td>
                                <td><?php echo htmlspecialchars(date($this->config->item('log_date_format'), $file_old->file_type), ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($file_old->file_size, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($file_old->create_date, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo "TTS"; ?></td>
                                <td>
                                </td>
                            </tr>
                        <?php
                        endforeach;
                    endif;
                    ?>
                </tbody>
            </table>
        </div>
    </div>
<?php echo form_open_multipart('tickets/attach_file/attach?ticket_id=' . $item_id, array('id' => 'attach')); ?>
    <div class="col-md-8">
        <div class="row">
            <input type="file" name="users_file" size="20" accept=".jpeg, .bmp, .png, .tiff, .jpg" id="users_file" required />
        </div>
        <div class="row">
            <input type="submit" class="btn-md btn-primary" name="upload_button" value="submit" />
        </div>
    </div>
<?php echo form_close(); ?>
</div>
<!-- /.panel-body -->
</div>
<?php//  ?>

<script>
    var base_url = '<?= base_url() ?>';
    function delete_file(file_id, ticket_id)
    {
        var r = confirm("Do you want to delete this file?")
        if (r == true)
            window.location = base_url + "index.php/tickets/attach_file/delete_attach?file_id=" + file_id +"&ticket_id=" + ticket_id;
        else
            return false;
    }
</script>