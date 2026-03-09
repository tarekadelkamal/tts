/*adding user permissions */ 
INSERT INTO `permissions`
(`user_id`,`module_rule_id`,`active`,`created_at`)
VALUES
('729','71','1','0'),
('281','71','1','0'),
('1798','71','1','0'),
('14245','71','1','0'),
('2054','71','1','0'),
('5356','71','1','0');

/*alter table be noted this query will take a long time*/
ALTER TABLE `aims_items` 
ADD COLUMN `custom_field_63` VARCHAR(255) NULL DEFAULT NULL;


/*delete closing reason*/
delete from aims_closing_reason
where closingReason = 'Closed due to customer unreachability' OR closingReason = 'Solved and closed due to customer unreachability';

delete from aims_closing_reason
where closingReason = 'CPE problem'
and (problem = 'Data Down' OR problem = 'VIP Data Down');

delete from aims_closing_reason
where closingReason = 'CPE problem'
and (problem = 'Data and Voice Down' OR problem = 'VIP Data and Voice Down');

delete from aims_closing_reason
where closingReason = 'CPE problem'
and (problem = 'Physical Instability' OR problem = 'VIP Physical Instability');

delete from aims_closing_reason
where closingReason = 'Power Failure'
and (problem = 'Physical Instability' OR problem = 'VIP Physical Instability');

delete from aims_closing_reason
where closingReason = 'CPE problem'
and (problem = 'BLQ' OR problem = 'VIP BLQ');
/*adding sub closing reason column to "aims_closing_reason" table*/
ALTER TABLE `aims_closing_reason` 
ADD COLUMN `sub_closing_reason` varchar(255) NULL DEFAULT NULL AFTER `closingReason`;

