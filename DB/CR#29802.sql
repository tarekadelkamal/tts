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

 Date: 24/12/2020 16:43:07
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for fcc_error_close_codes
-- ----------------------------
DROP TABLE IF EXISTS `fcc_error_close_codes`;
CREATE TABLE `fcc_error_close_codes`  (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `close_code_id` smallint(5) UNSIGNED NOT NULL,
  `close_code_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` smallint(5) UNSIGNED NOT NULL COMMENT '0=success,1=fail',
  `created_at` int(11) UNSIGNED NULL DEFAULT NULL,
  `updated_at` int(11) UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 36 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of fcc_error_close_codes
-- ----------------------------
INSERT INTO `fcc_error_close_codes` VALUES (1, 2, 'Line stable /no problem found ', 0, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (2, 86, 'Problem solved after change customer CPE ', 0, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (3, 87, 'Problem solved after change splitter  ', 0, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (4, 8, 'Problem solved after fix internal wiring', 0, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (5, 9, 'Problem solved after fix extrnal wire ', 0, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (6, 12, 'Problem solved after change extrnal ', 0, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (7, 10, 'Problem solved after change internal ', 0, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (8, 13, 'Problem solved after Fixed from Box side ', 0, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (9, 11, 'Problem solved after Fixed from cabin side ', 0, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (10, 14, 'Problem solved after Fixed from exchange ', 0, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (11, 18, 'Problem solved after resplite Voice ', 0, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (12, 35, 'Splitted after change contract ', 0, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (13, 6, 'New installation ', 0, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (14, 59, 'Problem solved after change new port ', 0, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (15, 83, 'Internal wiring and cannot be solved', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (16, 20, 'Major fault', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (17, 84, 'Internal wiring and customer refuse to change it ', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (18, 81, 'Internal problem-cable maintenance needed ', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (19, 82, 'Extrnal problem- cable maintenance needed ', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (20, 75, 'Splitter problem - customer didn’t have spare ', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (21, 74, 'CPE customer problem ', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (22, 65, 'Not wrong card and port -need CPE configuration ', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (23, 38, 'Stalagmite problem', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (24, 17, 'Customer not available - schedule in comment', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (25, 28, 'Customer refuse visit -Refused entry', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (26, 96, 'Customer no answer ', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (27, 26, 'Engineering inspection', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (28, 19, 'Internal network -close compound ', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (29, 29, 'Customer phone device problem', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (30, 23, 'Customer invoice problem ', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (31, 4, 'Work order not finished', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (32, 30, 'Unvalible as per customer request ', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (33, 7, 'Installation failed ', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (34, 27, 'Address modification', 1, NULL, NULL);
INSERT INTO `fcc_error_close_codes` VALUES (35, 73, 'Installation refused by customer ', 1, NULL, NULL);

SET FOREIGN_KEY_CHECKS = 1;
