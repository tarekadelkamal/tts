<div class="navbar-default sidebar" role="navigation">
	<div class="sidebar-nav navbar-collapse">
		<ul class="nav" id="side-menu">
        	<li class="sidebar-search">
            	<div class="input-group custom-search-form">
                	<input type="text" class="form-control" placeholder="Search...">
                    <span class="input-group-btn">
	                    <button class="btn btn-default" type="button">
	                    	<i class="fa fa-search"></i>
	                    </button>
                    </span>
				</div>
				<!-- /input-group -->
			</li>
			<li>
				<?php echo anchor('#', '<i class="fa fa-dashboard fa-fw"></i> Dashboard', 'title="Dashboard"');?>
            </li>
			<li>
            	<a href="#"><i class="fa fa-wrench fa-fw"></i> Tickets<span class="fa arrow"></span></a>
                <ul class="nav nav-second-level">
	            	<li>
		                <?php echo anchor('tickets/tickets_assigned_group', 'Tickets Assigned To My Group', 'title="Tickets Assigned To Group"');?>
		            </li>
		            <li>
		            	<?php echo anchor('tickets/tickets_assigned_user', 'Tickets Assigned To My User', 'title="Tickets Assigned To User"');?>
		            </li>
        		</ul>
     		</li>
		</ul>
	</div>
	<!-- /.sidebar-collapse -->
</div>
<!-- /.navbar-static-side -->