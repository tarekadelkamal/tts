
		
<p style="color:red;font-size:15px;">
    <?php echo lang('users:New_User'); $attr=array('onsubmit'=>'prventmess()')?>
    </p>
<?php 

if(!empty($username1)): ?>
    <div style="color: #D8000C;
  background-color: #FFBABA;padding:20px;text-align:center">
  <i class="fa fa-times-circle"></i>
   <?=$username1;?>
</div>
    <?php endif;?>
                                        
                                         <?=form_open('users/store_user',$attr)?>
                                                    <div><span>
                                                            <p style="color:blue">
                                                        <?php echo lang('users:Required_Information')?>
                                                                </p>
                                                                <hr>
                                                        </span></div>
                                                    <br>
                                               
                                                    <div class="row">
                                                <div class="tdc1 col-md-3">
                                                     <?=form_label(lang('users:User_Name'), 'user_name')?>
                                                </div>
                                                <div  class="tdc1 col-md-9">
                                                    
                                                    <?php 
                                                                                            $data = array(
                                                                                                'name'          => 'user_name',
                                                                                                'id'            => 'user_name',
                                                                                                
                                                                                                
                                                                                                'size'          => '50',
                                                                                                'class'         => 'formField'
                                                                                        );

                                                        echo form_input($data);
                                                    
                                                    ?>
                                                </div>
                                                    </div>
                                                   
                                                    
                                                    
                                                    
                                                    <div class="row"> 
                                                        <div class="tdc1 col-md-3">
                                                 <?=form_label(lang('users:First_Name'), 'first_name')?>
                                                </div>
                                                <div  class="tdc1 col-md-9">
                                          <?= form_input(array('name' => 'first_name',id => 'first_name', 'size' => '50', 'class'  => 'formField' ))?>

                                                </div></div>
                                                    <div class="row">
                                                <div  class="tdc1 col-md-3" >
                                                   
                                                    <?=form_label(lang('users:Last_Name'), 'last_name')?>
                                                </div>
                                                <div  class="tdc1 col-md-9">
                                          <?= form_input(array('name' => 'last_name',id => 'last_name', 'size' => '50', 'class'  => 'formField' ))?>

                                                </div>
                                           </div>
                                                    <div class="row">
                                                <div  class="tdc1 col-md-3">
                                                 <?=form_label(lang('users:Email_Address'), 'email')?>
                                                </div>
                                               <div class="tdc1 col-md-9" >
                                                   <?php echo form_input(array(
            'type'  => 'email',
            'name'  => 'email',
            'id'    => 'email', 
           'size' => '50',
       'class'  => 'formField'
        ))?>
                                               </div></div>
                                                    <div class="row">
                                                        <div  class="tdc1 col-md-3" >
                                                <?=form_label(lang('users:Role'), 'role')?>
                                                </div>
                                                <div class="tdc1 col-md-9" >
                                                    
                                                <?php 
                                               
                                                if ($_SESSION['access_role_id'] > 0){
                                                $options = array(
                                                        1         => lang('users:OneOrZero_Administrator'),
                                                        2          => lang('users:Administrator'),
                                                        3         => lang('users:Manager'),
                                                        4        => lang('users:User'),
                                                       
                                                    5=>'Viewer'
                                                                          
                                                                                                   
                                                                                                    
                                                                                                    
                                                                                                  
                                            );
                                                } else{
                                                    $options = array(
                                                        0=>'OneOrZero Global Administrator',
                                                         1         => lang('users:OneOrZero_Administrator'),
                                                        2          => lang('users:Administrator'),
                                                        3         => lang('users:Manager'),
                                                        4        => lang('users:User'),
                                                       
                                                    5=>'Viewer'
                                                                          
                                                                                                   
                                                                                                    
                                                                                                    
                                                                                                  
                                            );
                                                }


echo form_dropdown('role', $options,4);

                                                
                                                ?>
                                                
                                                </div></div>
                                       
                                        
                                                    <br><div><span>
                                                            <p style="color:blue">
