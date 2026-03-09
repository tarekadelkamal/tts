ALTER TABLE  `SimbaADSL` ADD INDEX (  `customerid` );
ALTER TABLE  `SimbaADSL` ADD INDEX (  `dslphone` );
ALTER TABLE  `simbaDomain` ADD INDEX (  `customerid` );
ALTER TABLE  `simbaDomain` ADD INDEX (  `domainname` );
ALTER TABLE  `simbaFTTH` ADD INDEX (  `customerid` );
ALTER TABLE  `simbaFTTH` ADD INDEX (  `ftthphone` )
