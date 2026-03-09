    <?php  echo form_submit("submit", "save");


    
    echo "<br/><br/><br/>";
    ?>

    <?php   $yu = json_decode($report->status);

    $state ="";

    ?>
    Name
    <input type="text" name="report_name" value="<?php if(!empty($report->name)){ echo $report->name; }  ?>" />

    URL
    <input type="text" name="report_url" value="<?php if(!empty($report->url)){ echo $report->url; }  ?>" />
     statuses
    <select name="status[]" multiple >
        <option>...</option>
        <?php  foreach($statuses as $statuse){ ?>
            <option <?php
            foreach($yu as $qqq){
               if($qqq == $statuse->menu_value){
                    echo "selected";
               }
            }

            ?> >  <?php  echo $statuse->menu_value; ?> </option>
        <?php } ?>
    </select>

    SdM
    <select name="sdm">
        <option>...</option>
        <option <?php if($report->SDM ==1 ){ echo "selected"; } ?> value="1">YES</option>
        <option <?php if($report->SDM ==0 ){ echo "selected"; } ?> value="0">NO</option>
    </select>

    FCC
    <select name="fcc">
        <option>...</option>
        <option <?php if($report->FCC ==1 ){ echo "selected"; } ?> value="1">YES</option>
        <option <?php if($report->FCC  ==0 ){ echo "selected"; } ?>  value="0">NO</option>
    </select>


<?php  $tr = json_decode($report->template_id);
$t="";
foreach($tr as $ew){
    $t= $ew . "<br/>" ;
}


?>
    Tempalte_id
    <select name="template_id">
        <option>...</option>
        <?php  for($i=0; $i<=10; $i++){  ?>
            <option <?php if($t == $i){ echo "selected"; } ?> ><?php echo $i; ?></option>
        <?php } ?>
    </select>

Active
    <input type="checkbox" <?php if($report->active == 1 ){ echo "checked"; } ?> value="1" name="active"  />

  Type
    
    <input type="checkbox" <?php if($report->type == 1 ){ echo "checked"; } ?> value="1" name="type"  />