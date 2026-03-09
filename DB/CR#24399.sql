/*adding new closeing reason for Installation Visit problem*/
INSERT INTO aims_closing_reason(platform, problem, closingReason, sub_closing_reason, closing_reason_type, status)
VALUES
('ADSL','Installation Visit','Closed due to customer unreachability','','1','Closed'),
('ADSL','Installation Visit','Solved and closed due to customer unreachability','','1','Closed'),
('ADSL','Installation Visit','No problem found (after calling the customer)','','1','Closed'),
('ADSL','Installation Visit','Solved','','1','Closed'),
('ADSL','Installation Visit','Customer side problem','','1','Closed');