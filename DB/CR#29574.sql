/*
 Navicat Premium Data Transfer

 Source Server         : Dev 55
 Source Server Type    : MySQL
 Source Server Version : 50530
 Source Host           : 192.168.128.55:3306
 Source Schema         : tts_new30092019

 Target Server Type    : MySQL
 Target Server Version : 50530
 File Encoding         : 65001

 Date: 09/09/2020 10:42:54
*/
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for transfer_ticket_date
-- ----------------------------
DROP TABLE IF EXISTS `transfer_ticket_date`;
CREATE TABLE `transfer_ticket_date`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `item_id` bigint(20) UNSIGNED NOT NULL,
  `fcc_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` smallint(1) UNSIGNED NOT NULL,
  `flag` enum('0','1') CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '0',
  `created_at` int(50) UNSIGNED NOT NULL,
  `updated_at` int(50) UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `id`(`id`, `item_id`, `fcc_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

SET FOREIGN_KEY_CHECKS = 1;
