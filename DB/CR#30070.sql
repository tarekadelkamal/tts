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

 Date: 21/03/2021 15:14:33
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for customer_segment
-- ----------------------------
DROP TABLE IF EXISTS `customer_segment`;
CREATE TABLE `customer_segment`  (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `customer_segment_id` smallint(5) UNSIGNED NOT NULL,
  `customer_segment_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `active` smallint(5) UNSIGNED NULL DEFAULT 1,
  `created_at` int(11) UNSIGNED NULL DEFAULT NULL,
  `updated_at` int(11) UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 16 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of customer_segment
-- ----------------------------
INSERT INTO `customer_segment` VALUES (1, 1, 'Low', 1, NULL, NULL);
INSERT INTO `customer_segment` VALUES (2, 2, 'Core', 1, NULL, NULL);
INSERT INTO `customer_segment` VALUES (3, 3, 'Mid', 1, NULL, NULL);
INSERT INTO `customer_segment` VALUES (4, 4, 'High', 1, NULL, NULL);
INSERT INTO `customer_segment` VALUES (5, 5, 'Premium', 1, NULL, NULL);
INSERT INTO `customer_segment` VALUES (6, 6, 'Platinum', 1, NULL, NULL);
INSERT INTO `customer_segment` VALUES (7, 7, 'VIP', 1, NULL, NULL);
INSERT INTO `customer_segment` VALUES (8, 8, 'Welcome Low', 1, NULL, NULL);
INSERT INTO `customer_segment` VALUES (9, 9, 'Welcome Core', 1, NULL, NULL);
INSERT INTO `customer_segment` VALUES (10, 10, 'Welcome Mid', 1, NULL, NULL);
INSERT INTO `customer_segment` VALUES (11, 11, 'Welcome High', 1, NULL, NULL);
INSERT INTO `customer_segment` VALUES (12, 12, 'Welcome Premium', 1, NULL, NULL);
INSERT INTO `customer_segment` VALUES (13, 13, 'Welcome Platinum', 1, NULL, NULL);
INSERT INTO `customer_segment` VALUES (14, 14, 'Welcome', 1, NULL, NULL);
INSERT INTO `customer_segment` VALUES (15, 15, 'Welcome Corporate ', 1, NULL, NULL);

SET FOREIGN_KEY_CHECKS = 1;