UPDATE aims_closing_reason SET sub_closing_reason = CASE 
WHEN ( (problem = 'Data Down' OR problem = 'VIP Data Down') AND closingReason = 'Internal Wiring') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Data Down' OR problem = 'VIP Data Down') AND closingReason = 'MV- Internal Wiring') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Data Down' OR problem = 'VIP Data Down') AND closingReason = 'MV- Change Main Wire') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Data Down' OR problem = 'VIP Data Down') AND closingReason = 'IU- Resplitted') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Data Down' OR problem = 'VIP Data Down') AND closingReason = 'IU- Resplitted On New Port') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Data Down' OR problem = 'VIP Data Down') AND closingReason = 'Restart Port') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Data Down' OR problem = 'VIP Data Down') AND closingReason = 'Restart Port/ Change Line Code') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Data Down' OR problem = 'VIP Data Down') AND closingReason = 'No Problem Found After Calling The Customer') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Voice Down' OR problem = 'VIP Voice Down') AND closingReason = 'IU[ resplitted]') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Voice Down' OR problem = 'VIP Voice Down') AND closingReason = 'Internal Wiring') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Voice Down' OR problem = 'VIP Voice Down') AND closingReason = 'Billing Issue') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Voice Down' OR problem = 'VIP Voice Down') AND closingReason = 'Phone Set Problem') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Data and Voice Down' OR problem = 'VIP Data and Voice Down') AND closingReason = 'IU- Resplitted') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Data and Voice Down' OR problem = 'VIP Data and Voice Down') AND closingReason = 'Internal Wiring') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Data and Voice Down' OR problem = 'VIP Data and Voice Down') AND closingReason = 'MV- Internal Wiring') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Data and Voice Down' OR problem = 'VIP Data and Voice Down') AND closingReason = 'MV- Change Main Wire') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Data and Voice Down' OR problem = 'VIP Data and Voice Down') AND closingReason = 'Billing Issue') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Data and Voice Down' OR problem = 'VIP Data and Voice Down') AND closingReason = 'Stolen Cables') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Physical Instability' OR problem = 'VIP Physical Instability') AND closingReason = 'Internal Wiring') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Physical Instability' OR problem = 'VIP Physical Instability') AND closingReason = 'MV- Internal Wiring') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Physical Instability' OR problem = 'VIP Physical Instability') AND closingReason = 'MV- Change Main Wire') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Physical Instability' OR problem = 'VIP Physical Instability') AND closingReason = 'IU[ resplitted]') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Physical Instability' OR problem = 'VIP Physical Instability') AND closingReason = 'TE Related Problems') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Physical Instability' OR problem = 'VIP Physical Instability') AND closingReason = 'Distance Problem') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'BLQ' OR problem = 'VIP BLQ') AND closingReason = 'MV- Internal Wiring') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'BLQ' OR problem = 'VIP BLQ') AND closingReason = 'Internal Wiring') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'BLQ' OR problem = 'VIP BLQ') AND closingReason = 'IU[ resplitted]') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'BLQ' OR problem = 'VIP BLQ') AND closingReason = 'MV- Change Main Wire') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'BLQ' OR problem = 'VIP BLQ') AND closingReason = 'Distance Problem') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'BLQ' OR problem = 'VIP BLQ') AND closingReason = 'Restart Port/ Change Line Code') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'BLQ' OR problem = 'VIP BLQ') AND closingReason = 'TE Related Problems') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Wrong Card and Port' OR problem = 'VIP Wrong Card and Port') AND closingReason = 'IU[ resplitted]') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Wrong Card and Port' OR problem = 'VIP Wrong Card and Port') AND closingReason = 'Not Wrong Card And Port') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Noise Problem' OR problem = 'VIP Noise Problem') AND closingReason = 'Internal Wiring') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Noise Problem' OR problem = 'VIP Noise Problem') AND closingReason = 'IU[ resplitted]') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Noise Problem' OR problem = 'VIP Noise Problem') AND closingReason = 'Phone Set Problem') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Voice Overlapping' OR problem = 'VIP Voice Overlapping') AND closingReason = 'IU[ resplitted]') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Voice Overlapping' OR problem = 'VIP Voice Overlapping') AND closingReason = 'Solved By TE') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Browsing' OR problem = 'VIP Browsing') AND closingReason = 'Solved By NOC') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Browsing' OR problem = 'VIP Browsing') AND closingReason = 'Solved By Opentsec') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Browsing' OR problem = 'VIP Browsing') AND closingReason = 'Removed NAS Port') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Browsing' OR problem = 'VIP Browsing') AND closingReason = 'Configuration') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Browsing' OR problem = 'VIP Browsing') AND closingReason = 'Redirection') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Browsing' OR problem = 'VIP Browsing') AND closingReason = 'Restart Port') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Browsing' OR problem = 'VIP Browsing') AND closingReason = 'Suspended Account') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Browsing' OR problem = 'VIP Browsing') AND closingReason = '( Browser/ OS/ DHCP/ Firewall)') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Browsing' OR problem = 'VIP Browsing') AND closingReason = 'CPE Problem') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Browsing' OR problem = 'VIP Browsing') AND closingReason = 'DNS Problem') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Browsing' OR problem = 'VIP Browsing') AND closingReason = 'MTU Problem') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Browsing' OR problem = 'VIP Browsing') AND closingReason = 'Website Problem') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Browsing' OR problem = 'VIP Browsing') AND closingReason = '( PC Time&amp; Date Checked)') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Browsing' OR problem = 'VIP Browsing') AND closingReason = '( Re- Enable NIC/ Check With Another Cable/ Plug Ethernet Cable)') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Logical Instability ' OR problem = 'VIP Logical Instability') AND closingReason = 'Utilization') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Logical Instability ' OR problem = 'VIP Logical Instability') AND closingReason = 'Within Ratio') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Logical Instability ' OR problem = 'VIP Logical Instability') AND closingReason = '( Reset&amp; Reconfigure)') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Logical Instability ' OR problem = 'VIP Logical Instability') AND closingReason = 'Restart Port/ CPE') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Logical Instability ' OR problem = 'VIP Logical Instability') AND closingReason = '( Browser/ OS)') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Logical Instability ' OR problem = 'VIP Logical Instability') AND closingReason = 'MTU') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Unable to Obtain IP' OR problem = 'VIP Unable To Obtain IP') AND closingReason = 'Solved by NOC') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Unable to Obtain IP' OR problem = 'VIP Unable To Obtain IP') AND closingReason = 'Configuration') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Unable to Obtain IP' OR problem = 'VIP Unable To Obtain IP') AND closingReason = 'CPE problem ') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Unable to Obtain IP' OR problem = 'VIP Unable To Obtain IP') AND closingReason = 'Login Delay') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Speed' OR problem = 'VIP Speed') AND closingReason = 'Utilization') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Speed' OR problem = 'VIP Speed') AND closingReason = 'Within ratio') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Speed' OR problem = 'VIP Speed') AND closingReason = 'Wrong Profile on Matrix ') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Speed' OR problem = 'VIP Speed') AND closingReason = 'Limitation ( Exceed Quota)') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Speed' OR problem = 'VIP Speed') AND closingReason = 'Slow Browsing( Google DNS)') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Speed' OR problem = 'VIP Speed') AND closingReason = 'CPE Problem') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Speed' OR problem = 'VIP Speed') AND closingReason = 'Slow Browsing( TE Data DNS)') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Speed' OR problem = 'VIP Speed') AND closingReason = '( Spyware Detected / Another Browser / Safe Mode/ OS)') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Speed' OR problem = 'VIP Speed') AND closingReason = 'Abuser') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Speed' OR problem = 'VIP Speed') AND closingReason = 'Solved By Adjusting MTU') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Technical Visit' OR problem = 'VIP Technical Visit') AND closingReason = 'Solved') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Technical Visit' OR problem = 'VIP Technical Visit') AND closingReason = 'No problem found (after calling the customer)') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Technical Visit' OR problem = 'VIP Technical Visit') AND closingReason = 'Customer side problem') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Wireless Problem' OR problem = 'VIP Wireless Problem') AND closingReason = 'Remove Preferred Network') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Wireless Problem' OR problem = 'VIP Wireless Problem') AND closingReason = '[ Authentication]') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Wireless Problem' OR problem = 'VIP Wireless Problem') AND closingReason = 'Check The TCP Connection') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Wireless Problem' OR problem = 'VIP Wireless Problem') AND closingReason = 'Wireless Configure') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Wireless Problem' OR problem = 'VIP Wireless Problem') AND closingReason = 'Wi-Fi Adapter Problem') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Wireless Problem' OR problem = 'VIP Wireless Problem') AND closingReason = 'Laptop Problem') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Wireless Problem' OR problem = 'VIP Wireless Problem') AND closingReason = 'CPE Problem') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Option Pack' OR problem = 'VIP Option Pack') AND closingReason = 'Solved By NOC') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Option Pack' OR problem = 'VIP Option Pack') AND closingReason = 'Solved By Opentsec') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Option Pack' OR problem = 'VIP Option Pack') AND closingReason = 'Solved By DCU') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Option Pack' OR problem = 'VIP Option Pack') AND closingReason = 'OP Configuration') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Option Pack' OR problem = 'VIP Option Pack') AND closingReason = 'CPE Problem') 
THEN 'Customer Side Problem'
WHEN ( (problem = 'Family Internet' OR problem = 'VIP Family Internet') AND closingReason = 'Solved By NOC') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Family Internet' OR problem = 'VIP Family Internet') AND closingReason = 'Solved By DCU') 
THEN 'TEData Side Problem'
WHEN ( (problem = 'Family Internet' OR problem = 'VIP Family Internet') AND closingReason = 'OP Configuration') 
THEN 'Customer Side Problem'
ELSE
sub_closing_reason
END
WHERE platform = 'ADSL';

