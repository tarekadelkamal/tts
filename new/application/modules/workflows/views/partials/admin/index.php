<?php

echo form_submit("submit",'save') . "<br /> <br /> " ;

foreach($checked as $ty){
    if($ty->active == 1 ){
        echo form_checkbox('active' , 1 , true);
        echo 'Active';
    } else{
         echo form_checkbox('active' , 1 );
         echo 'Active';
    }
}


foreach ($groups as $group) {
    $group_values[$group->group_id] = $group->group_name;
            echo '<br><br>'.form_checkbox(array( 'name' => 'group_statuses['.$group->group_id.']', 'value' => $group->group_id  , 'id' => "$group->group_id" ));
            echo $group->group_name.'<br><br>';
	?>
	<div class="col-lg-12">	
		<div class="well col-lg-5">
			  <a data-toggle="collapse" href="#<?= $group->group_name?>">Statuses</a>
			  <div id="<?= $group->group_name?>">
						<?php
                                                $re = array() ;
                                         $arq = array();
                                        foreach($checked as $yy => $selected){ 
                                           $ee = json_decode($selected->status , true);
                                            foreach($ee as $u => $uu){
                                                if($u == $group->group_id){
                                                    echo "<script> document.getElementById($group->group_id).setAttribute('checked' , 'checked' ) ; </script>";
                                                     foreach($uu as $qq){
                                                       $arq[]   = $qq;
                                                    }
                                                }
                                            }
                                        }
                                        
                                        // status dropdown list
                                        $status_values = array();
                                        foreach ( $statuses as  $status ) {
                                            $status_values[] = $status->menu_value;
                                           
                                            if(in_array($status->menu_value, $arq) ){
                                                echo  form_checkbox(array( 'name'  => 'group_statuses['.$group->group_id.'][]', 'value' => $status->menu_value, 'checked' => 'checked' , 'id' => 'iou'  , 'onchange' =>  "upperr($group->group_id)" ) );
                                                echo $status->menu_value.' ';
                                            }elseif(!in_array($status->menu_value, $arq)){
                                                echo  form_checkbox(array( 'name'  => 'group_statuses['.$group->group_id.'][]', 'value' => $status->menu_value,  'id' => 'iou' , 'onchange' =>  "upperr($group->group_id)"  ) );
                                                echo $status->menu_value.' ';
                                            }
                                        }
                                        
			?>
                             
                          </div>
			<br>
		</div>
		<div class="well col-lg-6 col-lg-push-1">
		<a data-toggle="collapse" href="#<?= $group->group_name?>1">Problems</a>
		<div id="<?= $group->group_name?>1">
					<?php
                                        
                                        $abc = array();
                                        
                                    foreach($checked as $k => $problemss  ){ 
                                          $arr =   json_decode($problemss->problem, true);
                                           // if($k == $group->group_id){
                                                foreach($arr as $kkk => $ar  ) {
                                                    if($kkk == $group->group_id){
                                                        foreach($ar as $r){
                                                            $abc[] = $r;
                                                        }
                                                    }
                                                }
                                           // }
                                    }
                                        
                                    //problem dropdown list
                                    $problem_values = array();
                                    foreach ($problems as $value) {
                                            $problem_values = $value;
                                            
                                            if( in_array($value, $abc) ){
                                                echo form_checkbox(array('name' => 'group_problem['.$group->group_id.'][]' , 'value' => $value, 'checked' => 'checked' , 'onchange' =>  "upperr($group->group_id)" ));
                                                echo $value.' ';
                                            }elseif(!in_array($value, $abc)){
                                                echo form_checkbox(array('name' => 'group_problem['.$group->group_id.'][]' , 'value' => $value, 'onchange' =>  "upperr($group->group_id)" ));
                                                echo $value.' ';
                                            }
                                    }
				?>
		</div>
		</div>
</div>
<?php 
} 
echo form_submit("submit",'save');

?>