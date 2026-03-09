ALTER TABLE aims_saved_searches ADD active enum('0', '1')  default '0' ;

update aims_saved_searches set active= '1'  where search_id in(9,30);

CREATE TABLE IF NOT EXISTS aims_saved_searches_access (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11)  NULL,
    search_id INT(11) NOT NULL
)  ENGINE=INNODB;

CREATE TABLE IF NOT EXISTS aims_saved_searches_action_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(50)  NULL,
    count_reslt INT(11)  NULL,
    created_at  INT(15)  NULL
    )  ENGINE=INNODB;
 

INSERT INTO  `aims_saved_searches_access` (`user_id`,`search_id`) VALUES
('1368','9'),
('3971','9'),
('37941','9'),
('38049','9'),
('5405','9'),
('872','9'),
('25321','9'),
('18325','9'),
('10623','9'),
('4828','9'),
('37936','9'),
('40286','9'),
('2288','9'),
('37944','9'),
('32985','9'),
('40290','9'),
('40287','9'),
('3215','9'),
('8425','9'),
('37938','9'),
('9400','9'),
('2183','9'),
('20296','9'),
('32567','9'),
('37933','9'),
('5692','9'),
('171','9'),

('1368','30'),
('3971','30'),
('37941','30'),
('38049','30'),
('5405','30'),
('872','30'),
('25321','30'),
('18325','30'),
('10623','30'),
('4828','30'),
('37936','30'),
('40286','30'),
('2288','30'),
('37944','30'),
('32985','30'),
('40290','30'),
('40287','30'),
('3215','30'),
('8425','30'),
('37938','30'),
('9400','30'),
('2183','30'),
('20296','30'),
('32567','30'),
('37933','30'),
('5692','30'),
('171','30');