/*adding new closeing reason with sub closing reason*/

INSERT INTO aims_closing_reason(platform, problem, closingReason, sub_closing_reason, closing_reason_type, status)
VALUES('ADSL','Data Down','CPE within warranty (To Be added)','TEData Side Problem','1','Closed'),
('ADSL','VIP Data Down','CPE within warranty (To Be added)','TEData Side Problem','1','Closed'),
('ADSL','Data Down','CPE without warranty (To Be added)','Customer Side Problem','1','Closed'),
('ADSL','VIP Data Down','CPE without warranty (To Be added)','Customer Side Problem','1','Closed'),
('ADSL','Data and Voice Down','CPE within warranty (To Be added)','TEData Side Problem','1','Closed'),
('ADSL','VIP Data and Voice Down','CPE within warranty (To Be added)','TEData Side Problem','1','Closed'),
('ADSL','Data and Voice Down','CPE without warranty (To Be added)','Customer Side Problem','1','Closed'),
('ADSL','VIP Data and Voice Down','CPE without warranty (To Be added)','Customer Side Problem','1','Closed'),
('ADSL','Physical Instability','CPE within warranty (To Be added)','TEData Side Problem','1','Closed'),
('ADSL','VIP Physical Instability','CPE within warranty (To Be added)','TEData Side Problem','1','Closed'),
('ADSL','Physical Instability','CPE without warranty (To Be added)','Customer Side Problem','1','Closed'),
('ADSL','VIP Physical Instability','CPE without warranty (To Be added)','Customer Side Problem','1','Closed'),
('ADSL','BLQ','CPE within warranty (To Be added)','TEData Side Problem','1','Closed'),
('ADSL','VIP BLQ','CPE within warranty (To Be added)','TEData Side Problem','1','Closed'),
('ADSL','BLQ','CPE without warranty (To Be added)','Customer Side Problem','1','Closed'),
('ADSL','VIP BLQ','CPE without warranty (To Be added)','Customer Side Problem','1','Closed'),
('ADSL','Info Request','Closed due to customer unreachability','','1','Closed'),
('ADSL','Info Request','Solved and closed due to customer unreachability','','1','Closed'),
('ADSL','Abuser','Closed due to customer unreachability','','1','Closed'),
('ADSL','Abuser','Solved and closed due to customer unreachability','','1','Closed'),
('ADSL','Global Problem','Closed due to customer unreachability','','1','Closed'),
('ADSL','Global Problem','Solved and closed due to customer unreachability','','1','Closed');