<div class="navbar-default sidebar" role="navigation">
	<div class="sidebar-nav navbar-collapse">
		<form action="" method="POST" enctype="" name="appform" id="appform">
			<select name="application" class="view-list" onchange="location.href=appform.application.options[selectedIndex].value">
				&gt; <option value="<?=$this->config->item('tts_url');?>index.php">AIMS Functions(Status Only)</option>
				<option value="<?=$this->config->item('tts_url');?>index.php?controller=app_oneorzerohelpdesk_main" selected="">OneOrZero Help Desk</option>
				<option value="<?=$this->config->item('tts_url');?>index.php?controller=app_oneorzeroreportmanager_main">OneOrZero Report Manager</option>
			</select>
		</form>
		<div class="side-menu corner-all">
		<?php
			$old_template = "";
			$new_template = "";	
			foreach ($group_permisssions as $permission):
									if ($permission['active'] == '1'):        
				$new_template = $permission['template'];
				if ($old_template != $new_template):
					if ($old_template ==""): ?>
						<div>
							<h2><?php echo $permission['template']?></h2>
							<ul>
								<li class="new-ticket-item">	
									<?php 
									if ($permission['type'] == '0'): ?>
										<a href="<?php echo $this->config->item('tts_url').$permission['action_name']?>"><?php echo $permission['rule_name']?></a>
									<?php 
									else:
										echo anchor($permission['action_name'], $permission['rule_name']);
									endif; ?>					
								</li>
								<?php
								$old_template = $new_template;
					else: ?>
							</ul>
						</div>
						<div>
							<h2><?php echo $permission['template']?></h2>
							<ul>
								<li class="new-ticket-item">
									<?php
									if ($permission['type'] == '0'): ?>
                                                                    <?php 
                                                  if($permission['rule_name']=='My Profile')
                                                  {?>
                                                  <a href="<?php echo $this->config->item('tts_url').$permission['action_name'].$_SESSION['access_user_id']?>"><?php echo $permission['rule_name']?></a>
   
                                                <?php  }
                                                       else {
                                                    
                                                    ?>
									<a href="<?php echo $this->config->item('tts_url').$permission['action_name']?>"><?php echo $permission['rule_name']?></a>
									<?php 
                                                       }
									else:
										echo anchor($permission['action_name'], $permission['rule_name']);
									endif; ?>
								</li>
									<?php 
									$old_template = $new_template;
					endif;
				else: ?>
								<li class="new-ticket-item">
									<?php
									if ($permission['type'] == '0'): ?>
									<a href="<?php echo $this->config->item('tts_url').$permission['action_name']?>"><?php echo $permission['rule_name']?></a>
									<?php 
									else:
										echo anchor($permission['action_name'], $permission['rule_name']);
									endif; ?>
								</li>
				<?php
				endif;
				endif;
			endforeach; ?>
						</div>
	</div>
	<!-- /.sidebar-collapse -->
</div>
<!-- /.navbar-static-side -->