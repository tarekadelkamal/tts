CREATE TABLE IF NOT EXISTS   log_service (
    id INT AUTO_INCREMENT,
     item_id INT(15)  NULL, 
     ip VARCHAR(255)  NULL,
      service_name  VARCHAR(255) NULL,
      description  text  NULL,
       created_at Int(15) NUll,
       PRIMARY KEY (id)
    )  ;
go


ALTER TABLE `log_service` 
ADD INDEX `item_id` (`item_id` ASC);
;