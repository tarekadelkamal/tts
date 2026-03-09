<div class="header gradient ">
	<div class="gradient">
		<div class=" top-header">
	    	<div class="logo">
				<img class="logo-img" src="<?php echo base_url() ?>assets/oneorzero/images/logo.png">
		     	<div class="app-name">
					<h1>TTS</h1>
					<h3>Version: 2.0</h3>
					<h3><?= $_SERVER['SERVER_ADDR'];?></h3>
				</div>
			</div>
	        <!-- /.navbar-header -->
	        <div class=" right-top">
				<div class="top-menu">
					<a class="logout" href="<?=$this->config->item('tts_url');?>/index.php?action=logoff" target="_parent">Log Off</a>            <a class="" href="mailto:AIMSSupport@tedata.net" target="_parent">Contact Us</a>            <a class="active" href="<?=$this->config->item('tts_url');?>index.php?controller=app_oneorzerohelpdesk_main" target="_parent">Home</a>            </div>
					<h2><span>Welcome: </span><?php echo $username ."  (".$_SESSION['access_user_id'].")"; ?></h2>
				</div>
				<div class="main-menu">
					<ul>
						<?php 
						foreach ($navbarMenus as $menu):
							if($menu['id'] == $selectedMenu):
								if ($menu['type'] == '0'): ?>
								<li><a class="active" href="<?= $this->config->item('tts_url').$menu['menu_action']?>" target="_parent"><?php echo $menu['menu_name']?></a></li>
								<?php 
								else:
									echo "<li>".anchor($menu['menu_action'], $menu['menu_name'], 'class=active'). "</li>";
								endif;
                            else:
						?>
                            	<li>
                            		<?php if ($menu['type'] == '0'): ?>
                            		<a href="<?= $this->config->item('tts_url').$menu['menu_action']?>" ><?php echo $menu['menu_name']?></a>
                            		<?php else:
										echo anchor($menu['menu_action'], $menu['menu_name']);
										endif;
									?>
                            	</li>
                            <?php
							endif;
						endforeach;
						?>
						
					</ul>
				</div>
			</div>
			<div class="bottom-header-shadow"></div>
        </div>
	</div>