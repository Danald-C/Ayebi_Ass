SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `10_team_members` 
-- 

DROP TABLE IF EXISTS `10_team_members`;
CREATE TABLE `10_team_members` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `11_support_members` 
-- 

DROP TABLE IF EXISTS `11_support_members`;
CREATE TABLE `11_support_members` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9;

-- --------------------------------------------------------

-- 
-- Dumping data for table `11_support_members` 
-- 

INSERT INTO `11_support_members` (`id`, `member_id`) VALUES (1, 2), (2, 142), (3, 25), (4, 166), (5, 200), (6, 97), (7, 85), (8, 149);

-- --------------------------------------------------------

-- 
-- Table structure for table `12_bible_studies` 
-- 

DROP TABLE IF EXISTS `12_bible_studies`;
CREATE TABLE `12_bible_studies` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6;

-- --------------------------------------------------------

-- 
-- Dumping data for table `12_bible_studies` 
-- 

INSERT INTO `12_bible_studies` (`id`, `member_id`) VALUES (1, 142), (2, 149), (3, 166), (4, 51), (5, 205);

-- --------------------------------------------------------

-- 
-- Table structure for table `13_new_convertsmembers` 
-- 

DROP TABLE IF EXISTS `13_new_convertsmembers`;
CREATE TABLE `13_new_convertsmembers` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `14_home_cell` 
-- 

DROP TABLE IF EXISTS `14_home_cell`;
CREATE TABLE `14_home_cell` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `1_children` 
-- 

DROP TABLE IF EXISTS `1_children`;
CREATE TABLE `1_children` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=41;

-- --------------------------------------------------------

-- 
-- Dumping data for table `1_children` 
-- 

INSERT INTO `1_children` (`id`, `member_id`) VALUES (2, 117), (3, 135), (4, 217), (5, 218), (6, 128), (7, 165), (8, 161), (9, 159), (11, 138), (13, 122), (14, 115), (15, 121), (16, 114), (17, 113), (18, 112), (19, 111), (20, 110), (21, 109), (22, 103), (23, 96), (24, 70), (25, 64), (26, 183), (27, 63), (28, 54), (29, 45), (30, 219), (31, 220), (32, 221), (33, 222), (34, 235), (35, 236), (36, 237), (37, 240), (38, 241), (39, 242);

-- --------------------------------------------------------

-- 
-- Table structure for table `2_youth` 
-- 

DROP TABLE IF EXISTS `2_youth`;
CREATE TABLE `2_youth` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16;

-- --------------------------------------------------------

-- 
-- Dumping data for table `2_youth` 
-- 

INSERT INTO `2_youth` (`id`, `member_id`) VALUES (1, 211), (2, 18), (3, 15), (4, 35), (5, 37), (6, 2), (7, 94), (8, 95), (9, 125), (10, 149), (11, 173), (12, 174), (13, 127), (14, 71), (15, 226);

-- --------------------------------------------------------

-- 
-- Table structure for table `3_women` 
-- 

DROP TABLE IF EXISTS `3_women`;
CREATE TABLE `3_women` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35;

-- --------------------------------------------------------

-- 
-- Dumping data for table `3_women` 
-- 

INSERT INTO `3_women` (`id`, `member_id`) VALUES (1, 5), (2, 56), (3, 38), (4, 8), (5, 150), (6, 169), (7, 37), (8, 34), (9, 68), (10, 11), (11, 18), (12, 25), (13, 29), (14, 26), (15, 49), (16, 48), (17, 154), (18, 125), (19, 21), (20, 202), (21, 91), (22, 97), (23, 98), (24, 200), (25, 199), (26, 189), (27, 146), (28, 205), (29, 133), (31, 174), (34, 139);

-- --------------------------------------------------------

-- 
-- Table structure for table `4_mckeown_1` 
-- 

DROP TABLE IF EXISTS `4_mckeown_1`;
CREATE TABLE `4_mckeown_1` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30;

-- --------------------------------------------------------

-- 
-- Dumping data for table `4_mckeown_1` 
-- 

INSERT INTO `4_mckeown_1` (`id`, `member_id`) VALUES (1, 167), (2, 22), (3, 158), (4, 147), (5, 231), (6, 135), (7, 193), (8, 149), (9, 230), (10, 89), (11, 90), (12, 200), (13, 133), (14, 229), (15, 34), (16, 228), (17, 172), (19, 205), (20, 32), (21, 250), (23, 257), (24, 92), (25, 258), (26, 50), (27, 259), (28, 261), (29, 263);

-- --------------------------------------------------------

-- 
-- Table structure for table `5_sarfoh_2` 
-- 

DROP TABLE IF EXISTS `5_sarfoh_2`;
CREATE TABLE `5_sarfoh_2` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38;

-- --------------------------------------------------------

-- 
-- Dumping data for table `5_sarfoh_2` 
-- 

INSERT INTO `5_sarfoh_2` (`id`, `member_id`) VALUES (9, 199), (10, 136), (11, 204), (12, 28), (13, 232), (14, 210), (15, 132), (16, 97), (17, 79), (18, 225), (19, 12), (21, 51), (22, 166), (23, 186), (24, 36), (25, 44), (26, 57), (27, 260), (28, 31), (29, 253), (30, 255), (31, 252), (32, 197), (33, 20), (35, 262), (36, 256), (37, 251);

-- --------------------------------------------------------

-- 
-- Table structure for table `6_yeboah_3` 
-- 

DROP TABLE IF EXISTS `6_yeboah_3`;
CREATE TABLE `6_yeboah_3` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35;

-- --------------------------------------------------------

-- 
-- Dumping data for table `6_yeboah_3` 
-- 

INSERT INTO `6_yeboah_3` (`id`, `member_id`) VALUES (2, 27), (3, 234), (4, 233), (5, 182), (6, 11), (7, 43), (8, 5), (9, 10), (10, 73), (11, 146), (12, 127), (13, 176), (14, 143), (15, 223), (22, 26), (23, 249), (24, 238), (26, 203), (27, 226), (28, 245), (29, 246), (30, 139), (31, 247), (32, 157), (33, 248), (34, 55);

-- --------------------------------------------------------

-- 
-- Table structure for table `7_ntumi_4` 
-- 

DROP TABLE IF EXISTS `7_ntumi_4`;
CREATE TABLE `7_ntumi_4` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27;

-- --------------------------------------------------------

-- 
-- Dumping data for table `7_ntumi_4` 
-- 

INSERT INTO `7_ntumi_4` (`id`, `member_id`) VALUES (1, 162), (2, 18), (3, 150), (4, 154), (5, 38), (6, 67), (7, 30), (8, 142), (9, 25), (10, 85), (11, 2), (13, 239), (14, 42), (15, 243), (16, 134), (17, 91), (18, 244), (19, 68), (20, 58), (21, 71), (22, 170), (23, 169), (24, 52), (25, 264), (26, 179);

-- --------------------------------------------------------

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6;

-- --------------------------------------------------------

-- 
-- Dumping data for table `group_labels` 
-- 

