<?php 
echo '<div>
    <div class="breadcrumb">
        <a href="#">Application Home</a>
        <h5>Help Desk launch pad</h5>
    </div>
	<div class="title">Help Desk Launch pad</div>
	<div class="content">';
	
	if($_SESSION['access_role_id'] < 5){
		echo '<div class="box corner-all">
            <div class="box-content">
                <!--<a href="'.$this->config->item('base_url').'index.php/tickets/create_ticket">Create a New ticket</a>-->
                <a href="new/index.php/tickets/create_ticket">Create a New ticket</a>
                <h4>Submit a new ticket for the Help adesk staff to manage</h4>
            </div>
            <a href="'.$this->config->item('base_url').'index.php/tickets/create_ticket"><img src="' . base_url() . 'assets/images/pad-itm-01.jpg"/></a>
        </div>'; 
	}

	echo '<div class="box corner-all">
            <div class="box-content">
                <a href="'.$this->config->item('tts_url').'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=search_management_manage&option=show_saved_searches">View My Ticket Searches</a>
                <h4>Access specific tickets based on a search previously saved</h4>
            </div>
            <a href="'.$this->config->item('tts_url').'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=search_management_manage&option=show_saved_searches"><img src="' . base_url() . 'assets/images/pad-itm-02.jpg"/></a>
        </div><div class="box corner-all">
            <div class="box-content">
                <a href="'.$this->config->item('base_url').'index.php/static_pages/Search_tickets">Quick Ticket Search</a>
                <h4>Quickly search using ID, Title or Log Entries only</h4>
            </div>
            <a href="'.$this->config->item('base_url').'index.php/static_pages/Search_tickets"><img src="' . base_url() . 'assets/images/pad-itm-03.jpg"/></a>
        </div>';

	if($_SESSION['access_role_id'] < 5){
		echo '<div class="box corner-all">
            <div class="box-content">
                <a href="'.$this->config->item('tts_url').'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=search_management_manage&option=show_item_search&item_types=1">Create A Ticket Search</a>
                <h4>Create a more complex search that can be saved if required</h4>
            </div>
            <a href="'.$this->config->item('tts_url').'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=search_management_manage&option=show_item_search&item_types=1"><img src="' . base_url() . 'assets/images/pad-itm-04.jpg"/></a>
        </div>
        <div class="box corner-all">
            <div class="box-content">
                <a href="'.$this->config->item('tts_url').'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=app_oneorzerohelpdesk_manage&option=show_announcements">Check For Announcements</a>
                <h4>View the latest Help Desk announcements</h4>
            </div>
            <a href="'.$this->config->item('tts_url').'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=app_oneorzerohelpdesk_manage&option=show_announcements"><img src="' . base_url() . 'assets/images/pad-itm-05.jpg"/></a>
        </div>';
	}

    echo '<div class="box corner-all">
            <div class="box-content">
                <a href="'.$this->config->item('tts_url').'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=app_oneorzerohelpdesk_manage&option=show_portal">Information Portal</a>
                <h4>Access high level Help Desk information</h4>
            </div>
            <a href="'.$this->config->item('tts_url').'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=app_oneorzerohelpdesk_manage&option=show_portal"><img src="' . base_url() . 'assets/images/pad-itm-06.jpg"/></a>
        </div>';
	echo '</div>
    
<div class="clear">
</div>
</div>';
