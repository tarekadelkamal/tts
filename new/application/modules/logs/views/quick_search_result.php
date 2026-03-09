<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<p><?php echo lang('index_subheading'); ?></p>
<div id="infoMessage"><?= validation_errors(); ?></div>
<div class="dataTable_wrapper">
    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
        <thead>
            <tr>
                <th>#</th>
                <th>User Name</th>
                <th> Created At</th>
                <th>Url</th>

            </tr>
         </thead>
         <tbody>
            <?php
            if (!empty($logs)) :
                $i = 1;
                foreach ($logs as $log) :
            ?>
                    <tr class="odd gradeX">
                        <td><?php echo $i; ?></td>
                        <td><?php echo $log->user_name ?></td>
                        <td><?php echo date('d-m-Y H:i:s', $log->created_at); ?></td>
                        <td><a target="_blank" href="<?php echo $log->url ?>"><?php echo $log->url ?></a></td>

                    </tr>
            <?php
                    $i++;

                endforeach;
            endif;
            ?>
        </tbody>
    </table>
</div>