INSERT INTO `group_labels` (`id`, `name`, `strict_mode`, `num_groups`, `status`) VALUES (1, 'Ministries', 0, 3, 1), (2, 'Groups', 1, 4, 1), (4, 'Visitation Teams', 0, 2, 1), (5, 'Group Teachers', 0, 3, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18;

-- --------------------------------------------------------

-- 
-- Dumping data for table `group_names` 
-- 

INSERT INTO `group_names` (`id`, `label_id`, `name`, `created_by`, `created_on`, `status`) VALUES (1, 1, 'Children', 2, '2020-06-01', 1), (2, 1, 'Youth', 2, '2020-06-01', 1), (3, 1, 'Women', 2, '2020-06-01', 1), (4, 2, 'McKeown (1)', 2, '2020-06-01', 1), (5, 2, 'Sarfoh (2)', 2, '2020-06-01', 1), (6, 2, 'Yeboah (3)', 2, '2020-06-01', 1), (7, 2, 'Ntumi (4)', 2, '2020-06-01', 1), (10, 4, 'Team Members', 2, '2021-11-24', 1), (11, 4, 'Support Members', 2, '2021-11-24', 1), (12, 5, 'Bible Studies', 2, '2022-02-23', 1), (13, 5, 'New Converts/Members', 2, '2022-02-23', 1), (14, 5, 'Home Cell', 2, '2022-02-23', 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=265;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', 'Sarfroh', 'Danquah', 'M', '1988-11-14', '0000-00-00', 'Pastor Abonyawa', 'Ghana', '', 'Ayebi', 'Trust School', 558244996, '', 0, 0, 0, 'Mad. Helena Akua Boatemaa', 'Single', 0, 1, '2019-08-25', '0000-00-00', 0, 0), (2, 'David', 'Sarfroh', 'Danquah', 'M', '1988-11-14', '2011-10-11', '', 'Ghana', '', 'Ayebi', 'Near Trust', 558244996, 'kwadjodanq@gmail.com', 1, 0, 0, 'Helena Akua Boatemaa', 'Single', 0, 172, '2021-07-03', '2021-07-02', 1, 1), (3, 'Sampson', '', 'Sison', 'M', '1970-06-10', '0000-00-00', '', 'Ghana', 'Business Man', 'Nsumia', 'Near De-Joe', 546798651, '', 0, 0, '', '', 'Married', 2, 2, '2019-09-02', '2021-04-29', 0, 1), (4, 'Michael', 'Sarfroh', 'Danquah', 'M', '1993-05-08', '0000-00-00', '', 'Ghana', 'Pupils Teacher', 'Ayebi', 'Near Trust School', 542276909, '', 0, 0, '', 'Helena Akua Boatemaa', 'Single', 0, 1, '2023-07-13', '2021-04-29', 1, 1), (5, 'Helena', 'Akua Boatemaa', 'Danquah', 'F', '1953-07-19', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Trust School', 249246167, '', 1, 0, 0, 0, 'Widow', 5, 1, '2019-09-17', '2019-09-17', 1, 1), (6, 'Gabriel', '', 'Ananya', 'M', '1993-12-18', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 541143212, '', 0, 0, '', '', 'Single', 0, 2, '2020-06-21', '2020-09-28', 0, 1), (7, 'Isaac', 'Kwaku', 'Sando', 'M', '1976-02-11', '0000-00-00', 'Pastor Joseph Mensah', 'Ghana', '', 'Dobro', 'Gakope', 243032341, '', 0, 0, '', '', 'Married', 4, 1, '2023-07-13', '2020-03-10', 1, 1), (8, 'Janet', 'Afia', 'Sison', 'F', '1960-09-16', '1993-08-01', '', 'Ghana', 'Trader', 'Dobro-Nsumia', 'Fante Junction', 246049493, '', 1, 0, 0, 'Adjoa Nsia', 'Married', 2, 1, '2023-07-13', '2021-03-01', 1, 1), (9, 'Sarah', '', 'Sando', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Gakope', 0, '', 0, 0, '', '', 'Married', 0, 1, '2019-10-20', '2020-02-28', 0, 1), (10, 'Gifty', '', 'Davies', 'F', '1962-03-31', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Trust', 276819273, '', 1, 0, '', '', 'Married', 3, 1, '2019-10-20', '0000-00-00', 1, 1), (11, 'Dora', 'Neequaye', 'Ansah', 'F', '1960-04-30', '1988-09-12', 'Achim Gyimah', 'Ghana', 'Teacher', 'Dobro', 'Akpadebu', 246495185, '', 1, 0, 0, 0, 'Married', 0, 1, '2019-10-20', '2022-01-25', 0, 1), (12, 'Joseph', 'Adom', 'Panford', 'M', '2006-07-31', '2019-01-01', 'Rev. Emmanuel K. Appah', 'Ghana', 'Student', 'Dobro', 'Gakope', 549295323, 'josefpanford@gmail.com', 1, 0, 'Joseph Samuel Panford', 'Mercy Panford', 'Single', 0, 1, '2019-10-20', '0000-00-00', 1, 1), (13, 'Sandra', 'Akos', 'Tetteh', 'F', '2003-04-16', '2016-01-03', '', 'Ghana', 'Student', 'Dobro', 'Ayebi', 0, '', 0, 0, 'Samuel Otu', 'Joyce Addo', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (14, 'Yvonne', 'Biadwo', 'Sando', 'F', '2006-03-06', '2019-01-01', 'Rev. Emmanuel K. Appah', 'Ghana', 'Student', 'Gakope-Dobro', 'GW-0698-4334', 0, '', 0, 0, 'Isaac Sando', 'Sarah Sando', 'Single', 0, 1, '2023-07-13', '2020-07-25', 1, 1), (15, 'Esther', 'Maame Yaa', 'Mirekuaa', 'F', '2001-11-02', '2019-01-01', 'Pastor Emmanuel Appah', 'Ghana', 'Student', 'Dobro', 'Ayebi', 547931357, '', 1, 0, 'Samuel Otoo', 'Joyce Addo', 'Single', 0, 2, '2019-10-20', '2022-02-06', 2, 1), (16, 'Elizabeth', '', 'Badzi', 'F', '2006-07-31', '2019-01-06', 'Rev. Emmanuel K. Appah', 'Ghana', 'Student', 'Dobro', 'Akpadebu', 544788986, '', 0, 0, 'Peter Badzi', 'Celestine Agyapong', 'Single', 0, 2, '2019-10-20', '2022-02-06', 2, 1), (17, 'Vivian', '', 'Oforiwaa', 'F', '2005-08-01', '2019-01-06', 'Rev. Emmanuel K. Appah', 'Ghana', 'Student', 'Dobro', 'Akpadebu', 245106223, '', 0, 0, 'Obeng Stephen', 'Joyce Mirekuaa', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (18, 'Esther', 'Yaa', 'Asante', 'F', '2007-02-08', '2019-01-06', 'Rev. Emmanuel K. Appah', 'Ghana', 'Student', 'Dobro-Ayebi', 'Near Divine Trust School', 541942421, '', 1, 0, 'Mr. Simon Asante', 'Mrs. Victoria Asante', 'Single', 0, 2, '2019-10-20', '0000-00-00', 1, 1), (19, 'Charles', 'Osei', 'Yeboah', 'M', '1978-11-12', '1994-05-28', 'Pastor Deka', 'Ghana', 'Driver', 'Dobro-Ayebi', 'GW-0-77-4116', 244032969, '', 1, 0, 'Mr. Francis Kwasi Osei', 'Mrs. Georgina Osei', 'Married', 3, 1, '2023-07-13', '2021-03-01', 1, 1), (20, 'Kumi', '', 'Michael', 'M', '1992-10-02', '0000-00-00', 'Pastor Adomfo', 'Ghana', 'Electrician', 'Dobro', 'Dobro', 546250154, '', 1, 0, 'Francis Donkor', 'Gladys Ofosu', 'Single', 0, 2, '2019-10-20', '0000-00-00', 1, 1), (21, 'Irene', '', 'JohnMark', 'F', '1974-02-01', '2018-01-01', 'Rev. Emmanuel K. Appah', 'Ghana', '', 'Dobro', 'Ayebi', 553575129, '', 1, 0, 'JohnMark', 'Mary', 'Single', 3, 2, '2019-10-20', '2021-01-31', 0, 1), (22, 'Charity', 'Afia', 'Eshun', 'F', '1993-04-28', '0000-00-00', '', 'Ghana', 'Trader/Seamstress', 'Pobiman', 'Pobiman', 546947272, '', 1, 0, 'Mr. Kwasi Esson', 'Mrs. Elizabeth Esson', 'Married', 2, 2, '2019-10-20', '0000-00-00', 1, 1), (23, 'Nortey', '', 'Naa Shormey', 'F', '2001-12-05', '0000-00-00', 'Pastor Donkor', 'Ghana', 'Student', 'Dobro', 'Trust', 549315791, '', 0, 0, 'Patrick Nortey', 'Theresa Aziatoh', 'Single', 0, 2, '2019-10-20', '2021-04-29', 0, 1), (24, 'Sarah', 'Jasaak', 'Nyigmapi', 'F', '2005-07-06', '0000-00-00', '', 'Ghana', 'Student', 'Nsumia', 'Nsumia', 550411382, '', 0, 0, 'Nsubah Jabaak', 'Janet Nsubah', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (25, 'Gladys', '', 'Danquah', 'F', '1985-10-24', '0000-00-00', '', 'Ghana', 'Fashion Merchant', 'Dobro', 'Akpadebu', 246671076, '', 1, 0, 'Daniel Asiedu Mensah', 'Margaret Boafoaa', 'Married', 1, 2, '2019-10-20', '0000-00-00', 1, 1), (26, 'Joyce', 'Anti', 'Asiedu', 'F', '1988-08-17', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Akpadebu', 555190409, '', 1, 0, 'Kwaku Gyasi', 'Theresa Boabeng', 'Married', 1, 2, '2019-10-20', '0000-00-00', 1, 1), (27, 'Regina', '', 'Bukari', 'F', '1991-02-21', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 548126465, '', 1, 0, 'Yaro', 'Afia Yaro', 'Married', 2, 2, '2019-10-20', '0000-00-00', 1, 1), (28, 'Rhoda', '', 'Issah', 'F', '1986-09-18', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'In-Between Central & Ayebi', 241837133, '', 1, 0, 'Mr.. Moses Azamtiaka', 'Mrs. Felicia Azamtiaka', 'Married', 3, 2, '2019-10-21', '0000-00-00', 1, 1), (29, 'Felicia', '', 'Nsiah', 'F', '1961-07-16', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 559562772, '', 1, 0, 0, 'Mad. Ama Nsiah', 'Married', 0, 1, '2023-07-13', '2021-01-31', 1, 1), (30, 'Monica', '', 'Asuk', 'F', '1994-05-01', '0000-00-00', 'Pastor Jimmy Maakin', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Ayebi Church', 545097743, '', 1, 0, 0, 0, 'Married', 0, 2, '2019-10-21', '0000-00-00', 1, 1), (31, 'Jennifer', '', 'Akakum', 'F', '1984-03-09', '0000-00-00', 'Pastor Sai', 'Ghana', 'Trader', 'Dobro-Ayebi', 'DB/62', 248294278, '', 1, 0, '', '', 'Married', 2, 1, '2023-07-13', '2022-02-06', 1, 1), (32, 'Deborah', '', 'Abam', 'F', '1993-03-14', '0000-00-00', 'Rev. Emmanuel Appah', 'Ghana', 'Trader', 'Pobiman', 'With Dcns. Charity Eshun', 546961670, '', 1, 0, 0, 0, 'Single', 0, 1, '2019-10-21', '0000-00-00', 1, 1), (33, 'Priscilla', 'Agbesi', 'Naati', 'F', '2000-02-28', '2017-01-01', 'Elder Donkor', 'Ghana', 'Civil Servant', 'Dobro', 'Ayebi', 504761383, '', 0, 0, '', 'Mercy Aryitey', 'Single', 0, 1, '2019-10-21', '2022-02-06', 2, 1), (34, 'Theresa', '', 'Aziator', 'F', '1976-05-26', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 553920904, '', 1, 0, 0, 0, 'Single', 0, 1, '2019-10-21', '0000-00-00', 1, 1), (35, 'Faustina', 'Agyeiwaa', 'Kyei', 'F', '1999-07-28', '2019-01-06', 'Rev. Emmanuel K. Appah', 'Ghana', '', 'Dobro', 'Near Ayebi Assembly', 247913339, '', 1, 0, 'John B. Kyei', 'Monica Tenkorang', 'Single', 0, 2, '2019-12-01', '2022-02-06', 2, 1), (36, 'Victoria', 'Serwaa', 'Yeboah', 'F', '2005-04-25', '2019-01-06', 'Rev. Emmanuel K. Appah', 'Ghana', 'Student', 'Dobro', 'Ayebi', 0, '', 1, 0, 'Charles Osei Yeboah', 'Florence Yeboah', 'Single', 0, 2, '2019-10-21', '0000-00-00', 1, 1), (37, 'Abigail', 'Akua', 'Asante', 'F', '2001-05-24', '2016-01-03', 'Pastor Donkor', 'Ghana', '', 'Dobro-Ayebi', 'Trust', 541012166, '', 1, 0, 'Mr. Simon Asante', 'Mrs. Victoria Asante', 'Single', 0, 2, '2019-10-21', '2021-04-29', 0, 1), (38, 'Victoria', 'Akua', 'Asante', 'F', '1968-09-07', '0000-00-00', 'Pastor Ziamah', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Divine Trust School', 597105251, '', 1, 0, 0, 'Mary Asare', 'Married', 3, 2, '2019-10-24', '0000-00-00', 1, 1), (39, 'Simon', 'Yaw', 'Asante', 'M', '1962-01-19', '0000-00-00', '', 'Ghana', 'Driver', 'Dobro-Ayebi', 'Trust School', 273738059, '', 0, 0, '', '', 'Married', 3, 1, '2023-07-13', '2022-02-06', 1, 1), (40, 'Joyce', 'Abena', 'Ofori', 'F', '2003-10-07', '2016-01-03', 'Elder Ofosu', 'Ghana', '', 'Dobro', 'Dobro', 507399531, '', 0, 0, 'Mr. Daniel Ofori', 'Mrs. Janet Ofori', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (41, 'Daniel', 'Yaw', 'Ofori', 'M', '1962-12-01', '0000-00-00', '', 'Ghana', 'Driver', 'Dobro', 'Dobro', 546655915, '', 1, 0, '', '', 'Married', 3, 2, '2019-10-24', '2022-02-06', 2, 1), (42, 'Siporia', '', 'Adobea', 'F', '1990-01-01', '2016-01-02', '', 'Ghana', 'Trader', 'Dobro', 'Akpadebu', 557122114, '', 1, 0, 0, 0, 'Single', 0, 2, '2019-10-24', '0000-00-00', 1, 1), (43, 'Love', '', 'Acheampong', 'F', '1981-07-05', '1999-01-03', '', 'Ghana', 'Seamstress', 'Dobro', 'Ayebi', 249632785, '', 1, 0, '', 'Patience Nyawah', 'Married', 5, 2, '2019-10-24', '0000-00-00', 1, 1), (44, 'Gilbert', 'Nana Ampomah', 'Ahenkorah', 'M', '2000-02-09', '2016-01-03', 'Madam Abigail', 'Ghana', 'Student', 'Dobro', 'Ayebi', 559696716, 'gilbertahenkorah@gmail.com', 1, 0, 'Kennedy Ahenkorah', 'Hannah Agyemang', 'Single', 0, 2, '2019-10-24', '0000-00-00', 1, 1), (45, 'Bridgette', 'Tetteh', 'Addo', 'F', '2015-01-01', '0000-00-00', '', 'Ghana', 'Student', 'Dobro-Ayebi', 'Near Ayebi Church', 248294278, '', 0, 0, 0, 0, 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (46, 'Grace', 'Tiwaah', 'Amenyo', 'F', '2011-09-29', '0000-00-00', '', 'Ghana', 'Student', 'Dobro', 'Dobro', 545128182, '', 1, 0, 'Isaac Mensah', 'Esther Asota', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (47, 'Hannah', 'Akua', 'Mensah', 'F', '2003-04-30', '0000-00-00', '', 'Ghana', 'Student', '`Dobro', 'Ayebi', 277040864, '', 0, 0, 'Michael Obeng', 'Mary Okrah', 'Single', 0, 2, '2019-12-01', '2022-02-06', 2, 1), (48, 'Alice', '', 'Pokua', 'F', '1975-01-01', '0000-00-00', '', 'Ghana', 'Trader', 'Hebron', 'Hebron', 277840864, '', 1, 0, 0, 'Blandina Belieb', 'Single', 1, 1, '2023-07-13', '2021-03-01', 1, 1), (49, 'Christiana', '', 'Sabul', 'F', '1984-09-17', '0000-00-00', 'Pastor Smart', 'Ghana', 'Trader', 'Nsumia', 'Nsumia', 542952715, '', 1, 0, 0, 0, 'Widow', 0, 2, '2019-10-24', '2021-03-01', 0, 1), (50, 'Elizabeth', '', 'Manu', 'F', '1957-03-14', '0000-00-00', 'Pastor Akwasi Ansah', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Trust', 541752079, '', 1, 0, 0, 0, 'Separated', 0, 2, '2019-10-24', '0000-00-00', 1, 1), (51, 'Benjamin', 'Anti', 'Asiedu', 'M', '1985-05-08', '0000-00-00', '', 'Ghana', 'Building Contractor', 'Dobro', 'Akpadebu', 547949704, 'benjaminanti01@gmail.com', 1, 0, 'Mr. Alexander Asiedu', 'Mrs. Grace Asiedu', 'Married', 1, 2, '2019-11-20', '0000-00-00', 1, 1), (52, 'Mary', 'Yaa', 'Awado', 'F', '1976-06-01', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 242112299, '', 1, 0, '', 'Fatima', 'Married', 3, 2, '2019-11-20', '0000-00-00', 1, 1), (53, 'Rose', '', 'Ansomaa', 'F', '1993-04-25', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 573681664, 'roselove@gmail.com', 1, 0, 'Obeng', 'Alias Opokua', 'Single', 6, 1, '2023-07-13', '2021-01-31', 1, 1), (54, 'Ama', '', 'Kesewaa', 'F', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine Trust School', 245797908, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2021-01-31', 1, 1), (55, 'Augustina', 'Akua', 'Asante', 'F', '1953-01-01', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 272825627, '', 1, 0, '', 'Augustina Asante', 'Widow', 0, 2, '2019-11-20', '0000-00-00', 1, 1), (56, 'Florence', 'Akosua', 'Osei', 'F', '1978-05-07', '0000-00-00', '', 'Ghana', 'Florist, Caterer', 'Dobro', 'Ayebi', 207930655, '', 1, 0, 0, 0, 'Married', 3, 2, '2019-11-20', '2021-03-01', 0, 1), (57, 'Thomas', 'Kwame', 'Awuku', 'M', '1990-12-01', '0000-00-00', '', 'Ghana', 'Tiler', 'Dobro', 'Ayebi', 545491008, 'awuku0990@gmail.com', 1, 0, 'Humphrey Owusu', 'Grace Aidoo', 'Married', 1, 2, '2019-11-20', '0000-00-00', 1, 1), (58, 'Gladys', '', 'Oforiwaa', 'F', '1972-12-25', '0000-00-00', '', 'Ghana', 'Hair Dresser', 'Dobro', 'Ayebi', 243064487, '', 1, 0, 'Mr. Awuku Isaac', 'Mrs. Grace Awuku', 'Separated', 3, 2, '2019-11-20', '0000-00-00', 1, 1), (59, 'Rita', '', 'Ampomaah', 'F', '1994-01-19', '0000-00-00', 'Elder Yeboah', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 548398957, 'ritaampomaa@gmail.com', 1, 0, 'Ernest Esiri', 'Mary Asaabea', 'Single', 2, 1, '2023-07-13', '2022-02-06', 1, 1), (60, 'Nina', 'Owusu Ansah', 'Boakye', 'F', '2006-02-28', '2019-09-08', 'Rev. Emmanuel K. Appah', 'Ghana', '', 'Dobro', 'Akpadebu', 0, '', 0, 0, 'Michael Twumasi', 'Sandra Ampofo', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (61, 'Mavis', '', 'Nyarko', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Akpadebu', 549896973, '', 0, 0, 'Mr. Kofi Nyarko', 'Comfort Agyapomaa', 'Married', 4, 1, '2023-07-13', '2022-02-06', 1, 1), (62, 'Hannah', 'Opoku', 'Agyemang', 'F', '1975-07-23', '0000-00-00', 'Pastor Mintah', 'Ghana', '', 'Dobro', 'Ayebi', 242385085, '', 0, 0, 0, 'Comfort Aboagyewaa', 'Married', 3, 2, '2019-11-20', '2022-02-06', 2, 1), (63, 'Elizabeth', 'Akua', 'Ntowaa', 'F', '2009-12-24', '2016-01-03', 'Pastor Ebenezer Kofi Appiah', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Ayebi Church', 559562772, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2022-02-06', 2, 1), (64, 'Gilbert', 'Asiedu', 'Anti', 'M', '2018-06-27', '2016-01-03', '', 'Ghana', '', 'Dobro', 'Akpadebu', 543617522, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2021-03-01', 1, 1), (65, 'Vida', '', 'Abaayili', 'F', '1995-04-12', '2018-01-07', '', 'Ghana', 'Factory Hand', 'Dobro', 'Ayebi', 540956794, '', 0, 0, 'Mr. Joseph Abaayili', 'Mrs. Lariba Abaayili', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (66, 'Amos', '', 'Amadi', 'M', '1988-04-18', '0000-00-00', '', 'Ghana', 'Quarry', 'Dobro', 'Ayebi', 241972968, 'amosamadi78@gmail.com', 2, 0, 'Isaac Amadi', 'Vida Afful', 'Married', 0, 2, '2019-11-20', '2022-02-06', 2, 1), (67, 'Isaac', '', 'Bukari', 'M', '1990-01-25', '0000-00-00', 'Pastor David', 'Ghana', 'Driver', 'Dobro', 'Ayebi', 244491322, '', 1, 0, '', 'Naomi John', 'Married', 2, 2, '2019-11-20', '0000-00-00', 1, 1), (68, 'Felicia', '', 'Asante', 'F', '1994-09-07', '2015-05-03', 'Pastor Odonkor', 'Ghana', 'Trader', 'Dobro', 'Trust', 541942421, '', 1, 0, 'Mr. Simon Asante', 'Mrs. Victoria Asante', 'Single', 0, 2, '2019-11-21', '0000-00-00', 1, 1), (69, 'Matilda', 'Adwoa', 'Akuba', 'F', '2004-08-06', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 240486344, '', 0, 0, 'Kwame Akuba', 'Silvia Akufoh', 'Single', 0, 2, '2019-11-21', '2022-02-06', 2, 1), (70, 'Christiana', 'Achaa', 'Nyantakyi', 'F', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 242112299, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2021-02-05', 1, 1), (71, 'Janet', 'Makafui', 'Amevor', 'F', '1992-06-11', '0000-00-00', '', 'Ghana', 'Factory Hand', 'Dobro', 'Ayebi', 547799290, 'kafui@gmail.com', 1, 0, '', 'Ruth Ahiagah', 'Single', 0, 2, '2019-11-21', '0000-00-00', 1, 1), (72, 'Michael', 'Kwaku', 'Koranteng', 'M', '2001-04-21', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Ayebi', 552250287, '', 0, 0, 0, 'Grace Dadzi', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (73, 'Daniel', 'Kwasi', 'Wumborbin', 'M', '1996-01-14', '2018-01-07', 'Pastor Achia', 'Ghana', 'Shop Attendant', 'Dobro', 'Nsumia', 557749598, '', 1, 0, 'Mr. Samson Sisson', 'Mrs. Janet Sisson', 'Single', 0, 2, '2019-11-21', '0000-00-00', 1, 1), (74, 'Charity', 'Akosua', 'Adobea', 'F', '1999-09-05', '0000-00-00', 'Pastor Rick', 'Ghana', 'Worker', 'Dobro', 'Ayebi', 550369418, '', 0, 0, 'Ado Peter', 'Faustina Adjetey', 'Single', 0, 2, '2019-11-21', '2022-02-06', 2, 1), (75, 'Beatrice', 'Akua', 'Appeaduah', 'F', '2001-10-31', '2015-01-04', '', 'Ghana', '', 'Dobro', 'Nsumia', 2147483647, '', 4, 0, 'Charles Awuku', 'Diana Adobea', 'Single', 0, 2, '2019-11-21', '2020-07-10', 0, 1), (76, 'Margret', 'Akua', 'Missinovi', 'F', '1987-05-01', '2002-01-06', 'Pastor Kpuku', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 542736357, '', 1, 0, 'Mr. John Basuah', 'Mrs. Adzoa Basuah', 'Married', 2, 2, '2019-11-21', '2021-01-31', 0, 1), (77, 'Comfort', 'Afuah', 'Owusu', 'F', '1966-01-14', '2017-01-01', '', 'Ghana', '', 'Dobro', 'Ayebi', 208916712, '', 1, 0, '', '', 'Married', 7, 2, '2019-11-21', '2022-02-06', 2, 1), (78, 'Isaac', '', 'Owusu', 'M', '1964-11-17', '2017-01-01', 'Pastor Achia', 'Ghana', '', 'Dobro', 'Ayebi', 208819722, '', 0, 0, 0, 0, 'Married', 7, 2, '2019-11-21', '2021-01-31', 0, 1), (79, 'Daniel', '', 'Alormenu', 'M', '1999-07-10', '0000-00-00', 'Pastor Achiah', 'Ghana', '', 'Dobro', 'Ayebi', 558245086, '', 1, 0, 'Mr. Yaw Acheampong', 'Mrs. Love Sedor Acheampong', 'Single', 0, 2, '2019-11-21', '0000-00-00', 1, 1), (80, 'Gladys', '', 'Fiagah', 'F', '1984-01-01', '0000-00-00', 'Pastor Felix', 'Ghana', '', 'Dobro', 'Dobro', 551993461, '', 3, 0, 'Kojo', '', 'Married', 5, 2, '2019-12-13', '2022-02-06', 2, 1), (81, 'Mark', 'Adomako', 'Oppong', 'M', '1989-03-12', '0000-00-00', '', 'Ghana', 'Worker', 'Dobro', 'Ayebi', 247263796, '', 1, 0, 'Mr. Atia Adenfibo', 'Mrs. Abibi Adenfibo', 'Married', 0, 2, '2019-12-13', '2021-04-29', 0, 1), (82, 'Jenifer', '', 'Oppong', 'F', '1986-04-27', '2003-06-23', 'Pastor Sams', 'Ghana', 'Business', 'Dobro', 'Akpadebu', 271780038, '', 0, 0, '', 'Millicent', 'Married', 1, 2, '2019-12-13', '2022-02-06', 2, 1), (83, 'Janet', '', 'Sam', 'F', '1985-10-02', '0000-00-00', '', 'Ghana', 'Seamstress', 'Dobro', 'Akpadebu', 544530354, '', 0, 0, 0, 'Elizabeth Prah', 'Married', 1, 2, '2019-12-13', '2021-04-29', 0, 1), (84, 'Mary', '', 'Sambo', 'F', '1992-12-02', '2012-05-06', '', 'Ghana', '', 'Dobro', 'Ayebi', 0, '', 3, 0, '', 'Mad. Christiana Sambo', 'Single', 0, 2, '2019-12-13', '2019-12-31', 0, 1), (85, 'Peter', '', 'Sambo', 'M', '1990-07-19', '0000-00-00', '', 'Ghana', 'Plumber Contractor', 'Dobro-Ayebi', 'Ayebi Near Mission-House', 244861252, '', 1, 0, 0, 'Mad. Christiana Sambo', 'Married', 2, 2, '2019-12-13', '0000-00-00', 1, 1), (86, 'Patricia', '', 'Dompreh', 'F', '1985-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Ayebi', 0, '', 0, 0, '', 'Dcns. Felicia Dompreh', 'Single', 0, 2, '2019-12-13', '2020-03-11', 0, 1), (87, 'Kennedy', '', 'Opoku', 'M', '2006-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-13', '2022-02-06', 2, 1), (88, 'Vincent', '', 'Sando', 'M', '2001-09-06', '0000-00-00', '', 'Ghana', 'Student', 'Dobro', 'Gakope', 0, '', 0, 0, 'Eld. Isaac Sando', 'Dcns. Sarah Sando', 'Single', 0, 2, '2019-12-13', '2020-08-03', 0, 1), (89, 'Patricia', '', 'Mensah', 'F', '2000-06-06', '0000-00-00', '', 'Ghana', 'Student', 'Dobro-Ayebi', 'Near Divine Trust School', 547799325, '', 1, 0, 0, 'Mad. Mary Awado', 'Single', 0, 2, '2019-12-13', '0000-00-00', 1, 1), (90, 'Christiana', '', 'Sambo', 'F', '1951-05-23', '2010-06-27', '', 'Ghana', 'Retired', 'Dobro-Ayebi', 'Near Mission-House', 540667725, '', 1, 0, 0, 0, 'Widow', 6, 2, '2019-12-13', '0000-00-00', 1, 1), (91, 'Beatrice', '', 'Abankwah', 'F', '1990-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Happy-Man', 558797462, '', 1, 0, 0, 0, 'Married', 0, 172, '2021-07-03', '2020-08-03', 1, 1), (92, 'Mary', '', 'Essel', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 543813097, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-08-16', '2020-08-03', 1, 1), (93, 'Matilda', '', 'Agyemang', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 241759901, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-08-16', '2022-02-06', 2, 1), (94, 'Emmanuel', 'Adu', 'Yeboah', 'M', '1998-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Nsumia', 559016993, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-08-16', '2022-02-06', 2, 1), (95, 'Justice', 'Opare Dadzie', 'Agyiri', 'M', '2006-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Near Mission-House', 0, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-08-16', '2022-02-06', 2, 1), (96, 'Justlord', '', 'Bondzie', 'M', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 540347349, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2022-02-06', 2, 1), (97, 'Mary', '', 'Obeng', 'F', '1970-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 243356651, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-08-16', '2020-08-03', 1, 1), (98, 'Roberta', '', 'Lanuzie', 'F', '1970-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Massalachi', 541954265, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-08-16', '2021-03-01', 0, 1), (99, 'Georgina', '', 'Offin', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 554028882, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-08-23', '2021-01-31', 0, 1), (100, 'Deborah', 'Maku', 'Dede', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 552179176, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-08-23', '2022-02-06', 2, 1), (101, 'Christian', '', 'Lamptey', 'M', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-13', '2020-08-06', 0, 1), (102, 'Dennis', '', 'Obeng', 'M', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 541750945, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-08-23', '2022-02-06', 2, 1), (103, 'Linda', '', 'Glover', 'F', '2017-04-26', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine Trust School', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (104, 'Hilary', '', 'Ofori', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-13', '2020-07-11', 0, 1), (105, 'Solomon', '', 'Lamptey', 'M', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-13', '2020-08-06', 0, 1), (106, 'Dorcas', '', 'Lamptey', 'F', '2006-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-13', '2020-08-06', 0, 1), (107, 'Victoria', '', 'Agyeibea', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Nsawam', 'Nsawam', 558747173, '', 0, 0, 0, 0, 'Single', 0, 2, '2019-12-13', '2022-02-06', 2, 1), (108, 'Felicia', '', 'Ansah', 'F', '1990-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 245577892, '', 0, 0, 0, 0, 'Single', 0, 2, '2019-12-13', '2022-02-06', 2, 1), (109, 'Kafui', '', 'Ahorsu', 'F', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (110, 'Simon', '', 'Agbeka', 'M', '2009-08-04', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (111, 'Samuel', '', 'Okofo', 'M', '2015-04-12', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (112, 'Chistopher', '', 'Sambo', 'M', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Mission-House', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (113, 'Philip', '', 'Amo', 'M', '2015-04-07', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (114, 'Ishmael', 'Issah', 'Andakum', 'M', '2016-06-21', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (115, 'Maxwell', '', 'Osei', 'M', '2011-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Ayebi', 244052969, '', 0, 0, 'Mr. Charles Osei Yeboah', 'Mrs. Florence Osei', 'Single', 0, 2, '2019-12-14', '0000-00-00', 1, 1), (116, 'Matilda', '', 'Issah', 'F', '2010-10-09', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (117, 'Cosby', '', 'Taylor', 'M', '2010-06-15', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2021-03-01', 1, 1), (118, 'Shadrach', '', 'Glover', 'M', '2011-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Trust', 0, '', 0, 0, 'Mr. Samuel Glover', 'Mrs. Glover', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (119, 'Princess', '', 'Lamptey', 'F', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-14', '2020-08-06', 0, 1), (120, 'Isaac', '', 'Lamptey', 'M', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-14', '2020-08-06', 0, 1), (121, 'Wendi', '', 'Taylor', 'F', '2016-07-07', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (122, 'Engman', 'Nii', 'Nortey', 'M', '2010-09-08', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (123, 'Emmanuella', '', 'Frimpomaa', 'F', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (124, 'Genesis', '', 'Asumadu', 'F', '2012-05-18', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, 'Mr. Solomon Kyei', 'Mrs. Helina Kyei', 'Single', 0, 2, '2019-12-14', '2022-02-06', 2, 1), (125, 'Helina', '', 'Kyei', 'F', '1990-09-22', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Mission-House', 247913339, '', 1, 0, 0, 0, 'Separated', 2, 2, '2019-12-14', '2021-03-01', 0, 1), (126, 'Margret', '', 'Ofori', 'F', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, 'Daniel Ofori', 'Janet Boafowaa', 'Single', 0, 2, '2019-12-14', '2022-02-06', 2, 1), (127, 'Rejoice', '', 'Zometsi', 'F', '2004-05-10', '0000-00-00', '', 'Ghana', 'Student', 'Dobro-Ayebi', 'Near Divine Trust School', 593994427, '', 1, 0, 0, 0, 'Single', 0, 2, '2019-12-14', '0000-00-00', 1, 1), (128, 'Ciara', '', 'Konadu', 'F', '2007-09-27', '0000-00-00', '', 'Ghana', '', 'Dobro', '', 0, '', 1, 0, 0, 0, 'Single', 0, 2, '2019-12-14', '0000-00-00', 1, 1), (129, 'Princess', '', 'Ahenkorah', 'F', '2012-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Ayebi', 0, '', 0, 0, '', '', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (130, 'Nelly', '', 'Nortey', 'F', '2011-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 172, '2021-07-03', '2022-02-06', 2, 1), (131, 'Agnes', '', 'Fraiku', 'F', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, 'Mr. Kwaku Fraiku', 'Mrs. Janet Fraiku', 'Single', 0, 2, '2019-12-14', '2022-02-06', 2, 1), (132, 'Abigail', '', 'Sambo', 'F', '1989-06-23', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Ayebi Near Mission-House', 544902124, '', 1, 0, 0, 0, 'Married', 2, 2, '2019-12-14', '0000-00-00', 1, 1), (133, 'Mercy', '', 'Panford', 'F', '1978-12-03', '0000-00-00', '', 'Ghana', 'Business Woman', 'Dobro', 'Ayebi', 243849589, '', 1, 0, 0, 0, 'Married', 4, 2, '2019-12-19', '0000-00-00', 1, 1), (134, 'Joseph', '', 'Frimpong', 'M', '1983-04-04', '0000-00-00', '', 'Ghana', 'Commercial Driver', 'Dobro-Ayebi', 'Near Mission-House', 265564331, '', 1, 0, 0, 0, 'Married', 4, 2, '2019-12-19', '0000-00-00', 1, 1), (135, 'Nora', '', 'Zometsi', 'F', '2009-05-03', '0000-00-00', '', 'Ghana', 'Pupil', 'Dobro-Ayebi', 'Near Divine Trust School', 553804160, '', 1, 0, 0, 0, 'Single', 0, 2, '2019-12-19', '0000-00-00', 1, 1), (136, 'Alice', '', 'Tawiah', 'F', '1992-07-23', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine Trust School', 551758986, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2021-04-29', 1, 1), (137, 'Rose', '', 'Donkor', 'F', '1991-06-15', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-19', '2022-02-06', 2, 1), (138, 'Nathaniel', '', 'Nortey', 'M', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine Trust School', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-03-11', 1, 1), (139, 'Joyce', '', 'Animah', 'F', '1977-11-10', '0000-00-00', '', 'Ghana', 'Commercial Trader', 'Dobro', 'Akpadebu', 242737167, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-04-29', '2019-12-19', 1, 1), (141, 'Martha', '', 'Sambo', 'F', '1984-12-20', '0000-00-00', '', 'Ghana', 'Beautician', 'Dobro', 'Ayebi', 246881034, '', 0, 0, '', '', 'Married', 0, 2, '2019-12-19', '2021-01-31', 0, 1), (142, 'Richard', '', 'Okoh', 'M', '1984-02-22', '0000-00-00', '', 'Ghana', 'Metal Works', 'Dobro-Ayebi', 'Near Ayebi Assembly', 248706784, '', 1, 0, 0, 0, 'Married', 0, 1, '2021-04-29', '2020-08-06', 1, 1), (143, 'Joyce', '', 'Mirekuaa', 'F', '1980-12-15', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Ayebi Church', 245106223, '', 1, 0, 0, 0, 'Single', 0, 2, '2019-12-19', '0000-00-00', 1, 1), (144, 'Naomi', 'Mantey', 'Addo', 'F', '1990-01-01', '0000-00-00', '', 0, '', 'Dobro', 'Dobro', 554459515, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-04-29', '2022-02-06', 2, 1), (145, 'Gideon', '', 'Martey', 'M', '2017-09-10', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2022-02-06', 2, 1), (146, 'Linda', '', 'Oppong', 'F', '1988-09-15', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Mission-House', 541021828, '', 1, 0, 0, 0, 'Married', 4, 2, '2019-12-19', '0000-00-00', 1, 1), (147, 'Bridget', '', 'Ampomah', 'F', '1995-05-25', '0000-00-00', '', 'Ghana', 'Medical Nurse', 'Dobro-Ayebi', 'Near Ayebi Assembly', 549211396, '', 1, 0, 0, 0, 'Married', 1, 1, '2021-04-29', '2020-08-06', 1, 1), (148, 'Christabel', '', 'Ziemson', 'F', '1990-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 543819905, '', 0, 0, '', '', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (149, 'Raphael', '', 'Boadi', 'M', '1988-10-28', '0000-00-00', '', 'Ghana', 'Teacher', 'Dobro', 'Akpadebu', 247705111, '', 1, 0, 0, 0, 'Single', 0, 2, '2019-12-19', '0000-00-00', 1, 1), (150, 'Grace', '', 'Dadzi', 'F', '1967-01-01', '1995-01-01', '', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 270121652, '', 1, 0, 0, 0, 'Separated', 5, 2, '2019-12-19', '0000-00-00', 1, 1), (151, 'Felicia', '', 'Dompreh', 'F', '1963-03-10', '1986-09-17', 'E. K. Kyei', 'Ghana', 'Trader', 'Dobro', 'Nsumia', 0, '', 0, 0, '', '', 'Married', 1, 2, '2019-12-19', '2019-12-19', 0, 1), (152, 'Isaac', '', 'Amenyo', 'M', '1957-09-07', '2015-03-01', '', 'Ghana', 'Driver', 'Dobro', 'Dobro', 0, '', 0, 0, 0, 0, 'Married', 0, 2, '2019-12-19', '2022-02-06', 2, 1), (153, 'Grace', '', 'Anyidoho', 'F', '1940-08-10', '2012-10-14', 'Pastor C. S. Obeng', 'Ghana', 'Retired', 'Dobro-Ayebi', 'Near Divine Trust School', 0, '', 0, 0, 0, 0, 'Widow', 3, 1, '2023-07-13', '2022-08-07', 1, 1), (154, 'Gladys', '', 'Amenuvor', 'F', '1976-02-15', '2015-02-15', '', 'Ghana', '', 'Dobro', 'Dobro', 543993380, '', 1, 0, 0, 0, 'Married', 0, 2, '2019-12-19', '0000-00-00', 1, 1), (155, 'Amos', '', 'Lamptey', 'M', '1957-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Ayebi', 0, '', 0, 0, '', '', 'Married', 0, 2, '2019-12-19', '2020-03-11', 0, 1), (156, 'Janet', '', 'Lamptey', 'F', '1960-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Ayebi', 0, '', 0, 0, '', '', 'Married', 0, 2, '2019-12-19', '2020-08-06', 0, 1), (157, 'Mary', '', 'Appiah', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 248678921, '', 1, 0, 0, 0, 'Single', 0, 2, '2019-12-19', '0000-00-00', 1, 1), (158, 'Emmanuel', 'Tenadu', 'Ampomah', 'M', '1981-05-21', '0000-00-00', '', 0, 'Auditor', 'Dobro-Ayebi', 'Near Ayebi Assembly', 243246850, '', 1, 0, 0, 0, 'Married', 1, 1, '2021-04-29', '2020-08-06', 1, 1), (159, 'Christabel', '', 'Taxlon', 'F', '2015-10-31', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (160, 'Simon', '', 'Kpodo', 'M', '1980-01-01', '0000-00-00', '', 0, 'Self Employed', 'Dobro', 'Dobro Main-Town', 246295717, '', 0, 0, 0, 0, 'Married', 0, 1, '2021-04-29', '2022-02-06', 2, 1), (161, 'Caleb', '', 'Nortey', 'M', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (162, 'Doris', '', 'Glover', 'F', '1975-06-19', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Divine-Trust School', 544774578, '', 1, 0, 0, 0, 'Married', 6, 2, '2019-12-19', '0000-00-00', 1, 1), (163, 'Samuel', '', 'Glover', 'M', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine-Trust School', 549250880, '', 0, 0, 0, 0, 'Married', 6, 2, '2019-12-19', '2021-03-01', 0, 1), (164, 'Margret', '', 'Fosua', 'F', '1971-06-16', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Behind Trust School', 246955954, '', 0, 0, '', '', 'Married', 4, 2, '2020-01-14', '2022-02-06', 2, 1), (165, 'Emmanuella', '', 'Bukari', 'F', '2015-07-03', '0000-00-00', '', 'Ghana', '', '', 'Near Mission-House', 0, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (166, 'Francis', '', 'Okyere', 'M', '1985-10-02', '0000-00-00', '', 'Ghana', 'Ghana National Fire Service - Suhum Division', 'Dobro', 'Akpadebu', 546700256, '', 1, 0, 0, 0, 'Married', 1, 1, '2021-04-29', '2020-08-06', 1, 1), (167, 'Emelia', 'Yaa', 'Kesewaa', 'F', '1978-08-08', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Trust School', 274303012, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-01-16', '0000-00-00', 1, 1), (169, 'Faustinah', '', 'Nyamekye', 'F', '1981-01-01', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Happy-Man', 545965321, '', 1, 0, 0, 0, 'Married', 5, 2, '2020-06-19', '0000-00-00', 1, 1), (170, 'Kwame', '', 'Nyamekye', 'M', '1979-08-03', '0000-00-00', '', 'Ghana', 'Building Contractor', 'Dobro-Ayebi', 'Near Happy-Man', 246451675, '', 1, 0, 0, 0, 'Married', 5, 2, '2020-06-19', '0000-00-00', 1, 1), (171, 'Faustinah', '', 'Amenyo', 'F', '1979-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near the mosque', 557096618, '', 0, 0, 0, 0, 'Married', 0, 2, '2020-06-19', '2022-02-06', 2, 1), (172, 'Isaac', 'Danso', 'Kissiedu', 'M', '1960-11-06', '0000-00-00', '', 0, 'Ghana Education Service Executive', 'Dobro', 'Akpadebu', 244843027, '', 1, 0, 0, 0, 'Married', 1, 1, '2021-04-29', '2020-08-06', 1, 1), (173, 'Priscilla', 'Kaki', 'Doe', 'F', '1995-05-30', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 573750231, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-06-19', '2022-02-06', 2, 1), (174, 'Jennifer', '', 'Doe', 'F', '1987-04-27', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 271780038, '', 1, 0, 0, 0, 'Married', 1, 2, '2020-06-19', '2022-02-06', 2, 1), (175, 'Esther', '', 'Kapef', 'F', '1990-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Dobro-Ayebi', 550740855, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-19', '2022-02-06', 2, 1), (176, 'Grace', '', 'Aidoo', 'F', '1990-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Dobro-Ayebi', 546321218, '', 1, 0, 0, 0, 'Married', 0, 2, '2020-06-19', '2021-10-25', 0, 1), (177, 'Jennifer', '', 'Abaapo', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Happy-Man', 248294278, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-19', '2022-02-06', 2, 1), (178, 'Seyram', '', 'Atormenu', 'M', '2000-01-19', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi Near Mission-House', 540992715, '', 0, 0, 0, 0, 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (179, 'Mark', '', 'Asomani', 'M', '1979-01-01', '0000-00-00', '', 'Ghana', 'Commercial Driver', 'Nsawam', 'Nsawam', 247693466, '', 1, 0, 0, 0, 'Married', 0, 2, '2020-06-19', '0000-00-00', 1, 1), (180, 'Rita', '', 'McCarthy', 'F', '1979-01-01', '0000-00-00', '', 'Ghana', '', 'Nsawam', 'Nsawam', 546511188, '', 0, 0, 0, 0, 'Married', 0, 2, '2020-06-19', '2021-01-31', 0, 1), (181, 'Victoria', 'Amoako', 'Safoaa', 'F', '2005-01-01', '0000-00-00', '', 'Ghana', '', 'Nsawam', 'Nsawam', 0, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-19', '2021-01-31', 0, 1), (182, 'Nhyirah', '', 'Panford', 'F', '2008-11-09', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Gakope', 571058991, '', 1, 0, 'Mr. Joseph Panford', 'Mrs. Mercy Panford', 'Single', 0, 2, '2020-06-22', '0000-00-00', 1, 1), (183, 'Odehye3', '', 'Panford', 'F', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Gakope', 0, '', 0, 0, 'Mr. Panford', 'Mrs. Mercy Panford', 'Single', 0, 2, '2020-06-22', '0000-00-00', 1, 1), (184, 'Aseda', '', 'Panford', 'F', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Gakope', 0, '', 0, 0, 'Mr. Panford', 'Mrs. Mercy Panford', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (185, 'Gladys', '', 'Quaicoo', 'F', '1979-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Mission-House', 55086565, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2022-02-06', 2, 1), (186, 'Clementina', '', 'Salibo', 'F', '1995-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near New Market', 554159351, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2021-01-31', 1, 1), (187, 'Mercy', '', 'Quaye', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 0, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2021-01-31', 0, 1), (188, 'Janet', '', 'Freku', 'F', '1977-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 277652452, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2022-02-06', 2, 1), (189, 'Diana', '', 'Adubea', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Nsumia', 0, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2021-04-29', 0, 1), (190, 'Priscilla', 'Naki', 'Agbesi', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi', 574761383, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2022-02-06', 2, 1), (191, 'Anthony', '', 'Mensah', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi', 242493247, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2022-02-06', 2, 1), (192, 'Doris', '', 'Adra', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi', 594026965, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2022-02-06', 2, 1), (193, 'Helena', '', 'Awuku', 'F', '1992-05-03', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near D-Joe', 554119958, '', 1, 0, 0, 0, 'Married', 1, 172, '2021-07-03', '2021-01-31', 1, 1), (194, 'Sarah', '', 'Anima', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi', 240704910, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2022-02-06', 2, 1), (195, 'Augustina', '', 'Foadevu', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Gakope', 0, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2022-02-06', 2, 1), (196, 'Bright', '', 'Akuoko', 'M', '1990-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Yellow House', 243913055, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2021-01-31', 0, 1), (197, 'Vanessa', '', 'Ahenkorah', 'F', '2006-05-10', '0000-00-00', '', 'Ghana', 'Student', 'Dobro-Ayebi', 'Near Happy-Man', 552179491, '', 1, 0, 'Mr. Kennedy Ahenkorah', 'Mrs. Hannah Ahenkorah', 'Single', 0, 2, '2020-06-23', '0000-00-00', 1, 1), (198, 'Kennedy', '', 'Ahenkorah', 'M', '1978-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Happy-Man', 506634819, '', 0, 0, 0, 0, 'Married', 4, 2, '2020-06-23', '2022-02-06', 2, 1), (199, 'Lydia', '', 'Tawiah', 'F', '1987-10-10', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 551690035, '', 1, 0, 0, 0, 'Widow', 0, 2, '2020-06-23', '0000-00-00', 1, 1), (200, 'Janet', '', 'Bafowaa', 'F', '1977-12-12', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Massalachi', 242565907, '', 1, 0, 0, 0, 'Married', 3, 2, '2020-06-23', '0000-00-00', 1, 1), (201, 'Mary', '', 'Adobea', 'F', '1967-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 0, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-23', '2021-05-01', 0, 1), (202, 'Martha', '', 'Adomako', 'F', '1991-08-17', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi', 247263796, '', 1, 0, 0, 0, 'Married', 2, 2, '2020-06-23', '2021-01-31', 0, 1), (203, 'Danso', '', 'Richard', 'M', '2000-03-22', '0000-00-00', '', 'Ghana', 'Worker At Twillium', 'Dobro', 'Akpadebu', 552612640, 'dansorichard4678@gmail.com', 1, 0, 'Mr. Emmanuel Henaku', 'Mad. Agnes Agyaponmaa', 'Single', 0, 2, '2021-10-28', '2022-04-09', 0, 1), (204, 'Abigail', '', 'Boatemaa', 'F', '2008-05-06', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine-Trust School', 274372161, '', 1, 0, 'Isaac Dnyinah', 'Adjoa Naomi', 'Single', 0, 2, '2020-07-07', '0000-00-00', 1, 1), (205, 'Lydia', '', 'Newton', 'F', '1989-08-24', '0000-00-00', 'Pastor Obeng', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 548590278, '', 1, 0, 0, 'Mad. Ama Agi', 'Married', 1, 2, '2020-07-09', '0000-00-00', 1, 1), (206, 'Gideon', '', 'JohnMark', 'M', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi Near Mission-House', 0, '', 0, 0, 0, 'Mad. Irene JohnMark', 'Single', 0, 2, '2020-07-09', '2021-01-31', 0, 1), (207, 'Nancy', '', 'JohnMark', 'F', '2012-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi Near Mission-House', 0, '', 0, 0, 0, 'Mad. Irene JohnMark', 'Single', 0, 2, '2020-07-09', '2021-01-31', 0, 1), (208, 'Hamida', '', 'Haggai', 'F', '2005-01-01', '2020-02-02', 'Pastor Emmanuel Appah', 'Ghana', '', 'Dobro', 'Yellow House', 0, '', 0, 1, 0, 'Mr. Margaret Missinovi', 'Single', 0, 2, '2020-07-09', '2021-01-31', 0, 1), (209, 'Benjamin', '', 'Djorkpe', 'M', '2007-05-01', '2020-02-02', 'Pastor Emmanuel Appah', 'Ghana', '', 'Dobro', 'Yellow House', 0, '', 0, 0, 0, 'Mr. Margaret Missinovi', 'Single', 0, 2, '2020-07-09', '2021-01-31', 0, 1), (210, 'Patience', '', 'Ayorkor', 'F', '1998-11-30', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 548480071, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-07-09', '0000-00-00', 1, 1), (211, 'Stephen', 'Opare', 'Dadzi', 'M', '2008-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Mission-House', 0, '', 1, 0, 0, 'Mad. Grace Dadzie', 'Single', 0, 2, '2020-07-12', '2022-02-06', 2, 1), (212, 'Emmanuel', '', 'Sessenyo', 'M', '1987-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Massalachi', 542729239, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-08-16', '2021-01-31', 0, 1), (213, 'Patience', '', 'Djan', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 244102209, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-11-17', '2021-04-29', 0, 1), (214, 'Leticia', '', 'Ankomah', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 555565278, '', 0, 0, 0, 0, 'Single', 0, 2, '2021-01-03', '0000-00-00', 1, 1), (217, 'Freda', '', 'Issah', 'F', '2017-04-04', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '0000-00-00', 1, 1), (218, 'Emmanuella', 'Nana Yaa', 'Nimako', 'F', '2013-10-17', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '0000-00-00', 1, 1), (219, 'Ophelia', '', 'Acheampong', 'F', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '0000-00-00', 1, 1), (220, 'Samuel', '', 'Bafoaa', 'M', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near the Mosque', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '0000-00-00', 1, 1), (221, 'Elizabeth', '', 'Bukari', 'F', '2017-09-28', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Mission-House', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '0000-00-00', 1, 1), (222, 'Vida', '', 'Amoakoaa', 'F', '2007-03-07', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2022-02-06', 2, 1), (223, 'Mary', '', 'Agyeiwaa', 'F', '1995-10-25', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Road to De-Joe', 241013284, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '0000-00-00', 1, 1), (224, 'Rose', '', 'Akpalu', 'F', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 244455223, '', 0, 0, 0, 0, 'Single', 0, 2, '2021-07-03', '2022-02-06', 2, 1), (225, 'Bertha', '', 'Klo', 'F', '1983-08-06', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine Trust School', 542064855, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-03', '0000-00-00', 1, 1), (226, 'Salvation', '', 'Alormenu', 'M', '2005-02-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Mission-House', 249632785, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-04', '0000-00-00', 1, 1), (227, 'Moses', '', 'Ayidenu', 'M', '1980-01-01', '0000-00-00', '', 'Ghana', 'Student', 'Dobro', 'Akpadebu', 245029016, '', 0, 0, 0, 0, 'Single', 0, 2, '2021-07-04', '2022-02-06', 2, 1), (228, 'Joyce', '', 'Amakye', 'F', '1977-03-25', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Behind Electrical Shop after Love Achiampong', 242837814, '', 1, 0, 0, 0, 'Married', 3, 2, '2021-07-12', '0000-00-00', 1, 1), (229, 'Grace', 'Danso', 'Kissiedu', 'F', '1966-05-20', '0000-00-00', '', 'Ghana', 'Teacher', 'Dobro', 'Akpadebu', 243232767, '', 1, 0, 0, 0, 'Married', 1, 2, '2021-07-12', '0000-00-00', 1, 1), (230, 'Hannah', '', 'Asamoah', 'F', '1981-09-28', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Akpadebu', 550287318, '', 1, 0, 0, 'Martha Dansoa', 'Married', 3, 2, '2021-07-12', '0000-00-00', 1, 1), (231, 'Vivien', '', 'Frieku', 'F', '2005-03-25', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 264004272, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-12', '0000-00-00', 1, 1), (232, 'Bertha', '', 'Okoh', 'F', '1984-03-30', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 245112901, '', 1, 0, 0, 0, 'Married', 0, 2, '2021-07-14', '0000-00-00', 1, 1), (233, 'Rudolf', '', 'Asare', 'M', '2008-02-13', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 543993380, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-14', '0000-00-00', 1, 1), (234, 'Henry', '', 'Addotey', 'M', '2006-06-20', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine Trust School', 594183881, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-14', '0000-00-00', 1, 1), (235, 'Lordina', '', 'Frimpong', 'F', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 'Mr. Joseph Frimpong', 'Sis. Linda Oppong', 'Single', 0, 2, '2021-07-18', '0000-00-00', 1, 1), (236, 'Nhyirah', '', 'Achiampomaa', 'F', '2018-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 'Mr. Joseph Frimpong', 'Sis. Linda Oppong', 'Single', 0, 2, '2021-07-18', '0000-00-00', 1, 1), (237, 'Richmond', '', 'Frimpong', 'M', '2014-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 'Mr. Joseph Frimpong', 'Sis. Linda Oppong', 'Single', 0, 2, '2021-07-18', '0000-00-00', 1, 1), (238, 'Solomon', '', 'Asamoah', 'M', '2005-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 272478472, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-25', '0000-00-00', 1, 1), (239, 'Hannah', '', 'Ofosu', 'F', '1995-12-25', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 553308997, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-25', '2022-02-06', 2, 1), (240, 'Kingsley', '', 'Afriyie', 'M', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-25', '0000-00-00', 1, 1), (241, 'Rifca', '', 'Nyantakyi', 'F', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 0, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-25', '0000-00-00', 1, 1), (242, 'Christian', '', 'Horsu', 'M', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-25', '0000-00-00', 1, 1), (243, 'Rosemary', '', 'Atitsu', 'F', '1980-12-25', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 244455223, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-10-06', '0000-00-00', 1, 1), (244, 'Mascoff', '', 'Adjei', 'M', '1978-05-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 271240416, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-10-06', '0000-00-00', 1, 1), (245, 'Ruth', '', 'Adu', 'F', '2006-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Love Achiampong', 540760866, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-10-06', '0000-00-00', 1, 1), (246, 'Lorddreka', '', 'Ayaadik', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-10-06', '0000-00-00', 1, 1), (247, 'Cynthia', '', 'Kumah', 'F', '1990-02-11', '0000-00-00', '', 'Ghana', 'Student / Blueskies', 'Dobro-Ayebi', 'New Massalachi', 244703554, '', 1, 0, 'Mr. Albert Okraku', 'Emelia Akua Obonse', 'Single', 1, 1, '2021-10-06', '0000-00-00', 1, 1), (248, 'Grace', '', 'Tawiah', 'F', '1970-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 0, '', 1, 0, 0, 0, 'Widow', 0, 1, '2021-10-06', '0000-00-00', 1, 1), (249, 'Victoria', '', 'Danso', 'F', '1995-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 555824526, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-10-06', '0000-00-00', 1, 1), (250, 'Eva', 'Okoh', 'Agyemang', 'F', '1985-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Golgotha Assembly', 243311899, '', 1, 0, 0, 0, 'Married', 0, 1, '2023-07-13', '2022-01-25', 1, 1), (251, 'Vivian', '', 'Kuadzi', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 243457894, '', 1, 0, '', '', '', 0, 1, '2023-07-13', '2022-02-12', 1, 1), (252, 'Michael', '', 'Ahenkorah', 'M', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 559696716, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-10-26', '0000-00-00', 1, 1), (253, 'Williams', '', 'Akplaga', 'M', '1975-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine Trust School', 243501839, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-10-26', '0000-00-00', 1, 1), (254, 'Elizabeth', '', 'Adjei', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 201771443, '', 0, 0, '', '', '', 0, 2, '2021-10-26', '2022-02-06', 2, 1), (255, 'Joyce', '', 'Fosaline', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 243501839, '', 1, 0, '', '', '', 0, 2, '2021-10-26', '0000-00-00', 1, 1), (256, 'Merci', 'Anane', 'Fosaline', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Behind Divine Trust', 243501839, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-10-26', '0000-00-00', 1, 1), (257, 'Jennifer', '', 'Dansowaa', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 548934920, '', 1, 0, '', '', '', 0, 2, '2021-10-28', '0000-00-00', 1, 1), (258, 'Diana', '', 'Kissiedu', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 240158306, '', 1, 0, '', '', '', 0, 2, '2021-10-29', '0000-00-00', 1, 1), (259, 'Seth', 'Nii', 'Armah', 'M', '1981-11-10', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Near Golgotha Assembly', 245300282, '', 1, 0, 0, 0, 'Married', 0, 2, '2021-09-05', '0000-00-00', 1, 1), (260, 'Beatrice', '', 'Akakum', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 543212094, '', 1, 0, '', '', '', 0, 2, '2021-10-10', '0000-00-00', 1, 1), (261, 'Belinda', '', 'Awuah', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 594816974, '', 1, 0, '', '', '', 0, 2, '2021-10-17', '0000-00-00', 1, 1), (262, 'Fedinand', '', 'Opoku', 'M', '0000-00-00', '0000-00-00', '', '', '', '', '', 268623981, '', 1, 0, '', '', '', 0, 2, '2021-10-17', '0000-00-00', 1, 1), (263, 'Esther', '', 'Assota', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 545128182, '', 1, 0, '', '', '', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (264, 'Janet', '', 'Takpasu', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 207118881, '', 1, 0, '', '', '', 0, 2, '2021-11-28', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=135;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (3, 53, 'register', '2020-06-21'), (4, 54, 'register', '2020-06-28'), (5, 55, 'register', '2020-07-05'), (6, 56, 'register', '2020-07-12'), (7, 59, 'register', '2020-07-16'), (8, 60, 'register', '2020-07-19'), (10, 63, 'register', '2020-07-21'), (11, 64, 'register', '2020-07-25'), (13, 66, 'register', '2020-07-30'), (14, 67, 'register', '2020-08-02'), (15, 68, 'register', '2020-08-06'), (16, 70, 'register', '2020-08-09'), (17, 78, 'register', '2020-08-11'), (18, 79, 'register', '2020-08-12'), (19, 80, 'register', '2020-08-12'), (20, 81, 'register', '2020-08-12'), (23, 92, 'register', '2020-08-13'), (28, 97, 'register', '2020-08-14'), (38, 107, 'register', '2020-08-16'), (39, 109, 'register', '2020-08-17'), (41, 111, 'register', '2020-08-18'), (42, 112, 'register', '2020-08-19'), (43, 113, 'register', '2020-08-20'), (44, 115, 'register', '2020-08-21'), (45, 118, 'register', '2020-08-23'), (47, 122, 'register', '2020-08-30'), (48, 123, 'register', '2020-08-31'), (49, 124, 'register', '2020-09-01'), (50, 125, 'register', '2020-09-02'), (51, 126, 'register', '2020-09-03'), (52, 127, 'register', '2020-09-04'), (53, 128, 'register', '2020-09-06'), (54, 129, 'register', '2020-09-13'), (55, 130, 'register', '2020-09-20'), (56, 131, 'register', '2020-09-27'), (57, 132, 'register', '2020-09-28'), (58, 133, 'register', '2020-09-29'), (59, 134, 'register', '2020-09-30'), (60, 135, 'register', '2020-10-01'), (61, 136, 'register', '2020-10-02'), (62, 137, 'register', '2020-10-04'), (63, 138, 'register', '2020-10-11'), (64, 139, 'register', '2020-10-28'), (65, 140, 'register', '2020-11-02'), (66, 141, 'register', '2020-11-08'), (67, 142, 'register', '2020-11-16'), (68, 146, 'register', '2020-12-12'), (69, 147, 'register', '2020-01-04'), (70, 148, 'register', '2020-12-20'), (71, 149, 'register', '2020-12-27'), (72, 150, 'register', '2020-12-31'), (73, 151, 'register', '2021-01-03'), (74, 175, 'register', '2021-01-10'), (75, 176, 'register', '2021-01-17'), (76, 177, 'register', '2021-01-24'), (77, 178, 'register', '2021-01-31'), (78, 179, 'register', '2021-02-07'), (79, 180, 'register', '2021-02-14'), (80, 181, 'register', '2021-02-21'), (81, 182, 'register', '2021-03-07'), (82, 184, 'register', '2021-05-05'), (83, 197, 'register', '2021-05-09'), (84, 199, 'register', '2021-06-01'), (85, 202, 'register', '2021-07-03'), (86, 203, 'register', '2021-07-05'), (87, 208, 'register', '2021-07-04'), (88, 186, 'register', '2021-07-05'), (89, 209, 'register', '2021-07-11'), (90, 210, 'register', '2021-07-18'), (91, 211, 'register', '2021-07-25'), (92, 212, 'register', '2021-08-01'), (93, 215, 'register', '2021-08-22'), (94, 216, 'register', '2021-08-29'), (95, 221, 'register', '2021-09-05'), (96, 222, 'register', '2021-09-12'), (97, 223, 'register', '2021-09-19'), (98, 224, 'register', '2021-09-26'), (99, 0, '', '2021-10-03'), (100, 226, 'register', '2021-10-03'), (101, 227, 'register', '2021-10-14'), (102, 229, 'register', '2021-10-24'), (103, 251, 'members', '2021-10-26'), (104, 252, 'members', '2021-10-28'), (105, 253, 'members', '2021-10-28'), (106, 254, 'members', '2021-10-28'), (107, 255, 'members', '2021-10-28'), (108, 256, 'members', '2021-10-28'), (109, 257, 'members', '2021-10-28'), (110, 258, 'members', '2021-10-29'), (111, 230, 'register', '2021-11-01'), (112, 259, 'members', '2021-11-01'), (113, 260, 'members', '2021-11-01'), (114, 261, 'members', '2021-11-01'), (115, 231, 'register', '2021-11-08'), (116, 232, 'register', '2021-11-14'), (117, 262, 'members', '2021-11-16'), (118, 234, 'register', '2021-11-29'), (119, 263, 'members', '2021-12-01'), (120, 264, 'members', '2021-12-03'), (121, 235, 'register', '2021-12-06'), (122, 236, 'register', '2021-12-12'), (123, 238, 'register', '2022-01-02'), (124, 237, 'register', '2022-01-06'), (125, 239, 'register', '2022-01-23'), (126, 240, 'register', '2022-01-23'), (127, 241, 'register', '2022-01-23'), (128, 242, 'register', '2022-01-30'), (129, 243, 'register', '2022-02-06'), (130, 244, 'register', '2022-02-13'), (131, 245, 'register', '2022-02-20'), (132, 246, 'register', '2022-02-27'), (133, 50, 'members', '2022-05-09'), (134, 43, 'members', '2022-08-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=276;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, 'DSC_0477.JPG', 2395380, 'image/jpeg', 'large_1597931220.jpg', 'small_1597931220.jpg', 1), (2, 2, 'DSC05132.JPG', 2405534, 'image/jpeg', 'large_1592552440.jpg', 'small_1592552440.jpg', 1), (3, 3, '', 0, '', '', '', 0), (4, 4, '11_New1.jpg', 157034, 'image/jpeg', 'large_1568728247.jpg', 'small_1568728247.jpg', 1), (5, 5, 'DSC05137.JPG', 1635238, 'image/jpeg', 'large_1594244985.jpg', 'small_1594244985.jpg', 1), (6, 6, '', 0, '', '', '', 0), (7, 7, '', 0, '', '', '', 0), (8, 8, '', 0, '', '', '', 0), (9, 9, '', 0, '', '', '', 0), (10, 10, '', 0, '', '', '', 0), (21, 11, '', 0, '', '', '', 0), (22, 12, '', 0, '', '', '', 0), (23, 13, '14_New1.jpg', 356313, 'image/jpeg', 'large_1594326292.jpg', 'small_1594326292.jpg', 1), (24, 14, 'Desert.jpg', 845941, 'image/jpeg', 'large_1571593879.jpg', 'small_1571593879.jpg', 1), (25, 15, 'Penguins.jpg', 777835, 'image/jpeg', 'large_1571594826.jpg', 'small_1571594826.jpg', 1), (26, 16, '', 0, '', '', '', 0), (27, 17, '', 0, '', '', '', 0), (28, 18, '', 0, '', '', '', 0), (29, 19, '24_New1.jpg', 513209, 'image/jpeg', 'large_1594327798.jpg', 'small_1594327798.jpg', 1), (30, 20, '', 0, '', '', '', 0), (31, 21, '', 0, '', '', '', 0), (32, 22, '', 0, '', '', '', 0), (33, 23, '29.jpg', 413360, 'image/jpeg', 'large_1594327925.jpg', 'small_1594327925.jpg', 1), (34, 24, '', 0, '', '', '', 0), (35, 25, '', 0, '', '', '', 0), (36, 26, '', 0, '', '', '', 0), (37, 27, '', 0, '', '', '', 0), (38, 28, '', 0, '', '', '', 0), (39, 29, '', 0, '', '', '', 0), (40, 30, '', 0, '', '', '', 0), (41, 31, '', 0, '', '', '', 0), (42, 32, '24.jpg', 385057, 'image/jpeg', 'large_1603346355.jpg', 'small_1603346355.jpg', 1), (43, 33, '', 0, '', '', '', 0), (44, 34, '', 0, '', '', '', 0), (45, 35, '', 0, '', '', '', 0), (46, 36, '', 0, '', '', '', 0), (47, 37, 'Tulips.jpg', 620888, 'image/jpeg', 'large_1571685801.jpg', 'small_1571685801.jpg', 1), (48, 38, '', 0, '', '', '', 0), (49, 39, '', 0, '', '', '', 0), (50, 40, '', 0, '', '', '', 0), (51, 41, '3.jpg', 293573, 'image/jpeg', 'large_1571876817.jpg', 'small_1571876817.jpg', 1), (52, 42, '', 0, '', '', '', 0), (53, 43, '', 0, '', '', '', 0), (54, 44, '', 0, '', '', '', 0), (55, 45, '', 0, '', '', '', 0), (56, 46, '', 0, '', '', '', 0), (57, 47, '', 0, '', '', '', 0), (58, 48, '', 0, '', '', '', 0), (59, 49, '', 0, '', '', '', 0), (60, 50, '', 0, '', '', '', 0), (61, 51, '', 0, '', '', '', 0), (62, 52, '', 0, '', '', '', 0), (63, 53, '', 0, '', '', '', 0), (64, 54, '', 0, '', '', '', 0), (65, 55, '', 0, '', '', '', 0), (66, 56, '', 0, '', '', '', 0), (67, 57, '', 0, '', '', '', 0), (68, 58, '', 0, '', '', '', 0), (69, 59, '13.jpg', 351299, 'image/jpeg', 'large_1574284329.jpg', 'small_1574284329.jpg', 1), (70, 60, '', 0, '', '', '', 0), (71, 61, '', 0, '', '', '', 0), (72, 62, '', 0, '', '', '', 0), (73, 63, '', 0, '', '', '', 0), (74, 64, '', 0, '', '', '', 0), (75, 65, '', 0, '', '', '', 0), (76, 66, '', 0, '', '', '', 0), (77, 67, '', 0, '', '', '', 0), (78, 68, '', 0, '', '', '', 0), (79, 69, '', 0, '', '', '', 0), (80, 70, '', 0, '', '', '', 0), (81, 71, '', 0, '', '', '', 0), (82, 72, '', 0, '', '', '', 0), (83, 73, '', 0, '', '', '', 0), (84, 74, '', 0, '', '', '', 0), (85, 75, '', 0, '', '', '', 0), (86, 76, '', 0, '', '', '', 0), (87, 77, '15_New1.jpg', 348829, 'image/jpeg', 'large_1574320499.jpg', 'small_1574320499.jpg', 1), (88, 78, '', 0, '', '', '', 0), (89, 79, '', 0, '', '', '', 0), (90, 80, '', 0, '', '', '', 0), (91, 81, '', 0, '', '', '', 0), (92, 82, '', 0, '', '', '', 0), (93, 83, '', 0, '', '', '', 0), (94, 84, '', 0, '', '', '', 0), (95, 85, '', 0, '', '', '', 0), (96, 86, '', 0, '', '', '', 0), (97, 87, '', 0, '', '', '', 0), (98, 88, '', 0, '', '', '', 0), (99, 89, '', 0, '', '', '', 0), (100, 90, '', 0, '', '', '', 0), (101, 91, '', 0, '', '', '', 0), (102, 92, '', 0, '', '', '', 0), (103, 93, '', 0, '', '', '', 0), (104, 94, '', 0, '', '', '', 0), (105, 95, '', 0, '', '', '', 0), (106, 96, '', 0, '', '', '', 0), (107, 97, '', 0, '', '', '', 0), (108, 98, '', 0, '', '', '', 0), (109, 99, '', 0, '', '', '', 0), (110, 100, '', 0, '', '', '', 0), (111, 101, '', 0, '', '', '', 0), (112, 102, '', 0, '', '', '', 0), (113, 103, '', 0, '', '', '', 0), (114, 104, '', 0, '', '', '', 0), (115, 105, '', 0, '', '', '', 0), (116, 106, '', 0, '', '', '', 0), (117, 107, '', 0, '', '', '', 0), (118, 108, '', 0, '', '', '', 0), (119, 109, '', 0, '', '', '', 0), (120, 110, '', 0, '', '', '', 0), (121, 111, '', 0, '', '', '', 0), (122, 112, '21_New1.jpg', 802933, 'image/jpeg', 'large_1576221784.jpg', 'small_1576221784.jpg', 1), (123, 113, '', 0, '', '', '', 0), (124, 114, '', 0, '', '', '', 0), (125, 115, '', 0, '', '', '', 0), (126, 116, '', 0, '', '', '', 0), (127, 117, '', 0, '', '', '', 0), (128, 118, '', 0, '', '', '', 0), (129, 119, '', 0, '', '', '', 0), (130, 120, '', 0, '', '', '', 0), (131, 121, '', 0, '', '', '', 0), (132, 122, '', 0, '', '', '', 0), (133, 123, '', 0, '', '', '', 0), (134, 124, '', 0, '', '', '', 0), (135, 125, '', 0, '', '', '', 0), (136, 126, '', 0, '', '', '', 0), (137, 127, '', 0, '', '', '', 0), (138, 128, '', 0, '', '', '', 0), (139, 129, '', 0, '', '', '', 0), (140, 130, '', 0, '', '', '', 0), (141, 131, '', 0, '', '', '', 0), (142, 132, '', 0, '', '', '', 0), (143, 133, '', 0, '', '', '', 0), (144, 134, '', 0, '', '', '', 0), (145, 135, '', 0, '', '', '', 0), (146, 136, '', 0, '', '', '', 0), (147, 137, '', 0, '', '', '', 0), (148, 138, '', 0, '', '', '', 0), (149, 139, '', 0, '', '', '', 0), (151, 141, '', 0, '', '', '', 0), (152, 142, '', 0, '', '', '', 0), (153, 143, '', 0, '', '', '', 0), (154, 144, '', 0, '', '', '', 0), (155, 145, '', 0, '', '', '', 0), (156, 146, '', 0, '', '', '', 0), (157, 147, '', 0, '', '', '', 0), (158, 148, '', 0, '', '', '', 0), (159, 149, '', 0, '', '', '', 0), (160, 150, '', 0, '', '', '', 0), (161, 151, '', 0, '', '', '', 0), (162, 152, '', 0, '', '', '', 0), (163, 153, '', 0, '', '', '', 0), (164, 154, '', 0, '', '', '', 0), (165, 155, '', 0, '', '', '', 0), (166, 156, '', 0, '', '', '', 0), (168, 157, '', 0, '', '', '', 0), (169, 158, '', 0, '', '', '', 0), (170, 159, '', 0, '', '', '', 0), (171, 160, '', 0, '', '', '', 0), (172, 161, '', 0, '', '', '', 0), (173, 162, '', 0, '', '', '', 0), (174, 163, '', 0, '', '', '', 0), (175, 164, '', 0, '', '', '', 0), (176, 165, '', 0, '', '', '', 0), (177, 166, '', 0, '', '', '', 0), (178, 167, '', 0, '', '', '', 0), (180, 169, '', 0, '', '', '', 0), (181, 170, '', 0, '', '', '', 0), (182, 171, '', 0, '', '', '', 0), (183, 172, '', 0, '', '', '', 0), (184, 173, '', 0, '', '', '', 0), (185, 174, '', 0, '', '', '', 0), (186, 175, '', 0, '', '', '', 0), (187, 176, '', 0, '', '', '', 0), (188, 177, '', 0, '', '', '', 0), (189, 178, 'Lighthouse.jpg', 561276, 'image/jpeg', 'large_1592551698.jpg', 'small_1592551698.jpg', 1), (190, 179, '', 0, '', '', '', 0), (191, 180, 'Desert.jpg', 845941, 'image/jpeg', 'large_1592552243.jpg', 'small_1592552243.jpg', 1), (192, 181, 'Hydrangeas.jpg', 595284, 'image/jpeg', 'large_1592552808.jpg', 'small_1592552808.jpg', 1), (193, 182, '', 0, '', '', '', 0), (194, 183, '3.jpg', 293573, 'image/jpeg', 'large_1592801981.jpg', 'small_1592801981.jpg', 1), (195, 184, '', 0, '', '', '', 0), (196, 185, '', 0, '', '', '', 0), (197, 186, '', 0, '', '', '', 0), (198, 187, '', 0, '', '', '', 0), (199, 188, '', 0, '', '', '', 0), (200, 189, '', 0, '', '', '', 0), (201, 190, '', 0, '', '', '', 0), (202, 191, '', 0, '', '', '', 0), (203, 192, '', 0, '', '', '', 0), (204, 193, '', 0, '', '', '', 0), (205, 194, '', 0, '', '', '', 0), (206, 195, '', 0, '', '', '', 0), (207, 196, '0003.jpg', 100315, 'image/jpeg', 'large_1592804442.jpg', 'small_1592804442.jpg', 1), (208, 197, '', 0, '', '', '', 0), (209, 198, '', 0, '', '', '', 0), (210, 199, '', 0, '', '', '', 0), (211, 200, '', 0, '', '', '', 0), (212, 201, '', 0, '', '', '', 0), (213, 202, '', 0, '', '', '', 0), (214, 203, '', 0, '', '', '', 0), (215, 204, '', 0, '', '', '', 0), (216, 205, '', 0, '', '', '', 0), (217, 206, '', 0, '', '', '', 0), (218, 207, '', 0, '', '', '', 0), (219, 208, '16707337_1315803025140017_2467289287025308141_o.jpg', 432646, 'image/jpeg', 'large_1594328231.jpg', 'small_1594328231.jpg', 1), (220, 209, '60.jpg', 630416, 'image/jpeg', 'large_1594328702.jpg', 'small_1594328702.jpg', 1), (221, 210, '24.jpg', 385057, 'image/jpeg', 'large_1594330871.jpg', 'small_1594330871.jpg', 1), (222, 211, '11.jpg', 250226, 'image/jpeg', 'large_1594582785.jpg', 'small_1594582785.jpg', 1), (223, 212, '', 0, '', '', '', 0), (224, 213, '', 0, '', '', '', 0), (225, 214, '', 0, '', '', '', 0), (228, 217, '', 0, '', '', '', 0), (229, 218, '', 0, '', '', '', 0), (230, 219, '', 0, '', '', '', 0), (231, 220, '', 0, '', '', '', 0), (232, 221, '', 0, '', '', '', 0), (233, 222, '', 0, '', '', '', 0), (234, 223, '', 0, '', '', '', 0), (235, 224, '', 0, '', '', '', 0), (236, 225, 'Art_&_Fantasy_268.jpg', 157525, 'image/jpeg', '225_large_1625300641.jpg', '225_small_1625300641.jpg', 1), (237, 226, '', 0, '', '', '', 0), (238, 227, '', 0, '', '', '', 0), (239, 228, '', 0, '', '', '', 0), (240, 229, '', 0, '', '', '', 0), (241, 230, '', 0, '', '', '', 0), (242, 231, '', 0, '', '', '', 0), (243, 232, '', 0, '', '', '', 0), (244, 233, '', 0, '', '', '', 0), (245, 234, '', 0, '', '', '', 0), (246, 235, '', 0, '', '', '', 0), (247, 236, '', 0, '', '', '', 0), (248, 237, '', 0, '', '', '', 0), (249, 238, '', 0, '', '', '', 0), (250, 239, '', 0, '', '', '', 0), (251, 240, '', 0, '', '', '', 0), (252, 241, '', 0, '', '', '', 0), (253, 242, '', 0, '', '', '', 0), (254, 243, '', 0, '', '', '', 0), (255, 244, '', 0, '', '', '', 0), (256, 245, '', 0, '', '', '', 0), (257, 246, '', 0, '', '', '', 0), (258, 247, '', 0, '', '', '', 0), (259, 248, '', 0, '', '', '', 0), (260, 249, '', 0, '', '', '', 0), (261, 250, '', 0, '', '', '', 0), (262, 251, '', 0, '', '', '', 0), (263, 252, '', 0, '', '', '', 0), (264, 253, '', 0, '', '', '', 0), (265, 254, '', 0, '', '', '', 0), (266, 255, '', 0, '', '', '', 0), (267, 256, '', 0, '', '', '', 0), (268, 257, '', 0, '', '', '', 0), (269, 258, '', 0, '', '', '', 0), (270, 259, '', 0, '', '', '', 0), (271, 260, '', 0, '', '', '', 0), (272, 261, '', 0, '', '', '', 0), (273, 262, '', 0, '', '', '', 0), (274, 263, '', 0, '', '', '', 0), (275, 264, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25;

-- --------------------------------------------------------

-- 
-- Dumping data for table `rank_holders` 
-- 

INSERT INTO `rank_holders` (`id`, `rank_id`, `member_id`, `grp_id`) VALUES (1, 1, 2, 0), (3, 1, 19, 0), (4, 1, 3, 0), (5, 2, 2, 0), (6, 2, 71, 2), (7, 4, 10, 0), (8, 4, 11, 0), (9, 4, 22, 0), (10, 4, 25, 0), (11, 4, 38, 0), (12, 4, 71, 0), (13, 4, 150, 0), (14, 4, 205, 0), (15, 3, 85, 0), (16, 3, 149, 0), (17, 3, 203, 0), (18, 1, 160, 0), (19, 1, 166, 0), (20, 1, 172, 0), (21, 4, 229, 0), (22, 3, 134, 0), (23, 4, 200, 0), (24, 4, 97, 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5;

-- --------------------------------------------------------

-- 
-- Dumping data for table `ranks` 
-- 

INSERT INTO `ranks` (`id`, `rank`, `short`, `gender`, `strict_mode`, `prepend`) VALUES (1, 'Elder', 'Eld.', 'M', 0, 1), (2, 'Secretary', '', 'B', 1, 0), (3, 'Deacon', 'Dcn.', 'M', 0, 1), (4, 'Deaconess', 'Dcns.', 'F', 0, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=247;

-- --------------------------------------------------------

-- 
-- Dumping data for table `register` 
-- 

INSERT INTO `register` (`id`, `type_id`, `type_name`, `subject`, `date`, `state`) VALUES (53, 0, '0_members', '', '2020-06-21', 1), (54, 0, '0_members', '', '2020-06-28', 1), (55, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2020-07-05', 1), (56, 0, '0_members', '', '2020-07-12', 1), (59, 3, '3_women', '', '2020-07-16', 1), (60, 0, '0_members', '', '2020-07-19', 1), (63, 3, '3_women', '', '2020-07-21', 1), (64, 0, '0_members', '', '2020-07-25', 1), (66, 3, '3_women', '', '2020-07-30', 1), (67, 0, '0_members', '', '2020-08-02', 1), (68, 3, '3_women', '', '2020-08-06', 1), (70, 0, '0_members', '', '2020-08-09', 1), (78, 0, '0_members', 'AREA WEEK 2 Day 1', '2020-08-10', 0), (79, 0, '0_members', 'AREA WEEK 2 Day 2', '2020-08-11', 0), (80, 3, '3_women', '', '2020-08-12', 1), (81, 0, '0_members', 'AREA WEEK 2 Day 3', '2020-08-12', 0), (92, 0, '0_members', 'AREA WEEK 2 Day 4', '2020-08-13', 0), (97, 0, '0_members', 'AREA WEEK 2 Day 5', '2020-08-14', 0), (107, 0, '0_members', 'AREA WEEK 2 SUNDAY', '2020-08-16', 1), (109, 3, '3_women', 'NATIONAL WOMEN\'S WEEK DAY 1', '2020-08-17', 1), (111, 3, '3_women', 'NATIONAL WOMEN\'S WEEK DAY 2', '2020-08-18', 1), (112, 3, '3_women', 'NATIONAL WOMEN\'S WEEK DAY 3', '2020-08-19', 1), (113, 3, '3_women', 'NATIONAL WOMEN\'S WEEK DAY 4', '2020-08-20', 1), (115, 3, '3_women', 'NATIONAL WOMEN\'S WEEK DAY 5', '2020-08-21', 1), (118, 0, '0_members', 'NATIONAL WOMEN\'S WEEK', '2020-08-23', 1), (122, 0, '0_members', 'GOSPEL SUNDAY', '2020-08-30', 1), (123, 0, '0_members', 'LOCAL REVIVAL (Lord\'s Supper) WEEK', '2020-08-31', 0), (124, 0, '0_members', 'LOCAL REVIVAL (Lord\'s Supper) WEEK', '2020-09-01', 0), (125, 0, '0_members', 'LOCAL REVIVAL (Lord\'s Supper) WEEK', '2020-09-02', 0), (126, 0, '0_members', 'LOCAL REVIVAL (Lord\'s Supper) WEEK', '2020-09-03', 0), (127, 0, '0_members', 'LOCAL REVIVAL (Lord\'s Supper) WEEK', '2020-09-04', 0), (128, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2020-09-06', 1), (129, 0, '0_members', 'CHILDREN\'S WEEK SUNDAY', '2020-09-13', 1), (130, 0, '0_members', 'PEMEM WEEK (Sunday)', '2020-09-20', 1), (131, 0, '0_members', 'GOSPEL SUNDAY', '2020-09-27', 1), (132, 0, '0_members', 'REVIVAL (Lord\'s Supper) WEEK Day 1', '2020-09-28', 0), (133, 0, '0_members', 'REVIVAL (Lord\'s Supper) WEEK Day 2', '2020-09-29', 0), (134, 0, '0_members', 'REVIVAL (Lord\'s Supper) WEEK Day 3', '2020-09-30', 0), (135, 0, '0_members', 'REVIVAL (Lord\'s Supper) WEEK Day 4', '2020-10-01', 0), (136, 0, '0_members', 'REVIVAL (Lord\'s Supper) WEEK Day 5', '2020-10-02', 0), (137, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2020-10-04', 1), (138, 0, '0_members', 'GPCC WEEK', '2020-10-11', 1), (139, 0, '0_members', 'GOSPEL SUNDAY (Local Project Offering to District)', '2020-10-25', 1), (140, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2020-11-01', 1), (141, 0, '0_members', 'OFFICERS APPRECIATION WEEK', '2020-11-08', 1), (142, 0, '0_members', 'AREA WEEK 3', '2020-11-15', 1), (144, 0, '0_members', '', '2020-11-22', 1), (145, 0, '0_members', '', '2020-11-29', 1), (146, 0, '0_members', '', '2020-12-06', 1), (147, 0, '0_members', '', '2020-12-13', 1), (148, 0, '0_members', '', '2020-12-20', 1), (149, 0, '0_members', '', '2020-12-27', 1), (150, 0, '0_members', '', '2020-12-31', 0), (151, 0, '0_members', '', '2021-01-03', 1), (175, 0, '0_members', '', '2021-01-10', 1), (176, 0, '0_members', '', '2021-01-17', 1), (177, 0, '0_members', '', '2021-01-24', 1), (178, 0, '0_members', 'LOCAL WEEK', '2021-01-31', 1), (179, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2021-02-07', 1), (180, 0, '0_members', 'WELCOME SERVICE FOR INCOMING OFFICERS', '2021-02-14', 1), (181, 0, '0_members', '', '2021-02-21', 1), (182, 0, '0_members', '', '2021-02-27', 1), (183, 0, '0_members', '', '2021-03-07', 1), (184, 0, '0_members', '', '2021-03-14', 1), (185, 0, '0_members', '', '2021-03-21', 1), (186, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2021-03-28', 1), (187, 0, '0_members', 'EASTER SUNDAY - AYEBI ZONE', '2021-04-04', 1), (188, 0, '0_members', '', '2021-04-11', 1), (189, 0, '0_members', '', '2021-04-18', 1), (194, 0, '0_members', '', '2021-04-25', 1), (195, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2021-05-02', 1), (197, 0, '0_members', 'LOCAL SUNDAY', '2021-05-09', 1), (198, 0, '0_members', 'KOHINTA ZONAL (AYEBI)', '2021-05-23', 1), (199, 0, '0_members', 'GOSPEL SUNDAY', '2021-05-30', 1), (202, 0, '0_members', 'NATIONAL EVANGELISM WEEK', '2021-05-16', 1), (203, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2021-06-06', 1), (204, 0, '0_members', '', '2021-06-13', 1), (205, 0, '0_members', '', '2021-06-20', 1), (206, 0, '0_members', 'MINISTRIES WEEK', '2021-06-27', 1), (208, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2021-07-04', 1), (209, 0, '0_members', 'Apostle\'s Retirement Offering (AREA WEEK 2)', '2021-07-11', 1), (210, 0, '0_members', 'FREE WEEK & THANKSGIVING FOR ABIGAIL & SOLOMON ASANTE (MR. & MRS)', '2021-07-18', 1), (211, 0, '0_members', 'GOSPEL SUNDAY / MINI-OFFERING', '2021-07-25', 1), (212, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2021-08-01', 1), (213, 0, '0_members', '', '2021-08-08', 1), (214, 0, '0_members', 'OFFICERS APPRECIATION DAY', '2021-08-15', 1), (215, 0, '0_members', 'LOCAL WEEK', '2021-08-22', 1), (216, 0, '0_members', 'PENTSOS/MINISTRIES/GOSPEL SUNDAY', '2021-08-29', 1), (221, 0, '0_members', 'LORD\'S SUPPER WEEK/SUNDAY', '2021-09-05', 1), (222, 0, '0_members', 'CHILDREN\'S WEEK/FOUNDER\'S DAY', '2021-09-12', 1), (223, 0, '0_members', 'LOCAL SUNDAY (Lay Leadership Training)', '2021-09-19', 1), (224, 0, '0_members', 'MINISTRIES RALLY/GOSPEL SUNDAY', '2021-09-26', 1), (226, 0, '0_members', 'LORD\'S SUPPER WEEK/SUNDAY (Past. Worships With Us)', '2021-10-03', 1), (227, 0, '0_members', 'GPCC SUNDAY', '2021-10-10', 1), (228, 0, '0_members', '', '2021-10-17', 1), (229, 0, '0_members', 'WHOLESOME PEACE/LOCAL SUNDAY', '2021-10-24', 1), (230, 0, '0_members', 'MINISTRIES WEEK/GOSPEL SUNDAY', '2021-10-31', 1), (231, 0, '0_members', 'REVIVAL WEEK/LORD\'S SUPPER SUNDAY', '2021-11-07', 1), (232, 0, '0_members', 'ANNUAL LOCAL OFFERING', '2021-11-14', 1), (233, 0, '0_members', '', '2021-11-21', 1), (234, 0, '0_members', 'DISTRICT MINISTRIES JOINT CRUSADE / GOSPEL SUNDAY', '2021-11-28', 1), (235, 0, '0_members', 'LORD\'S SUPPER WEEK / SUNDAY', '2021-12-05', 1), (236, 0, '0_members', 'DISTRICT KOHINTA WEEK / SUNDAY', '2021-12-12', 1), (237, 0, '0_members', 'LOCAL SUNDAY', '2021-12-19', 1), (238, 0, '0_members', 'LORD\'S SUPPER SUNDAY (FIRST LS OF 2022)', '2022-01-02', 1), (239, 0, '0_members', 'DIST. OFFICERS RETREAT / LOCAL SUNDAY', '2022-01-09', 1), (240, 0, '0_members', 'LOCAL WEEK', '2022-01-16', 1), (241, 0, '0_members', 'DIST. JOINT / ZONAL PRAYERS / LOCAL SUNDAY', '2022-01-23', 1), (242, 0, '0_members', 'MINISTRIES WEEK / GOSPEL SUNDAY', '2022-01-30', 1), (243, 0, '0_members', 'LORD\'S SUPPER REVIVAL WEEK / SUNDAY', '2022-02-06', 1), (244, 0, '0_members', 'MINISTRIES WEEK / BIBLE WEEK / LOCAL SUNDAY', '2022-02-13', 1), (245, 0, '0_members', 'AREAK WEEK ONE', '2022-02-20', 1), (246, 0, '0_members', 'LOCAL / APOSTOLIZATION (NSAWAM AREA) SUNDAY', '2022-02-27', 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=60;

-- --------------------------------------------------------

-- 
-- Dumping data for table `relationships` 
-- 

INSERT INTO `relationships` (`id`, `member_id`, `family_id`) VALUES (1, 3, 8), (2, 2, 4), (3, 2, 5), (4, 19, 56), (5, 19, 115), (6, 19, 36), (22, 206, 21), (23, 207, 21), (24, 207, 206), (25, 211, 150), (26, 146, 134), (27, 146, 123), (28, 169, 170), (29, 202, 81), (30, 85, 132), (31, 85, 90), (32, 127, 135), (33, 171, 152), (34, 171, 46), (36, 147, 158), (37, 128, 25), (38, 138, 34), (39, 138, 161), (40, 138, 130), (41, 217, 28), (42, 114, 28), (43, 114, 217), (44, 54, 167), (45, 220, 200), (46, 221, 27), (47, 221, 67), (48, 221, 165), (49, 229, 172), (50, 232, 142), (51, 235, 134), (52, 237, 134), (53, 237, 235), (54, 238, 230), (55, 241, 70), (56, 248, 136), (57, 248, 199), (58, 259, 250), (59, 18, 68);

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (8, 172, 'idkiss', 'e21735a7131b7c9b5e7b43295dbdbeb7b9a492c4', 1, 1), (9, 2, 'danald', '18cae9faeeb9b99b5651752f804a942ec7756da8', 1, 0);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `10_team_members` 
-- 

DROP TABLE IF EXISTS `10_team_members`;
CREATE TABLE `10_team_members` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `11_support_members` 
-- 

DROP TABLE IF EXISTS `11_support_members`;
CREATE TABLE `11_support_members` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9;

-- --------------------------------------------------------

-- 
-- Dumping data for table `11_support_members` 
-- 

INSERT INTO `11_support_members` (`id`, `member_id`) VALUES (1, 2), (2, 142), (3, 25), (4, 166), (5, 200), (6, 97), (7, 85), (8, 149);

-- --------------------------------------------------------

-- 
-- Table structure for table `12_bible_studies` 
-- 

DROP TABLE IF EXISTS `12_bible_studies`;
CREATE TABLE `12_bible_studies` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6;

-- --------------------------------------------------------

-- 
-- Dumping data for table `12_bible_studies` 
-- 

INSERT INTO `12_bible_studies` (`id`, `member_id`) VALUES (1, 142), (2, 149), (3, 166), (4, 51), (5, 205);

-- --------------------------------------------------------

-- 
-- Table structure for table `13_new_convertsmembers` 
-- 

DROP TABLE IF EXISTS `13_new_convertsmembers`;
CREATE TABLE `13_new_convertsmembers` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `14_home_cell` 
-- 

DROP TABLE IF EXISTS `14_home_cell`;
CREATE TABLE `14_home_cell` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `1_children` 
-- 

DROP TABLE IF EXISTS `1_children`;
CREATE TABLE `1_children` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=41;

-- --------------------------------------------------------

-- 
-- Dumping data for table `1_children` 
-- 

INSERT INTO `1_children` (`id`, `member_id`) VALUES (2, 117), (3, 135), (4, 217), (5, 218), (6, 128), (7, 165), (8, 161), (9, 159), (11, 138), (13, 122), (14, 115), (15, 121), (16, 114), (17, 113), (18, 112), (19, 111), (20, 110), (21, 109), (22, 103), (23, 96), (24, 70), (25, 64), (26, 183), (27, 63), (28, 54), (29, 45), (30, 219), (31, 220), (32, 221), (33, 222), (34, 235), (35, 236), (36, 237), (37, 240), (38, 241), (39, 242);

-- --------------------------------------------------------

-- 
-- Table structure for table `2_youth` 
-- 

DROP TABLE IF EXISTS `2_youth`;
CREATE TABLE `2_youth` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16;

-- --------------------------------------------------------

-- 
-- Dumping data for table `2_youth` 
-- 

INSERT INTO `2_youth` (`id`, `member_id`) VALUES (1, 211), (2, 18), (3, 15), (4, 35), (5, 37), (6, 2), (7, 94), (8, 95), (9, 125), (10, 149), (11, 173), (12, 174), (13, 127), (14, 71), (15, 226);

-- --------------------------------------------------------

-- 
-- Table structure for table `3_women` 
-- 

DROP TABLE IF EXISTS `3_women`;
CREATE TABLE `3_women` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35;

-- --------------------------------------------------------

-- 
-- Dumping data for table `3_women` 
-- 

INSERT INTO `3_women` (`id`, `member_id`) VALUES (1, 5), (2, 56), (3, 38), (4, 8), (5, 150), (6, 169), (7, 37), (8, 34), (9, 68), (10, 11), (11, 18), (12, 25), (13, 29), (14, 26), (15, 49), (16, 48), (17, 154), (18, 125), (19, 21), (20, 202), (21, 91), (22, 97), (23, 98), (24, 200), (25, 199), (26, 189), (27, 146), (28, 205), (29, 133), (31, 174), (34, 139);

-- --------------------------------------------------------

-- 
-- Table structure for table `4_mckeown_1` 
-- 

DROP TABLE IF EXISTS `4_mckeown_1`;
CREATE TABLE `4_mckeown_1` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30;

-- --------------------------------------------------------

-- 
-- Dumping data for table `4_mckeown_1` 
-- 

INSERT INTO `4_mckeown_1` (`id`, `member_id`) VALUES (1, 167), (2, 22), (3, 158), (4, 147), (5, 231), (6, 135), (7, 193), (8, 149), (9, 230), (10, 89), (11, 90), (12, 200), (13, 133), (14, 229), (15, 34), (16, 228), (17, 172), (19, 205), (20, 32), (21, 250), (23, 257), (24, 92), (25, 258), (26, 50), (27, 259), (28, 261), (29, 263);

-- --------------------------------------------------------

-- 
-- Table structure for table `5_sarfoh_2` 
-- 

DROP TABLE IF EXISTS `5_sarfoh_2`;
CREATE TABLE `5_sarfoh_2` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38;

-- --------------------------------------------------------

-- 
-- Dumping data for table `5_sarfoh_2` 
-- 

INSERT INTO `5_sarfoh_2` (`id`, `member_id`) VALUES (9, 199), (10, 136), (11, 204), (12, 28), (13, 232), (14, 210), (15, 132), (16, 97), (17, 79), (18, 225), (19, 12), (21, 51), (22, 166), (23, 186), (24, 36), (25, 44), (26, 57), (27, 260), (28, 31), (29, 253), (30, 255), (31, 252), (32, 197), (33, 20), (35, 262), (36, 256), (37, 251);

-- --------------------------------------------------------

-- 
-- Table structure for table `6_yeboah_3` 
-- 

DROP TABLE IF EXISTS `6_yeboah_3`;
CREATE TABLE `6_yeboah_3` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35;

-- --------------------------------------------------------

-- 
-- Dumping data for table `6_yeboah_3` 
-- 

INSERT INTO `6_yeboah_3` (`id`, `member_id`) VALUES (2, 27), (3, 234), (4, 233), (5, 182), (6, 11), (7, 43), (8, 5), (9, 10), (10, 73), (11, 146), (12, 127), (13, 176), (14, 143), (15, 223), (22, 26), (23, 249), (24, 238), (26, 203), (27, 226), (28, 245), (29, 246), (30, 139), (31, 247), (32, 157), (33, 248), (34, 55);

-- --------------------------------------------------------

-- 
-- Table structure for table `7_ntumi_4` 
-- 

DROP TABLE IF EXISTS `7_ntumi_4`;
CREATE TABLE `7_ntumi_4` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27;

-- --------------------------------------------------------

-- 
-- Dumping data for table `7_ntumi_4` 
-- 

INSERT INTO `7_ntumi_4` (`id`, `member_id`) VALUES (1, 162), (2, 18), (3, 150), (4, 154), (5, 38), (6, 67), (7, 30), (8, 142), (9, 25), (10, 85), (11, 2), (13, 239), (14, 42), (15, 243), (16, 134), (17, 91), (18, 244), (19, 68), (20, 58), (21, 71), (22, 170), (23, 169), (24, 52), (25, 264), (26, 179);

-- --------------------------------------------------------

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6;

-- --------------------------------------------------------

-- 
-- Dumping data for table `group_labels` 
-- 

INSERT INTO `group_labels` (`id`, `name`, `strict_mode`, `num_groups`, `status`) VALUES (1, 'Ministries', 0, 3, 1), (2, 'Groups', 1, 4, 1), (4, 'Visitation Teams', 0, 2, 1), (5, 'Group Teachers', 0, 3, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18;

-- --------------------------------------------------------

-- 
-- Dumping data for table `group_names` 
-- 

INSERT INTO `group_names` (`id`, `label_id`, `name`, `created_by`, `created_on`, `status`) VALUES (1, 1, 'Children', 2, '2020-06-01', 1), (2, 1, 'Youth', 2, '2020-06-01', 1), (3, 1, 'Women', 2, '2020-06-01', 1), (4, 2, 'McKeown (1)', 2, '2020-06-01', 1), (5, 2, 'Sarfoh (2)', 2, '2020-06-01', 1), (6, 2, 'Yeboah (3)', 2, '2020-06-01', 1), (7, 2, 'Ntumi (4)', 2, '2020-06-01', 1), (10, 4, 'Team Members', 2, '2021-11-24', 1), (11, 4, 'Support Members', 2, '2021-11-24', 1), (12, 5, 'Bible Studies', 2, '2022-02-23', 1), (13, 5, 'New Converts/Members', 2, '2022-02-23', 1), (14, 5, 'Home Cell', 2, '2022-02-23', 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=265;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', 'Sarfroh', 'Danquah', 'M', '1988-11-14', '0000-00-00', 'Pastor Abonyawa', 'Ghana', '', 'Ayebi', 'Trust School', 558244996, '', 0, 0, 0, 'Mad. Helena Akua Boatemaa', 'Single', 0, 1, '2019-08-25', '0000-00-00', 0, 0), (2, 'David', 'Sarfroh', 'Danquah', 'M', '1988-11-14', '2011-10-11', '', 'Ghana', '', 'Ayebi', 'Near Trust', 558244996, 'kwadjodanq@gmail.com', 1, 0, 0, 'Helena Akua Boatemaa', 'Single', 0, 172, '2021-07-03', '2021-07-02', 1, 1), (3, 'Sampson', '', 'Sison', 'M', '1970-06-10', '0000-00-00', '', 'Ghana', 'Business Man', 'Nsumia', 'Near De-Joe', 546798651, '', 0, 0, '', '', 'Married', 2, 2, '2019-09-02', '2021-04-29', 0, 1), (4, 'Michael', 'Sarfroh', 'Danquah', 'M', '1993-05-08', '0000-00-00', '', 'Ghana', 'Pupils Teacher', 'Ayebi', 'Near Trust School', 542276909, '', 0, 0, '', 'Helena Akua Boatemaa', 'Single', 0, 1, '2023-07-13', '2021-04-29', 1, 1), (5, 'Helena', 'Akua Boatemaa', 'Danquah', 'F', '1953-07-19', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Trust School', 249246167, '', 1, 0, 0, 0, 'Widow', 5, 1, '2019-09-17', '2019-09-17', 1, 1), (6, 'Gabriel', '', 'Ananya', 'M', '1993-12-18', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 541143212, '', 0, 0, '', '', 'Single', 0, 2, '2020-06-21', '2020-09-28', 0, 1), (7, 'Isaac', 'Kwaku', 'Sando', 'M', '1976-02-11', '0000-00-00', 'Pastor Joseph Mensah', 'Ghana', '', 'Dobro', 'Gakope', 243032341, '', 0, 0, '', '', 'Married', 4, 1, '2023-07-13', '2020-03-10', 1, 1), (8, 'Janet', 'Afia', 'Sison', 'F', '1960-09-16', '1993-08-01', '', 'Ghana', 'Trader', 'Dobro-Nsumia', 'Fante Junction', 246049493, '', 1, 0, 0, 'Adjoa Nsia', 'Married', 2, 1, '2023-07-13', '2021-03-01', 1, 1), (9, 'Sarah', '', 'Sando', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Gakope', 0, '', 0, 0, '', '', 'Married', 0, 1, '2019-10-20', '2020-02-28', 0, 1), (10, 'Gifty', '', 'Davies', 'F', '1962-03-31', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Trust', 276819273, '', 1, 0, '', '', 'Married', 3, 1, '2019-10-20', '0000-00-00', 1, 1), (11, 'Dora', 'Neequaye', 'Ansah', 'F', '1960-04-30', '1988-09-12', 'Achim Gyimah', 'Ghana', 'Teacher', 'Dobro', 'Akpadebu', 246495185, '', 1, 0, 0, 0, 'Married', 0, 1, '2019-10-20', '2022-01-25', 0, 1), (12, 'Joseph', 'Adom', 'Panford', 'M', '2006-07-31', '2019-01-01', 'Rev. Emmanuel K. Appah', 'Ghana', 'Student', 'Dobro', 'Gakope', 549295323, 'josefpanford@gmail.com', 1, 0, 'Joseph Samuel Panford', 'Mercy Panford', 'Single', 0, 1, '2019-10-20', '0000-00-00', 1, 1), (13, 'Sandra', 'Akos', 'Tetteh', 'F', '2003-04-16', '2016-01-03', '', 'Ghana', 'Student', 'Dobro', 'Ayebi', 0, '', 0, 0, 'Samuel Otu', 'Joyce Addo', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (14, 'Yvonne', 'Biadwo', 'Sando', 'F', '2006-03-06', '2019-01-01', 'Rev. Emmanuel K. Appah', 'Ghana', 'Student', 'Gakope-Dobro', 'GW-0698-4334', 0, '', 0, 0, 'Isaac Sando', 'Sarah Sando', 'Single', 0, 1, '2023-07-13', '2020-07-25', 1, 1), (15, 'Esther', 'Maame Yaa', 'Mirekuaa', 'F', '2001-11-02', '2019-01-01', 'Pastor Emmanuel Appah', 'Ghana', 'Student', 'Dobro', 'Ayebi', 547931357, '', 1, 0, 'Samuel Otoo', 'Joyce Addo', 'Single', 0, 2, '2019-10-20', '2022-02-06', 2, 1), (16, 'Elizabeth', '', 'Badzi', 'F', '2006-07-31', '2019-01-06', 'Rev. Emmanuel K. Appah', 'Ghana', 'Student', 'Dobro', 'Akpadebu', 544788986, '', 0, 0, 'Peter Badzi', 'Celestine Agyapong', 'Single', 0, 2, '2019-10-20', '2022-02-06', 2, 1), (17, 'Vivian', '', 'Oforiwaa', 'F', '2005-08-01', '2019-01-06', 'Rev. Emmanuel K. Appah', 'Ghana', 'Student', 'Dobro', 'Akpadebu', 245106223, '', 0, 0, 'Obeng Stephen', 'Joyce Mirekuaa', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (18, 'Esther', 'Yaa', 'Asante', 'F', '2007-02-08', '2019-01-06', 'Rev. Emmanuel K. Appah', 'Ghana', 'Student', 'Dobro-Ayebi', 'Near Divine Trust School', 541942421, '', 1, 0, 'Mr. Simon Asante', 'Mrs. Victoria Asante', 'Single', 0, 2, '2019-10-20', '0000-00-00', 1, 1), (19, 'Charles', 'Osei', 'Yeboah', 'M', '1978-11-12', '1994-05-28', 'Pastor Deka', 'Ghana', 'Driver', 'Dobro-Ayebi', 'GW-0-77-4116', 244032969, '', 1, 0, 'Mr. Francis Kwasi Osei', 'Mrs. Georgina Osei', 'Married', 3, 1, '2023-07-13', '2021-03-01', 1, 1), (20, 'Kumi', '', 'Michael', 'M', '1992-10-02', '0000-00-00', 'Pastor Adomfo', 'Ghana', 'Electrician', 'Dobro', 'Dobro', 546250154, '', 1, 0, 'Francis Donkor', 'Gladys Ofosu', 'Single', 0, 2, '2019-10-20', '0000-00-00', 1, 1), (21, 'Irene', '', 'JohnMark', 'F', '1974-02-01', '2018-01-01', 'Rev. Emmanuel K. Appah', 'Ghana', '', 'Dobro', 'Ayebi', 553575129, '', 1, 0, 'JohnMark', 'Mary', 'Single', 3, 2, '2019-10-20', '2021-01-31', 0, 1), (22, 'Charity', 'Afia', 'Eshun', 'F', '1993-04-28', '0000-00-00', '', 'Ghana', 'Trader/Seamstress', 'Pobiman', 'Pobiman', 546947272, '', 1, 0, 'Mr. Kwasi Esson', 'Mrs. Elizabeth Esson', 'Married', 2, 2, '2019-10-20', '0000-00-00', 1, 1), (23, 'Nortey', '', 'Naa Shormey', 'F', '2001-12-05', '0000-00-00', 'Pastor Donkor', 'Ghana', 'Student', 'Dobro', 'Trust', 549315791, '', 0, 0, 'Patrick Nortey', 'Theresa Aziatoh', 'Single', 0, 2, '2019-10-20', '2021-04-29', 0, 1), (24, 'Sarah', 'Jasaak', 'Nyigmapi', 'F', '2005-07-06', '0000-00-00', '', 'Ghana', 'Student', 'Nsumia', 'Nsumia', 550411382, '', 0, 0, 'Nsubah Jabaak', 'Janet Nsubah', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (25, 'Gladys', '', 'Danquah', 'F', '1985-10-24', '0000-00-00', '', 'Ghana', 'Fashion Merchant', 'Dobro', 'Akpadebu', 246671076, '', 1, 0, 'Daniel Asiedu Mensah', 'Margaret Boafoaa', 'Married', 1, 2, '2019-10-20', '0000-00-00', 1, 1), (26, 'Joyce', 'Anti', 'Asiedu', 'F', '1988-08-17', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Akpadebu', 555190409, '', 1, 0, 'Kwaku Gyasi', 'Theresa Boabeng', 'Married', 1, 2, '2019-10-20', '0000-00-00', 1, 1), (27, 'Regina', '', 'Bukari', 'F', '1991-02-21', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 548126465, '', 1, 0, 'Yaro', 'Afia Yaro', 'Married', 2, 2, '2019-10-20', '0000-00-00', 1, 1), (28, 'Rhoda', '', 'Issah', 'F', '1986-09-18', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'In-Between Central & Ayebi', 241837133, '', 1, 0, 'Mr.. Moses Azamtiaka', 'Mrs. Felicia Azamtiaka', 'Married', 3, 2, '2019-10-21', '0000-00-00', 1, 1), (29, 'Felicia', '', 'Nsiah', 'F', '1961-07-16', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 559562772, '', 1, 0, 0, 'Mad. Ama Nsiah', 'Married', 0, 1, '2023-07-13', '2021-01-31', 1, 1), (30, 'Monica', '', 'Asuk', 'F', '1994-05-01', '0000-00-00', 'Pastor Jimmy Maakin', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Ayebi Church', 545097743, '', 1, 0, 0, 0, 'Married', 0, 2, '2019-10-21', '0000-00-00', 1, 1), (31, 'Jennifer', '', 'Akakum', 'F', '1984-03-09', '0000-00-00', 'Pastor Sai', 'Ghana', 'Trader', 'Dobro-Ayebi', 'DB/62', 248294278, '', 1, 0, '', '', 'Married', 2, 1, '2023-07-13', '2022-02-06', 1, 1), (32, 'Deborah', '', 'Abam', 'F', '1993-03-14', '0000-00-00', 'Rev. Emmanuel Appah', 'Ghana', 'Trader', 'Pobiman', 'With Dcns. Charity Eshun', 546961670, '', 1, 0, 0, 0, 'Single', 0, 1, '2019-10-21', '0000-00-00', 1, 1), (33, 'Priscilla', 'Agbesi', 'Naati', 'F', '2000-02-28', '2017-01-01', 'Elder Donkor', 'Ghana', 'Civil Servant', 'Dobro', 'Ayebi', 504761383, '', 0, 0, '', 'Mercy Aryitey', 'Single', 0, 1, '2019-10-21', '2022-02-06', 2, 1), (34, 'Theresa', '', 'Aziator', 'F', '1976-05-26', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 553920904, '', 1, 0, 0, 0, 'Single', 0, 1, '2019-10-21', '0000-00-00', 1, 1), (35, 'Faustina', 'Agyeiwaa', 'Kyei', 'F', '1999-07-28', '2019-01-06', 'Rev. Emmanuel K. Appah', 'Ghana', '', 'Dobro', 'Near Ayebi Assembly', 247913339, '', 1, 0, 'John B. Kyei', 'Monica Tenkorang', 'Single', 0, 2, '2019-12-01', '2022-02-06', 2, 1), (36, 'Victoria', 'Serwaa', 'Yeboah', 'F', '2005-04-25', '2019-01-06', 'Rev. Emmanuel K. Appah', 'Ghana', 'Student', 'Dobro', 'Ayebi', 0, '', 1, 0, 'Charles Osei Yeboah', 'Florence Yeboah', 'Single', 0, 2, '2019-10-21', '0000-00-00', 1, 1), (37, 'Abigail', 'Akua', 'Asante', 'F', '2001-05-24', '2016-01-03', 'Pastor Donkor', 'Ghana', '', 'Dobro-Ayebi', 'Trust', 541012166, '', 1, 0, 'Mr. Simon Asante', 'Mrs. Victoria Asante', 'Single', 0, 2, '2019-10-21', '2021-04-29', 0, 1), (38, 'Victoria', 'Akua', 'Asante', 'F', '1968-09-07', '0000-00-00', 'Pastor Ziamah', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Divine Trust School', 597105251, '', 1, 0, 0, 'Mary Asare', 'Married', 3, 2, '2019-10-24', '0000-00-00', 1, 1), (39, 'Simon', 'Yaw', 'Asante', 'M', '1962-01-19', '0000-00-00', '', 'Ghana', 'Driver', 'Dobro-Ayebi', 'Trust School', 273738059, '', 0, 0, '', '', 'Married', 3, 1, '2023-07-13', '2022-02-06', 1, 1), (40, 'Joyce', 'Abena', 'Ofori', 'F', '2003-10-07', '2016-01-03', 'Elder Ofosu', 'Ghana', '', 'Dobro', 'Dobro', 507399531, '', 0, 0, 'Mr. Daniel Ofori', 'Mrs. Janet Ofori', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (41, 'Daniel', 'Yaw', 'Ofori', 'M', '1962-12-01', '0000-00-00', '', 'Ghana', 'Driver', 'Dobro', 'Dobro', 546655915, '', 1, 0, '', '', 'Married', 3, 2, '2019-10-24', '2022-02-06', 2, 1), (42, 'Siporia', '', 'Adobea', 'F', '1990-01-01', '2016-01-02', '', 'Ghana', 'Trader', 'Dobro', 'Akpadebu', 557122114, '', 1, 0, 0, 0, 'Single', 0, 2, '2019-10-24', '0000-00-00', 1, 1), (43, 'Love', '', 'Acheampong', 'F', '1981-07-05', '1999-01-03', '', 'Ghana', 'Seamstress', 'Dobro', 'Ayebi', 249632785, '', 1, 0, '', 'Patience Nyawah', 'Married', 5, 2, '2019-10-24', '0000-00-00', 1, 1), (44, 'Gilbert', 'Nana Ampomah', 'Ahenkorah', 'M', '2000-02-09', '2016-01-03', 'Madam Abigail', 'Ghana', 'Student', 'Dobro', 'Ayebi', 559696716, 'gilbertahenkorah@gmail.com', 1, 0, 'Kennedy Ahenkorah', 'Hannah Agyemang', 'Single', 0, 2, '2019-10-24', '0000-00-00', 1, 1), (45, 'Bridgette', 'Tetteh', 'Addo', 'F', '2015-01-01', '0000-00-00', '', 'Ghana', 'Student', 'Dobro-Ayebi', 'Near Ayebi Church', 248294278, '', 0, 0, 0, 0, 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (46, 'Grace', 'Tiwaah', 'Amenyo', 'F', '2011-09-29', '0000-00-00', '', 'Ghana', 'Student', 'Dobro', 'Dobro', 545128182, '', 1, 0, 'Isaac Mensah', 'Esther Asota', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (47, 'Hannah', 'Akua', 'Mensah', 'F', '2003-04-30', '0000-00-00', '', 'Ghana', 'Student', '`Dobro', 'Ayebi', 277040864, '', 0, 0, 'Michael Obeng', 'Mary Okrah', 'Single', 0, 2, '2019-12-01', '2022-02-06', 2, 1), (48, 'Alice', '', 'Pokua', 'F', '1975-01-01', '0000-00-00', '', 'Ghana', 'Trader', 'Hebron', 'Hebron', 277840864, '', 1, 0, 0, 'Blandina Belieb', 'Single', 1, 1, '2023-07-13', '2021-03-01', 1, 1), (49, 'Christiana', '', 'Sabul', 'F', '1984-09-17', '0000-00-00', 'Pastor Smart', 'Ghana', 'Trader', 'Nsumia', 'Nsumia', 542952715, '', 1, 0, 0, 0, 'Widow', 0, 2, '2019-10-24', '2021-03-01', 0, 1), (50, 'Elizabeth', '', 'Manu', 'F', '1957-03-14', '0000-00-00', 'Pastor Akwasi Ansah', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Trust', 541752079, '', 1, 0, 0, 0, 'Separated', 0, 2, '2019-10-24', '0000-00-00', 1, 1), (51, 'Benjamin', 'Anti', 'Asiedu', 'M', '1985-05-08', '0000-00-00', '', 'Ghana', 'Building Contractor', 'Dobro', 'Akpadebu', 547949704, 'benjaminanti01@gmail.com', 1, 0, 'Mr. Alexander Asiedu', 'Mrs. Grace Asiedu', 'Married', 1, 2, '2019-11-20', '0000-00-00', 1, 1), (52, 'Mary', 'Yaa', 'Awado', 'F', '1976-06-01', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 242112299, '', 1, 0, '', 'Fatima', 'Married', 3, 2, '2019-11-20', '0000-00-00', 1, 1), (53, 'Rose', '', 'Ansomaa', 'F', '1993-04-25', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 573681664, 'roselove@gmail.com', 1, 0, 'Obeng', 'Alias Opokua', 'Single', 6, 1, '2023-07-13', '2021-01-31', 1, 1), (54, 'Ama', '', 'Kesewaa', 'F', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine Trust School', 245797908, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2021-01-31', 1, 1), (55, 'Augustina', 'Akua', 'Asante', 'F', '1953-01-01', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 272825627, '', 1, 0, '', 'Augustina Asante', 'Widow', 0, 2, '2019-11-20', '0000-00-00', 1, 1), (56, 'Florence', 'Akosua', 'Osei', 'F', '1978-05-07', '0000-00-00', '', 'Ghana', 'Florist, Caterer', 'Dobro', 'Ayebi', 207930655, '', 1, 0, 0, 0, 'Married', 3, 2, '2019-11-20', '2021-03-01', 0, 1), (57, 'Thomas', 'Kwame', 'Awuku', 'M', '1990-12-01', '0000-00-00', '', 'Ghana', 'Tiler', 'Dobro', 'Ayebi', 545491008, 'awuku0990@gmail.com', 1, 0, 'Humphrey Owusu', 'Grace Aidoo', 'Married', 1, 2, '2019-11-20', '0000-00-00', 1, 1), (58, 'Gladys', '', 'Oforiwaa', 'F', '1972-12-25', '0000-00-00', '', 'Ghana', 'Hair Dresser', 'Dobro', 'Ayebi', 243064487, '', 1, 0, 'Mr. Awuku Isaac', 'Mrs. Grace Awuku', 'Separated', 3, 2, '2019-11-20', '0000-00-00', 1, 1), (59, 'Rita', '', 'Ampomaah', 'F', '1994-01-19', '0000-00-00', 'Elder Yeboah', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 548398957, 'ritaampomaa@gmail.com', 1, 0, 'Ernest Esiri', 'Mary Asaabea', 'Single', 2, 1, '2023-07-13', '2022-02-06', 1, 1), (60, 'Nina', 'Owusu Ansah', 'Boakye', 'F', '2006-02-28', '2019-09-08', 'Rev. Emmanuel K. Appah', 'Ghana', '', 'Dobro', 'Akpadebu', 0, '', 0, 0, 'Michael Twumasi', 'Sandra Ampofo', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (61, 'Mavis', '', 'Nyarko', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Akpadebu', 549896973, '', 0, 0, 'Mr. Kofi Nyarko', 'Comfort Agyapomaa', 'Married', 4, 1, '2023-07-13', '2022-02-06', 1, 1), (62, 'Hannah', 'Opoku', 'Agyemang', 'F', '1975-07-23', '0000-00-00', 'Pastor Mintah', 'Ghana', '', 'Dobro', 'Ayebi', 242385085, '', 0, 0, 0, 'Comfort Aboagyewaa', 'Married', 3, 2, '2019-11-20', '2022-02-06', 2, 1), (63, 'Elizabeth', 'Akua', 'Ntowaa', 'F', '2009-12-24', '2016-01-03', 'Pastor Ebenezer Kofi Appiah', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Ayebi Church', 559562772, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2022-02-06', 2, 1), (64, 'Gilbert', 'Asiedu', 'Anti', 'M', '2018-06-27', '2016-01-03', '', 'Ghana', '', 'Dobro', 'Akpadebu', 543617522, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2021-03-01', 1, 1), (65, 'Vida', '', 'Abaayili', 'F', '1995-04-12', '2018-01-07', '', 'Ghana', 'Factory Hand', 'Dobro', 'Ayebi', 540956794, '', 0, 0, 'Mr. Joseph Abaayili', 'Mrs. Lariba Abaayili', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (66, 'Amos', '', 'Amadi', 'M', '1988-04-18', '0000-00-00', '', 'Ghana', 'Quarry', 'Dobro', 'Ayebi', 241972968, 'amosamadi78@gmail.com', 2, 0, 'Isaac Amadi', 'Vida Afful', 'Married', 0, 2, '2019-11-20', '2022-02-06', 2, 1), (67, 'Isaac', '', 'Bukari', 'M', '1990-01-25', '0000-00-00', 'Pastor David', 'Ghana', 'Driver', 'Dobro', 'Ayebi', 244491322, '', 1, 0, '', 'Naomi John', 'Married', 2, 2, '2019-11-20', '0000-00-00', 1, 1), (68, 'Felicia', '', 'Asante', 'F', '1994-09-07', '2015-05-03', 'Pastor Odonkor', 'Ghana', 'Trader', 'Dobro', 'Trust', 541942421, '', 1, 0, 'Mr. Simon Asante', 'Mrs. Victoria Asante', 'Single', 0, 2, '2019-11-21', '0000-00-00', 1, 1), (69, 'Matilda', 'Adwoa', 'Akuba', 'F', '2004-08-06', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 240486344, '', 0, 0, 'Kwame Akuba', 'Silvia Akufoh', 'Single', 0, 2, '2019-11-21', '2022-02-06', 2, 1), (70, 'Christiana', 'Achaa', 'Nyantakyi', 'F', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 242112299, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2021-02-05', 1, 1), (71, 'Janet', 'Makafui', 'Amevor', 'F', '1992-06-11', '0000-00-00', '', 'Ghana', 'Factory Hand', 'Dobro', 'Ayebi', 547799290, 'kafui@gmail.com', 1, 0, '', 'Ruth Ahiagah', 'Single', 0, 2, '2019-11-21', '0000-00-00', 1, 1), (72, 'Michael', 'Kwaku', 'Koranteng', 'M', '2001-04-21', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Ayebi', 552250287, '', 0, 0, 0, 'Grace Dadzi', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (73, 'Daniel', 'Kwasi', 'Wumborbin', 'M', '1996-01-14', '2018-01-07', 'Pastor Achia', 'Ghana', 'Shop Attendant', 'Dobro', 'Nsumia', 557749598, '', 1, 0, 'Mr. Samson Sisson', 'Mrs. Janet Sisson', 'Single', 0, 2, '2019-11-21', '0000-00-00', 1, 1), (74, 'Charity', 'Akosua', 'Adobea', 'F', '1999-09-05', '0000-00-00', 'Pastor Rick', 'Ghana', 'Worker', 'Dobro', 'Ayebi', 550369418, '', 0, 0, 'Ado Peter', 'Faustina Adjetey', 'Single', 0, 2, '2019-11-21', '2022-02-06', 2, 1), (75, 'Beatrice', 'Akua', 'Appeaduah', 'F', '2001-10-31', '2015-01-04', '', 'Ghana', '', 'Dobro', 'Nsumia', 2147483647, '', 4, 0, 'Charles Awuku', 'Diana Adobea', 'Single', 0, 2, '2019-11-21', '2020-07-10', 0, 1), (76, 'Margret', 'Akua', 'Missinovi', 'F', '1987-05-01', '2002-01-06', 'Pastor Kpuku', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 542736357, '', 1, 0, 'Mr. John Basuah', 'Mrs. Adzoa Basuah', 'Married', 2, 2, '2019-11-21', '2021-01-31', 0, 1), (77, 'Comfort', 'Afuah', 'Owusu', 'F', '1966-01-14', '2017-01-01', '', 'Ghana', '', 'Dobro', 'Ayebi', 208916712, '', 1, 0, '', '', 'Married', 7, 2, '2019-11-21', '2022-02-06', 2, 1), (78, 'Isaac', '', 'Owusu', 'M', '1964-11-17', '2017-01-01', 'Pastor Achia', 'Ghana', '', 'Dobro', 'Ayebi', 208819722, '', 0, 0, 0, 0, 'Married', 7, 2, '2019-11-21', '2021-01-31', 0, 1), (79, 'Daniel', '', 'Alormenu', 'M', '1999-07-10', '0000-00-00', 'Pastor Achiah', 'Ghana', '', 'Dobro', 'Ayebi', 558245086, '', 1, 0, 'Mr. Yaw Acheampong', 'Mrs. Love Sedor Acheampong', 'Single', 0, 2, '2019-11-21', '0000-00-00', 1, 1), (80, 'Gladys', '', 'Fiagah', 'F', '1984-01-01', '0000-00-00', 'Pastor Felix', 'Ghana', '', 'Dobro', 'Dobro', 551993461, '', 3, 0, 'Kojo', '', 'Married', 5, 2, '2019-12-13', '2022-02-06', 2, 1), (81, 'Mark', 'Adomako', 'Oppong', 'M', '1989-03-12', '0000-00-00', '', 'Ghana', 'Worker', 'Dobro', 'Ayebi', 247263796, '', 1, 0, 'Mr. Atia Adenfibo', 'Mrs. Abibi Adenfibo', 'Married', 0, 2, '2019-12-13', '2021-04-29', 0, 1), (82, 'Jenifer', '', 'Oppong', 'F', '1986-04-27', '2003-06-23', 'Pastor Sams', 'Ghana', 'Business', 'Dobro', 'Akpadebu', 271780038, '', 0, 0, '', 'Millicent', 'Married', 1, 2, '2019-12-13', '2022-02-06', 2, 1), (83, 'Janet', '', 'Sam', 'F', '1985-10-02', '0000-00-00', '', 'Ghana', 'Seamstress', 'Dobro', 'Akpadebu', 544530354, '', 0, 0, 0, 'Elizabeth Prah', 'Married', 1, 2, '2019-12-13', '2021-04-29', 0, 1), (84, 'Mary', '', 'Sambo', 'F', '1992-12-02', '2012-05-06', '', 'Ghana', '', 'Dobro', 'Ayebi', 0, '', 3, 0, '', 'Mad. Christiana Sambo', 'Single', 0, 2, '2019-12-13', '2019-12-31', 0, 1), (85, 'Peter', '', 'Sambo', 'M', '1990-07-19', '0000-00-00', '', 'Ghana', 'Plumber Contractor', 'Dobro-Ayebi', 'Ayebi Near Mission-House', 244861252, '', 1, 0, 0, 'Mad. Christiana Sambo', 'Married', 2, 2, '2019-12-13', '0000-00-00', 1, 1), (86, 'Patricia', '', 'Dompreh', 'F', '1985-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Ayebi', 0, '', 0, 0, '', 'Dcns. Felicia Dompreh', 'Single', 0, 2, '2019-12-13', '2020-03-11', 0, 1), (87, 'Kennedy', '', 'Opoku', 'M', '2006-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-13', '2022-02-06', 2, 1), (88, 'Vincent', '', 'Sando', 'M', '2001-09-06', '0000-00-00', '', 'Ghana', 'Student', 'Dobro', 'Gakope', 0, '', 0, 0, 'Eld. Isaac Sando', 'Dcns. Sarah Sando', 'Single', 0, 2, '2019-12-13', '2020-08-03', 0, 1), (89, 'Patricia', '', 'Mensah', 'F', '2000-06-06', '0000-00-00', '', 'Ghana', 'Student', 'Dobro-Ayebi', 'Near Divine Trust School', 547799325, '', 1, 0, 0, 'Mad. Mary Awado', 'Single', 0, 2, '2019-12-13', '0000-00-00', 1, 1), (90, 'Christiana', '', 'Sambo', 'F', '1951-05-23', '2010-06-27', '', 'Ghana', 'Retired', 'Dobro-Ayebi', 'Near Mission-House', 540667725, '', 1, 0, 0, 0, 'Widow', 6, 2, '2019-12-13', '0000-00-00', 1, 1), (91, 'Beatrice', '', 'Abankwah', 'F', '1990-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Happy-Man', 558797462, '', 1, 0, 0, 0, 'Married', 0, 172, '2021-07-03', '2020-08-03', 1, 1), (92, 'Mary', '', 'Essel', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 543813097, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-08-16', '2020-08-03', 1, 1), (93, 'Matilda', '', 'Agyemang', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 241759901, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-08-16', '2022-02-06', 2, 1), (94, 'Emmanuel', 'Adu', 'Yeboah', 'M', '1998-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Nsumia', 559016993, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-08-16', '2022-02-06', 2, 1), (95, 'Justice', 'Opare Dadzie', 'Agyiri', 'M', '2006-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Near Mission-House', 0, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-08-16', '2022-02-06', 2, 1), (96, 'Justlord', '', 'Bondzie', 'M', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 540347349, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2022-02-06', 2, 1), (97, 'Mary', '', 'Obeng', 'F', '1970-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 243356651, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-08-16', '2020-08-03', 1, 1), (98, 'Roberta', '', 'Lanuzie', 'F', '1970-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Massalachi', 541954265, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-08-16', '2021-03-01', 0, 1), (99, 'Georgina', '', 'Offin', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 554028882, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-08-23', '2021-01-31', 0, 1), (100, 'Deborah', 'Maku', 'Dede', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 552179176, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-08-23', '2022-02-06', 2, 1), (101, 'Christian', '', 'Lamptey', 'M', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-13', '2020-08-06', 0, 1), (102, 'Dennis', '', 'Obeng', 'M', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 541750945, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-08-23', '2022-02-06', 2, 1), (103, 'Linda', '', 'Glover', 'F', '2017-04-26', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine Trust School', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (104, 'Hilary', '', 'Ofori', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-13', '2020-07-11', 0, 1), (105, 'Solomon', '', 'Lamptey', 'M', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-13', '2020-08-06', 0, 1), (106, 'Dorcas', '', 'Lamptey', 'F', '2006-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-13', '2020-08-06', 0, 1), (107, 'Victoria', '', 'Agyeibea', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Nsawam', 'Nsawam', 558747173, '', 0, 0, 0, 0, 'Single', 0, 2, '2019-12-13', '2022-02-06', 2, 1), (108, 'Felicia', '', 'Ansah', 'F', '1990-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 245577892, '', 0, 0, 0, 0, 'Single', 0, 2, '2019-12-13', '2022-02-06', 2, 1), (109, 'Kafui', '', 'Ahorsu', 'F', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (110, 'Simon', '', 'Agbeka', 'M', '2009-08-04', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (111, 'Samuel', '', 'Okofo', 'M', '2015-04-12', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (112, 'Chistopher', '', 'Sambo', 'M', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Mission-House', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (113, 'Philip', '', 'Amo', 'M', '2015-04-07', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (114, 'Ishmael', 'Issah', 'Andakum', 'M', '2016-06-21', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (115, 'Maxwell', '', 'Osei', 'M', '2011-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Ayebi', 244052969, '', 0, 0, 'Mr. Charles Osei Yeboah', 'Mrs. Florence Osei', 'Single', 0, 2, '2019-12-14', '0000-00-00', 1, 1), (116, 'Matilda', '', 'Issah', 'F', '2010-10-09', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (117, 'Cosby', '', 'Taylor', 'M', '2010-06-15', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2021-03-01', 1, 1), (118, 'Shadrach', '', 'Glover', 'M', '2011-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Trust', 0, '', 0, 0, 'Mr. Samuel Glover', 'Mrs. Glover', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (119, 'Princess', '', 'Lamptey', 'F', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-14', '2020-08-06', 0, 1), (120, 'Isaac', '', 'Lamptey', 'M', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-14', '2020-08-06', 0, 1), (121, 'Wendi', '', 'Taylor', 'F', '2016-07-07', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (122, 'Engman', 'Nii', 'Nortey', 'M', '2010-09-08', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (123, 'Emmanuella', '', 'Frimpomaa', 'F', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (124, 'Genesis', '', 'Asumadu', 'F', '2012-05-18', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, 'Mr. Solomon Kyei', 'Mrs. Helina Kyei', 'Single', 0, 2, '2019-12-14', '2022-02-06', 2, 1), (125, 'Helina', '', 'Kyei', 'F', '1990-09-22', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Mission-House', 247913339, '', 1, 0, 0, 0, 'Separated', 2, 2, '2019-12-14', '2021-03-01', 0, 1), (126, 'Margret', '', 'Ofori', 'F', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, 'Daniel Ofori', 'Janet Boafowaa', 'Single', 0, 2, '2019-12-14', '2022-02-06', 2, 1), (127, 'Rejoice', '', 'Zometsi', 'F', '2004-05-10', '0000-00-00', '', 'Ghana', 'Student', 'Dobro-Ayebi', 'Near Divine Trust School', 593994427, '', 1, 0, 0, 0, 'Single', 0, 2, '2019-12-14', '0000-00-00', 1, 1), (128, 'Ciara', '', 'Konadu', 'F', '2007-09-27', '0000-00-00', '', 'Ghana', '', 'Dobro', '', 0, '', 1, 0, 0, 0, 'Single', 0, 2, '2019-12-14', '0000-00-00', 1, 1), (129, 'Princess', '', 'Ahenkorah', 'F', '2012-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Ayebi', 0, '', 0, 0, '', '', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (130, 'Nelly', '', 'Nortey', 'F', '2011-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 172, '2021-07-03', '2022-02-06', 2, 1), (131, 'Agnes', '', 'Fraiku', 'F', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, 'Mr. Kwaku Fraiku', 'Mrs. Janet Fraiku', 'Single', 0, 2, '2019-12-14', '2022-02-06', 2, 1), (132, 'Abigail', '', 'Sambo', 'F', '1989-06-23', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Ayebi Near Mission-House', 544902124, '', 1, 0, 0, 0, 'Married', 2, 2, '2019-12-14', '0000-00-00', 1, 1), (133, 'Mercy', '', 'Panford', 'F', '1978-12-03', '0000-00-00', '', 'Ghana', 'Business Woman', 'Dobro', 'Ayebi', 243849589, '', 1, 0, 0, 0, 'Married', 4, 2, '2019-12-19', '0000-00-00', 1, 1), (134, 'Joseph', '', 'Frimpong', 'M', '1983-04-04', '0000-00-00', '', 'Ghana', 'Commercial Driver', 'Dobro-Ayebi', 'Near Mission-House', 265564331, '', 1, 0, 0, 0, 'Married', 4, 2, '2019-12-19', '0000-00-00', 1, 1), (135, 'Nora', '', 'Zometsi', 'F', '2009-05-03', '0000-00-00', '', 'Ghana', 'Pupil', 'Dobro-Ayebi', 'Near Divine Trust School', 553804160, '', 1, 0, 0, 0, 'Single', 0, 2, '2019-12-19', '0000-00-00', 1, 1), (136, 'Alice', '', 'Tawiah', 'F', '1992-07-23', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine Trust School', 551758986, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2021-04-29', 1, 1), (137, 'Rose', '', 'Donkor', 'F', '1991-06-15', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 0, '', 0, 0, '', '', 'Single', 0, 2, '2019-12-19', '2022-02-06', 2, 1), (138, 'Nathaniel', '', 'Nortey', 'M', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine Trust School', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-03-11', 1, 1), (139, 'Joyce', '', 'Animah', 'F', '1977-11-10', '0000-00-00', '', 'Ghana', 'Commercial Trader', 'Dobro', 'Akpadebu', 242737167, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-04-29', '2019-12-19', 1, 1), (141, 'Martha', '', 'Sambo', 'F', '1984-12-20', '0000-00-00', '', 'Ghana', 'Beautician', 'Dobro', 'Ayebi', 246881034, '', 0, 0, '', '', 'Married', 0, 2, '2019-12-19', '2021-01-31', 0, 1), (142, 'Richard', '', 'Okoh', 'M', '1984-02-22', '0000-00-00', '', 'Ghana', 'Metal Works', 'Dobro-Ayebi', 'Near Ayebi Assembly', 248706784, '', 1, 0, 0, 0, 'Married', 0, 1, '2021-04-29', '2020-08-06', 1, 1), (143, 'Joyce', '', 'Mirekuaa', 'F', '1980-12-15', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Ayebi Church', 245106223, '', 1, 0, 0, 0, 'Single', 0, 2, '2019-12-19', '0000-00-00', 1, 1), (144, 'Naomi', 'Mantey', 'Addo', 'F', '1990-01-01', '0000-00-00', '', 0, '', 'Dobro', 'Dobro', 554459515, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-04-29', '2022-02-06', 2, 1), (145, 'Gideon', '', 'Martey', 'M', '2017-09-10', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2022-02-06', 2, 1), (146, 'Linda', '', 'Oppong', 'F', '1988-09-15', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Mission-House', 541021828, '', 1, 0, 0, 0, 'Married', 4, 2, '2019-12-19', '0000-00-00', 1, 1), (147, 'Bridget', '', 'Ampomah', 'F', '1995-05-25', '0000-00-00', '', 'Ghana', 'Medical Nurse', 'Dobro-Ayebi', 'Near Ayebi Assembly', 549211396, '', 1, 0, 0, 0, 'Married', 1, 1, '2021-04-29', '2020-08-06', 1, 1), (148, 'Christabel', '', 'Ziemson', 'F', '1990-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 543819905, '', 0, 0, '', '', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (149, 'Raphael', '', 'Boadi', 'M', '1988-10-28', '0000-00-00', '', 'Ghana', 'Teacher', 'Dobro', 'Akpadebu', 247705111, '', 1, 0, 0, 0, 'Single', 0, 2, '2019-12-19', '0000-00-00', 1, 1), (150, 'Grace', '', 'Dadzi', 'F', '1967-01-01', '1995-01-01', '', 'Ghana', 'Trader', 'Dobro', 'Ayebi', 270121652, '', 1, 0, 0, 0, 'Separated', 5, 2, '2019-12-19', '0000-00-00', 1, 1), (151, 'Felicia', '', 'Dompreh', 'F', '1963-03-10', '1986-09-17', 'E. K. Kyei', 'Ghana', 'Trader', 'Dobro', 'Nsumia', 0, '', 0, 0, '', '', 'Married', 1, 2, '2019-12-19', '2019-12-19', 0, 1), (152, 'Isaac', '', 'Amenyo', 'M', '1957-09-07', '2015-03-01', '', 'Ghana', 'Driver', 'Dobro', 'Dobro', 0, '', 0, 0, 0, 0, 'Married', 0, 2, '2019-12-19', '2022-02-06', 2, 1), (153, 'Grace', '', 'Anyidoho', 'F', '1940-08-10', '2012-10-14', 'Pastor C. S. Obeng', 'Ghana', 'Retired', 'Dobro-Ayebi', 'Near Divine Trust School', 0, '', 0, 0, 0, 0, 'Widow', 3, 1, '2023-07-13', '2022-08-07', 1, 1), (154, 'Gladys', '', 'Amenuvor', 'F', '1976-02-15', '2015-02-15', '', 'Ghana', '', 'Dobro', 'Dobro', 543993380, '', 1, 0, 0, 0, 'Married', 0, 2, '2019-12-19', '0000-00-00', 1, 1), (155, 'Amos', '', 'Lamptey', 'M', '1957-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Ayebi', 0, '', 0, 0, '', '', 'Married', 0, 2, '2019-12-19', '2020-03-11', 0, 1), (156, 'Janet', '', 'Lamptey', 'F', '1960-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Ayebi', 0, '', 0, 0, '', '', 'Married', 0, 2, '2019-12-19', '2020-08-06', 0, 1), (157, 'Mary', '', 'Appiah', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Dobro', 248678921, '', 1, 0, 0, 0, 'Single', 0, 2, '2019-12-19', '0000-00-00', 1, 1), (158, 'Emmanuel', 'Tenadu', 'Ampomah', 'M', '1981-05-21', '0000-00-00', '', 0, 'Auditor', 'Dobro-Ayebi', 'Near Ayebi Assembly', 243246850, '', 1, 0, 0, 0, 'Married', 1, 1, '2021-04-29', '2020-08-06', 1, 1), (159, 'Christabel', '', 'Taxlon', 'F', '2015-10-31', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (160, 'Simon', '', 'Kpodo', 'M', '1980-01-01', '0000-00-00', '', 0, 'Self Employed', 'Dobro', 'Dobro Main-Town', 246295717, '', 0, 0, 0, 0, 'Married', 0, 1, '2021-04-29', '2022-02-06', 2, 1), (161, 'Caleb', '', 'Nortey', 'M', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (162, 'Doris', '', 'Glover', 'F', '1975-06-19', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Divine-Trust School', 544774578, '', 1, 0, 0, 0, 'Married', 6, 2, '2019-12-19', '0000-00-00', 1, 1), (163, 'Samuel', '', 'Glover', 'M', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine-Trust School', 549250880, '', 0, 0, 0, 0, 'Married', 6, 2, '2019-12-19', '2021-03-01', 0, 1), (164, 'Margret', '', 'Fosua', 'F', '1971-06-16', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Behind Trust School', 246955954, '', 0, 0, '', '', 'Married', 4, 2, '2020-01-14', '2022-02-06', 2, 1), (165, 'Emmanuella', '', 'Bukari', 'F', '2015-07-03', '0000-00-00', '', 'Ghana', '', '', 'Near Mission-House', 0, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2020-08-06', 1, 1), (166, 'Francis', '', 'Okyere', 'M', '1985-10-02', '0000-00-00', '', 'Ghana', 'Ghana National Fire Service - Suhum Division', 'Dobro', 'Akpadebu', 546700256, '', 1, 0, 0, 0, 'Married', 1, 1, '2021-04-29', '2020-08-06', 1, 1), (167, 'Emelia', 'Yaa', 'Kesewaa', 'F', '1978-08-08', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Trust School', 274303012, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-01-16', '0000-00-00', 1, 1), (169, 'Faustinah', '', 'Nyamekye', 'F', '1981-01-01', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Near Happy-Man', 545965321, '', 1, 0, 0, 0, 'Married', 5, 2, '2020-06-19', '0000-00-00', 1, 1), (170, 'Kwame', '', 'Nyamekye', 'M', '1979-08-03', '0000-00-00', '', 'Ghana', 'Building Contractor', 'Dobro-Ayebi', 'Near Happy-Man', 246451675, '', 1, 0, 0, 0, 'Married', 5, 2, '2020-06-19', '0000-00-00', 1, 1), (171, 'Faustinah', '', 'Amenyo', 'F', '1979-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near the mosque', 557096618, '', 0, 0, 0, 0, 'Married', 0, 2, '2020-06-19', '2022-02-06', 2, 1), (172, 'Isaac', 'Danso', 'Kissiedu', 'M', '1960-11-06', '0000-00-00', '', 0, 'Ghana Education Service Executive', 'Dobro', 'Akpadebu', 244843027, '', 1, 0, 0, 0, 'Married', 1, 1, '2021-04-29', '2020-08-06', 1, 1), (173, 'Priscilla', 'Kaki', 'Doe', 'F', '1995-05-30', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 573750231, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-06-19', '2022-02-06', 2, 1), (174, 'Jennifer', '', 'Doe', 'F', '1987-04-27', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 271780038, '', 1, 0, 0, 0, 'Married', 1, 2, '2020-06-19', '2022-02-06', 2, 1), (175, 'Esther', '', 'Kapef', 'F', '1990-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Dobro-Ayebi', 550740855, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-19', '2022-02-06', 2, 1), (176, 'Grace', '', 'Aidoo', 'F', '1990-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Dobro-Ayebi', 546321218, '', 1, 0, 0, 0, 'Married', 0, 2, '2020-06-19', '2021-10-25', 0, 1), (177, 'Jennifer', '', 'Abaapo', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Happy-Man', 248294278, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-19', '2022-02-06', 2, 1), (178, 'Seyram', '', 'Atormenu', 'M', '2000-01-19', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi Near Mission-House', 540992715, '', 0, 0, 0, 0, 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (179, 'Mark', '', 'Asomani', 'M', '1979-01-01', '0000-00-00', '', 'Ghana', 'Commercial Driver', 'Nsawam', 'Nsawam', 247693466, '', 1, 0, 0, 0, 'Married', 0, 2, '2020-06-19', '0000-00-00', 1, 1), (180, 'Rita', '', 'McCarthy', 'F', '1979-01-01', '0000-00-00', '', 'Ghana', '', 'Nsawam', 'Nsawam', 546511188, '', 0, 0, 0, 0, 'Married', 0, 2, '2020-06-19', '2021-01-31', 0, 1), (181, 'Victoria', 'Amoako', 'Safoaa', 'F', '2005-01-01', '0000-00-00', '', 'Ghana', '', 'Nsawam', 'Nsawam', 0, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-19', '2021-01-31', 0, 1), (182, 'Nhyirah', '', 'Panford', 'F', '2008-11-09', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Gakope', 571058991, '', 1, 0, 'Mr. Joseph Panford', 'Mrs. Mercy Panford', 'Single', 0, 2, '2020-06-22', '0000-00-00', 1, 1), (183, 'Odehye3', '', 'Panford', 'F', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Gakope', 0, '', 0, 0, 'Mr. Panford', 'Mrs. Mercy Panford', 'Single', 0, 2, '2020-06-22', '0000-00-00', 1, 1), (184, 'Aseda', '', 'Panford', 'F', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Gakope', 0, '', 0, 0, 'Mr. Panford', 'Mrs. Mercy Panford', 'Single', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (185, 'Gladys', '', 'Quaicoo', 'F', '1979-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Mission-House', 55086565, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2022-02-06', 2, 1), (186, 'Clementina', '', 'Salibo', 'F', '1995-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near New Market', 554159351, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2021-01-31', 1, 1), (187, 'Mercy', '', 'Quaye', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 0, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2021-01-31', 0, 1), (188, 'Janet', '', 'Freku', 'F', '1977-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 277652452, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2022-02-06', 2, 1), (189, 'Diana', '', 'Adubea', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Nsumia', 0, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2021-04-29', 0, 1), (190, 'Priscilla', 'Naki', 'Agbesi', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi', 574761383, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2022-02-06', 2, 1), (191, 'Anthony', '', 'Mensah', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi', 242493247, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2022-02-06', 2, 1), (192, 'Doris', '', 'Adra', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi', 594026965, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2022-02-06', 2, 1), (193, 'Helena', '', 'Awuku', 'F', '1992-05-03', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near D-Joe', 554119958, '', 1, 0, 0, 0, 'Married', 1, 172, '2021-07-03', '2021-01-31', 1, 1), (194, 'Sarah', '', 'Anima', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi', 240704910, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2022-02-06', 2, 1), (195, 'Augustina', '', 'Foadevu', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Gakope', 0, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2022-02-06', 2, 1), (196, 'Bright', '', 'Akuoko', 'M', '1990-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Yellow House', 243913055, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-22', '2021-01-31', 0, 1), (197, 'Vanessa', '', 'Ahenkorah', 'F', '2006-05-10', '0000-00-00', '', 'Ghana', 'Student', 'Dobro-Ayebi', 'Near Happy-Man', 552179491, '', 1, 0, 'Mr. Kennedy Ahenkorah', 'Mrs. Hannah Ahenkorah', 'Single', 0, 2, '2020-06-23', '0000-00-00', 1, 1), (198, 'Kennedy', '', 'Ahenkorah', 'M', '1978-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Happy-Man', 506634819, '', 0, 0, 0, 0, 'Married', 4, 2, '2020-06-23', '2022-02-06', 2, 1), (199, 'Lydia', '', 'Tawiah', 'F', '1987-10-10', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 551690035, '', 1, 0, 0, 0, 'Widow', 0, 2, '2020-06-23', '0000-00-00', 1, 1), (200, 'Janet', '', 'Bafowaa', 'F', '1977-12-12', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Massalachi', 242565907, '', 1, 0, 0, 0, 'Married', 3, 2, '2020-06-23', '0000-00-00', 1, 1), (201, 'Mary', '', 'Adobea', 'F', '1967-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 0, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-06-23', '2021-05-01', 0, 1), (202, 'Martha', '', 'Adomako', 'F', '1991-08-17', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi', 247263796, '', 1, 0, 0, 0, 'Married', 2, 2, '2020-06-23', '2021-01-31', 0, 1), (203, 'Danso', '', 'Richard', 'M', '2000-03-22', '0000-00-00', '', 'Ghana', 'Worker At Twillium', 'Dobro', 'Akpadebu', 552612640, 'dansorichard4678@gmail.com', 1, 0, 'Mr. Emmanuel Henaku', 'Mad. Agnes Agyaponmaa', 'Single', 0, 2, '2021-10-28', '2022-04-09', 0, 1), (204, 'Abigail', '', 'Boatemaa', 'F', '2008-05-06', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine-Trust School', 274372161, '', 1, 0, 'Isaac Dnyinah', 'Adjoa Naomi', 'Single', 0, 2, '2020-07-07', '0000-00-00', 1, 1), (205, 'Lydia', '', 'Newton', 'F', '1989-08-24', '0000-00-00', 'Pastor Obeng', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 548590278, '', 1, 0, 0, 'Mad. Ama Agi', 'Married', 1, 2, '2020-07-09', '0000-00-00', 1, 1), (206, 'Gideon', '', 'JohnMark', 'M', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi Near Mission-House', 0, '', 0, 0, 0, 'Mad. Irene JohnMark', 'Single', 0, 2, '2020-07-09', '2021-01-31', 0, 1), (207, 'Nancy', '', 'JohnMark', 'F', '2012-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Ayebi Near Mission-House', 0, '', 0, 0, 0, 'Mad. Irene JohnMark', 'Single', 0, 2, '2020-07-09', '2021-01-31', 0, 1), (208, 'Hamida', '', 'Haggai', 'F', '2005-01-01', '2020-02-02', 'Pastor Emmanuel Appah', 'Ghana', '', 'Dobro', 'Yellow House', 0, '', 0, 1, 0, 'Mr. Margaret Missinovi', 'Single', 0, 2, '2020-07-09', '2021-01-31', 0, 1), (209, 'Benjamin', '', 'Djorkpe', 'M', '2007-05-01', '2020-02-02', 'Pastor Emmanuel Appah', 'Ghana', '', 'Dobro', 'Yellow House', 0, '', 0, 0, 0, 'Mr. Margaret Missinovi', 'Single', 0, 2, '2020-07-09', '2021-01-31', 0, 1), (210, 'Patience', '', 'Ayorkor', 'F', '1998-11-30', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 548480071, '', 1, 0, 0, 0, 'Single', 0, 2, '2020-07-09', '0000-00-00', 1, 1), (211, 'Stephen', 'Opare', 'Dadzi', 'M', '2008-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Mission-House', 0, '', 1, 0, 0, 'Mad. Grace Dadzie', 'Single', 0, 2, '2020-07-12', '2022-02-06', 2, 1), (212, 'Emmanuel', '', 'Sessenyo', 'M', '1987-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Massalachi', 542729239, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-08-16', '2021-01-31', 0, 1), (213, 'Patience', '', 'Djan', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 244102209, '', 0, 0, 0, 0, 'Single', 0, 2, '2020-11-17', '2021-04-29', 0, 1), (214, 'Leticia', '', 'Ankomah', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 555565278, '', 0, 0, 0, 0, 'Single', 0, 2, '2021-01-03', '0000-00-00', 1, 1), (217, 'Freda', '', 'Issah', 'F', '2017-04-04', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '0000-00-00', 1, 1), (218, 'Emmanuella', 'Nana Yaa', 'Nimako', 'F', '2013-10-17', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '0000-00-00', 1, 1), (219, 'Ophelia', '', 'Acheampong', 'F', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '0000-00-00', 1, 1), (220, 'Samuel', '', 'Bafoaa', 'M', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near the Mosque', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '0000-00-00', 1, 1), (221, 'Elizabeth', '', 'Bukari', 'F', '2017-09-28', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Mission-House', 0, '', 0, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '0000-00-00', 1, 1), (222, 'Vida', '', 'Amoakoaa', 'F', '2007-03-07', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '2022-02-06', 2, 1), (223, 'Mary', '', 'Agyeiwaa', 'F', '1995-10-25', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Road to De-Joe', 241013284, '', 1, 0, 0, 0, 'Single', 0, 172, '2021-07-03', '0000-00-00', 1, 1), (224, 'Rose', '', 'Akpalu', 'F', '2010-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 244455223, '', 0, 0, 0, 0, 'Single', 0, 2, '2021-07-03', '2022-02-06', 2, 1), (225, 'Bertha', '', 'Klo', 'F', '1983-08-06', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine Trust School', 542064855, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-03', '0000-00-00', 1, 1), (226, 'Salvation', '', 'Alormenu', 'M', '2005-02-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Mission-House', 249632785, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-04', '0000-00-00', 1, 1), (227, 'Moses', '', 'Ayidenu', 'M', '1980-01-01', '0000-00-00', '', 'Ghana', 'Student', 'Dobro', 'Akpadebu', 245029016, '', 0, 0, 0, 0, 'Single', 0, 2, '2021-07-04', '2022-02-06', 2, 1), (228, 'Joyce', '', 'Amakye', 'F', '1977-03-25', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro-Ayebi', 'Behind Electrical Shop after Love Achiampong', 242837814, '', 1, 0, 0, 0, 'Married', 3, 2, '2021-07-12', '0000-00-00', 1, 1), (229, 'Grace', 'Danso', 'Kissiedu', 'F', '1966-05-20', '0000-00-00', '', 'Ghana', 'Teacher', 'Dobro', 'Akpadebu', 243232767, '', 1, 0, 0, 0, 'Married', 1, 2, '2021-07-12', '0000-00-00', 1, 1), (230, 'Hannah', '', 'Asamoah', 'F', '1981-09-28', '0000-00-00', '', 'Ghana', 'Trader', 'Dobro', 'Akpadebu', 550287318, '', 1, 0, 0, 'Martha Dansoa', 'Married', 3, 2, '2021-07-12', '0000-00-00', 1, 1), (231, 'Vivien', '', 'Frieku', 'F', '2005-03-25', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 264004272, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-12', '0000-00-00', 1, 1), (232, 'Bertha', '', 'Okoh', 'F', '1984-03-30', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 245112901, '', 1, 0, 0, 0, 'Married', 0, 2, '2021-07-14', '0000-00-00', 1, 1), (233, 'Rudolf', '', 'Asare', 'M', '2008-02-13', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 543993380, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-14', '0000-00-00', 1, 1), (234, 'Henry', '', 'Addotey', 'M', '2006-06-20', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine Trust School', 594183881, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-14', '0000-00-00', 1, 1), (235, 'Lordina', '', 'Frimpong', 'F', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 'Mr. Joseph Frimpong', 'Sis. Linda Oppong', 'Single', 0, 2, '2021-07-18', '0000-00-00', 1, 1), (236, 'Nhyirah', '', 'Achiampomaa', 'F', '2018-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 'Mr. Joseph Frimpong', 'Sis. Linda Oppong', 'Single', 0, 2, '2021-07-18', '0000-00-00', 1, 1), (237, 'Richmond', '', 'Frimpong', 'M', '2014-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 'Mr. Joseph Frimpong', 'Sis. Linda Oppong', 'Single', 0, 2, '2021-07-18', '0000-00-00', 1, 1), (238, 'Solomon', '', 'Asamoah', 'M', '2005-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 272478472, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-25', '0000-00-00', 1, 1), (239, 'Hannah', '', 'Ofosu', 'F', '1995-12-25', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 553308997, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-25', '2022-02-06', 2, 1), (240, 'Kingsley', '', 'Afriyie', 'M', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-25', '0000-00-00', 1, 1), (241, 'Rifca', '', 'Nyantakyi', 'F', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 0, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-25', '0000-00-00', 1, 1), (242, 'Christian', '', 'Horsu', 'M', '2015-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-07-25', '0000-00-00', 1, 1), (243, 'Rosemary', '', 'Atitsu', 'F', '1980-12-25', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 244455223, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-10-06', '0000-00-00', 1, 1), (244, 'Mascoff', '', 'Adjei', 'M', '1978-05-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 271240416, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-10-06', '0000-00-00', 1, 1), (245, 'Ruth', '', 'Adu', 'F', '2006-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Love Achiampong', 540760866, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-10-06', '0000-00-00', 1, 1), (246, 'Lorddreka', '', 'Ayaadik', 'F', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 0, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-10-06', '0000-00-00', 1, 1), (247, 'Cynthia', '', 'Kumah', 'F', '1990-02-11', '0000-00-00', '', 'Ghana', 'Student / Blueskies', 'Dobro-Ayebi', 'New Massalachi', 244703554, '', 1, 0, 'Mr. Albert Okraku', 'Emelia Akua Obonse', 'Single', 1, 1, '2021-10-06', '0000-00-00', 1, 1), (248, 'Grace', '', 'Tawiah', 'F', '1970-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 0, '', 1, 0, 0, 0, 'Widow', 0, 1, '2021-10-06', '0000-00-00', 1, 1), (249, 'Victoria', '', 'Danso', 'F', '1995-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 555824526, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-10-06', '0000-00-00', 1, 1), (250, 'Eva', 'Okoh', 'Agyemang', 'F', '1985-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Golgotha Assembly', 243311899, '', 1, 0, 0, 0, 'Married', 0, 1, '2023-07-13', '2022-01-25', 1, 1), (251, 'Vivian', '', 'Kuadzi', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 243457894, '', 1, 0, '', '', '', 0, 1, '2023-07-13', '2022-02-12', 1, 1), (252, 'Michael', '', 'Ahenkorah', 'M', '2000-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Ayebi Church', 559696716, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-10-26', '0000-00-00', 1, 1), (253, 'Williams', '', 'Akplaga', 'M', '1975-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Divine Trust School', 243501839, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-10-26', '0000-00-00', 1, 1), (254, 'Elizabeth', '', 'Adjei', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 201771443, '', 0, 0, '', '', '', 0, 2, '2021-10-26', '2022-02-06', 2, 1), (255, 'Joyce', '', 'Fosaline', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 243501839, '', 1, 0, '', '', '', 0, 2, '2021-10-26', '0000-00-00', 1, 1), (256, 'Merci', 'Anane', 'Fosaline', 'F', '1980-01-01', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Behind Divine Trust', 243501839, '', 1, 0, 0, 0, 'Single', 0, 2, '2021-10-26', '0000-00-00', 1, 1), (257, 'Jennifer', '', 'Dansowaa', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 548934920, '', 1, 0, '', '', '', 0, 2, '2021-10-28', '0000-00-00', 1, 1), (258, 'Diana', '', 'Kissiedu', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 240158306, '', 1, 0, '', '', '', 0, 2, '2021-10-29', '0000-00-00', 1, 1), (259, 'Seth', 'Nii', 'Armah', 'M', '1981-11-10', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Near Golgotha Assembly', 245300282, '', 1, 0, 0, 0, 'Married', 0, 2, '2021-09-05', '0000-00-00', 1, 1), (260, 'Beatrice', '', 'Akakum', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 543212094, '', 1, 0, '', '', '', 0, 2, '2021-10-10', '0000-00-00', 1, 1), (261, 'Belinda', '', 'Awuah', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 594816974, '', 1, 0, '', '', '', 0, 2, '2021-10-17', '0000-00-00', 1, 1), (262, 'Fedinand', '', 'Opoku', 'M', '0000-00-00', '0000-00-00', '', '', '', '', '', 268623981, '', 1, 0, '', '', '', 0, 2, '2021-10-17', '0000-00-00', 1, 1), (263, 'Esther', '', 'Assota', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 545128182, '', 1, 0, '', '', '', 0, 1, '2023-07-13', '2022-02-06', 1, 1), (264, 'Janet', '', 'Takpasu', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 207118881, '', 1, 0, '', '', '', 0, 2, '2021-11-28', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=135;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (3, 53, 'register', '2020-06-21'), (4, 54, 'register', '2020-06-28'), (5, 55, 'register', '2020-07-05'), (6, 56, 'register', '2020-07-12'), (7, 59, 'register', '2020-07-16'), (8, 60, 'register', '2020-07-19'), (10, 63, 'register', '2020-07-21'), (11, 64, 'register', '2020-07-25'), (13, 66, 'register', '2020-07-30'), (14, 67, 'register', '2020-08-02'), (15, 68, 'register', '2020-08-06'), (16, 70, 'register', '2020-08-09'), (17, 78, 'register', '2020-08-11'), (18, 79, 'register', '2020-08-12'), (19, 80, 'register', '2020-08-12'), (20, 81, 'register', '2020-08-12'), (23, 92, 'register', '2020-08-13'), (28, 97, 'register', '2020-08-14'), (38, 107, 'register', '2020-08-16'), (39, 109, 'register', '2020-08-17'), (41, 111, 'register', '2020-08-18'), (42, 112, 'register', '2020-08-19'), (43, 113, 'register', '2020-08-20'), (44, 115, 'register', '2020-08-21'), (45, 118, 'register', '2020-08-23'), (47, 122, 'register', '2020-08-30'), (48, 123, 'register', '2020-08-31'), (49, 124, 'register', '2020-09-01'), (50, 125, 'register', '2020-09-02'), (51, 126, 'register', '2020-09-03'), (52, 127, 'register', '2020-09-04'), (53, 128, 'register', '2020-09-06'), (54, 129, 'register', '2020-09-13'), (55, 130, 'register', '2020-09-20'), (56, 131, 'register', '2020-09-27'), (57, 132, 'register', '2020-09-28'), (58, 133, 'register', '2020-09-29'), (59, 134, 'register', '2020-09-30'), (60, 135, 'register', '2020-10-01'), (61, 136, 'register', '2020-10-02'), (62, 137, 'register', '2020-10-04'), (63, 138, 'register', '2020-10-11'), (64, 139, 'register', '2020-10-28'), (65, 140, 'register', '2020-11-02'), (66, 141, 'register', '2020-11-08'), (67, 142, 'register', '2020-11-16'), (68, 146, 'register', '2020-12-12'), (69, 147, 'register', '2020-01-04'), (70, 148, 'register', '2020-12-20'), (71, 149, 'register', '2020-12-27'), (72, 150, 'register', '2020-12-31'), (73, 151, 'register', '2021-01-03'), (74, 175, 'register', '2021-01-10'), (75, 176, 'register', '2021-01-17'), (76, 177, 'register', '2021-01-24'), (77, 178, 'register', '2021-01-31'), (78, 179, 'register', '2021-02-07'), (79, 180, 'register', '2021-02-14'), (80, 181, 'register', '2021-02-21'), (81, 182, 'register', '2021-03-07'), (82, 184, 'register', '2021-05-05'), (83, 197, 'register', '2021-05-09'), (84, 199, 'register', '2021-06-01'), (85, 202, 'register', '2021-07-03'), (86, 203, 'register', '2021-07-05'), (87, 208, 'register', '2021-07-04'), (88, 186, 'register', '2021-07-05'), (89, 209, 'register', '2021-07-11'), (90, 210, 'register', '2021-07-18'), (91, 211, 'register', '2021-07-25'), (92, 212, 'register', '2021-08-01'), (93, 215, 'register', '2021-08-22'), (94, 216, 'register', '2021-08-29'), (95, 221, 'register', '2021-09-05'), (96, 222, 'register', '2021-09-12'), (97, 223, 'register', '2021-09-19'), (98, 224, 'register', '2021-09-26'), (99, 0, '', '2021-10-03'), (100, 226, 'register', '2021-10-03'), (101, 227, 'register', '2021-10-14'), (102, 229, 'register', '2021-10-24'), (103, 251, 'members', '2021-10-26'), (104, 252, 'members', '2021-10-28'), (105, 253, 'members', '2021-10-28'), (106, 254, 'members', '2021-10-28'), (107, 255, 'members', '2021-10-28'), (108, 256, 'members', '2021-10-28'), (109, 257, 'members', '2021-10-28'), (110, 258, 'members', '2021-10-29'), (111, 230, 'register', '2021-11-01'), (112, 259, 'members', '2021-11-01'), (113, 260, 'members', '2021-11-01'), (114, 261, 'members', '2021-11-01'), (115, 231, 'register', '2021-11-08'), (116, 232, 'register', '2021-11-14'), (117, 262, 'members', '2021-11-16'), (118, 234, 'register', '2021-11-29'), (119, 263, 'members', '2021-12-01'), (120, 264, 'members', '2021-12-03'), (121, 235, 'register', '2021-12-06'), (122, 236, 'register', '2021-12-12'), (123, 238, 'register', '2022-01-02'), (124, 237, 'register', '2022-01-06'), (125, 239, 'register', '2022-01-23'), (126, 240, 'register', '2022-01-23'), (127, 241, 'register', '2022-01-23'), (128, 242, 'register', '2022-01-30'), (129, 243, 'register', '2022-02-06'), (130, 244, 'register', '2022-02-13'), (131, 245, 'register', '2022-02-20'), (132, 246, 'register', '2022-02-27'), (133, 50, 'members', '2022-05-09'), (134, 43, 'members', '2022-08-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=276;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, 'DSC_0477.JPG', 2395380, 'image/jpeg', 'large_1597931220.jpg', 'small_1597931220.jpg', 1), (2, 2, 'DSC05132.JPG', 2405534, 'image/jpeg', 'large_1592552440.jpg', 'small_1592552440.jpg', 1), (3, 3, '', 0, '', '', '', 0), (4, 4, '11_New1.jpg', 157034, 'image/jpeg', 'large_1568728247.jpg', 'small_1568728247.jpg', 1), (5, 5, 'DSC05137.JPG', 1635238, 'image/jpeg', 'large_1594244985.jpg', 'small_1594244985.jpg', 1), (6, 6, '', 0, '', '', '', 0), (7, 7, '', 0, '', '', '', 0), (8, 8, '', 0, '', '', '', 0), (9, 9, '', 0, '', '', '', 0), (10, 10, '', 0, '', '', '', 0), (21, 11, '', 0, '', '', '', 0), (22, 12, '', 0, '', '', '', 0), (23, 13, '14_New1.jpg', 356313, 'image/jpeg', 'large_1594326292.jpg', 'small_1594326292.jpg', 1), (24, 14, 'Desert.jpg', 845941, 'image/jpeg', 'large_1571593879.jpg', 'small_1571593879.jpg', 1), (25, 15, 'Penguins.jpg', 777835, 'image/jpeg', 'large_1571594826.jpg', 'small_1571594826.jpg', 1), (26, 16, '', 0, '', '', '', 0), (27, 17, '', 0, '', '', '', 0), (28, 18, '', 0, '', '', '', 0), (29, 19, '24_New1.jpg', 513209, 'image/jpeg', 'large_1594327798.jpg', 'small_1594327798.jpg', 1), (30, 20, '', 0, '', '', '', 0), (31, 21, '', 0, '', '', '', 0), (32, 22, '', 0, '', '', '', 0), (33, 23, '29.jpg', 413360, 'image/jpeg', 'large_1594327925.jpg', 'small_1594327925.jpg', 1), (34, 24, '', 0, '', '', '', 0), (35, 25, '', 0, '', '', '', 0), (36, 26, '', 0, '', '', '', 0), (37, 27, '', 0, '', '', '', 0), (38, 28, '', 0, '', '', '', 0), (39, 29, '', 0, '', '', '', 0), (40, 30, '', 0, '', '', '', 0), (41, 31, '', 0, '', '', '', 0), (42, 32, '24.jpg', 385057, 'image/jpeg', 'large_1603346355.jpg', 'small_1603346355.jpg', 1), (43, 33, '', 0, '', '', '', 0), (44, 34, '', 0, '', '', '', 0), (45, 35, '', 0, '', '', '', 0), (46, 36, '', 0, '', '', '', 0), (47, 37, 'Tulips.jpg', 620888, 'image/jpeg', 'large_1571685801.jpg', 'small_1571685801.jpg', 1), (48, 38, '', 0, '', '', '', 0), (49, 39, '', 0, '', '', '', 0), (50, 40, '', 0, '', '', '', 0), (51, 41, '3.jpg', 293573, 'image/jpeg', 'large_1571876817.jpg', 'small_1571876817.jpg', 1), (52, 42, '', 0, '', '', '', 0), (53, 43, '', 0, '', '', '', 0), (54, 44, '', 0, '', '', '', 0), (55, 45, '', 0, '', '', '', 0), (56, 46, '', 0, '', '', '', 0), (57, 47, '', 0, '', '', '', 0), (58, 48, '', 0, '', '', '', 0), (59, 49, '', 0, '', '', '', 0), (60, 50, '', 0, '', '', '', 0), (61, 51, '', 0, '', '', '', 0), (62, 52, '', 0, '', '', '', 0), (63, 53, '', 0, '', '', '', 0), (64, 54, '', 0, '', '', '', 0), (65, 55, '', 0, '', '', '', 0), (66, 56, '', 0, '', '', '', 0), (67, 57, '', 0, '', '', '', 0), (68, 58, '', 0, '', '', '', 0), (69, 59, '13.jpg', 351299, 'image/jpeg', 'large_1574284329.jpg', 'small_1574284329.jpg', 1), (70, 60, '', 0, '', '', '', 0), (71, 61, '', 0, '', '', '', 0), (72, 62, '', 0, '', '', '', 0), (73, 63, '', 0, '', '', '', 0), (74, 64, '', 0, '', '', '', 0), (75, 65, '', 0, '', '', '', 0), (76, 66, '', 0, '', '', '', 0), (77, 67, '', 0, '', '', '', 0), (78, 68, '', 0, '', '', '', 0), (79, 69, '', 0, '', '', '', 0), (80, 70, '', 0, '', '', '', 0), (81, 71, '', 0, '', '', '', 0), (82, 72, '', 0, '', '', '', 0), (83, 73, '', 0, '', '', '', 0), (84, 74, '', 0, '', '', '', 0), (85, 75, '', 0, '', '', '', 0), (86, 76, '', 0, '', '', '', 0), (87, 77, '15_New1.jpg', 348829, 'image/jpeg', 'large_1574320499.jpg', 'small_1574320499.jpg', 1), (88, 78, '', 0, '', '', '', 0), (89, 79, '', 0, '', '', '', 0), (90, 80, '', 0, '', '', '', 0), (91, 81, '', 0, '', '', '', 0), (92, 82, '', 0, '', '', '', 0), (93, 83, '', 0, '', '', '', 0), (94, 84, '', 0, '', '', '', 0), (95, 85, '', 0, '', '', '', 0), (96, 86, '', 0, '', '', '', 0), (97, 87, '', 0, '', '', '', 0), (98, 88, '', 0, '', '', '', 0), (99, 89, '', 0, '', '', '', 0), (100, 90, '', 0, '', '', '', 0), (101, 91, '', 0, '', '', '', 0), (102, 92, '', 0, '', '', '', 0), (103, 93, '', 0, '', '', '', 0), (104, 94, '', 0, '', '', '', 0), (105, 95, '', 0, '', '', '', 0), (106, 96, '', 0, '', '', '', 0), (107, 97, '', 0, '', '', '', 0), (108, 98, '', 0, '', '', '', 0), (109, 99, '', 0, '', '', '', 0), (110, 100, '', 0, '', '', '', 0), (111, 101, '', 0, '', '', '', 0), (112, 102, '', 0, '', '', '', 0), (113, 103, '', 0, '', '', '', 0), (114, 104, '', 0, '', '', '', 0), (115, 105, '', 0, '', '', '', 0), (116, 106, '', 0, '', '', '', 0), (117, 107, '', 0, '', '', '', 0), (118, 108, '', 0, '', '', '', 0), (119, 109, '', 0, '', '', '', 0), (120, 110, '', 0, '', '', '', 0), (121, 111, '', 0, '', '', '', 0), (122, 112, '21_New1.jpg', 802933, 'image/jpeg', 'large_1576221784.jpg', 'small_1576221784.jpg', 1), (123, 113, '', 0, '', '', '', 0), (124, 114, '', 0, '', '', '', 0), (125, 115, '', 0, '', '', '', 0), (126, 116, '', 0, '', '', '', 0), (127, 117, '', 0, '', '', '', 0), (128, 118, '', 0, '', '', '', 0), (129, 119, '', 0, '', '', '', 0), (130, 120, '', 0, '', '', '', 0), (131, 121, '', 0, '', '', '', 0), (132, 122, '', 0, '', '', '', 0), (133, 123, '', 0, '', '', '', 0), (134, 124, '', 0, '', '', '', 0), (135, 125, '', 0, '', '', '', 0), (136, 126, '', 0, '', '', '', 0), (137, 127, '', 0, '', '', '', 0), (138, 128, '', 0, '', '', '', 0), (139, 129, '', 0, '', '', '', 0), (140, 130, '', 0, '', '', '', 0), (141, 131, '', 0, '', '', '', 0), (142, 132, '', 0, '', '', '', 0), (143, 133, '', 0, '', '', '', 0), (144, 134, '', 0, '', '', '', 0), (145, 135, '', 0, '', '', '', 0), (146, 136, '', 0, '', '', '', 0), (147, 137, '', 0, '', '', '', 0), (148, 138, '', 0, '', '', '', 0), (149, 139, '', 0, '', '', '', 0), (151, 141, '', 0, '', '', '', 0), (152, 142, '', 0, '', '', '', 0), (153, 143, '', 0, '', '', '', 0), (154, 144, '', 0, '', '', '', 0), (155, 145, '', 0, '', '', '', 0), (156, 146, '', 0, '', '', '', 0), (157, 147, '', 0, '', '', '', 0), (158, 148, '', 0, '', '', '', 0), (159, 149, '', 0, '', '', '', 0), (160, 150, '', 0, '', '', '', 0), (161, 151, '', 0, '', '', '', 0), (162, 152, '', 0, '', '', '', 0), (163, 153, '', 0, '', '', '', 0), (164, 154, '', 0, '', '', '', 0), (165, 155, '', 0, '', '', '', 0), (166, 156, '', 0, '', '', '', 0), (168, 157, '', 0, '', '', '', 0), (169, 158, '', 0, '', '', '', 0), (170, 159, '', 0, '', '', '', 0), (171, 160, '', 0, '', '', '', 0), (172, 161, '', 0, '', '', '', 0), (173, 162, '', 0, '', '', '', 0), (174, 163, '', 0, '', '', '', 0), (175, 164, '', 0, '', '', '', 0), (176, 165, '', 0, '', '', '', 0), (177, 166, '', 0, '', '', '', 0), (178, 167, '', 0, '', '', '', 0), (180, 169, '', 0, '', '', '', 0), (181, 170, '', 0, '', '', '', 0), (182, 171, '', 0, '', '', '', 0), (183, 172, '', 0, '', '', '', 0), (184, 173, '', 0, '', '', '', 0), (185, 174, '', 0, '', '', '', 0), (186, 175, '', 0, '', '', '', 0), (187, 176, '', 0, '', '', '', 0), (188, 177, '', 0, '', '', '', 0), (189, 178, 'Lighthouse.jpg', 561276, 'image/jpeg', 'large_1592551698.jpg', 'small_1592551698.jpg', 1), (190, 179, '', 0, '', '', '', 0), (191, 180, 'Desert.jpg', 845941, 'image/jpeg', 'large_1592552243.jpg', 'small_1592552243.jpg', 1), (192, 181, 'Hydrangeas.jpg', 595284, 'image/jpeg', 'large_1592552808.jpg', 'small_1592552808.jpg', 1), (193, 182, '', 0, '', '', '', 0), (194, 183, '3.jpg', 293573, 'image/jpeg', 'large_1592801981.jpg', 'small_1592801981.jpg', 1), (195, 184, '', 0, '', '', '', 0), (196, 185, '', 0, '', '', '', 0), (197, 186, '', 0, '', '', '', 0), (198, 187, '', 0, '', '', '', 0), (199, 188, '', 0, '', '', '', 0), (200, 189, '', 0, '', '', '', 0), (201, 190, '', 0, '', '', '', 0), (202, 191, '', 0, '', '', '', 0), (203, 192, '', 0, '', '', '', 0), (204, 193, '', 0, '', '', '', 0), (205, 194, '', 0, '', '', '', 0), (206, 195, '', 0, '', '', '', 0), (207, 196, '0003.jpg', 100315, 'image/jpeg', 'large_1592804442.jpg', 'small_1592804442.jpg', 1), (208, 197, '', 0, '', '', '', 0), (209, 198, '', 0, '', '', '', 0), (210, 199, '', 0, '', '', '', 0), (211, 200, '', 0, '', '', '', 0), (212, 201, '', 0, '', '', '', 0), (213, 202, '', 0, '', '', '', 0), (214, 203, '', 0, '', '', '', 0), (215, 204, '', 0, '', '', '', 0), (216, 205, '', 0, '', '', '', 0), (217, 206, '', 0, '', '', '', 0), (218, 207, '', 0, '', '', '', 0), (219, 208, '16707337_1315803025140017_2467289287025308141_o.jpg', 432646, 'image/jpeg', 'large_1594328231.jpg', 'small_1594328231.jpg', 1), (220, 209, '60.jpg', 630416, 'image/jpeg', 'large_1594328702.jpg', 'small_1594328702.jpg', 1), (221, 210, '24.jpg', 385057, 'image/jpeg', 'large_1594330871.jpg', 'small_1594330871.jpg', 1), (222, 211, '11.jpg', 250226, 'image/jpeg', 'large_1594582785.jpg', 'small_1594582785.jpg', 1), (223, 212, '', 0, '', '', '', 0), (224, 213, '', 0, '', '', '', 0), (225, 214, '', 0, '', '', '', 0), (228, 217, '', 0, '', '', '', 0), (229, 218, '', 0, '', '', '', 0), (230, 219, '', 0, '', '', '', 0), (231, 220, '', 0, '', '', '', 0), (232, 221, '', 0, '', '', '', 0), (233, 222, '', 0, '', '', '', 0), (234, 223, '', 0, '', '', '', 0), (235, 224, '', 0, '', '', '', 0), (236, 225, 'Art_&_Fantasy_268.jpg', 157525, 'image/jpeg', '225_large_1625300641.jpg', '225_small_1625300641.jpg', 1), (237, 226, '', 0, '', '', '', 0), (238, 227, '', 0, '', '', '', 0), (239, 228, '', 0, '', '', '', 0), (240, 229, '', 0, '', '', '', 0), (241, 230, '', 0, '', '', '', 0), (242, 231, '', 0, '', '', '', 0), (243, 232, '', 0, '', '', '', 0), (244, 233, '', 0, '', '', '', 0), (245, 234, '', 0, '', '', '', 0), (246, 235, '', 0, '', '', '', 0), (247, 236, '', 0, '', '', '', 0), (248, 237, '', 0, '', '', '', 0), (249, 238, '', 0, '', '', '', 0), (250, 239, '', 0, '', '', '', 0), (251, 240, '', 0, '', '', '', 0), (252, 241, '', 0, '', '', '', 0), (253, 242, '', 0, '', '', '', 0), (254, 243, '', 0, '', '', '', 0), (255, 244, '', 0, '', '', '', 0), (256, 245, '', 0, '', '', '', 0), (257, 246, '', 0, '', '', '', 0), (258, 247, '', 0, '', '', '', 0), (259, 248, '', 0, '', '', '', 0), (260, 249, '', 0, '', '', '', 0), (261, 250, '', 0, '', '', '', 0), (262, 251, '', 0, '', '', '', 0), (263, 252, '', 0, '', '', '', 0), (264, 253, '', 0, '', '', '', 0), (265, 254, '', 0, '', '', '', 0), (266, 255, '', 0, '', '', '', 0), (267, 256, '', 0, '', '', '', 0), (268, 257, '', 0, '', '', '', 0), (269, 258, '', 0, '', '', '', 0), (270, 259, '', 0, '', '', '', 0), (271, 260, '', 0, '', '', '', 0), (272, 261, '', 0, '', '', '', 0), (273, 262, '', 0, '', '', '', 0), (274, 263, '', 0, '', '', '', 0), (275, 264, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25;

-- --------------------------------------------------------

-- 
-- Dumping data for table `rank_holders` 
-- 

INSERT INTO `rank_holders` (`id`, `rank_id`, `member_id`, `grp_id`) VALUES (1, 1, 2, 0), (3, 1, 19, 0), (4, 1, 3, 0), (5, 2, 2, 0), (6, 2, 71, 2), (7, 4, 10, 0), (8, 4, 11, 0), (9, 4, 22, 0), (10, 4, 25, 0), (11, 4, 38, 0), (12, 4, 71, 0), (13, 4, 150, 0), (14, 4, 205, 0), (15, 3, 85, 0), (16, 3, 149, 0), (17, 3, 203, 0), (18, 1, 160, 0), (19, 1, 166, 0), (20, 1, 172, 0), (21, 4, 229, 0), (22, 3, 134, 0), (23, 4, 200, 0), (24, 4, 97, 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5;

-- --------------------------------------------------------

-- 
-- Dumping data for table `ranks` 
-- 

INSERT INTO `ranks` (`id`, `rank`, `short`, `gender`, `strict_mode`, `prepend`) VALUES (1, 'Elder', 'Eld.', 'M', 0, 1), (2, 'Secretary', '', 'B', 1, 0), (3, 'Deacon', 'Dcn.', 'M', 0, 1), (4, 'Deaconess', 'Dcns.', 'F', 0, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=247;

-- --------------------------------------------------------

-- 
-- Dumping data for table `register` 
-- 

INSERT INTO `register` (`id`, `type_id`, `type_name`, `subject`, `date`, `state`) VALUES (53, 0, '0_members', '', '2020-06-21', 1), (54, 0, '0_members', '', '2020-06-28', 1), (55, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2020-07-05', 1), (56, 0, '0_members', '', '2020-07-12', 1), (59, 3, '3_women', '', '2020-07-16', 1), (60, 0, '0_members', '', '2020-07-19', 1), (63, 3, '3_women', '', '2020-07-21', 1), (64, 0, '0_members', '', '2020-07-25', 1), (66, 3, '3_women', '', '2020-07-30', 1), (67, 0, '0_members', '', '2020-08-02', 1), (68, 3, '3_women', '', '2020-08-06', 1), (70, 0, '0_members', '', '2020-08-09', 1), (78, 0, '0_members', 'AREA WEEK 2 Day 1', '2020-08-10', 0), (79, 0, '0_members', 'AREA WEEK 2 Day 2', '2020-08-11', 0), (80, 3, '3_women', '', '2020-08-12', 1), (81, 0, '0_members', 'AREA WEEK 2 Day 3', '2020-08-12', 0), (92, 0, '0_members', 'AREA WEEK 2 Day 4', '2020-08-13', 0), (97, 0, '0_members', 'AREA WEEK 2 Day 5', '2020-08-14', 0), (107, 0, '0_members', 'AREA WEEK 2 SUNDAY', '2020-08-16', 1), (109, 3, '3_women', 'NATIONAL WOMEN\'S WEEK DAY 1', '2020-08-17', 1), (111, 3, '3_women', 'NATIONAL WOMEN\'S WEEK DAY 2', '2020-08-18', 1), (112, 3, '3_women', 'NATIONAL WOMEN\'S WEEK DAY 3', '2020-08-19', 1), (113, 3, '3_women', 'NATIONAL WOMEN\'S WEEK DAY 4', '2020-08-20', 1), (115, 3, '3_women', 'NATIONAL WOMEN\'S WEEK DAY 5', '2020-08-21', 1), (118, 0, '0_members', 'NATIONAL WOMEN\'S WEEK', '2020-08-23', 1), (122, 0, '0_members', 'GOSPEL SUNDAY', '2020-08-30', 1), (123, 0, '0_members', 'LOCAL REVIVAL (Lord\'s Supper) WEEK', '2020-08-31', 0), (124, 0, '0_members', 'LOCAL REVIVAL (Lord\'s Supper) WEEK', '2020-09-01', 0), (125, 0, '0_members', 'LOCAL REVIVAL (Lord\'s Supper) WEEK', '2020-09-02', 0), (126, 0, '0_members', 'LOCAL REVIVAL (Lord\'s Supper) WEEK', '2020-09-03', 0), (127, 0, '0_members', 'LOCAL REVIVAL (Lord\'s Supper) WEEK', '2020-09-04', 0), (128, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2020-09-06', 1), (129, 0, '0_members', 'CHILDREN\'S WEEK SUNDAY', '2020-09-13', 1), (130, 0, '0_members', 'PEMEM WEEK (Sunday)', '2020-09-20', 1), (131, 0, '0_members', 'GOSPEL SUNDAY', '2020-09-27', 1), (132, 0, '0_members', 'REVIVAL (Lord\'s Supper) WEEK Day 1', '2020-09-28', 0), (133, 0, '0_members', 'REVIVAL (Lord\'s Supper) WEEK Day 2', '2020-09-29', 0), (134, 0, '0_members', 'REVIVAL (Lord\'s Supper) WEEK Day 3', '2020-09-30', 0), (135, 0, '0_members', 'REVIVAL (Lord\'s Supper) WEEK Day 4', '2020-10-01', 0), (136, 0, '0_members', 'REVIVAL (Lord\'s Supper) WEEK Day 5', '2020-10-02', 0), (137, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2020-10-04', 1), (138, 0, '0_members', 'GPCC WEEK', '2020-10-11', 1), (139, 0, '0_members', 'GOSPEL SUNDAY (Local Project Offering to District)', '2020-10-25', 1), (140, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2020-11-01', 1), (141, 0, '0_members', 'OFFICERS APPRECIATION WEEK', '2020-11-08', 1), (142, 0, '0_members', 'AREA WEEK 3', '2020-11-15', 1), (144, 0, '0_members', '', '2020-11-22', 1), (145, 0, '0_members', '', '2020-11-29', 1), (146, 0, '0_members', '', '2020-12-06', 1), (147, 0, '0_members', '', '2020-12-13', 1), (148, 0, '0_members', '', '2020-12-20', 1), (149, 0, '0_members', '', '2020-12-27', 1), (150, 0, '0_members', '', '2020-12-31', 0), (151, 0, '0_members', '', '2021-01-03', 1), (175, 0, '0_members', '', '2021-01-10', 1), (176, 0, '0_members', '', '2021-01-17', 1), (177, 0, '0_members', '', '2021-01-24', 1), (178, 0, '0_members', 'LOCAL WEEK', '2021-01-31', 1), (179, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2021-02-07', 1), (180, 0, '0_members', 'WELCOME SERVICE FOR INCOMING OFFICERS', '2021-02-14', 1), (181, 0, '0_members', '', '2021-02-21', 1), (182, 0, '0_members', '', '2021-02-27', 1), (183, 0, '0_members', '', '2021-03-07', 1), (184, 0, '0_members', '', '2021-03-14', 1), (185, 0, '0_members', '', '2021-03-21', 1), (186, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2021-03-28', 1), (187, 0, '0_members', 'EASTER SUNDAY - AYEBI ZONE', '2021-04-04', 1), (188, 0, '0_members', '', '2021-04-11', 1), (189, 0, '0_members', '', '2021-04-18', 1), (194, 0, '0_members', '', '2021-04-25', 1), (195, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2021-05-02', 1), (197, 0, '0_members', 'LOCAL SUNDAY', '2021-05-09', 1), (198, 0, '0_members', 'KOHINTA ZONAL (AYEBI)', '2021-05-23', 1), (199, 0, '0_members', 'GOSPEL SUNDAY', '2021-05-30', 1), (202, 0, '0_members', 'NATIONAL EVANGELISM WEEK', '2021-05-16', 1), (203, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2021-06-06', 1), (204, 0, '0_members', '', '2021-06-13', 1), (205, 0, '0_members', '', '2021-06-20', 1), (206, 0, '0_members', 'MINISTRIES WEEK', '2021-06-27', 1), (208, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2021-07-04', 1), (209, 0, '0_members', 'Apostle\'s Retirement Offering (AREA WEEK 2)', '2021-07-11', 1), (210, 0, '0_members', 'FREE WEEK & THANKSGIVING FOR ABIGAIL & SOLOMON ASANTE (MR. & MRS)', '2021-07-18', 1), (211, 0, '0_members', 'GOSPEL SUNDAY / MINI-OFFERING', '2021-07-25', 1), (212, 0, '0_members', 'LORD\'S SUPPER SUNDAY', '2021-08-01', 1), (213, 0, '0_members', '', '2021-08-08', 1), (214, 0, '0_members', 'OFFICERS APPRECIATION DAY', '2021-08-15', 1), (215, 0, '0_members', 'LOCAL WEEK', '2021-08-22', 1), (216, 0, '0_members', 'PENTSOS/MINISTRIES/GOSPEL SUNDAY', '2021-08-29', 1), (221, 0, '0_members', 'LORD\'S SUPPER WEEK/SUNDAY', '2021-09-05', 1), (222, 0, '0_members', 'CHILDREN\'S WEEK/FOUNDER\'S DAY', '2021-09-12', 1), (223, 0, '0_members', 'LOCAL SUNDAY (Lay Leadership Training)', '2021-09-19', 1), (224, 0, '0_members', 'MINISTRIES RALLY/GOSPEL SUNDAY', '2021-09-26', 1), (226, 0, '0_members', 'LORD\'S SUPPER WEEK/SUNDAY (Past. Worships With Us)', '2021-10-03', 1), (227, 0, '0_members', 'GPCC SUNDAY', '2021-10-10', 1), (228, 0, '0_members', '', '2021-10-17', 1), (229, 0, '0_members', 'WHOLESOME PEACE/LOCAL SUNDAY', '2021-10-24', 1), (230, 0, '0_members', 'MINISTRIES WEEK/GOSPEL SUNDAY', '2021-10-31', 1), (231, 0, '0_members', 'REVIVAL WEEK/LORD\'S SUPPER SUNDAY', '2021-11-07', 1), (232, 0, '0_members', 'ANNUAL LOCAL OFFERING', '2021-11-14', 1), (233, 0, '0_members', '', '2021-11-21', 1), (234, 0, '0_members', 'DISTRICT MINISTRIES JOINT CRUSADE / GOSPEL SUNDAY', '2021-11-28', 1), (235, 0, '0_members', 'LORD\'S SUPPER WEEK / SUNDAY', '2021-12-05', 1), (236, 0, '0_members', 'DISTRICT KOHINTA WEEK / SUNDAY', '2021-12-12', 1), (237, 0, '0_members', 'LOCAL SUNDAY', '2021-12-19', 1), (238, 0, '0_members', 'LORD\'S SUPPER SUNDAY (FIRST LS OF 2022)', '2022-01-02', 1), (239, 0, '0_members', 'DIST. OFFICERS RETREAT / LOCAL SUNDAY', '2022-01-09', 1), (240, 0, '0_members', 'LOCAL WEEK', '2022-01-16', 1), (241, 0, '0_members', 'DIST. JOINT / ZONAL PRAYERS / LOCAL SUNDAY', '2022-01-23', 1), (242, 0, '0_members', 'MINISTRIES WEEK / GOSPEL SUNDAY', '2022-01-30', 1), (243, 0, '0_members', 'LORD\'S SUPPER REVIVAL WEEK / SUNDAY', '2022-02-06', 1), (244, 0, '0_members', 'MINISTRIES WEEK / BIBLE WEEK / LOCAL SUNDAY', '2022-02-13', 1), (245, 0, '0_members', 'AREAK WEEK ONE', '2022-02-20', 1), (246, 0, '0_members', 'LOCAL / APOSTOLIZATION (NSAWAM AREA) SUNDAY', '2022-02-27', 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=60;

-- --------------------------------------------------------

-- 
-- Dumping data for table `relationships` 
-- 

INSERT INTO `relationships` (`id`, `member_id`, `family_id`) VALUES (1, 3, 8), (2, 2, 4), (3, 2, 5), (4, 19, 56), (5, 19, 115), (6, 19, 36), (22, 206, 21), (23, 207, 21), (24, 207, 206), (25, 211, 150), (26, 146, 134), (27, 146, 123), (28, 169, 170), (29, 202, 81), (30, 85, 132), (31, 85, 90), (32, 127, 135), (33, 171, 152), (34, 171, 46), (36, 147, 158), (37, 128, 25), (38, 138, 34), (39, 138, 161), (40, 138, 130), (41, 217, 28), (42, 114, 28), (43, 114, 217), (44, 54, 167), (45, 220, 200), (46, 221, 27), (47, 221, 67), (48, 221, 165), (49, 229, 172), (50, 232, 142), (51, 235, 134), (52, 237, 134), (53, 237, 235), (54, 238, 230), (55, 241, 70), (56, 248, 136), (57, 248, 199), (58, 259, 250), (59, 18, 68);

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (8, 172, 'idkiss', 'e21735a7131b7c9b5e7b43295dbdbeb7b9a492c4', 1, 1), (9, 2, 'danald', '18cae9faeeb9b99b5651752f804a942ec7756da8', 1, 0);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

