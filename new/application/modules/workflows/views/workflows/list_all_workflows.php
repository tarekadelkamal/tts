<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?> 
<p><?php echo lang('index_subheading'); ?></p>
<div id="infoMessage"><?= validation_errors(); ?></div>
<div class="dataTable_wrapper">
    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
        <thead>
             <tr>
                <th>#</th>
                <th>Plateform</th>
                <th> From Group</th>
                <th>To Group</th>
                <th>Status</th>
                <th>Problems</th>
              </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($from_group)):
     
                $i = 0;
                $j = 1;
                foreach ($from_group as $from):
                    ?>
                   <tr class="odd gradeX">
                        <td><?php echo $j; ?></td>
                        <td><?php echo $platform[$i]; ?></td>
                        <td><?php echo $from; ?></td>
                        <td><?php echo $to_group[$i] ?></td>
                        <td><?php echo $statuses[$i] ?></td>
                        <td><?php echo $problems[$i]; ?></td>
                    </tr>
        <?php
        $i++;
        $j++;
    endforeach;
endif;
?>
        </tbody>
    </table>
</div>
