
CREATE TABLE amis_scheduling_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,
    preferred_from VARCHAR(50), 
    preferred_to VARCHAR(50),
    scheduling_from VARCHAR(50),
    scheduling_to VARCHAR(50),
    action_source VARCHAR(100),
    action_date VARCHAR(50),
    INDEX ticket_id_index (ticket_id)
	
);




CREATE TABLE scheduling_info_action_source (
    id INT AUTO_INCREMENT PRIMARY KEY,
    action_source VARCHAR(100)
);


INSERT INTO scheduling_info_action_source (action_source) VALUES ('automatic');
INSERT INTO scheduling_info_action_source (action_source) VALUES ('customer re-scheduling');
INSERT INTO scheduling_info_action_source (action_source) VALUES ('CS re-scheduling');


