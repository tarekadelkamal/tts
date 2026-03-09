# success queries
UPDATE fcc_error_close_codes SET close_code_name = "Line stable /no problem found" WHERE close_code_id = 2;
UPDATE fcc_error_close_codes SET close_code_name = "Problem solved after change customer CPE" WHERE close_code_id = 86;
UPDATE fcc_error_close_codes SET close_code_name = "Problem solved after change splitter" WHERE close_code_id = 87;
UPDATE fcc_error_close_codes SET close_code_name = "Problem solved after fix internal wiring" WHERE close_code_id = 8;

UPDATE fcc_error_close_codes SET close_code_name = "Problem solved after fix external wire" WHERE close_code_id = 9;
UPDATE fcc_error_close_codes SET close_code_name = "Problem solved after change external" WHERE close_code_id = 12;
UPDATE fcc_error_close_codes SET close_code_name = "Problem solved after change internal" WHERE close_code_id = 10;
UPDATE fcc_error_close_codes SET close_code_name = "Problem solved after Fixed from Box side" WHERE close_code_id = 13;
UPDATE fcc_error_close_codes SET close_code_name = "Problem solved after Fixed from cabin side" WHERE close_code_id = 11;
UPDATE fcc_error_close_codes SET close_code_name = "Problem solved after Fixed from exchange" WHERE close_code_id = 14;
UPDATE fcc_error_close_codes SET close_code_name = "Problem solved after re-splitted Voice" WHERE close_code_id = 18;
UPDATE fcc_error_close_codes SET close_code_name = "Splitted after change contract" WHERE close_code_id = 35;
UPDATE fcc_error_close_codes SET close_code_name = "New installation" WHERE close_code_id = 6;
UPDATE fcc_error_close_codes SET close_code_name = "Problem solved after change new port" WHERE close_code_id = 59;
INSERT INTO fcc_error_close_codes (close_code_id, close_code_name,`status`) VALUES (58, "RE-Splitted From Exchange",0);
INSERT INTO fcc_error_close_codes (close_code_id, close_code_name,`status`) VALUES (69, "Voice problem solved",0);

# Failure queries

UPDATE fcc_error_close_codes SET close_code_name = "Internal wiring and cannot be solved" WHERE close_code_id = 83;
UPDATE fcc_error_close_codes SET close_code_name = "Internal wiring and customer refuse to change it" WHERE close_code_id = 84;
UPDATE fcc_error_close_codes SET close_code_name = "Internal problem-cable maintenance needed" WHERE close_code_id = 81;
UPDATE fcc_error_close_codes SET close_code_name = "External  problem- cable maintenance needed" WHERE close_code_id = 82;
UPDATE fcc_error_close_codes SET close_code_name = "Splitter problem - customer did not have spare" WHERE close_code_id = 75;
UPDATE fcc_error_close_codes SET close_code_name = "CPE customer problem" WHERE close_code_id = 74;
UPDATE fcc_error_close_codes SET close_code_name = "Not wrong card and port -need CPE configuration" WHERE close_code_id = 65;
UPDATE fcc_error_close_codes SET close_code_name = "raisers problem" WHERE close_code_id = 38;
UPDATE fcc_error_close_codes SET close_code_name = "Customer not available - schedule in comment" WHERE close_code_id = 17;
UPDATE fcc_error_close_codes SET close_code_name = "Customer refuse visit -Refused entry" WHERE close_code_id = 28;
UPDATE fcc_error_close_codes SET close_code_name = "Customer no answer" WHERE close_code_id = 96;
UPDATE fcc_error_close_codes SET close_code_name = "Engineering inspection" WHERE close_code_id = 26;
UPDATE fcc_error_close_codes SET close_code_name = "Internal network -closed compound" WHERE close_code_id = 19;
UPDATE fcc_error_close_codes SET close_code_name = "Customer phone device problem" WHERE close_code_id = 29;
UPDATE fcc_error_close_codes SET close_code_name = "voice bill not paid" WHERE close_code_id = 23;
UPDATE fcc_error_close_codes SET close_code_name = "voice installation not finish" WHERE close_code_id = 4;
UPDATE fcc_error_close_codes SET close_code_name = "voice (Cancelation / suspension )   as per  customer request" WHERE close_code_id = 30;
UPDATE fcc_error_close_codes SET close_code_name = "voice Installation failed" WHERE close_code_id = 7;
UPDATE fcc_error_close_codes SET close_code_name = "need address modification" WHERE close_code_id = 27;
UPDATE fcc_error_close_codes SET close_code_name = "customer refused voice  installation" WHERE close_code_id = 73;
UPDATE fcc_error_close_codes SET close_code_name = "Major fault" WHERE close_code_id = 20;


INSERT INTO fcc_error_close_codes (close_code_id, close_code_name,`status`) VALUES (24, "line out of service",1);
INSERT INTO fcc_error_close_codes (close_code_id, close_code_name,`status`) VALUES (67, "Global Problem in Data ports",1);
INSERT INTO fcc_error_close_codes (close_code_id, close_code_name,`status`) VALUES (66, "Global Problem In voice Ports",1);

