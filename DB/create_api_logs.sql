/*
 Navicat Premium Data Transfer

 Source Server         : Dev 55
 Source Server Type    : MySQL
 Source Server Version : 50556
 Source Host           : 192.168.128.55:3306
 Source Schema         : tts_new30092019

 Target Server Type    : MySQL
 Target Server Version : 50556
 File Encoding         : 65001

 Date: 02/09/2024 02:28:06
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for create_api_logs
-- ----------------------------
DROP TABLE IF EXISTS `create_api_logs`;
CREATE TABLE `create_api_logs`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` int(255) UNSIGNED NULL DEFAULT NULL,
  `request_xml` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `response_xml` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

SET FOREIGN_KEY_CHECKS = 1;