<?=lang('users:User_Information')?>
                                                            <hr>
                                                            </p>
                                                        </span></div><br><br>
                                                    <div class="row">
                                                <div  class="tdc1 col-md-3" >
                                                   
                                                  <?=form_label(lang('users:Phone_Number'), 'phone')?>
                                                </div>
                                                <div  class="tdc1 col-md-9">
                                                    
                                                    <?=form_input(array('name' => 'phone',id => 'phone', 'size' => '50', 'class'  => 'formField' ))?>
                                                
                                                </div>
                                            </div>
                                                    <div class="row">
                                                <div  class="tdc1 col-md-3">
                                                
                                                 <?=form_label(lang('users:Address'), 'address')?>
                                                </div>
                                                <div  class="tdc1 col-md-9" >
                                                
                                                <?php 
                                                                                    $data = array(
                                            'name'        => 'address',
                                            'id'          => 'address',
                                            
                                            'rows'        => '8',
                                            'cols'        => '50',
                                            
                                            'class'       => 'formField'
                                        );

                                        echo form_textarea($data);
                                                
                                                
                                                ?>
                                                </div>
                                            </div>
                                                    <div class="row">
                                                <div  class="tdc1 col-md-3" >
                                                <?=form_label(lang('users:City'), 'city')?>
                                                </div>
                                                <div  class="tdc1 col-md-9" >
                                                   <?=form_input(array('name' => 'city',id => 'city', 'size' => '50', 'class'  => 'formField' ))?>
                                                </div>
                                            </div>
                                                    <div class="row">
                                                <div  class="tdc1 col-md-3" >
                                                 <?=form_label(lang('users:State_Province'), 'state_province')?>
                                                </div>
                                                <div class="tdc1 col-md-9">
                              <?=form_input(array('name' => 'state_province',id => 'state_province', 'size' => '50', 'class'  => 'formField' ))?></td>

                                                </div>
                                            </div>
                                                    <div class="row">
                                                <div class="tdc1 col-md-3" >
                                                   
                                    <?=form_label(lang('users:Zip_Postal'), 'zip_postal')?>

                                                
                                                </div>
                                                        <div  class="tdc1 col-md-9">
                            <?=form_input(array('name' => 'zip_postal',id => 'zip_postal', 'size' => '50', 'class'  => 'formField' ))?></td>

                                                </div></div>
                                                    <div class="row">
                                                <div  class="tdc1 col-md-3">
                                                   
                                                    <?=form_label(lang('users:Country'), 'country')?>
                                                </div>
                                                        <div  class="tdc1 col-md-9" >
                                <?=form_input(array('name' => 'country',id => 'country', 'size' => '50', 'class'  => 'formField' ))?>

                                                </div></div>
                                                    <div class="row">
                                                        <div  class="tdc1 col-md-3" >
                                                   
                                                 <?=form_label(lang('users:Website'), 'website')?>

                                                </div>
                                                        <div  class="tdc1 col-md-9">
                                                    
                                           <?=form_input(array('name' => 'website',id => 'website', 'size' => '50', 'class'  => 'formField' ))?>

                                                </div>
                                            </div>
                                                    <div class="row">
                                                <div class="tdc1 col-md-3" >
                                                <?=form_label(lang('users:Other_Information'), 'other')?>
                                                </div>
                                                <div  class="tdc1 col-md-9">
                                                   
                                                 <?php 
                                                                                    $data = array(
                                            'name'        => 'other',
                                            'id'          => 'other',
                                            
                                            'rows'        => '8',
                                            'cols'        => '50',
                                            
                                            'class'       => 'formField'
                                        );

                                        echo form_textarea($data);
                                                
                                                
                                                ?>
                                           
                                                </div>
                                            </div>
                                                    <div class="row">
                                                <div  class="tdc1 col-md-3">
                                                <?=form_label(lang('users:Secret_Question'), 'secret_question')?>
                                                </div>
                                                <div  class="tdc1 col-md-9">
                                              
                       <?=form_input(array('name' => 'secret_question',id => 'secret_question', 'size' => '50', 'class'  => 'formField' ))?>

                                                
                                               
                                                </div>
                                            </div>
                                                    <div class="row">
                                                <div  class="tdc1 col-md-3" >
                                                <?=form_label(lang('users:Secret_Answer'), 'secret_answer')?>
                                                </div>
                                                <div class="tdc1 col-md-9" >
                                                    
                                       <?=form_input(array('name' => 'secret_answer',id => 'secret_answer', 'size' => '50', 'class'  => 'formField' ))?>

                                                </div></div>
                                       
                                                    <div>
                                                        <div style="float:right">
                                                            <a class="URL" href="#"  id="show" onclick="showRow(); return false;"><?=lang('users:Show')?></a><a class="URL" id="hide" href="#" onclick="hideRow(); return false;"><?=lang('users:Hide')?></a>
                                                        </div>
                                                        <br>
                                                        <span>
                                                            <p style="color:blue">
                                                        <?=lang('users:User_Preferences')?>
                                                            <hr>
                                                            </p>
                                                        </span><br></div><br>
                                                        <div id="asd">
                       
                        <div class="row" id="advance_user">
                                                <div class="tdc1 col-md-3"><?=form_label(lang('users:AIMS_Theme'), 'theme')?></div>
                                                <div  class="tdc1 col-md-9" >
                                                     <?php 
                                                $options = array(
                                                        '.svn'         => lang('users:svn'),
                                                    'oneorzero'         => lang('users:oneorzero')
                                                       
                                                                          
                                                                                                   
                                                                                                    
                                                                                                    
                                                                                                  
                                            );


