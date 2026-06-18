/*
SQLyog Ultimate v11.11 (64 bit)
MySQL - 5.7.9 : Database - waste_dumbing
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`waste_dumbing` /*!40100 DEFAULT CHARACTER SET latin1 */;

USE `waste_dumbing`;

/*Table structure for table `activewaste` */

DROP TABLE IF EXISTS `activewaste`;

CREATE TABLE `activewaste` (
  `waste_id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `place` varchar(100) DEFAULT NULL,
  `Latitude` varchar(55) DEFAULT NULL,
  `Longitude` varchar(55) DEFAULT NULL,
  `waste_status` varchar(55) DEFAULT NULL,
  `waste_date` varchar(55) DEFAULT NULL,
  PRIMARY KEY (`waste_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Data for the table `activewaste` */

insert  into `activewaste`(`waste_id`,`customer_id`,`place`,`Latitude`,`Longitude`,`waste_status`,`waste_date`) values (1,2,'djfh','9.9791316','76.2868303','available','2020-02-13'),(2,4,'emfn','9.971573115384876','76.28824610583497','Picked UP','2021-10-17');

/*Table structure for table `customer` */

DROP TABLE IF EXISTS `customer`;

CREATE TABLE `customer` (
  `customer_id` int(11) NOT NULL AUTO_INCREMENT,
  `logid` int(11) DEFAULT NULL,
  `route_id` int(11) DEFAULT NULL,
  `fname` varchar(55) DEFAULT NULL,
  `lname` varchar(55) DEFAULT NULL,
  `phone` varchar(55) DEFAULT NULL,
  `email` varchar(55) DEFAULT NULL,
  PRIMARY KEY (`customer_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

/*Data for the table `customer` */

insert  into `customer`(`customer_id`,`logid`,`route_id`,`fname`,`lname`,`phone`,`email`) values (1,4,1,'kh','a','1234567890','ani@g.co'),(2,5,3,'gg','gg','1234567890','gg@gg.co'),(4,7,3,'llj','lkjj','8765678766','knsd@ssjd.xdxdx');

/*Table structure for table `customwaste` */

DROP TABLE IF EXISTS `customwaste`;

CREATE TABLE `customwaste` (
  `custom_waste_id` int(11) NOT NULL AUTO_INCREMENT,
  `type_of_waste` varchar(55) DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL,
  `total_kg` varchar(50) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `place` varchar(100) DEFAULT NULL,
  `Latitude` varchar(55) DEFAULT NULL,
  `Longitude` varchar(55) DEFAULT NULL,
  `request_date` varchar(55) DEFAULT NULL,
  `request_status` varchar(55) DEFAULT NULL,
  PRIMARY KEY (`custom_waste_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

/*Data for the table `customwaste` */

insert  into `customwaste`(`custom_waste_id`,`type_of_waste`,`image`,`total_kg`,`customer_id`,`place`,`Latitude`,`Longitude`,`request_date`,`request_status`) values (1,'aaaa','static/uploadsec487991-a59c-4177-90f2-32e171cefd28abc.jpg','10',2,'sjh','9.9760462','76.2864683','2020-02-13','accepted'),(2,'','uploads/image_616bda69db23b.jpg','',4,'','','','2021-10-17','pending'),(3,'skb','uploads/image_616bdabb66761.jpg','12',4,'sfb','9.968681538866562','76.29867553710938','2021-10-17','Picked UP');

/*Table structure for table `fares` */

DROP TABLE IF EXISTS `fares`;

CREATE TABLE `fares` (
  `fare_id` int(10) NOT NULL AUTO_INCREMENT,
  `fareamount` varchar(55) DEFAULT NULL,
  `subscriptiondetails` varchar(55) DEFAULT NULL,
  PRIMARY KEY (`fare_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

/*Data for the table `fares` */

insert  into `fares`(`fare_id`,`fareamount`,`subscriptiondetails`) values (1,'500','One Month Subscription.'),(2,'2000','Six Months Subscription.'),(3,'dflk','kdjb');

/*Table structure for table `login` */

DROP TABLE IF EXISTS `login`;

CREATE TABLE `login` (
  `logid` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(55) DEFAULT NULL,
  `password` varchar(55) DEFAULT NULL,
  `usertype` varchar(55) DEFAULT NULL,
  PRIMARY KEY (`logid`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

/*Data for the table `login` */

insert  into `login`(`logid`,`username`,`password`,`usertype`) values (1,'admin','admin','admin'),(2,'arun','arun','vehicle'),(4,'ani','ani','customers'),(5,'gg','gg','customer'),(6,'jj','jj','provider'),(7,'ki','ki','customers');

/*Table structure for table `payments` */

DROP TABLE IF EXISTS `payments`;

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `paid_id` int(11) DEFAULT NULL,
  `ptype` varchar(100) DEFAULT NULL,
  `paid_date` varchar(55) DEFAULT NULL,
  PRIMARY KEY (`payment_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

/*Data for the table `payments` */

insert  into `payments`(`payment_id`,`customer_id`,`paid_id`,`ptype`,`paid_date`) values (1,2,1,NULL,'2020-02-13'),(2,4,3,'waste','2021-10-17'),(3,4,3,'custom','2021-10-17');

/*Table structure for table `proposal` */

DROP TABLE IF EXISTS `proposal`;

CREATE TABLE `proposal` (
  `proposal_id` int(11) NOT NULL AUTO_INCREMENT,
  `custom_waste_id` int(11) DEFAULT NULL,
  `total_amount` varchar(55) DEFAULT NULL,
  `proposal_date` varchar(55) DEFAULT NULL,
  PRIMARY KEY (`proposal_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Data for the table `proposal` */

insert  into `proposal`(`proposal_id`,`custom_waste_id`,`total_amount`,`proposal_date`) values (1,1,'1000','2020-02-13'),(2,3,'10000','curdate()');

/*Table structure for table `reportedwastedisposal` */

DROP TABLE IF EXISTS `reportedwastedisposal`;

CREATE TABLE `reportedwastedisposal` (
  `reported_id` int(11) NOT NULL AUTO_INCREMENT,
  `place` varchar(100) DEFAULT NULL,
  `Latitude` varchar(55) DEFAULT NULL,
  `Longitude` varchar(55) DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL,
  `vehicle_id` int(11) DEFAULT NULL,
  `reported_status` varchar(55) DEFAULT NULL,
  PRIMARY KEY (`reported_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Data for the table `reportedwastedisposal` */

insert  into `reportedwastedisposal`(`reported_id`,`place`,`Latitude`,`Longitude`,`image`,`vehicle_id`,`reported_status`) values (1,'kjkj','9.9760462','76.34534','kdjf',1,'pending'),(2,'flkj','9.989088113399976','76.29150767199708','uploads/image_616be6b4af9f5.jpg',1,'Picked UP');

/*Table structure for table `routes` */

DROP TABLE IF EXISTS `routes`;

CREATE TABLE `routes` (
  `Route_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(55) DEFAULT NULL,
  `startingplace` varchar(55) DEFAULT NULL,
  `endingplace` varchar(55) DEFAULT NULL,
  `detailofroutes` varchar(55) DEFAULT NULL,
  PRIMARY KEY (`Route_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

/*Data for the table `routes` */

insert  into `routes`(`Route_id`,`name`,`startingplace`,`endingplace`,`detailofroutes`) values (1,'Kaloor','9.99760764','9.9921','76.2871922'),(2,'Palarivattom','9.99760764','10.0014','76.2871922'),(3,'Edappalli','9.99760764','10.0261','76.2871922'),(4,'Kalamassery','9.99760764','10.0531','76.2871922'),(5,'Aluva','9.99760764','10.1004','76.2871922'),(6,'lljlkj','sfjk','lkj','mvn');

/*Table structure for table `vehicle` */

DROP TABLE IF EXISTS `vehicle`;

CREATE TABLE `vehicle` (
  `vechicleid` int(11) NOT NULL AUTO_INCREMENT,
  `logid` int(11) DEFAULT NULL,
  `Route_id` int(11) DEFAULT NULL,
  `driver_name` varchar(55) DEFAULT NULL,
  `place` varchar(100) DEFAULT NULL,
  `Latitude` varchar(55) DEFAULT NULL,
  `Longitude` varchar(55) DEFAULT NULL,
  `vechicle_status` varchar(55) DEFAULT NULL,
  `Driver_number` varchar(55) DEFAULT NULL,
  PRIMARY KEY (`vechicleid`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `vehicle` */

insert  into `vehicle`(`vechicleid`,`logid`,`Route_id`,`driver_name`,`place`,`Latitude`,`Longitude`,`vechicle_status`,`Driver_number`) values (1,2,3,'Arun',NULL,'9.9760462','76.2864683','started','702520244472');

/*Table structure for table `wastesubscription` */

DROP TABLE IF EXISTS `wastesubscription`;

CREATE TABLE `wastesubscription` (
  `subscription_id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `fareid` int(11) DEFAULT NULL,
  `subscriptionstatus` varchar(55) DEFAULT NULL,
  PRIMARY KEY (`subscription_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

/*Data for the table `wastesubscription` */

insert  into `wastesubscription`(`subscription_id`,`customer_id`,`fareid`,`subscriptionstatus`) values (1,2,2,'Pending'),(2,4,1,'Paid'),(3,4,1,'Paid');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
