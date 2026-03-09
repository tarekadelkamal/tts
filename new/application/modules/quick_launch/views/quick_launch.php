    <div class="">
        <div class="center-content">
            <div class="">
                <div class="">
                    <div class="quick-content">
                        <?php  foreach($report as $repo):  ?>
                            <a href="<?php  echo $repo->url ?>">
                                <img  src="<?php  echo  $this->config->item('tts_url') ?>themes/oneorzero/images/06.png" />
                                <span style="display:block"> <?php  echo $repo->name ?>  </span>  </a>
                        <?php endforeach; 
                        if($iu_installation == true ){
                        ?>
                        <a href="<?php   echo  $this->config->item('tts_url') ?>new/searches/custom/1">
                            <img  src="<?php  echo  $this->config->item('tts_url') ?>themes/oneorzero/images/06.png" />
                            <span style="display:block"> IU-Installation </span>  
                        </a>
                        <?php  } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>