echo form_dropdown('theme', $options,'oneorzero');

                                                
                                                ?>
                                                </div></div>
                        <div class="row"  id="advance_user">
                            <div  class="tdc1 col-md-3" >
                                                    <?=form_label(lang('users:Language'), 'language')?>
                                                </div><div class="tdc1 col-md-9" >
                                                      <?php 
                                                $options = array(
                                                        'Arabic'         => lang('users:Arabic'),
                                                    'Portuguese'         => lang('users:Portuguese'),
                                                    'Chinese'         => lang('users:Chinese'),
                                                    'Russian'         => lang('users:Russian'),
                                                    'Spanish'         => lang('users:Spanish'),
                                                    'Japanese'         => lang('users:Japanese'),
                                                    'Dutch'         => lang('users:Dutch'),
                                                    'Greek'         => lang('users:Greek'),
                                                    'English'         => lang('users:English'),
                                                    'French'         => lang('users:French'),
                                                    'Italian'=>lang('users:Italian'),
                                                    'German'=>lang('users:German')
                                                       
                                                                          
                                                                                                   
                                                                                                    
                                                                                                    
                                                                                                  
                                            );

                                                echo form_dropdown('language', $options,'English');
  
                                                ?>
                                                    </div></div>
                        <div class="row"  id="advance_user">
                            <div class="tdc1 col-md-3" >
                                                  <?=form_label(lang('users:Application_Home'), 'home_controller')?>
                                                </div>
                                                <div  class="tdc1 col-md-9">
                                                    <?php 
                                                $options = array(
                                                        'app_oneorzerohelpdesk_main}-{OneOrZero Help Desk'         => lang('users:OneOrZero_Help_Desk'),
                                                    'app_oneorzeroreportmanager_main}-{OneOrZero Report Manager'         => lang('users:OneOrZero_Report_Manager')
                                                    
                                                                                        
                                            );

                                                echo form_dropdown('home_controller', $options);
  
                                                ?>
                                                   </div></div>
                        <div class="row"  id="advance_user">
                                                <div  class="tdc1 col-md-3" >
                                                 <?=form_label(lang('users:Show_Header'), 'show_header')?>
                                                </div><div class="tdc1 col-md-9" >
                                                     
                                                    <?= form_radio('show_header', 'Yes', TRUE)?><?=lang('users:Yes')?>
                                                   
                                                     <?= form_radio('show_header', 'No')?><?=lang('users:No')?> 
                                                </div></div>
                        <div class="row"  id="advance_user">
                            <div  class="tdc1 col-md-3" >
                                                 <?=form_label(lang('users:Show_Navigation_Graphics'), 'show_graphics')?>
                                                </div>
                                                <div  class="tdc1 col-md-9" >
                                                    <?= form_radio('show_graphics', 'Yes', TRUE)?><?=lang('users:Yes')?>
                                                    
                                                    <?= form_radio('show_graphics', 'No')?> <?=lang('users:No')?>
                                                </div></div>
                        <div class="row"  id="advance_user">
                                                <div class="tdc1 col-md-3" >
                                                <?=form_label(lang('users:Default_Show_Hide'), 'show_hide')?>
                                                </div>
                                                <div class="tdc1 col-md-9">
                                                     
                                                     <?= form_radio('show_hide', 'Yes', TRUE)?><?=lang('users:Show')?> 
                                                    
                                                     <?= form_radio('show_hide', 'No')?><?=lang('users:Hide')?> </div></div>
                                                   <div class="row"  id="advance_user">
                                                       <div  class="tdc1 col-md-3" >
                                                       <?=form_label(lang('users:Team_Leader'), 'TeamLeader')?>
                                                       </div>
                                                       <div  class="tdc1 col-md-9">
                                                           
                                                           <?= form_radio('TeamLeader', '1')?><?=lang('users:Yes')?>
                                                          <?= form_radio('TeamLeader', '0', TRUE)?><?=lang('users:No')?> </div></div><br>
                                                        </div>
                        
                       
                                                
                                                <?php echo form_hidden('"user_id','');?>
                                                <input name="submit_button" type="submit" value="Next"
                                                       class="formButton" 
                                 onClick="javascript:return fieldCheck('You need to attend to the following errors:',
                                             ['','email','',''],['user_name','email','first_name','last_name'],
                                             ['','Email address is not a valid email address','',''],['Username is required','Email address required','First name required','Last name required'],
                                             [true,true,true,true]);
                                 ">&nbsp;<input name="reset" type="reset" value="Reset" class="formButton" >&nbsp;</form>
<script>

 function prventmess() {
     if($('#password_ftype').val()!==null  && $('#password_ftype').val()!== ''){
  if ($('#password_ftype').val() == $('#password_confirm').val()) {
  
  } else {
      alert($('#password_ftype').val());
      alert($('#password_confirm').val());
   alert('password and confirm password isnot identical');
    event.preventDefault();
   return false;
}
     }
 }
</script>