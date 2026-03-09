CREATE TABLE aims_closed_items LIKE aims_items; 
go
CREATE TABLE IF NOT EXISTS aims_closed_items_log (
    id INT AUTO_INCREMENT,
    action varchar(255) NOT NULL,
   created_at int(11)  NOT NULL,
    PRIMARY KEY (id)
)  ENGINE=INNODB;


