ALTER TABLE  aims_items
 CHANGE custom_field_28 custom_field_28 CHAR(15) CHARACTER SET utf8 COLLATE utf8_general_ci  ;

ALTER TABLE  aims_items
 CHANGE custom_field_45 custom_field_45 CHAR(15) CHARACTER SET utf8 COLLATE utf8_general_ci  ;
ALTER TABLE tts_new_TTS23_1_2011.aims_items  ADD INDEX (custom_field_28);

ALTER TABLE tts_new_TTS23_1_2011.aims_items  ADD INDEX (custom_field_45);
