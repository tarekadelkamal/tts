<?php echo validation_errors(); ?>

<!--/* 
 * Created by Tarek.
 */-->

<div class="controller">
<!--    <h2 style="color:red;margin-bottom: 20px;">Quick Search</h2>-->


    <?php 
         echo form_open('static_pages/search_tickets');
             $option = array('Ticket Number'=>'Ticket Number',
                 'DSL Phone'=>'DSL Phone',
                 'Account Number'=>'Account Number',
                 'User Name'=>'User Name',
                 'Domain Name'=>'Domain Name',
                 'FCC ID' => 'FCC ID'
                 );
             $attributes = array(
             'style' => 'margin-left:20px;width:250px;',     
                 );
             echo form_dropdown('type', $option);
             echo form_input('search', null, $attributes);
             echo form_submit('Submit', 'Search');
         echo form_close();
     ?>
   
</div>




